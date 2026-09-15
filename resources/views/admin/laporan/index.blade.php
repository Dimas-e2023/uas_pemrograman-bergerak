@extends('layouts.admin')
@section('header', 'Laporan')
@section('content')

@if(session('success') || request('deleted'))
    <div id="successAlert" class="mb-4 p-3 bg-green-100 text-green-800 rounded-xl text-sm font-medium flex justify-between items-center shadow-sm">
        <span>{{ session('success') ?? 'Laporan berhasil dihapus.' }}</span>
        <button onclick="document.getElementById('successAlert').remove()" class="text-green-900 font-bold px-2 cursor-pointer">&times;</button>
    </div>
    @if(request('deleted'))
        <script>
            if (window.history.replaceState) {
                const url = new URL(window.location.href);
                url.searchParams.delete('deleted');
                window.history.replaceState({}, document.title, url.pathname + (url.searchParams.toString() ? '?' + url.searchParams.toString() : ''));
            }
        </script>
    @endif
@endif

@if(request('gi_id'))
    @php $selectedGiName = $gis->firstWhere('id', request('gi_id'))->nama ?? 'GI Terpilih'; @endphp
    <div class="mb-4 p-3 bg-blue-50 text-blue-800 rounded-xl text-sm font-medium flex justify-between items-center shadow-sm">
        <span>📍 Menampilkan laporan untuk: <strong class="font-bold">{{ $selectedGiName }}</strong> ({{ $laporan->total() }} laporan)</span>
        <a href="{{ route('admin.laporan.index') }}" class="text-xs bg-blue-600 text-white px-3 py-1.5 rounded-lg font-bold hover:bg-blue-700 transition cursor-pointer">Semua Laporan</a>
    </div>
@endif

<form method="GET" class="bg-white p-4 rounded-xl shadow-sm mb-4 grid grid-cols-1 sm:grid-cols-4 gap-3 text-sm">
    <div>
        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Pilih Lokasi GI</label>
        <select name="gi_id" class="w-full border-2 border-slate-200 focus:border-blue-500 rounded-lg p-2 bg-white outline-none cursor-pointer">
            <option value="">Semua GI</option>
            @foreach($gis as $gi)
                <option value="{{ $gi->id }}" @selected(request('gi_id') == $gi->id)>{{ $gi->nama }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Tanggal Spesifik</label>
        <input type="date" name="tanggal" value="{{ request('tanggal') }}" 
               class="w-full border-2 border-slate-200 focus:border-blue-500 rounded-lg p-2 bg-white outline-none">
    </div>
    <div>
        <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Data Bulanan (Bulan)</label>
        <input type="month" name="bulan" value="{{ request('bulan') }}" 
               class="w-full border-2 border-slate-200 focus:border-blue-500 rounded-lg p-2 bg-white outline-none">
    </div>
    <div class="flex items-end gap-2">
        <button class="flex-1 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-bold rounded-lg p-2.5 transition cursor-pointer">
            Filter
        </button>
        <a href="{{ route('admin.laporan.export', request()->all()) }}" class="bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white font-bold rounded-lg p-2.5 transition text-center flex items-center justify-center cursor-pointer" title="Ekspor ke CSV/Excel">
            📥 Ekspor
        </a>
    </div>
</form>

<div class="space-y-3">
    @forelse($laporan as $l)
        <a href="{{ route('admin.laporan.show', $l) }}" class="block bg-white rounded-xl shadow p-4">
            <div class="flex justify-between text-sm font-semibold">
                <span>{{ $l->gi->nama }}</span>
                <span class="text-gray-400">{{ $l->tanggal_inspeksi }}</span>
            </div>
            <div class="text-xs text-gray-500 mt-1">
                Pengisi: {{ $l->nama_pengisi ?? optional($l->petugas)->nama }}
                ({{ $l->jabatan_pengisi ?? optional($l->petugas)->jabatan }})
            </div>
            <div class="text-xs text-gray-400">{{ $l->findings->count() }} temuan</div>
        </a>
    @empty
        <div class="text-sm text-gray-400 text-center py-8">Belum ada laporan.</div>
    @endforelse
</div>

<div class="mt-4">{{ $laporan->links() }}</div>

<script>
    // Auto-refresh laporan list every 10 seconds without full page reload if admin is not typing/filtering
    setInterval(() => {
        const activeEl = document.activeElement;
        const isInteracting = activeEl && (activeEl.tagName === 'INPUT' || activeEl.tagName === 'SELECT');
        if (!isInteracting) {
            fetch(window.location.href, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                .then(res => res.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const newList = doc.querySelector('.space-y-3');
                    if (newList) {
                        document.querySelector('.space-y-3').innerHTML = newList.innerHTML;
                    }
                }).catch(err => {});
        }
    }, 10000);
</script>
@endsection
