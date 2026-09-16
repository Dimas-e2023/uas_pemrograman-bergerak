@extends('layouts.input')
@section('title', 'Input Inspeksi K3')
@section('content')

<div class="bg-blue-700 text-white p-4 flex items-center gap-3">
    @include('partials.logo')
    <div>
        <div class="font-bold leading-tight">Inspeksi Manajemen</div>
        <div class="text-xs text-blue-100 leading-tight">Formulir Input K3</div>
    </div>
</div>

@if(session('success'))
    <div class="m-4 p-3 bg-green-100 text-green-800 rounded text-sm">
        <div>{{ session('success') }}</div>
        @if(session('pdf_kode'))
            <div class="mt-2 flex flex-wrap gap-2">
                <a href="{{ route('input.pdf.publik.view', session('pdf_kode')) }}" target="_blank"
                   class="inline-flex items-center gap-1 bg-blue-600 hover:bg-blue-700 text-white text-xs rounded-full px-3 py-1.5 font-medium">
                    👁️ Lihat PDF
                </a>
                <a href="{{ route('input.pdf.publik', session('pdf_kode')) }}"
                   class="inline-flex items-center gap-1 bg-gray-700 hover:bg-gray-800 text-white text-xs rounded-full px-3 py-1.5 font-medium">
                    ⬇️ Unduh PDF
                </a>
            </div>
        @endif
    </div>
@endif
@if($errors->any())
    <div class="m-4 p-3 bg-red-100 text-red-800 rounded text-sm">
        <ul class="list-disc list-inside">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
    </div>
@endif

