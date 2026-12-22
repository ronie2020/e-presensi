<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'SMP Negeri 3 Lakbok'))</title>
    
     <!-- Meta Description (Optional via stack) -->
    @stack('meta')

     <!-- ============================================== -->
     <!-- PWA META TAGS KHUSUS SISWA (NETILA)            -->
     <!-- ============================================== -->
    <link rel="manifest" href="{{ asset('manifest-siswa.json') }}">
    <meta name="theme-color" content="#032b5b"> <!-- Elevate Dark -->
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="Netila">
    <link rel="apple-touch-icon" href="{{ asset('images/icons/icon-siswa-192x192.png') }}">
     <!-- ============================================== -->


    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
    
    <!-- Theme Init (Default: Light Mode / Putih Bersih) -->
    <script>
        try {
            if (localStorage.getItem('theme') === 'dark') {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        } catch (e) {}
        window.toggleAppTheme = function() {
            const isDark = document.documentElement.classList.toggle('dark');
            try {
                localStorage.setItem('theme', isDark ? 'dark' : 'light');
            } catch (e) {}
            window.dispatchEvent(new CustomEvent('theme-changed', { detail: { isDark } }));
            return isDark;
        };
    </script>

    <!-- Scripts & Styles (Vite) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Library Eksternal -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>   
    
    <!-- Global Styles -->
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
        
        /* Custom Scrollbar Elevate */
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-track { background: rgba(255, 255, 255, 0.05); }
        ::-webkit-scrollbar-thumb { background: rgba(86, 187, 241, 0.35); border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #56bbf1; }
        
        /* Utility */
        .min-h-content { min-height: calc(100vh - 400px); }
        
        /* Animasi Global */
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .animate-enter { animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; }
        
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }
        .animate-float { animation: float 6s ease-in-out infinite; }
    </style>

    @stack('styles')
</head>
<body class="antialiased text-slate-900 dark:text-white bg-slate-50 dark:bg-[#021124] overflow-x-hidden flex flex-col min-h-screen selection:bg-elevate-accent selection:text-[#021124] relative transition-colors duration-300"
    x-data="{ 
        mobileMenuOpen: false,
        scrolled: false
    }" 
    @scroll.window="scrolled = (window.pageYOffset > 20) ? true : false">

    <!-- GLOBAL FIXED BACKGROUND (Light Bersih / Elevate Dark Glassmorphism) -->
    <div class="fixed inset-0 z-[-1] pointer-events-none bg-slate-50 dark:bg-[#021124] overflow-hidden">
        {{-- Background Image Sekolah --}}
        <div class="absolute inset-0 bg-cover bg-center opacity-15 dark:opacity-70 filter brightness-100 dark:brightness-85 contrast-110" style="background-image: url('{{ asset('images/netila.jpg') }}');"></div>
        
        {{-- Soft Overlay (Light / Dark) --}}
        <div class="dark:hidden absolute inset-0 bg-gradient-to-b from-white/90 via-white/80 to-slate-50/95"></div>
        <div class="hidden dark:block absolute inset-0 bg-gradient-to-b from-[#021124]/75 via-[#021124]/50 to-[#021124]/80"></div>
        <div class="hidden dark:block absolute inset-0 bg-[radial-gradient(ellipse_at_top,_rgba(13,82,161,0.2)_0%,_rgba(2,17,36,0.55)_60%,_#021124_100%)]"></div>
        
        {{-- Floating Glowing Orbs for ambiance --}}
        <div class="hidden dark:block absolute top-1/4 left-1/4 w-96 h-96 bg-elevate-accent/10 rounded-full blur-[160px] pointer-events-none animate-pulse"></div>
        <div class="hidden dark:block absolute bottom-1/4 right-1/4 w-96 h-96 bg-elevate-primary/15 rounded-full blur-[160px] pointer-events-none animate-pulse" style="animation-delay: 2s;"></div>
        <div class="hidden dark:block absolute top-2/3 left-1/3 w-80 h-80 bg-elevate-peach/10 rounded-full blur-[150px] pointer-events-none animate-pulse" style="animation-delay: 4s;"></div>
    </div>

    <!-- === NAVBAR (DUAL THEME: PUTIH BERSIH / ELEVATE NAVY DARK) === -->
    <nav class="fixed top-0 w-full z-50 transition-all duration-300 border-b border-slate-200 dark:border-white/10"
         :class="{ 'bg-white/95 dark:bg-elevate-dark/95 backdrop-blur-xl shadow-md dark:shadow-lg': scrolled, 'bg-white/85 dark:bg-elevate-dark backdrop-blur-md': !scrolled }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                
                <!-- Logo Brand -->
                <a href="{{ url('/') }}" class="flex items-center gap-3 shrink-0 group">
                    <!-- Icon Box -->
                    <div class="relative w-11 h-11 bg-slate-100 dark:bg-white/10 border border-slate-200 dark:border-white/20 rounded-[1rem] flex items-center justify-center text-slate-800 dark:text-white shadow-sm dark:shadow-lg group-hover:rotate-6 transition-transform overflow-hidden shrink-0">
                         <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-full h-full object-cover z-10" onerror="this.style.display='none'; this.nextElementSibling.style.display='block'">
                         <i class="ph-bold ph-graduation-cap text-2xl hidden z-10"></i>
                    </div>
                    
                    <!-- Text Brand -->
                    <div class="flex flex-col leading-tight">
                        <span class="font-black text-white text-lg tracking-tight group-hover:text-elevate-accent transition-colors">SMPN 3 LAKBOK</span>
                        <span class="text-[10px] font-bold text-elevate-accent uppercase tracking-widest group-hover:text-white transition-colors">Unggul & Berkarakter</span>
                    </div>
                </a>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center gap-8">
                    
                    <!-- Grup 1: Menu Informasi -->
                    <div class="flex items-center gap-6">
                        <a href="{{ url('/') }}#profil" class="text-sm font-bold text-white/70 hover:text-white transition relative group">
                            Profil
                            <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-elevate-accent transition-all group-hover:w-full"></span>
                        </a>
                        <a href="{{ url('/') }}#guru" class="text-sm font-bold text-white/70 hover:text-white transition relative group">
                            Guru
                            <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-elevate-accent transition-all group-hover:w-full"></span>
                        </a>
                        <a href="{{ url('/') }}#prestasi" class="text-sm font-bold text-white/70 hover:text-white transition relative group">
                            Prestasi
                            <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-elevate-accent transition-all group-hover:w-full"></span>
                        </a>
                    </div>

                    <!-- Divider -->
                    <div class="h-6 w-px bg-slate-200 dark:bg-white/20"></div>

                    <!-- Grup 2: Menu Aplikasi -->
                    <div class="flex items-center gap-4">
                        <a href="{{ route('portal.index') }}" class="text-sm font-bold {{ request()->routeIs('portal.*') ? 'text-elevate-primary dark:text-elevate-accent' : 'text-slate-600 dark:text-white/70 hover:text-slate-900 dark:hover:text-white' }} transition flex items-center gap-2">
                            Portal Siswa
                        </a>

                        <!-- Tombol Theme Toggle -->
                        <button type="button"
                                x-data="{ isDark: document.documentElement.classList.contains('dark') }"
                                x-on:theme-changed.window="isDark = $event.detail.isDark"
                                @click="isDark = window.toggleAppTheme()"
                                aria-label="Ganti tema tampilan" title="Ganti tema Terang / Gelap"
                                class="w-9 h-9 rounded-full bg-slate-100 dark:bg-white/10 text-slate-700 dark:text-white/80 hover:text-slate-900 dark:hover:text-white flex items-center justify-center border border-slate-200 dark:border-white/20 transition-all shrink-0">
                            <i class="ph-bold text-base" :class="isDark ? 'ph-sun text-amber-300' : 'ph-moon text-elevate-primary'"></i>
                        </button>

                        {{-- [LOGIKA TOMBOL DINAMIS] --}}
                        @if(Auth::guard('student')->check())
                            <!-- Jika Login sebagai SISWA -->
                            <div class="flex items-center gap-3 pl-2">
                                <a href="{{ route('students.learning.index') }}" class="text-xs font-bold px-5 py-2.5 rounded-full bg-elevate-accent text-elevate-dark hover:bg-white transition shadow-lg shadow-elevate-accent/20 flex items-center gap-2 active:scale-95">
                                    <i class="ph-bold ph-student"></i> Area Siswa
                                </a>
                                <!-- Tombol Logout -->
                                <form method="POST" action="{{ route('student.logout') }}">
                                    @csrf
                                    <button type="submit" class="w-9 h-9 rounded-full bg-white/10 text-rose-400 hover:text-white hover:bg-rose-500 flex items-center justify-center transition border border-white/5 shadow-sm active:scale-95" title="Keluar">
                                        <i class="ph-bold ph-sign-out text-lg"></i>
                                    </button>
                                </form>
                            </div>

                        @elseif(Auth::check())
                            <!-- Jika Login sebagai GURU/ADMIN -->
                            <a href="{{ route('dashboard') }}" class="text-xs font-bold px-5 py-2.5 rounded-full bg-white/10 text-white hover:bg-elevate-accent hover:text-elevate-dark transition shadow-sm border border-white/20 flex items-center gap-2 active:scale-95">
                                <i class="ph-bold ph-squares-four"></i> Dashboard Guru
                            </a>

                        @else
                            <!-- Jika BELUM LOGIN -->
                            <a href="{{ route('login') }}" class="text-xs font-bold px-5 py-2.5 rounded-full bg-white/10 text-white hover:bg-elevate-accent hover:text-elevate-dark transition shadow-sm border border-white/20 flex items-center gap-2 active:scale-95">
                                <i class="ph-bold ph-lock-key"></i> Login Staff
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Mobile Menu Button & Theme Toggle -->
                <div class="flex md:hidden items-center gap-2">
                    <button type="button"
                            x-data="{ isDark: document.documentElement.classList.contains('dark') }"
                            x-on:theme-changed.window="isDark = $event.detail.isDark"
                            @click="isDark = window.toggleAppTheme()"
                            aria-label="Ganti tema tampilan"
                            class="p-2 text-slate-700 dark:text-white/80 hover:bg-slate-100 dark:hover:bg-white/10 rounded-xl transition-colors">
                        <i class="ph-bold text-xl" :class="isDark ? 'ph-sun text-amber-300' : 'ph-moon text-elevate-primary'"></i>
                    </button>
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="p-2 text-slate-700 dark:text-white/70 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-white/10 rounded-xl transition-colors focus:outline-none">
                        <i class="ph-bold text-2xl" :class="mobileMenuOpen ? 'ph-x' : 'ph-list'"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Overlay -->
        <div x-show="mobileMenuOpen" x-cloak
             @click.away="mobileMenuOpen = false"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-5"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-5"
             class="absolute top-20 left-0 w-full bg-elevate-dark/98 backdrop-blur-xl border-b border-white/10 shadow-2xl md:hidden z-40">
             
            <nav class="flex flex-col p-6 space-y-4">
                <a href="{{ url('/') }}#profil" class="text-lg font-bold text-white/80 hover:text-elevate-accent">Profil Sekolah</a>
                <a href="{{ url('/') }}#guru" class="text-lg font-bold text-white/80 hover:text-elevate-accent">Guru & Staff</a>
                <a href="{{ url('/') }}#prestasi" class="text-lg font-bold text-white/80 hover:text-elevate-accent">Prestasi</a>
                <a href="{{ route('portal.index') }}" class="text-lg font-bold text-elevate-accent">Portal Siswa</a>
                
                <hr class="border-white/10 my-2">
                
                @if(Auth::guard('student')->check())
                    <a href="{{ route('students.learning.index') }}" class="block w-full text-center px-6 py-3 rounded-xl bg-elevate-accent text-elevate-dark font-bold shadow-lg shadow-elevate-accent/20">Dashboard Siswa</a>
                    <form method="POST" action="{{ route('student.logout') }}" class="block w-full">
                        @csrf
                        <button type="submit" class="w-full text-center px-6 py-3 rounded-xl border border-rose-500/50 text-rose-400 font-bold hover:bg-rose-500/10 mt-3">Keluar</button>
                    </form>
                @elseif(Auth::check())
                    <a href="{{ route('dashboard') }}" class="block w-full text-center px-6 py-3 rounded-xl bg-white/10 text-white font-bold border border-white/20">Dashboard Guru</a>
                @else
                    <a href="{{ route('login') }}" class="block w-full text-center px-6 py-3 rounded-xl bg-white/10 text-white font-bold border border-white/20 hover:bg-elevate-accent hover:text-elevate-dark transition-colors">Login Staff</a>
                @endif
            </nav>
        </div>
    </nav>

    <!-- === KONTEN UTAMA === -->
    <!-- pt-24 untuk memberi ruang karena navbar fixed dan lebih tinggi -->
    <main class="flex-grow pt-24 pb-12 relative z-10 min-h-content">
        <!-- Background Dekorasi Halus (Elevate Accents) -->
        <div class="fixed inset-0 z-[-1] pointer-events-none">
             <div class="absolute top-0 right-0 w-[500px] h-[500px] bg-elevate-accent/10 rounded-full blur-[100px] -mr-20 -mt-20"></div>
             <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-elevate-primary/5 rounded-full blur-[100px] -ml-20 -mb-20"></div>
        </div>

        @hasSection('content')
            @yield('content')
        @else
            {{ $slot ?? '' }}
        @endif
    </main>

    <!-- === FOOTER (ELEVATE NAVY DENGAN INDIKATOR 4 DOTS) === -->
    <footer class="bg-elevate-dark text-white pt-16 pb-8 border-t border-white/10 relative z-20 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <div class="col-span-1 md:col-span-2 pr-0 md:pr-12">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 bg-white/10 border border-white/20 rounded-[1rem] flex items-center justify-center text-white backdrop-blur-md shadow-lg shadow-elevate-accent/20 overflow-hidden shrink-0">
                             <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-full h-full object-cover" onerror="this.style.display='none'; this.nextElementSibling.style.display='block'">
                             <i class="ph-bold ph-graduation-cap text-xl hidden"></i>
                        </div>
                        <div class="flex flex-col">
                            <span class="text-xl font-bold tracking-tight text-white leading-tight">SMPN 3 LAKBOK</span>
                            <span class="text-[10px] font-bold text-elevate-accent uppercase tracking-widest">Sistem Informasi Terpadu</span>
                        </div>
                    </div>
                    <p class="text-slate-400 text-sm leading-relaxed mb-6">
                        Platform layanan pendidikan digital terintegrasi untuk mendukung kegiatan akademik, presensi GPS, modul belajar LMS, dan pembentukan karakter siswa.
                    </p>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-6 text-lg">Akses Cepat</h4>
                    <ul class="space-y-3 text-sm text-slate-400">
                        <li><a href="{{ url('/') }}" class="hover:text-elevate-accent transition-colors flex items-center gap-2"><i class="ph-bold ph-caret-right text-elevate-accent text-xs"></i> Beranda</a></li>
                        <li><a href="{{ route('student.login.learning') }}" class="hover:text-elevate-accent transition-colors flex items-center gap-2"><i class="ph-bold ph-books text-elevate-accent text-xs"></i> Ruang Belajar (LMS)</a></li>
                        <li><a href="{{ route('student.login.cbt') }}" class="hover:text-elevate-accent transition-colors flex items-center gap-2"><i class="ph-bold ph-monitor-play text-sky-400 text-xs"></i> Ujian CBT</a></li>
                        <li><a href="{{ route('portal.index') }}" class="hover:text-elevate-accent transition-colors flex items-center gap-2"><i class="ph-bold ph-caret-right text-elevate-accent text-xs"></i> Portal Siswa</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-elevate-accent transition-colors flex items-center gap-2"><i class="ph-bold ph-caret-right text-elevate-accent text-xs"></i> Masuk Akun</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-6 text-lg">Kontak &amp; Alamat</h4>
                    <ul class="space-y-3 text-sm text-slate-400">
                        <li class="flex items-start gap-3"><i class="ph-fill ph-map-pin text-elevate-accent shrink-0 mt-1"></i> <span>Sidaharja Kec. Lakbok, Ciamis 46385</span></li>
                        <li class="flex items-center gap-3"><i class="ph-fill ph-phone text-elevate-accent"></i> +62 85135961994</li>
                        <li class="flex items-center gap-3"><i class="ph-fill ph-envelope text-elevate-accent"></i> admin@smpn3lakbok.sch.id</li>
                    </ul>
                </div>
            </div>

            <!-- 4 DOTS INDICATOR & COPYRIGHT (Persis Mockup Lampiran) -->
            <div class="pt-8 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-1.5">
                    <span class="w-6 h-2 rounded-full bg-elevate-accent shadow-[0_0_10px_rgba(86,187,241,0.7)]"></span>
                    <span class="w-2 h-2 rounded-full bg-white/20"></span>
                    <span class="w-2 h-2 rounded-full bg-white/20"></span>
                    <span class="w-2 h-2 rounded-full bg-white/20"></span>
                </div>

                <p class="text-slate-400 text-xs font-medium">
                    &copy; {{ date('Y') }} SMP Negeri 3 Lakbok &bull; Terakreditasi A &bull; All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    <!-- Global Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <script>
        AOS.init({
            once: true,
            offset: 50,
            duration: 800,
            easing: 'ease-out-cubic',
        });
    </script>

    <script>
        if ('serviceWorker' in navigator && window.isSecureContext) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('{{ asset('sw-siswa.js') }}')
                    .catch(err => console.log('PWA ServiceWorker gagal: ', err));
            });
        }
    </script>
    
    {{-- WIDGET BUTUH BANTUAN SISWA (SIMADU CARE) --}}
    <x-student-help-widget />

    @stack('scripts')
</body>
</html>