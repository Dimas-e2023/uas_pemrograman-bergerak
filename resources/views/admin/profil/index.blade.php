@extends('layouts.admin')
@section('header', 'Profil & Pengaturan Akun')
@section('content')
<div class="space-y-4 mb-6">
    <!-- Dropdown Item 1: Edit Nama & NIP -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <button type="button" onclick="toggleSection('profil')" class="w-full flex items-center justify-between p-4 md:p-5 text-left hover:bg-slate-50 transition cursor-pointer">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold text-lg">👤</div>
                <div>
                    <h3 class="font-bold text-slate-800 text-sm">Edit Nama & NIP</h3>
                    <p class="text-xs text-slate-500">Perbarui identitas nama lengkap dan NIP Anda</p>
                </div>
            </div>
            <span id="arrow-profil" class="text-slate-400 font-bold transition-transform duration-200 text-sm">▼</span>
        </button>

        <div id="dropdown-profil" class="hidden p-6 border-t border-slate-100 bg-slate-50/50">
            @if($errors->has('nama') || $errors->has('nip'))
                <div class="mb-4 p-3.5 bg-red-50 border-l-4 border-red-500 text-red-700 text-xs rounded-r-xl">
                    {{ $errors->first('nama') ?: $errors->first('nip') }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.profil.update') }}" class="space-y-4 max-w-lg">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Nama Lengkap</label>
                    <input type="text" name="nama" value="{{ old('nama', $admin->nama) }}" required class="w-full bg-white border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:border-blue-600 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">NIP</label>
                    <input type="text" name="nip" value="{{ old('nip', $admin->nip) }}" required class="w-full bg-white border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:border-blue-600 outline-none">
                </div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs px-6 py-2.5 rounded-xl shadow cursor-pointer">
                    Simpan Perubahan Profil
                </button>
            </form>
        </div>
    </div>
    <!-- Dropdown Item 2: Ganti Password -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <button type="button" onclick="toggleSection('password')" class="w-full flex items-center justify-between p-4 md:p-5 text-left hover:bg-slate-50 transition cursor-pointer">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-lg">🔒</div>
                <div>
                    <h3 class="font-bold text-slate-800 text-sm">Ganti Password</h3>
                    <p class="text-xs text-slate-500">Perbarui sandi akun untuk keamanan administrator</p>
                </div>
            </div>
            <span id="arrow-password" class="text-slate-400 font-bold transition-transform duration-200 text-sm">▼</span>
        </button>

        <div id="dropdown-password" class="hidden p-6 border-t border-slate-100 bg-slate-50/50">
            @if($errors->has('password_lama') || $errors->has('password_baru'))
                <div class="mb-4 p-3 bg-red-50 border-l-4 border-red-500 text-red-700 text-xs rounded-r-xl">
                    {{ $errors->first('password_lama') ?: $errors->first('password_baru') }}
                </div>
            @endif

            <form method="POST" action="{{ route('admin.profil.password') }}" class="space-y-4 max-w-lg">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Password Lama</label>
                    <input type="password" name="password_lama" required class="w-full bg-white border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:border-blue-600 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Password Baru</label>
                    <input type="password" name="password_baru" required class="w-full bg-white border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:border-blue-600 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">Konfirmasi Password Baru</label>
                    <input type="password" name="password_baru_confirmation" required class="w-full bg-white border border-slate-300 rounded-xl px-4 py-2.5 text-sm focus:border-blue-600 outline-none">
                </div>
                <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white font-semibold text-xs px-6 py-2.5 rounded-xl shadow cursor-pointer">
                    Simpan Password Baru
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Navigasi Pintasan Manajemen Data -->
<div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
    <h3 class="font-bold text-slate-800 text-sm mb-3">Pintasan Manajemen Data</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
        <a href="{{ route('admin.petugas.index') }}" class="flex items-center justify-between p-3.5 rounded-xl border border-slate-200 hover:border-blue-500 hover:bg-blue-50/50 transition group">
            <span class="text-xs font-semibold text-slate-700 group-hover:text-blue-700">QR Universal Input</span>
            <span class="text-xs text-blue-600">&rarr;</span>
        </a>
        <a href="{{ route('admin.gi.index') }}" class="flex items-center justify-between p-3.5 rounded-xl border border-slate-200 hover:border-blue-500 hover:bg-blue-50/50 transition group">
            <span class="text-xs font-semibold text-slate-700 group-hover:text-blue-700">Kelola Gardu Induk (GI)</span>
            <span class="text-xs text-blue-600">&rarr;</span>
        </a>
        <a href="{{ route('admin.who.index') }}" class="flex items-center justify-between p-3.5 rounded-xl border border-slate-200 hover:border-blue-500 hover:bg-blue-50/50 transition group">
            <span class="text-xs font-semibold text-slate-700 group-hover:text-blue-700">Master Penanggung Jawab (WHO)</span>
            <span class="text-xs text-blue-600">&rarr;</span>
        </a>
    </div>
</div>

<script>
    function toggleSection(type) {
        const drop = document.getElementById('dropdown-' + type);
        const arrow = document.getElementById('arrow-' + type);

        const otherType = type === 'profil' ? 'password' : 'profil';
        const otherDrop = document.getElementById('dropdown-' + otherType);
        const otherArrow = document.getElementById('arrow-' + otherType);
        if (otherDrop) {
            otherDrop.classList.add('hidden');
            if (otherArrow) otherArrow.style.transform = 'rotate(0deg)';
        }

        if (drop.classList.contains('hidden')) {
            drop.classList.remove('hidden');
            arrow.style.transform = 'rotate(180deg)';
        } else {
            drop.classList.add('hidden');
            arrow.style.transform = 'rotate(0deg)';
        }
    }

    @if($errors->has('nama') || $errors->has('nip'))
        toggleSection('profil');
    @elseif($errors->has('password_lama') || $errors->has('password_baru'))
        toggleSection('password');
    @endif
</script>
@endsection