<form id="formInspeksi" action="{{ route('input.universal.store') }}" method="POST" enctype="multipart/form-data" class="p-4 space-y-6">
    @csrf

    <div>
        <label class="block text-sm font-semibold mb-1">Nama Pengisi</label>
        <input type="text" name="nama_pengisi" id="nama_pengisi" required value="{{ old('nama_pengisi') }}"
               placeholder="Nama Anda" class="w-full border rounded-lg p-2">
    </div>

    <div>
        <label class="block text-sm font-semibold mb-1">Jabatan</label>
        <input type="text" name="jabatan_pengisi" required value="{{ old('jabatan_pengisi') }}"
               placeholder="Contoh: Manajer, Petugas K3, Asmen" class="w-full border rounded-lg p-2">
    </div>

    <div>
        <label class="block text-sm font-semibold mb-1">1. Hari / Tanggal</label>
        <input type="date" name="tanggal_inspeksi" required
               class="w-full border rounded-lg p-2" value="{{ old('tanggal_inspeksi', date('Y-m-d')) }}">
    </div>

    <div>
        <label class="block text-sm font-semibold mb-1">2. Lokasi Inspeksi K3</label>
        <select name="gi_id" required class="w-full border rounded-lg p-2">
            <option value="">Pilih GI</option>
            @foreach($gis as $gi)
                <option value="{{ $gi->id }}" @selected(old('gi_id', $selectedGiId ?? null) == $gi->id)>{{ $gi->nama }} ({{ $gi->upt }})</option>
            @endforeach
        </select>
        @if(!empty($selectedGiId))
            <p class="text-xs text-blue-600 font-semibold mt-1">
                📍 Lokasi otomatis terpilih dari QR, Anda tetap dapat mengubahnya jika perlu.
            </p>
        @endif
    </div>

    <div>
        <label class="block text-sm font-semibold mb-2">3. Temuan (Minimal 1, bisa ditambah)</label>
        <div id="findingsWrap" class="space-y-4"></div>
        <div class="mt-3">
            <button type="button" id="btnAddFinding" class="px-4 py-2.5 bg-blue-50 border-2 border-dashed border-blue-300 text-blue-700 rounded-xl text-xs font-bold hover:bg-blue-100 hover:border-blue-500 transition cursor-pointer flex items-center gap-1.5 shadow-xs">
                <span>➕</span> Tambah Baris Temuan
            </button>
        </div>
        <template id="findingTemplate">
            <div class="finding-row border-2 border-slate-300 rounded-xl p-4 space-y-3.5 bg-slate-50/70 shadow-sm transition hover:border-slate-400">
                <div class="flex items-center justify-between pb-2 border-b border-slate-200">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold bg-blue-100 text-blue-800 tracking-wide">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-600"></span>
                        TEMUAN #<span class="idx"></span>
                    </span>
                    <span class="text-[11px] font-medium text-slate-400">Kolom 3W</span>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        WHAT <span class="text-[11px] font-normal text-slate-500 normal-case">(Temuan di lapangan)</span>
                    </label>
                    <textarea name="findings[__i__][what]" rows="2"
                              placeholder="Deskripsikan temuan K3..."
                              class="w-full border-2 border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 rounded-lg p-2.5 text-sm bg-white transition outline-none resize-y"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        WHO <span class="text-[11px] font-normal text-slate-500 normal-case">(Penanggung Jawab — bisa pilih lebih dari 1)</span>
                        <span class="who-counter text-[11px] font-bold text-blue-600 ml-1.5"></span>
                    </label>
                    <div class="who-options flex flex-wrap gap-2 mt-1">
                        @foreach($whoOptions as $opt)
                            <button type="button" data-value="{{ $opt }}"
                                class="who-tag px-3.5 py-1.5 rounded-full border border-slate-300 bg-white text-slate-700 text-xs font-medium focus:outline-none shadow-xs cursor-pointer">{{ $opt }}</button>
                        @endforeach
                        <button type="button" class="add-manual-who px-3 py-1.5 rounded-full border border-dashed border-slate-400 text-slate-600 text-xs font-semibold bg-slate-50 hover:bg-blue-50 hover:border-blue-500 hover:text-blue-600 cursor-pointer">+ Tambah Manual</button>
                    </div>
                    <div class="who-hidden-inputs"></div>
                    <p class="text-[11px] text-slate-400 mt-1.5 italic">Pilih minimal 1 penanggung jawab</p>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        WHEN <span class="text-[11px] font-normal text-slate-500 normal-case">(Target Selesai Ditindaklanjuti)</span>
                    </label>
                    <input type="date" name="findings[__i__][when]"
                           class="w-full border-2 border-slate-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 rounded-lg p-2.5 text-sm bg-white transition outline-none">
                </div>
            </div>
        </template>
    </div>

    <div>
        <label class="block text-sm font-semibold mb-1">Catatan Temuan</label>
        <textarea name="catatan_temuan" rows="3" placeholder="Catatan tambahan saat inspeksi (opsional)..."
                  class="w-full border rounded-lg p-2 text-sm">{{ old('catatan_temuan') }}</textarea>
    </div>

    <div>
        <label class="block text-sm font-semibold mb-1">4. Nama Penanda Tangan</label>
        <p class="text-xs text-gray-500 mb-1">Nama yang akan dicetak di kolom tanda tangan pada PDF (otomatis sama dengan Nama Pengisi, bisa diubah).</p>
        <input type="text" name="nama_penandatangan" id="nama_penandatangan" required value="{{ old('nama_penandatangan') }}"
               class="w-full border rounded-lg p-2">
    </div>

    <div>
        <label class="block text-sm font-semibold mb-1">5. Tanda Tangan Digital</label>
        <p class="text-xs text-gray-500 mb-2">Pilih salah satu: gambar manual di layar, atau upload foto tanda tangan.</p>
        <input type="hidden" name="ttd_type" id="ttd_type" value="manual">

        <div class="flex gap-2 mb-2">
            <button type="button" id="btnManual" class="flex-1 border rounded-lg py-2 text-sm bg-blue-50 border-blue-400">✍️ Gambar Manual</button>
            <button type="button" id="btnUpload" class="flex-1 border rounded-lg py-2 text-sm">⬆️ Upload Foto</button>
        </div>

        <div id="manualPad">
            <canvas id="signaturePad" class="border rounded-lg w-full h-40 bg-white" height="160"></canvas>
            <button type="button" id="clearPad" class="text-xs text-blue-600 mt-1">Hapus &amp; ulangi</button>
            <input type="hidden" name="ttd_data" id="ttd_data">
        </div>

        <div id="uploadPad" class="hidden">
            <input type="file" name="ttd_file" accept="image/*" class="w-full border rounded-lg p-2 text-sm">
        </div>
    </div>

    <div class="space-y-3 pt-2 pb-8">
        <button type="button" id="btnPreview"
                class="w-full bg-slate-800 hover:bg-slate-900 text-white rounded-lg py-3 font-semibold shadow-md flex items-center justify-center gap-2 cursor-pointer transition">
            👁️ Pratinjau Laporan (Preview PDF)
        </button>
        <div class="flex gap-2">
            <button type="submit" name="status" value="draft"
                    class="flex-1 border border-blue-600 text-blue-600 rounded-lg py-3 font-semibold hover:bg-blue-50 transition">Simpan Draft</button>
            <button type="submit" name="status" value="terkirim"
                    class="flex-1 bg-blue-600 hover:bg-blue-700 text-white rounded-lg py-3 font-semibold transition">Kirim Laporan</button>
        </div>
    </div>
