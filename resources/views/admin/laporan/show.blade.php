@extends('layouts.admin')
@section('header', 'Detail Laporan')
@section('content')
<div class="mb-3 flex flex-wrap gap-2">
    <a href="{{ route('admin.laporan.pdf', $inspection) }}" class="inline-flex items-center gap-1 bg-blue-600 hover:bg-blue-700 text-white text-sm rounded-lg px-4 py-2 font-medium transition">
        ⬇️ Unduh PDF
    </a>
    <form action="{{ route('admin.laporan.destroy', $inspection) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin menghapus laporan ini?');" class="inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="inline-flex items-center gap-1 bg-red-600 hover:bg-red-700 text-white text-sm rounded-lg px-4 py-2 font-medium transition">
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
@endsection
