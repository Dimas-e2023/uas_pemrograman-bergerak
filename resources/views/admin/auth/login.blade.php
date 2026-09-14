<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Inspeksi K3 PLN</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-950 via-blue-900 to-slate-900 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md">
        <!-- Card Container -->
        <div class="bg-white/95 backdrop-blur-md rounded-2xl shadow-2xl border border-white/20 p-8 space-y-6">
            
            <!-- Header Logo & Title -->
            <div class="text-center space-y-3">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-blue-50 shadow-inner border border-blue-100">
                    @if(file_exists(public_path('images/logo_pln.png')))
                        <img src="{{ asset('images/logo_pln.png') }}" alt="Logo PLN" class="w-10 h-10 object-contain">
                    @else
                        <div class="text-blue-600 font-bold text-xl">⚡</div>
                    @endif
                </div>
                <div>
                    <h1 class="text-xl font-bold text-slate-900 tracking-tight">Inspeksi Manajemen K3</h1>
                    <p class="text-xs font-medium text-slate-500 mt-0.5 uppercase tracking-wider">PT PLN (Persero) — Administrator Portal</p>
                </div>
            </div>

            <!-- Error Notification -->
            @if($errors->any())
                <div class="p-3 bg-red-50 border-l-4 border-red-500 text-red-700 text-xs rounded-r-lg font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- Form -->
            <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Administrator</label>
                    <input type="text" name="nama" value="{{ old('nama') }}" required
                           placeholder="Masukkan nama Anda..."
                           class="w-full border-2 border-slate-200 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 rounded-xl p-3 text-sm bg-slate-50/50 transition outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nomor Induk Pegawai (NIP)</label>
                    <input type="text" name="nip" required
                           placeholder="Masukkan NIP..."
                           class="w-full border-2 border-slate-200 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 rounded-xl p-3 text-sm bg-slate-50/50 transition outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Password</label>
                    <input type="password" name="password" required
                           placeholder="••••••••••••"
                           class="w-full border-2 border-slate-200 focus:border-blue-600 focus:ring-2 focus:ring-blue-100 rounded-xl p-3 text-sm bg-slate-50/50 transition outline-none">
                </div>

                <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-bold rounded-xl py-3 px-4 shadow-lg shadow-blue-600/30 transition duration-200 cursor-pointer text-sm tracking-wide">
                    MASUK PORTAL
                </button>
            </form>

            <!-- Footer Note -->
            <div class="pt-4 border-t border-slate-100 text-center">
                <p class="text-[11px] text-slate-400">Sistem Informasi Manajemen Inspeksi Kesehatan & Keselamatan Kerja</p>
            </div>
        </div>

        <div class="text-center mt-6">
            <p class="text-xs text-blue-200/70 font-medium">© 2026 PT PLN (Persero). All rights reserved.</p>
        </div>
    </div>

</body>
</html>
