@extends('layouts.admin')
@section('header', 'Detail Laporan')
@section('content')
<div class="mb-3 flex flex-wrap gap-2 items-center">
    <button type="button" id="btnPreviewAdminPdf" class="inline-flex items-center gap-1.5 bg-slate-800 hover:bg-slate-900 text-white text-sm rounded-lg px-4 py-2 font-medium transition cursor-pointer">
        👁️ Pratinjau PDF Asli
    </button>
    <a href="{{ route('admin.laporan.pdf', $inspection) }}" class="inline-flex items-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded-lg px-4 py-2 font-medium transition cursor-pointer">
        ⬇️ Unduh PDF
    </a>
    <form action="{{ route('admin.laporan.destroy', $inspection) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin menghapus laporan ini?');" class="inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="inline-flex items-center gap-1.5 bg-red-600 hover:bg-red-700 text-white text-sm rounded-lg px-4 py-2 font-medium transition cursor-pointer">
            🗑️ Hapus Laporan
        </button>
    </form>
</div>
<div class="bg-white rounded-xl shadow p-4 space-y-3">
    <div><span class="text-xs text-gray-500">Lokasi GI</span><div class="font-semibold">{{ $inspection->gi->nama }}</div></div>
    <div><span class="text-xs text-gray-500">Tanggal</span><div class="font-semibold">{{ $inspection->tanggal_inspeksi }}</div></div>
    <div><span class="text-xs text-gray-500">Pengisi</span><div class="font-semibold">{{ $inspection->nama_pengisi ?? optional($inspection->petugas)->nama }} ({{ $inspection->jabatan_pengisi ?? optional($inspection->petugas)->jabatan }})</div></div>

    <div>
        <span class="text-xs text-gray-500">Temuan</span>
        <table class="w-full text-sm mt-1 border">
            <thead class="bg-gray-100">
                <tr><th class="p-1 border">No</th><th class="p-1 border">What</th><th class="p-1 border">Who</th><th class="p-1 border">When</th></tr>
            </thead>
            <tbody>
                @foreach($inspection->findings as $f)
                <tr>
                    <td class="p-1 border text-center">{{ $f->urutan }}</td>
                    <td class="p-1 border">{{ $f->what }}</td>
                    <td class="p-1 border">{{ implode(', ', $f->who ?? []) }}</td>
                    <td class="p-1 border">{{ $f->when_date }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div><span class="text-xs text-gray-500">Catatan Temuan</span><p class="text-sm whitespace-pre-line">{{ $inspection->catatan_temuan }}</p></div>

    <div>
        <span class="text-xs text-gray-500">Tanda Tangan — {{ $inspection->nama_penandatangan }}</span>
        @if($inspection->ttd_path)
            <div><img src="{{ Storage::url($inspection->ttd_path) }}" class="border rounded mt-1 max-w-[200px]"></div>
        @endif
    </div>
</div>

<!-- MODAL PRATINJAU PDF ADMIN -->
<div id="adminPdfModal" class="hidden fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-3 overflow-y-auto">
    <div class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full h-[90vh] flex flex-col overflow-hidden border border-slate-200">
        <div class="bg-slate-900 text-white px-4 py-3 flex items-center justify-between">
            <h3 class="font-bold text-sm">📄 Pratinjau Dokumen PDF Resmi PLN</h3>
            <button type="button" id="closeAdminPdf" class="text-slate-300 hover:text-white text-xl font-bold px-2 cursor-pointer">&times;</button>
        </div>
        <div class="p-2 bg-slate-100 flex-1 flex flex-col">
            <iframe src="{{ route('admin.laporan.pdf.view', $inspection) }}" class="w-full flex-1 border rounded-lg bg-white"></iframe>
        </div>
        <div class="bg-slate-50 px-4 py-3 border-t flex justify-between items-center">
            <a href="{{ route('admin.laporan.pdf', $inspection) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg font-semibold text-xs inline-flex items-center gap-1 hover:bg-blue-700">
                ⬇️ Unduh File PDF
            </a>
            <button type="button" id="closeAdminPdfBtn" class="px-4 py-2 bg-slate-700 text-white rounded-lg font-semibold text-xs cursor-pointer hover:bg-slate-800">Tutup</button>
        </div>
    </div>
</div>

<script>
    const adminPdfModal = document.getElementById('adminPdfModal');
    const btnPreviewAdminPdf = document.getElementById('btnPreviewAdminPdf');
    const closeAdminPdf = document.getElementById('closeAdminPdf');
    const closeAdminPdfBtn = document.getElementById('closeAdminPdfBtn');

    btnPreviewAdminPdf.addEventListener('click', () => adminPdfModal.classList.remove('hidden'));
    closeAdminPdf.addEventListener('click', () => adminPdfModal.classList.add('hidden'));
    closeAdminPdfBtn.addEventListener('click', () => adminPdfModal.classList.add('hidden'));
    adminPdfModal.addEventListener('click', (e) => {
        if (e.target === adminPdfModal) adminPdfModal.classList.add('hidden');
    });
</script>
@endsection