</form>

<!-- MODAL PRATINJAU LAPORAN -->
<div id="previewModal" class="hidden fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-3 overflow-y-auto">
    <div class="bg-white rounded-2xl shadow-2xl max-w-3xl w-full max-h-[90vh] flex flex-col overflow-hidden border border-slate-200">
        <div class="bg-slate-900 text-white px-4 py-3 flex items-center justify-between">
            <h3 class="font-bold text-sm">📄 Pratinjau Hasil Laporan Inspeksi K3</h3>
            <button type="button" id="closePreview" class="text-slate-300 hover:text-white text-xl font-bold px-2 cursor-pointer">&times;</button>
        </div>
        <div class="p-4 overflow-y-auto bg-slate-100 flex-1">
            <div class="bg-white border border-slate-400 p-5 shadow max-w-2xl mx-auto text-black font-sans text-xs space-y-3">
                <table class="w-full border-collapse border border-black text-[10px]">
                    <tr>
                        <td class="border border-black p-1 text-center w-12 align-middle">
                            <img src="{{ asset('images/logo_pln.png') }}" class="w-8 h-8 mx-auto object-contain">
                        </td>
                        <td class="border border-black p-1.5 align-middle">
                            <div class="font-bold text-[10px]">PT PLN (PERSERO)</div>
                            <div class="text-[8px]">UNIT INDUK TRANSMISI JAWA BAGIAN TIMUR DAN BALI</div>
                        </td>
                        <td class="border border-black p-1 text-center w-24 align-middle">
                            <div class="flex justify-center gap-1">
                                <img src="{{ asset('images/logo_smk3.png') }}" class="h-6 object-contain">
                                <img src="{{ asset('images/logo_iso.png') }}" class="h-6 object-contain">
                            </div>
                        </td>
                    </tr>
                </table>
                <table class="w-full border-collapse border border-black border-t-0 text-[9px]">
                    <tr>
                        <td class="border border-black p-2 text-center font-bold text-xs uppercase w-3/5">
                            FORMULIR INSPEKSI MANAJEMEN
                        </td>
                        <td class="p-0 w-2/5">
                            <table class="w-full border-collapse text-[7.5px]">
                                <tr><td class="border border-black p-1 font-semibold">No. Dokumen</td><td class="border border-black p-1">FK3.TJBTB.22.00.02</td></tr>
                                <tr><td class="border border-black p-1 font-semibold">Edisi / Revisi</td><td class="border border-black p-1">00/00</td></tr>
                                <tr><td class="border border-black p-1 font-semibold">Berlaku Efektif</td><td class="border border-black p-1">01 MEI 2019</td></tr>
                                <tr><td class="border border-black p-1 font-semibold">Halaman</td><td class="border border-black p-1">1 dari 1</td></tr>
                            </table>
                        </td>
                    </tr>
                </table>
                <div class="border border-black border-t-0 text-center font-bold text-[11px] py-1 bg-slate-50 uppercase">MANAJEMEN UNIT PELAKSANA</div>
                <div class="space-y-1 text-xs border border-black border-t-0 p-2">
                    <div><b>1. Hari / Tanggal :</b> <span id="prevTanggal">-</span></div>
                    <div><b>2. Lokasi Inspeksi K3 :</b> <span id="prevGi">-</span></div>
                </div>
                <table class="w-full border-collapse border border-black text-[10px] mt-2">
                    <thead>
                        <tr class="bg-slate-200 text-center font-bold">
                            <th class="border border-black p-1 w-8" rowspan="2">NO</th>
                            <th class="border border-black p-1">WHAT</th>
                            <th class="border border-black p-1 w-28">WHO</th>
                            <th class="border border-black p-1 w-24">WHEN</th>
                        </tr>
                        <tr class="bg-slate-200 text-center font-bold text-[8.5px]">
                            <th class="border border-black p-1">(Temuan)</th>
                            <th class="border border-black p-1">(Penanggung Jawab)</th>
                            <th class="border border-black p-1">(Selesai Ditindaklanjuti)</th>
                        </tr>
                    </thead>
                    <tbody id="prevFindingsBody"></tbody>
                </table>
                <div>
                    <div class="font-bold text-xs mb-1">Catatan Temuan :</div>
                    <div class="border border-black p-2 min-h-[40px] bg-slate-50 text-[11px] whitespace-pre-line" id="prevCatatan">-</div>
                </div>
                <table class="w-full border-collapse mt-2">
                    <tr>
                        <td class="align-top text-[8px] leading-tight w-1/2 pr-2 text-slate-700">
                            <b>Keterangan:</b><br>
                            1. <b>Kolom "What" :</b> Temuan yang didapatkan oleh Manajer Unit Pelaksana<br>
                            2. <b>Kolom "Who" :</b> Penanggung Jawab yang mendapatkan disposisi dari Manajer Unit Pelaksana<br>
                            3. <b>Kolom "When" :</b> Tanggal temuan selesai ditindaklanjuti<br>
                            4. <b>Catatan temuan :</b> Catatan Manajer Unit Pelaksana atas temuan saat melaksanakan Inspeksi
                        </td>
                        <td class="align-top text-center w-1/2 pl-2">
                            <div class="font-bold text-xs">MANAJEMEN</div>
                            <div class="text-[9px]">PT. PLN (Persero) UIT JBM</div>
                            <div class="h-14 my-1 flex items-center justify-center" id="prevTtdBox">
                                <span class="text-slate-400 italic text-[9px]">(Belum ada tanda tangan)</span>
                            </div>
                            <div class="border-t border-black w-32 mx-auto pt-1">
                                <div class="font-bold text-xs" id="prevPenandatangan">-</div>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
        <div class="bg-slate-50 px-4 py-3 border-t flex justify-end">
            <button type="button" id="closePreviewBtn" class="px-4 py-2 bg-slate-700 text-white rounded-lg font-semibold text-xs cursor-pointer">Tutup &amp; Kembali Edit</button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.7/dist/signature_pad.umd.min.js"></script>
