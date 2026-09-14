@extends('layouts.input')
@section('title', 'Link Tidak Valid')
@section('content')
<div class="p-8 text-center flex flex-col items-center justify-center min-h-[80vh]">
    <div class="w-20 h-20 bg-rose-50 rounded-full flex items-center justify-center text-4xl mb-5 shadow-sm">⚠️</div>
    <h1 class="font-bold text-xl text-slate-800 mb-2">Link / QR Ini Tidak Valid</h1>
    <p class="text-sm text-slate-500 max-w-xs mx-auto mb-6 leading-relaxed">
        Link ini sudah tidak aktif, salah, atau petugasnya sudah dinonaktifkan oleh admin.
    </p>
    <a href="{{ route('input.universal') }}" class="inline-flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-6 py-3 rounded-xl shadow-md transition">
        📱 Buka Form Inspeksi Universal
    </a>
</div>
@endsection
