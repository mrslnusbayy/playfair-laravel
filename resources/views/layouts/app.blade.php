<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Playfair Cipher Project')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Outfit', sans-serif; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
        
        /* Tema Scrollbar */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        .dark ::-webkit-scrollbar-track { background: rgba(30, 41, 59, 1); }
        .dark ::-webkit-scrollbar-thumb { background: rgba(71, 85, 105, 1); border-radius: 4px; }
        .dark ::-webkit-scrollbar-thumb:hover { background: rgba(148, 163, 184, 1); }
        
        ::-webkit-scrollbar-track { background: rgba(241, 245, 249, 1); }
        ::-webkit-scrollbar-thumb { background: rgba(203, 213, 225, 1); border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(148, 163, 184, 1); }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        
        .hl-input { background: rgba(59, 130, 246, 0.2) !important; border-color: rgba(59, 130, 246, 0.8) !important; color: #1d4ed8 !important; transform: scale(1.05); z-index: 10; box-shadow: 0 0 15px rgba(59,130,246,0.3); }
        .dark .hl-input { background: rgba(59, 130, 246, 0.4) !important; border-color: rgba(96, 165, 250, 0.8) !important; color: white !important; box-shadow: 0 0 15px rgba(59,130,246,0.5); }
        .hl-output { background: rgba(16, 185, 129, 0.2) !important; border-color: rgba(16, 185, 129, 0.8) !important; color: #047857 !important; transform: scale(1.05); z-index: 10; box-shadow: 0 0 15px rgba(16,185,129,0.3); }
        .dark .hl-output { background: rgba(16, 185, 129, 0.4) !important; border-color: rgba(52, 211, 153, 0.8) !important; color: white !important; box-shadow: 0 0 15px rgba(16,185,129,0.5); }
        .hl-both { background: linear-gradient(135deg, rgba(59,130,246,0.3) 0%, rgba(16,185,129,0.3) 100%) !important; border-color: #333 !important; color: #111 !important; transform: scale(1.1); z-index: 20; box-shadow: 0 0 20px rgba(0,0,0,0.1); }
        .dark .hl-both { background: linear-gradient(135deg, rgba(59,130,246,0.5) 0%, rgba(16,185,129,0.5) 100%) !important; border-color: white !important; color: white !important; box-shadow: 0 0 20px rgba(255,255,255,0.4); }
        .cell-base { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }

        @media (min-width: 768px) {
            .desktop-closed { margin-left: -18rem !important; }
        }

        .preload * { transition: none !important; }
    </style>
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>
<body class="preload antialiased h-screen bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-200 flex overflow-hidden selection:bg-emerald-500/30 transition-colors duration-300">
    
    <!-- Latar dekoratif -->
    <div class="absolute top-0 left-0 w-full h-full overflow-hidden -z-10 pointer-events-none transition-opacity duration-500 opacity-40 dark:opacity-100">
        <div class="absolute top-[-10%] left-[-10%] w-[40%] h-[40%] rounded-full bg-emerald-400/30 dark:bg-emerald-600/20 blur-[120px]"></div>
        <div class="absolute bottom-[-10%] right-[-10%] w-[40%] h-[40%] rounded-full bg-blue-400/30 dark:bg-blue-600/20 blur-[120px]"></div>
    </div>

    <!-- Sidebar -->
    <aside id="sidebar" class="w-72 flex-shrink-0 bg-white/80 dark:bg-slate-900/80 backdrop-blur-xl border-r border-slate-200 dark:border-slate-800 transition-all duration-300 z-40 h-full flex flex-col absolute md:relative -translate-x-full md:translate-x-0">
        <div class="h-16 flex items-center px-6 border-b border-slate-200 dark:border-slate-800 shrink-0">
            <div class="font-bold text-2xl tracking-tight bg-clip-text text-transparent bg-gradient-to-r from-emerald-500 to-teal-500">Playfair UTS</div>
            <button id="toggle-sidebar-internal" class="ml-auto text-slate-500 hover:text-slate-800 dark:hover:text-white p-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
            </button>
        </div>
        
        <div class="p-4 flex-1 overflow-y-auto space-y-8">
            <div>
                <p class="px-2 text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-3">Navigasi</p>
                <div class="space-y-1">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('dashboard') ? 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 font-semibold' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-200 font-medium' }} transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        Dashboard Utama
                    </a>
                    <a href="{{ route('simulator') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('simulator') ? 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 font-semibold' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-200 font-medium' }} transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"></path></svg>
                        Simulator Enkripsi
                    </a>
                </div>
            </div>

            <div>
                <p class="px-2 text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-3">Materi Presentasi</p>
                <div class="space-y-1">
                    <a href="{{ route('presentasi.sejarah') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('presentasi.sejarah') ? 'bg-purple-50 dark:bg-purple-500/10 text-purple-600 dark:text-purple-400 font-semibold' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-200 font-medium' }} transition-colors">
                        <span class="w-6 h-6 flex items-center justify-center text-xs font-bold rounded-full border border-current shrink-0">1</span>
                        Pengantar & Sejarah
                    </a>
                    <a href="{{ route('presentasi.konsep') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('presentasi.konsep') ? 'bg-blue-50 dark:bg-blue-500/10 text-blue-600 dark:text-blue-400 font-semibold' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-200 font-medium' }} transition-colors">
                        <span class="w-6 h-6 flex items-center justify-center text-xs font-bold rounded-full border border-current shrink-0">2</span>
                        Konsep & Aturan
                    </a>
                    <a href="{{ route('presentasi.modulo') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('presentasi.modulo') ? 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-600 dark:text-emerald-400 font-semibold' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-200 font-medium' }} transition-colors">
                        <span class="w-6 h-6 flex items-center justify-center text-xs font-bold rounded-full border border-current shrink-0">3</span>
                        Dasar Logika Modulo
                    </a>
                    <a href="{{ route('presentasi.modulo_enkripsi') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('presentasi.modulo_enkripsi') ? 'bg-amber-50 dark:bg-amber-500/10 text-amber-600 dark:text-amber-400 font-semibold' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-200 font-medium' }} transition-colors">
                        <span class="w-6 h-6 flex items-center justify-center text-xs font-bold rounded-full border border-current shrink-0">4</span>
                        Modulo pada Enkripsi
                    </a>
                    <a href="{{ route('presentasi.modulo_dekripsi') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('presentasi.modulo_dekripsi') ? 'bg-rose-50 dark:bg-rose-500/10 text-rose-600 dark:text-rose-400 font-semibold' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-200 font-medium' }} transition-colors">
                        <span class="w-6 h-6 flex items-center justify-center text-xs font-bold rounded-full border border-current shrink-0">5</span>
                        Modulo pada Dekripsi
                    </a>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content wrapper -->
    <div class="flex-1 flex flex-col h-full overflow-hidden relative">
        <!-- Header -->
        <header class="h-16 flex shrink-0 items-center justify-between px-4 sm:px-6 border-b border-slate-200/50 dark:border-slate-800/50 bg-white/50 dark:bg-slate-950/50 backdrop-blur-md z-30">
            <div class="flex items-center gap-4">
                <button id="show-sidebar-btn" class="hidden text-slate-500 hover:text-emerald-500 dark:hover:text-emerald-400 p-2 rounded-lg bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 shadow-sm transition-all hover:scale-110">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <h1 class="text-xl font-bold tracking-tight text-slate-800 dark:text-white hidden sm:block">@yield('header_title', 'Studio Sandi Playfair')</h1>
            </div>

            <div class="flex items-center">
                <button id="theme-toggle" class="p-2.5 rounded-full bg-white dark:bg-slate-800 shadow-sm border border-slate-200 dark:border-slate-700 text-slate-500 dark:text-slate-400 hover:text-emerald-500 dark:hover:text-emerald-400 transition-all hover:scale-110 focus:outline-none focus:ring-2 focus:ring-emerald-500/50">
                    <svg id="theme-toggle-light-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4.22 4.22a1 1 0 011.415 0l.708.707a1 1 0 01-1.414 1.414l-.707-.707a1 1 0 010-1.414zM18 10a1 1 0 01-1 1h-1a1 1 0 110-2h1a1 1 0 011 1zm-4.22 4.22a1 1 0 010 1.415l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 0zM10 16a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zm-4.22-4.22a1 1 0 010-1.415l-.708-.707a1 1 0 00-1.414 1.414l.707.707a1 1 0 001.414 0zM4 10a1 1 0 01-1 1H2a1 1 0 110-2h1a1 1 0 011 1zm4.22-4.22a1 1 0 01-1.415 0l-.707-.707a1 1 0 011.414-1.414l.707.707a1 1 0 010 1.414zM10 5a5 5 0 100 10 5 5 0 000-10z"></path></svg>
                    <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path></svg>
                </button>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8 relative">
            @yield('content')
        </main>
    </div>

    <!-- Mobile Sidebar Overlay -->
    <div id="sidebar-overlay" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-30 hidden md:hidden"></div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            setTimeout(() => { document.body.classList.remove('preload'); }, 100);

            const themeToggleBtn = document.getElementById('theme-toggle');
            const darkIcon = document.getElementById('theme-toggle-dark-icon');
            const lightIcon = document.getElementById('theme-toggle-light-icon');

            if (document.documentElement.classList.contains('dark')) {
                lightIcon.classList.remove('hidden');
            } else {
                darkIcon.classList.remove('hidden');
            }

            themeToggleBtn.addEventListener('click', function() {
                darkIcon.classList.toggle('hidden');
                lightIcon.classList.toggle('hidden');

                if (document.documentElement.classList.contains('dark')) {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('theme', 'light');
                } else {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('theme', 'dark');
                }
            });

            const sidebar = document.getElementById('sidebar');
            const toggleBtnInternal = document.getElementById('toggle-sidebar-internal');
            const showBtn = document.getElementById('show-sidebar-btn');
            const overlay = document.getElementById('sidebar-overlay');

            function updateShowBtnVisibility() {
                if (window.innerWidth < 768) {
                    if (sidebar.classList.contains('-translate-x-full')) {
                        showBtn.classList.remove('hidden');
                    } else {
                        showBtn.classList.add('hidden');
                    }
                } else {
                    if (sidebar.classList.contains('desktop-closed')) {
                        showBtn.classList.remove('hidden');
                    } else {
                        showBtn.classList.add('hidden');
                    }
                }
            }

            function toggleSidebar() {
                if (window.innerWidth < 768) {
                    sidebar.classList.toggle('-translate-x-full');
                    overlay.classList.toggle('hidden');
                } else {
                    sidebar.classList.toggle('desktop-closed');
                }
                updateShowBtnVisibility();
            }

            function closeSidebarMobile() {
                if (window.innerWidth < 768) {
                    sidebar.classList.add('-translate-x-full');
                    overlay.classList.add('hidden');
                    updateShowBtnVisibility();
                }
            }

            toggleBtnInternal.addEventListener('click', toggleSidebar);
            showBtn.addEventListener('click', toggleSidebar);
            overlay.addEventListener('click', closeSidebarMobile);

            // Initial check
            updateShowBtnVisibility();

            // Close sidebar on resize if moving from desktop to mobile
            window.addEventListener('resize', () => {
                if (window.innerWidth >= 768) {
                    overlay.classList.add('hidden');
                    sidebar.classList.remove('-translate-x-full');
                } else {
                    sidebar.classList.add('-translate-x-full');
                    sidebar.classList.remove('desktop-closed');
                }
                updateShowBtnVisibility();
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
