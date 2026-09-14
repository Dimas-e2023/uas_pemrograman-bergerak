@extends('layouts.admin')
@section('header', 'Kelola GI & QR Code per GI')
@section('content')

@if(session('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-xl text-sm">
        {{ session('success') }}
    </div>
@endif

<form method="POST" action="{{ route('admin.gi.store') }}" class="bg-white rounded-xl shadow p-4 mb-6 space-y-3 text-sm">
    @csrf
    <div class="font-bold text-gray-700">Tambah Gardu Induk (GI) Baru</div>
    <input type="text" name="nama" placeholder="Nama GI, contoh: GI Jombang" required class="w-full border rounded-xl p-2.5">
    <input type="text" name="upt" placeholder="UPT, contoh: UPT Madiun" value="UPT Madiun" required class="w-full border rounded-xl p-2.5">
    <button class="bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl p-2.5 w-full transition">Tambah GI</button>
</form>

<div class="bg-white rounded-xl shadow divide-y">
    <div class="p-4 font-bold text-gray-700 text-sm">Daftar Gardu Induk &amp; QR Code Unik</div>
    @foreach($gis as $gi)
    <div class="p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-sm">
        <div>
            <div class="font-bold text-gray-800">{{ $gi->nama }}</div>
            <div class="text-xs text-gray-500">UPT {{ $gi->upt }} &bull; <span class="text-blue-600 font-medium">{{ $gi->inspections_count }} laporan</span></div>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" onclick="openQrModal('{{ $gi->id }}', '{{ addslashes($gi->nama) }}', '{{ route('input.gi', $gi->id) }}')"
                    class="bg-blue-50 hover:bg-blue-100 text-blue-700 font-semibold px-3 py-1.5 rounded-lg text-xs transition border border-blue-200">
                📷 Lihat QR Code
            </button>
        </div>
    </div>
    @endforeach
</div>

<!-- Modal QR Code -->
<div id="qrModal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white rounded-2xl max-w-sm w-full p-6 text-center space-y-4 shadow-xl relative animate-in fade-in zoom-in duration-200">
        <button onclick="closeQrModal()" class="absolute top-3 right-3 text-gray-400 hover:text-gray-600 font-bold text-lg">&times;</button>
        
        <div>
            <h3 id="modalGiName" class="font-bold text-lg text-gray-800"></h3>
            <p class="text-xs text-gray-500">Scan QR ini untuk langsung mengisi inspeksi K3 di GI tersebut.</p>
        </div>

        <div id="modalQrBox" class="w-48 h-48 mx-auto bg-white p-2 border rounded-xl shadow-inner flex items-center justify-center"></div>
        <div id="modalGiTextPreview" class="font-bold text-sm text-blue-700 tracking-wide"></div>

        <div class="text-xs text-blue-600 bg-blue-50 p-2 rounded-lg break-all font-mono select-all" id="modalUrlText"></div>

        <div class="flex gap-2 pt-1">
            <button type="button" onclick="copyModalUrl()" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-xl py-2 text-xs transition">
                📋 Salin Link
            </button>
            <button type="button" onclick="downloadGiQr()" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl py-2 text-xs transition">
                ⬇️ Unduh QR (PNG)
            </button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
let currentModalUrl = '';
let currentGiName = '';

function openQrModal(id, name, url) {
    currentModalUrl = url;
    currentGiName = name;
    document.getElementById('modalGiName').textContent = name;
    document.getElementById('modalGiTextPreview').textContent = name;
    document.getElementById('modalUrlText').textContent = url;
    
    const qrBox = document.getElementById('modalQrBox');
    qrBox.innerHTML = '';
    
    new QRCode(qrBox, {
        text: url,
        width: 180,
        height: 180
    });

    document.getElementById('qrModal').classList.remove('hidden');
    document.getElementById('qrModal').classList.add('flex');
}

function closeQrModal() {
    document.getElementById('qrModal').classList.remove('flex');
    document.getElementById('qrModal').classList.add('hidden');
}

function copyModalUrl() {
    navigator.clipboard.writeText(currentModalUrl).then(() => {
        alert('Link berhasil disalin ke clipboard!');
    });
}

function downloadGiQr() {
    const qrCanvas = document.querySelector('#modalQrBox canvas');
    if (!qrCanvas) {
        alert('QR belum siap, silakan coba beberapa saat lagi.');
        return;
    }

    // Buat canvas gabungan dengan tulisan nama GI di bawah QR
    const width = 400;
    const height = 480;
    const canvas = document.createElement('canvas');
    canvas.width = width;
    canvas.height = height;
    const ctx = canvas.getContext('2d');

    // Latar belakang putih & border halus
    ctx.fillStyle = '#ffffff';
    ctx.fillRect(0, 0, width, height);

    ctx.strokeStyle = '#e2e8f0';
    ctx.lineWidth = 4;
    ctx.strokeRect(4, 4, width - 8, height - 8);

    // Header teks PLN
    ctx.fillStyle = '#1e3a8a'; // blue-900
    ctx.font = 'bold 16px sans-serif';
    ctx.textAlign = 'center';
    ctx.fillText('PT PLN (PERSERO)', width / 2, 40);

    ctx.fillStyle = '#64748b'; // slate-500
    ctx.font = '12px sans-serif';
    ctx.fillText('FORMULIR INSPEKSI K3 MANAJEMEN', width / 2, 60);

    // Gambar QR code di bagian tengah
    const qrSize = 240;
    const qrX = (width - qrSize) / 2;
    const qrY = 80;
    ctx.drawImage(qrCanvas, qrX, qrY, qrSize, qrSize);

    // Teks nama Gardu Induk di bawah QR Code
    ctx.fillStyle = '#1d4ed8'; // blue-700
    ctx.font = 'bold 18px sans-serif';
    ctx.fillText(currentGiName.toUpperCase(), width / 2, 360);

    ctx.fillStyle = '#059669'; // emerald-600
    ctx.font = 'bold 13px sans-serif';
    ctx.fillText('📍 LOKASI GARDU INDUK (GI)', width / 2, 385);

    ctx.fillStyle = '#94a3b8'; // slate-400
    ctx.font = '11px sans-serif';
    ctx.fillText('Scan QR Code untuk mengisi formulir inspeksi', width / 2, 420);

    // Trigger download gambar PNG
    const link = document.createElement('a');
    link.download = 'QR-' + currentGiName.replace(/[^a-z0-9]/gi, '_').toUpperCase() + '.png';
    link.href = canvas.toDataURL('image/png');
    link.click();
}
</script>
@endsection
