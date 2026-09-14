@extends('layouts.input')
@section('title', 'Laporan Saya')
@section('content')

<!-- Header PLN Branding -->
<div class="bg-gradient-to-r from-blue-700 via-sky-700 to-blue-800 text-white p-5 flex items-center gap-3.5 shadow-md">
    @include('partials.logo')
    <div class="flex-1">
        <div class="font-extrabold text-lg leading-tight tracking-wide">Riwayat Laporan</div>
        <div class="text-xs text-blue-100 font-medium tracking-wide mt-0.5">{{ $petugas->nama }} &bull; {{ $petugas->jabatan }}</div>
    </div>
</div>

<div class="p-4 sm:p-5">
    <a href="{{ route('input.show', $token) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-600 hover:text-blue-700 bg-blue-50 px-3 py-1.5 rounded-xl transition">
        &larr; Kembali ke Form Input
    </a>
</div>

<div class="px-4 sm:px-5 pb-10 space-y-3">
    <div class="flex items-center justify-between mb-1">
        <h2 class="font-bold text-sm text-slate-700">Daftar Laporan Terkirim</h2>
        <span class="text-xs font-semibold bg-slate-100 text-slate-600 px-2.5 py-0.5 rounded-full">{{ $laporan->count() }} Laporan</span>
    </div>

    @forelse($laporan as $l)
        <div class="bg-white border border-slate-200/90 rounded-2xl p-4 shadow-sm hover:shadow transition space-y-3">
            <div class="flex items-start justify-between gap-2 border-b border-slate-100 pb-2.5">
                <div>
                    <div class="font-bold text-slate-800 text-sm">{{ $l->gi->nama ?? 'Gardu Induk' }}</div>
                    <div class="text-[11px] text-slate-400 mt-0.5">UPT {{ $l->gi->upt ?? '-' }}</div>
                </div>
                <span class="text-xs font-medium text-slate-500 bg-slate-50 px-2.5 py-1 rounded-lg border border-slate-100">
                    📅 {{ \Carbon\Carbon::parse($l->tanggal_inspeksi)->translatedFormat('d M Y') }}
                </span>
            </div>

            <div class="flex items-center justify-between text-xs text-slate-600">
                <span class="inline-flex items-center gap-1 font-medium bg-amber-50 text-amber-800 px-2.5 py-1 rounded-lg border border-amber-200/60">
                    🔍 {{ $l->findings->count() }} Temuan K3
                </span>
                <span class="text-[11px] text-slate-400">Status: <strong class="text-emerald-600 capitalize">{{ $l->status }}</strong></span>
            </div>

            <div class="pt-1 flex flex-wrap gap-2">
                <a href="{{ route('input.pdf.view', [$token, $l->id]) }}" target="_blank"
                   class="inline-flex items-center gap-1.5 text-xs bg-blue-600 hover:bg-blue-700 text-white rounded-xl px-3.5 py-1.5 font-semibold shadow-sm transition">
                    👁️ Lihat PDF
                </a>
                <a href="{{ route('input.pdf', [$token, $l->id]) }}"
                   class="inline-flex items-center gap-1.5 text-xs bg-slate-700 hover:bg-slate-800 text-white rounded-xl px-3.5 py-1.5 font-semibold shadow-sm transition">
                    ⬇️ Unduh PDF
                </a>
            </div>
        </div>
    @empty
        <div class="bg-slate-50 border border-slate-200 rounded-2xl text-center py-12 px-4">
            <div class="text-3xl mb-2">📋</div>
            <p class="text-sm font-semibold text-slate-600 mb-1">Belum Ada Laporan</p>
            <p class="text-xs text-slate-400">Laporan yang Anda kirimkan akan tersimpan dan dapat diakses di sini.</p>
        </div>
    @endforelse
</div>
@endsection