<script>
// --- render baris temuan dari template (default 5, bisa ditambah) ---
const wrap = document.getElementById('findingsWrap');
const tpl = document.getElementById('findingTemplate').innerHTML;

function initRowWhoHandlers(row, i) {
    const hiddenWrap = row.querySelector('.who-hidden-inputs');
    const counterEl = row.querySelector('.who-counter');
    const whoOptionsWrap = row.querySelector('.who-options');
    const addManualBtn = row.querySelector('.add-manual-who');
    const selected = new Set();

    function syncHidden() {
        hiddenWrap.innerHTML = '';
        selected.forEach(v => {
            const inp = document.createElement('input');
            inp.type = 'hidden';
            inp.name = `findings[${i}][who][]`;
            inp.value = v;
            hiddenWrap.appendChild(inp);
        });
        if (selected.size > 0) {
            counterEl.textContent = `(${selected.size} dipilih)`;
        } else {
            counterEl.textContent = '';
        }
    }

    function setupTagButton(btn, v) {
        btn.addEventListener('click', () => {
            if (selected.has(v)) {
                selected.delete(v);
                btn.className = 'who-tag px-3.5 py-1.5 rounded-full border border-slate-300 bg-white text-slate-700 text-xs font-medium focus:outline-none shadow-xs cursor-pointer';
                btn.textContent = v;
            } else {
                selected.add(v);
                btn.className = 'who-tag px-3.5 py-1.5 rounded-full border border-blue-600 bg-blue-600 text-white text-xs font-semibold focus:outline-none shadow-sm cursor-pointer inline-flex items-center gap-1';
                btn.innerHTML = `${v} <span class="text-[10px] font-bold">✓</span>`;
            }
            syncHidden();
            btn.blur();
        });
    }

    row.querySelectorAll('.who-tag').forEach(btn => {
        setupTagButton(btn, btn.dataset.value);
    });

    addManualBtn.addEventListener('click', () => {
        const val = prompt('Masukkan penanggung jawab lain:');
        if (val && val.trim()) {
            const v = val.trim();
            if (!selected.has(v)) {
                selected.add(v);
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.dataset.value = v;
                btn.className = 'who-tag px-3.5 py-1.5 rounded-full border border-blue-600 bg-blue-600 text-white text-xs font-semibold focus:outline-none shadow-sm cursor-pointer inline-flex items-center gap-1';
                btn.innerHTML = `${v} <span class="text-[10px] font-bold">✓</span>`;
                setupTagButton(btn, v);
                whoOptionsWrap.insertBefore(btn, addManualBtn);
                syncHidden();
            }
        }
    });
}

