@extends('layouts.admin')
@section('header', 'Beranda')
@section('content')
<div class="grid grid-cols-3 gap-4 mb-8">
    <div class="bg-white rounded-2xl p-5 text-center shadow-sm border border-slate-200/80 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
        <div class="text-3xl font-extrabold text-blue-600 tracking-tight">{{ $totalLaporan }}</div>
        <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider mt-1">Laporan Masuk</div>
    </div>
    <div class="bg-white rounded-2xl p-5 text-center shadow-sm border border-slate-200/80 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
        <div class="text-3xl font-extrabold text-amber-600 tracking-tight">{{ $totalDraft }}</div>
        <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider mt-1">Draft</div>
    </div>
    <div class="bg-white rounded-2xl p-5 text-center shadow-sm border border-slate-200/80 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200">
        <div class="text-3xl font-extrabold text-slate-700 tracking-tight">{{ $totalGi }}</div>
        <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider mt-1">Jumlah GI</div>
    </div>
</div>

<div class="space-y-6">
    <div>
        <h2 class="font-bold text-slate-800 text-sm mb-3">Laporan per GI (Klik untuk lihat daftar)</h2>
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 divide-y divide-slate-100 overflow-hidden">
            @forelse($perGi as $row)
                <a href="{{ route('admin.laporan.index', ['gi_id' => $row->gi_id]) }}" class="p-4 flex justify-between items-center text-sm hover:bg-slate-50/75 transition block group cursor-pointer">
                    <span class="font-medium text-slate-700 group-hover:text-blue-600 transition">{{ $row->gi->nama ?? '-' }}</span>
                    <span class="bg-blue-50 text-blue-700 font-bold text-xs px-2.5 py-1 rounded-full group-hover:bg-blue-600 group-hover:text-white transition">{{ $row->total }} laporan</span>
                </a>
            @empty
                <div class="p-4 text-sm text-slate-400 italic">Belum ada data.</div>
            @endforelse
        </div>
    </div>

    <div>
        <h2 class="font-bold text-slate-800 text-sm mb-3">Laporan Terbaru</h2>
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 divide-y divide-slate-100 overflow-hidden">
            @forelse($terbaru as $t)
                <a href="{{ route('admin.laporan.show', $t) }}" class="p-4 flex justify-between items-center text-sm block hover:bg-slate-50/75 transition group">
                    <span class="font-medium text-slate-700 group-hover:text-blue-600 transition">{{ $t->gi->nama }} — {{ $t->nama_pengisi ?? optional($t->petugas)->nama }}</span>
                    <span class="text-xs text-slate-400 font-medium">{{ $t->tanggal_inspeksi }}</span>
                </a>
            @empty
                <div class="p-4 text-sm text-slate-400 italic">Belum ada laporan.</div>
            @endforelse
        </div>
    </div>

    <div>
        <h2 class="font-bold text-slate-800 text-sm mb-3">Log Aktivitas Terbaru (Audit Trail)</h2>
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 divide-y divide-slate-100 overflow-hidden">
            @forelse($activityLogs ?? [] as $log)
                <div class="p-4 text-sm flex justify-between items-center hover:bg-slate-50/50 transition">
                    <div>
                        <span class="font-bold text-blue-600 text-xs px-2 py-0.5 bg-blue-50 rounded-md">{{ $log->action }}</span>
                        <span class="text-slate-700 text-xs font-medium block mt-1.5">{{ $log->description }} <span class="text-slate-400">(Oleh: {{ $log->admin_name }})</span></span>
                    </div>
                    <span class="text-[11px] font-medium text-slate-400 shrink-0 ml-2">{{ $log->created_at->diffForHumans() }}</span>
                </div>
            @empty
                <div class="p-4 text-sm text-slate-400 italic">Belum ada aktivitas tercatat.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
