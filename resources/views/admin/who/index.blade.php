@extends('layouts.admin')
@section('header', 'Kelola Penanggung Jawab (WHO)')
@section('content')
<p class="text-xs text-gray-500 mb-3">
    Daftar ini muncul sebagai pilihan tag "WHO (Penanggung Jawab)" di form input petugas.
    Catatan: kalau petugas menambahkan penanggung jawab secara manual saat mengisi laporan,
    itu HANYA tersimpan di laporan tersebut dan TIDAK otomatis masuk ke daftar master di sini.
</p>

<form method="POST" action="{{ route('admin.who.store') }}" class="bg-white rounded-xl shadow p-4 mb-4 flex gap-2 text-sm">
    @csrf
    <input type="text" name="kode" placeholder="Contoh: ULTG, K3KAM, dst" required class="flex-1 border rounded p-2">
    <button class="bg-blue-600 text-white rounded px-4">Tambah</button>
</form>

@if($errors->any())
    <div class="mb-3 p-2 bg-red-100 text-red-700 text-sm rounded">{{ $errors->first() }}</div>
@endif

<div class="bg-white rounded-xl shadow divide-y">
    @forelse($whoList as $w)
        <div class="p-3 flex justify-between items-center text-sm">
            <span class="font-medium">{{ $w->kode }}</span>
            <form method="POST" action="{{ route('admin.who.destroy', $w) }}" onsubmit="return confirm('Hapus penanggung jawab {{ $w->kode }}?');">
                @csrf
                @method('DELETE')
                <button class="text-red-500 text-xs">Hapus</button>
            </form>
        </div>
    @empty
        <div class="p-3 text-sm text-gray-400">Belum ada data.</div>
    @endforelse
</div>
@endsection