function addFindingRow(i) {
    const html = tpl.replaceAll('__i__', i);
    const div = document.createElement('div');
    div.innerHTML = html;
    const row = div.firstElementChild;
    row.querySelector('.idx').textContent = i + 1;
    wrap.appendChild(row);
    initRowWhoHandlers(row, i);
}

for (let i = 0; i < 5; i++) {
    addFindingRow(i);
}

document.getElementById('btnAddFinding').addEventListener('click', () => {
    const nextIdx = wrap.children.length;
    addFindingRow(nextIdx);
});

// --- otomatis isi "Nama Penanda Tangan" dari "Nama Pengisi", tetap bisa diedit manual ---
const namaPengisi = document.getElementById('nama_pengisi');
const namaTtd = document.getElementById('nama_penandatangan');
namaPengisi.addEventListener('input', () => {
    if (!namaTtd.dataset.userEdited) {
        namaTtd.value = namaPengisi.value;
    }
});
namaTtd.addEventListener('input', () => {
    namaTtd.dataset.userEdited = 'true';
});

// --- tanda tangan: manual (canvas) vs upload foto ---
const canvas = document.getElementById('signaturePad');
const signaturePad = new SignaturePad(canvas);
const btnManual = document.getElementById('btnManual');
const btnUpload = document.getElementById('btnUpload');
const manualPad = document.getElementById('manualPad');
const uploadPad = document.getElementById('uploadPad');
const ttdType = document.getElementById('ttd_type');

let lastWidth = canvas.offsetWidth;
let lastHeight = canvas.offsetHeight;

function resizeCanvas() {
    if (canvas.offsetWidth === lastWidth && canvas.offsetHeight === lastHeight) {
        return;
    }
    lastWidth = canvas.offsetWidth;
    lastHeight = canvas.offsetHeight;

    const data = signaturePad.isEmpty() ? null : signaturePad.toDataURL();
    const ratio = Math.max(window.devicePixelRatio || 1, 1);
    canvas.width = canvas.offsetWidth * ratio;
    canvas.height = canvas.offsetHeight * ratio;
    canvas.getContext('2d').scale(ratio, ratio);
    signaturePad.clear();
    if (data) {
        signaturePad.fromDataURL(data);
    }
}
window.addEventListener('resize', resizeCanvas);
resizeCanvas();

btnManual.addEventListener('click', () => {
    ttdType.value = 'manual';
    manualPad.classList.remove('hidden');
    uploadPad.classList.add('hidden');
    btnManual.classList.add('bg-blue-50', 'border-blue-400');
    btnUpload.classList.remove('bg-blue-50', 'border-blue-400');
});
btnUpload.addEventListener('click', () => {
    ttdType.value = 'upload';
    uploadPad.classList.remove('hidden');
    manualPad.classList.add('hidden');
    btnUpload.classList.add('bg-blue-50', 'border-blue-400');
    btnManual.classList.remove('bg-blue-50', 'border-blue-400');
});
document.getElementById('clearPad').addEventListener('click', () => signaturePad.clear());

document.getElementById('formInspeksi').addEventListener('submit', (e) => {
    if (ttdType.value === 'manual') {
        if (signaturePad.isEmpty()) {
            e.preventDefault();
            alert('Silakan buat tanda tangan terlebih dahulu, atau pilih Upload Foto.');
            return;
        }
        document.getElementById('ttd_data').value = signaturePad.toDataURL('image/png');
    }
});

