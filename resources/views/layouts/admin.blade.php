<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - Inspeksi K3 PLN')</title>
    <link rel="manifest" href="/manifest.json">
    <script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js');
            });
        }
    </script>

    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            -webkit-tap-highlight-color: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
            height: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 9999px;
        }
    </style>
</head>
<body class="bg-slate-100 h-screen overflow-hidden font-sans antialiased text-slate-800">
    <div class="h-screen overflow-hidden flex flex-col md:flex-row">
        <!-- Backdrop Mobile -->
        <div id="sidebarBackdrop" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/60 z-40 hidden md:hidden backdrop-blur-sm transition-opacity"></div>

        <!-- Sidebar Kiri (Sticky di Desktop, Drawer di Mobile) -->
        <aside id="adminSidebar" class="fixed inset-y-0 left-0 z-50 w-72 md:w-64 md:static md:h-screen md:sticky md:top-0 md:translate-x-0 bg-blue-900 text-white flex flex-col justify-between shadow-2xl md:shadow-none transform -translate-x-full transition-transform duration-300 ease-in-out shrink-0">
            <div>
                <div class="p-4 bg-blue-950/80 flex items-center justify-between border-b border-blue-800/60">
                    <div class="flex items-center gap-3">
                        @include('partials.logo')
                        <div>
                            <div class="font-bold text-sm leading-tight">Inspeksi Manajemen</div>
                            <div class="text-[11px] text-blue-200">Panel Admin</div>
                        </div>
                    </div>
                    <!-- Tombol Tutup Sidebar di Mobile -->
                    <button onclick="toggleSidebar()" class="md:hidden text-blue-300 hover:text-white p-1 rounded-lg hover:bg-blue-800/55">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <nav class="p-3 space-y-1">
                    <div class="text-[10px] font-bold uppercase tracking-wider text-blue-300/80 px-3 mb-1.5">Menu Utama</div>
                    
                    <a href="{{ route('admin.dashboard') }}" class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition duration-150 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white shadow-md shadow-blue-900/40' : 'text-blue-100/90 hover:bg-blue-800/60 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0 opacity-90 transition group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                        </svg>
                        <span>Beranda</span>
                    </a>

                    <a href="{{ route('admin.laporan.index') }}" class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition duration-150 {{ request()->routeIs('admin.laporan.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-900/40' : 'text-blue-100/90 hover:bg-blue-800/60 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0 opacity-90 transition group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Laporan</span>
                    </a>

                    <a href="{{ route('admin.profil.index') }}" class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition duration-150 {{ request()->routeIs('admin.profil.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-900/40' : 'text-blue-100/90 hover:bg-blue-800/60 hover:text-white' }}">
                        <svg class="w-4 h-4 shrink-0 opacity-90 transition group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <span>Profil / Akun</span>
                    </a>

                    <div class="pt-4">
                        <div class="text-[10px] font-bold uppercase tracking-wider text-blue-300/80 px-3 mb-1.5">Master Data</div>
                        
                        <a href="{{ route('admin.gi.index') }}" class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition duration-150 {{ request()->routeIs('admin.gi.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-900/40' : 'text-blue-100/90 hover:bg-blue-800/60 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 text-amber-400 group-hover:text-amber-300 transition group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            <span>Kelola GI</span>
                        </a>

                        <a href="{{ route('admin.petugas.index') }}" class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition duration-150 {{ request()->routeIs('admin.petugas.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-900/40' : 'text-blue-100/90 hover:bg-blue-800/60 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 opacity-90 transition group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/>
                            </svg>
                            <span>QR Input</span>
                        </a>

                        <a href="{{ route('admin.who.index') }}" class="group flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-semibold transition duration-150 {{ request()->routeIs('admin.who.*') ? 'bg-blue-600 text-white shadow-md shadow-blue-900/40' : 'text-blue-100/90 hover:bg-blue-800/60 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0 opacity-90 transition group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            <span>Master WHO</span>
                        </a>
                    </div>
                </nav>
            </div>

            <div class="p-3 bg-blue-950/40 border-t border-blue-800/60">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button class="w-full flex items-center justify-center gap-2 bg-rose-600/20 hover:bg-rose-600 text-rose-200 hover:text-white text-xs font-semibold py-2.5 rounded-xl transition duration-150 border border-rose-500/30 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Konten Utama -->
        <div class="flex-1 flex flex-col min-w-0 h-screen overflow-y-auto">
            <header class="bg-white border-b p-3 md:hidden flex justify-between items-center shadow-sm sticky top-0 z-30">
                <div class="flex items-center gap-2.5">
                    <button onclick="toggleSidebar()" class="p-2 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 focus:outline-none">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    @include('partials.logo')
                    <span class="font-bold text-xs text-blue-900 leading-tight">Panel Admin</span>
                </div>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button class="text-xs text-rose-600 font-semibold px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100">Keluar</button>
                </form>
            </header>

            <main class="flex-1 max-w-4xl w-full mx-auto p-4 md:p-8 pb-24">
                @if(!request()->routeIs('admin.dashboard') && !request()->routeIs('admin.laporan.index') && !request()->routeIs('admin.profil.index'))
                    <div class="mb-3">
                        @php
                            $backUrl = route('admin.dashboard');
                            if (request()->routeIs('admin.laporan.*')) {
                                $backUrl = route('admin.laporan.index');
                            }
                        @endphp
                        <a href="{{ $backUrl }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-600 hover:text-blue-700 bg-white px-3.5 py-2 rounded-xl transition border border-slate-200 shadow-sm">
                            &larr; Kembali
                        </a>
                    </div>
                @endif

                <h2 class="text-xl font-bold mb-4 text-slate-800">@yield('header', 'Beranda')</h2>

                @if(session('success'))
                    <div class="mb-4 p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl text-sm shadow-sm flex items-center gap-2">
                        <span>✅</span> {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            sidebar.classList.toggle('-translate-x-full');
            backdrop.classList.toggle('hidden');
        }
    </script>
</body>
</html>
