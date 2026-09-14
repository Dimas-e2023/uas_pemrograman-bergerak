@extends('layouts.admin')
@section('header', 'Beranda')
@section('content')
<div class="grid grid-cols-3 gap-3 mb-6">
    <div class="bg-white rounded-xl p-4 text-center shadow">
        <div class="text-2xl font-bold text-blue-600">{{ $totalLaporan }}</div>
        <div class="text-xs text-gray-500">Laporan Masuk</div>
    </div>
    <div class="bg-white rounded-xl p-4 text-center shadow">
        <div class="text-2xl font-bold text-yellow-600">{{ $totalDraft }}</div>
        <div class="text-xs text-gray-500">Draft</div>
    </div>
    <div class="bg-white rounded-xl p-4 text-center shadow">
        <div class="text-2xl font-bold text-gray-700">{{ $totalGi }}</div>
        <div class="text-xs text-gray-500">Jumlah GI</div>
    </div>
</div>

<h2 class="font-semibold mb-2">Laporan per GI</h2>
<div class="bg-white rounded-xl shadow divide-y mb-6">
    @forelse($perGi as $row)
        <div class="p-3 flex justify-between text-sm">
            <span>{{ $row->gi->nama ?? '-' }}</span>
            <span class="font-semibold">{{ $row->total }}</span>
        </div>
    @empty
        <div class="p-3 text-sm text-gray-400">Belum ada data.</div>
    @endforelse
</div>

<h2 class="font-semibold mb-2">Laporan Terbaru</h2>
<div class="bg-white rounded-xl shadow divide-y">
    @forelse($terbaru as $t)
        <a href="{{ route('admin.laporan.show', $t) }}" class="p-3 flex justify-between text-sm block">
            <span>{{ $t->gi->nama }} — {{ $t->nama_pengisi ?? optional($t->petugas)->nama }}</span>
            <span class="text-gray-400">{{ $t->tanggal_inspeksi }}</span>
        </a>
    @empty
        <div class="p-3 text-sm text-gray-400">Belum ada laporan.</div>
    @endforelse
</div>
@endsection