// --- PRATINJAU / PREVIEW MODAL LOGIC ---
const previewModal = document.getElementById('previewModal');
const btnPreview = document.getElementById('btnPreview');
const closePreview = document.getElementById('closePreview');
const closePreviewBtn = document.getElementById('closePreviewBtn');

function formatDateID(dateStr) {
    if (!dateStr) return '-';
    const d = new Date(dateStr);
    if (isNaN(d)) return dateStr;
    return d.toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
}

function openPreview() {
    const tgl = document.querySelector('input[name="tanggal_inspeksi"]').value;
    document.getElementById('prevTanggal').textContent = formatDateID(tgl);

    const giSelect = document.querySelector('select[name="gi_id"]');
    const giText = giSelect.selectedIndex > 0 ? giSelect.options[giSelect.selectedIndex].text : '-';
    document.getElementById('prevGi').textContent = giText;
    const prevGiTitle = document.getElementById('prevPreviewGiTitle');
    if (prevGiTitle) prevGiTitle.textContent = giText.toUpperCase();

    const tbody = document.getElementById('prevFindingsBody');
    tbody.innerHTML = '';
    const rows = Array.from(document.querySelectorAll('.finding-row'));
    const totalRows = Math.max(5, rows.length);
    for (let i = 0; i < totalRows; i++) {
        const row = rows[i];
        let what = '';
        let when = '';
        let who = '';
        if (row) {
            what = row.querySelector('textarea[name*="[what]"]')?.value.trim() || '';
            when = row.querySelector('input[name*="[when]"]')?.value.trim() || '';
            who = row.dataset.selectedWho || '';
        }
        const tr = document.createElement('tr');
        tr.className = 'min-h-[28px]';
        tr.innerHTML = `
            <td class="border border-black p-1 text-center font-medium">${i + 1}.</td>
            <td class="border border-black p-1 whitespace-pre-line">${what}</td>
            <td class="border border-black p-1 text-center">${who}</td>
            <td class="border border-black p-1 text-center">${when ? formatDateID(when) : ''}</td>
        `;
        tbody.appendChild(tr);
    }

    const catatan = document.querySelector('textarea[name="catatan_temuan"]').value.trim();
    const catatanDiv = document.getElementById('prevCatatan');
    if (catatan) {
        const lines = catatan.split('\n').map(l => l.trim()).filter(Boolean);
        catatanDiv.innerHTML = lines.map((l, i) => `<div>${i + 1}. ${l}</div>`).join('');
    } else {
        catatanDiv.textContent = '';
    }

    const penandatangan = document.querySelector('input[name="nama_penandatangan"]').value.trim() || '';
    document.getElementById('prevPenandatangan').textContent = penandatangan;

    const ttdBox = document.getElementById('prevTtdBox');
    ttdBox.innerHTML = '';
    if (ttdType.value === 'manual') {
        if (!signaturePad.isEmpty()) {
            const dataUrl = signaturePad.toDataURL('image/png');
            const img = document.createElement('img');
            img.src = dataUrl;
            img.className = 'max-h-14 max-w-[120px] mx-auto object-contain';
            ttdBox.appendChild(img);
        } else {
            ttdBox.innerHTML = '<span class="text-slate-400 italic text-[9px]">(Tanda tangan belum digambar)</span>';
        }
    } else {
        const fileInput = document.querySelector('input[name="ttd_file"]');
        if (fileInput.files && fileInput.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'max-h-14 max-w-[120px] mx-auto object-contain';
                ttdBox.appendChild(img);
            };
            reader.readAsDataURL(fileInput.files[0]);
        } else {
            ttdBox.innerHTML = '<span class="text-slate-400 italic text-[9px]">(File tanda tangan belum dipilih)</span>';
        }
    }

    previewModal.classList.remove('hidden');
}

btnPreview.addEventListener('click', openPreview);
closePreview.addEventListener('click', () => previewModal.classList.add('hidden'));
closePreviewBtn.addEventListener('click', () => previewModal.classList.add('hidden'));
previewModal.addEventListener('click', (e) => {
    if (e.target === previewModal) previewModal.classList.add('hidden');
});
</script>
@endsection
