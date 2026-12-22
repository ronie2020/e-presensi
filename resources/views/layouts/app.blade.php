<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SIMADU-Netila') }}</title>

        <!-- PWA META TAGS (GURU/ADMIN) -->
        <link rel="manifest" href="{{ asset('manifest-guru.json') }}">
        <meta name="theme-color" content="#021124">
        <link rel="apple-touch-icon" href="{{ asset('icons/icon-guru-192x192.png') }}">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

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

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script src="https://unpkg.com/@phosphor-icons/web"></script>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        
        <style>
            body { font-family: 'Plus Jakarta Sans', sans-serif; }
            [x-cloak] { display: none !important; }
            
            .bg-grid-dark {
                background-image: linear-gradient(to right, rgba(255, 255, 255, 0.03) 1px, transparent 1px),
                                  linear-gradient(to bottom, rgba(255, 255, 255, 0.03) 1px, transparent 1px);
                background-size: 32px 32px;
            }

            /* Custom Scrollbar Elevate Dark */
            ::-webkit-scrollbar { width: 8px; height: 8px; }
            ::-webkit-scrollbar-track { background: transparent; }
            ::-webkit-scrollbar-thumb { background: #56bbf1; border-radius: 10px; border: 2px solid transparent; background-clip: padding-box; }
            ::-webkit-scrollbar-thumb:hover { background: #0d52a1; border: 2px solid transparent; background-clip: padding-box; }
            
            .sidebar-scroll::-webkit-scrollbar { width: 4px; }
            .sidebar-scroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.15); border-radius: 4px; }
            .sidebar-scroll::-webkit-scrollbar-thumb:hover { background: rgba(86,187,241,0.6); }
        </style>
        
        @stack('styles')
    </head>
    <body class="font-sans antialiased bg-slate-50 dark:bg-[#021124] text-slate-900 dark:text-white min-h-screen relative overflow-hidden selection:bg-elevate-accent selection:text-[#021124] transition-colors duration-300">
        
        <!-- GLOBAL FIXED BACKGROUND (Light Bersih / Dark Elevate Glassmorphism) -->
        <div class="fixed inset-0 z-[-1] pointer-events-none overflow-hidden">
            <div class="absolute inset-0 bg-slate-50 dark:bg-[#021124]"></div>
            <div class="absolute inset-0 bg-cover bg-center opacity-5 dark:opacity-10 filter blur-[14px] scale-110 contrast-125 saturate-50" 
                 style="background-image: url('{{ asset('images/netila.jpg') }}');"></div>
            <div class="dark:hidden absolute inset-0 bg-gradient-to-tr from-slate-50 via-white/95 to-sky-50/70"></div>
            <div class="hidden dark:block absolute inset-0 bg-[radial-gradient(ellipse_at_center,_rgba(13,82,161,0.2)_0%,_rgba(2,17,36,0.85)_50%,_#021124_100%)]"></div>
            <div class="hidden dark:block absolute inset-0 bg-gradient-to-tr from-[#021124] via-[#021124]/95 to-[#0d52a1]/25"></div>
            <div class="absolute inset-0 bg-grid-dark opacity-35"></div>
            <div class="absolute -top-32 -left-32 w-[600px] h-[600px] bg-elevate-accent/15 rounded-full blur-[160px] pointer-events-none"></div>
            <div class="absolute top-1/3 right-1/4 w-[550px] h-[550px] bg-elevate-primary/25 rounded-full blur-[180px] pointer-events-none"></div>
            <div class="absolute -bottom-32 left-1/3 w-[500px] h-[500px] bg-elevate-accent/10 rounded-full blur-[150px] pointer-events-none"></div>
        </div>

        <!-- INITIALIZE STATE -->        
        <div x-data="{ 
                sidebarOpen: false, 
                sidebarExpanded: localStorage.getItem('sidebarExpanded') === null ? true : localStorage.getItem('sidebarExpanded') === 'true',
                menuSearch: '',
                toggleSidebar() {
                    this.sidebarExpanded = !this.sidebarExpanded;
                    localStorage.setItem('sidebarExpanded', this.sidebarExpanded);
                }
            }" 
            @keydown.window="if (($event.ctrlKey || $event.metaKey) && $event.key.toLowerCase() === 'k') { $event.preventDefault(); if(!sidebarExpanded) toggleSidebar(); setTimeout(() => $refs.sidebarSearchInput?.focus(), 150); }"
            class="h-screen flex overflow-hidden bg-transparent">
            
            <!-- ====== SIDEBAR NAVIGASI ====== -->            
            @include('layouts.navigation')

            <!-- Overlay Mobile -->
            <div x-show="sidebarOpen" 
                 x-transition:enter="transition-opacity ease-linear duration-300"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-linear duration-300"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="fixed inset-0 bg-[#021124]/80 backdrop-blur-md z-40 md:hidden" 
                 @click="sidebarOpen = false"
                 x-cloak>
            </div>

            <!-- ====== KONTEN UTAMA ====== -->
            <div class="flex-1 flex flex-col h-screen relative overflow-hidden transition-all duration-300">
                
                <!-- Header (ELEVATE DARK GLASSMORPHISM) -->
                <header class="bg-white/90 dark:bg-[#031d3d]/90 backdrop-blur-2xl sticky top-0 z-30 border-b border-slate-200 dark:border-white/10 px-6 py-4 flex justify-between items-center shadow-sm dark:shadow-[0_4px_30px_rgba(0,0,0,0.4)] transition-colors duration-300">
                    
                     <div class="flex items-center gap-4">
                        <!-- Tombol Hamburger Mobile -->
                         <button @click="sidebarOpen = true" class="md:hidden text-slate-300 hover:text-elevate-accent focus:outline-none transition-colors p-2 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10">
                            <i class="ph-bold ph-list text-2xl"></i>
                        </button>

                        @if (isset($header))
                            <div class="text-xl md:text-2xl font-black text-white tracking-tight hidden sm:block">
                                {{ $header }}
                            </div>
                        @endif
                    </div>

                    <!-- User Info & Quick Tools -->
                    <div class="flex items-center gap-3 sm:gap-5 lg:gap-6 shrink-0">
                       <div class="hidden md:block text-right border-r border-white/15 pr-4 sm:pr-6 shrink-0 whitespace-nowrap">
                            <p class="text-[10px] font-bold text-elevate-accent uppercase tracking-widest leading-none">Hari Ini</p>
                            <p class="text-xs sm:text-sm font-bold text-slate-200 mt-1 leading-none whitespace-nowrap">{{ \Carbon\Carbon::now()->translatedFormat('d M Y') }}</p>
                        </div>
                        
                        <!-- Tombol Theme Toggle (Terang / Gelap) -->
                        <button type="button"
                                x-data="{ isDark: document.documentElement.classList.contains('dark') }"
                                x-on:theme-changed.window="isDark = $event.detail.isDark"
                                @click="isDark = window.toggleAppTheme()"
                                class="flex items-center justify-center w-9 h-9 rounded-xl bg-slate-100 dark:bg-white/5 hover:bg-slate-200/70 dark:hover:bg-white/10 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-white/10 transition-all cursor-pointer"
                                title="Ganti Tema Terang / Gelap" aria-label="Ganti Tema">
                            <i class="ph-bold text-base" :class="isDark ? 'ph-sun text-amber-300' : 'ph-moon text-elevate-primary'"></i>
                        </button>

                        <!-- Link Cepat ke Portal Siswa -->
                        <a href="{{ route('portal.index') }}" target="_blank" class="hidden lg:flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-100 dark:bg-white/5 hover:bg-slate-200/70 dark:hover:bg-white/10 text-slate-700 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white border border-slate-200 dark:border-white/10 text-xs font-bold transition-all" title="Buka Portal Publik Siswa">
                            <i class="ph-bold ph-arrow-square-out text-elevate-primary dark:text-elevate-accent"></i>
                            <span>Portal</span>
                        </a>

                        <!-- Tombol Bantuan / Lapor Kendala untuk Guru & Admin -->
                        <button type="button" 
                                onclick="window.dispatchEvent(new CustomEvent('open-help-ticket-modal'))" 
                                class="flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-amber-50 dark:bg-amber-500/15 hover:bg-amber-100 dark:hover:bg-amber-500/25 text-amber-700 dark:text-amber-300 hover:text-amber-900 dark:hover:text-white border border-amber-200 dark:border-amber-400/30 text-xs font-bold transition-all cursor-pointer" 
                                title="Laporkan Kendala Aplikasi">
                            <i class="ph-bold ph-lifebuoy text-amber-600 dark:text-amber-400"></i>
                            <span class="hidden sm:inline">Lapor Kendala</span>
                        </button>

                        <!-- Dropdown User -->
                       <div class="relative" x-data="{ open: false }" @click.away="open = false">
                            <button @click="open = !open" class="flex items-center gap-3 p-1.5 pr-4 rounded-[1.25rem] bg-slate-100 dark:bg-white/5 border border-slate-200 dark:border-white/15 hover:border-elevate-primary/40 dark:hover:border-elevate-accent/50 hover:bg-slate-200/70 dark:hover:bg-white/10 hover:shadow-md dark:hover:shadow-lg transition-all focus:outline-none group">
                                <div class="text-right hidden sm:block">
                                    <p class="text-sm font-bold text-slate-800 dark:text-white group-hover:text-elevate-primary dark:group-hover:text-elevate-accent transition-colors leading-tight">{{ Auth::user()->name }}</p>
                                    
                                    {{-- Logic untuk merapikan tampilan Role (JSON -> Text) --}}
                                    @php
                                        $rawRole = Auth::user()->role;
                                        $displayRoles = [];
                                        
                                        if (is_string($rawRole)) {
                                            $decoded = json_decode($rawRole, true);
                                            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                                                $displayRoles = $decoded; 
                                            } else {
                                                $displayRoles = explode(',', $rawRole); 
                                            }
                                        } elseif (is_array($rawRole)) {
                                            $displayRoles = $rawRole;
                                        } else {
                                            $displayRoles = [$rawRole ?? 'User'];
                                        }

                                        $displayRoles = array_filter($displayRoles);
                                        $mainRole = $displayRoles[0] ?? '-';
                                        $extraRolesCount = count($displayRoles) - 1;
                                    @endphp

                                   <div class="flex items-center justify-end gap-1.5 mt-0.5">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                        <p class="text-[10px] text-slate-400 font-medium">{{ $mainRole }}</p>
                                        
                                        @if($extraRolesCount > 0)
                                            <span class="inline-flex items-center justify-center bg-elevate-accent/20 text-elevate-accent text-[9px] font-bold px-1.5 py-0.5 rounded leading-none border border-elevate-accent/30" 
                                                  title="{{ implode(', ', array_slice($displayRoles, 1)) }}">
                                                +{{ $extraRolesCount }}
                                            </span>
                                        @endif
                                   </div>
                                </div>

                               <div class="h-9 w-9 rounded-full bg-gradient-to-br from-elevate-accent via-elevate-primary to-[#0d52a1] p-0.5 shadow-inner flex items-center justify-center text-white font-bold text-sm overflow-hidden shrink-0 ring-2 ring-white/10 group-hover:ring-elevate-accent transition-all">
                                    @if(Auth::user()->photo_path)
                                        <img class="h-full w-full object-cover rounded-full" src="{{ asset('storage/' . Auth::user()->photo_path) }}" alt="Avatar">
                                    @else
                                        <span class="w-full h-full bg-[#021124] rounded-full flex items-center justify-center text-elevate-accent font-black">{{ substr(Auth::user()->name, 0, 1) }}</span>
                                    @endif
                                </div>
                                <i class="ph-bold ph-caret-down text-slate-400 group-hover:text-white transition-colors hidden sm:block text-xs"></i>
                            </button>

                            <div x-show="open" 
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                                 x-transition:leave-end="opacity-0 scale-95 -translate-y-2"
                                 class="absolute right-0 mt-3 w-60 bg-[#031d3d]/95 backdrop-blur-2xl rounded-2xl shadow-2xl shadow-black/80 py-2 border border-white/15 z-50 origin-top-right"
                                 x-cloak>
                                
                                <div class="px-4 py-3 border-b border-white/10 mb-1">
                                    <p class="text-sm font-bold text-white truncate">{{ Auth::user()->name }}</p>
                                    <p class="text-xs text-slate-400 truncate">{{ Auth::user()->email }}</p>
                                </div>

                                <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2.5 text-sm text-slate-200 hover:bg-white/10 hover:text-elevate-accent font-bold transition-colors">
                                    <i class="ph-bold ph-user-circle mr-3 text-lg text-sky-400"></i> {{ __('Profil Saya') }}
                                </a>
                                
                                <div class="border-t border-white/10 my-1"></div>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <a href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); this.closest('form').submit();"
                                       class="flex items-center px-4 py-2.5 text-sm text-rose-400 hover:bg-rose-500/20 hover:text-rose-300 font-bold transition-colors">
                                        <i class="ph-bold ph-sign-out mr-3 text-lg"></i> {{ __('Log Out') }}
                                    </a>
                                </form>
                            </div>
                        </div>
                    </div>
                </header>

                <main class="flex-1 overflow-y-auto p-4 md:p-8 scroll-smooth relative flex flex-col justify-between">
                    <div class="max-w-7xl mx-auto relative w-full flex-1">
                        {{ $slot ?? '' }}
                        @yield('content')
                    </div>

                    <!-- FOOTER APLIKASI (ELEVATE DARK GLASSMORPHISM) -->
                    <footer class="max-w-7xl mx-auto w-full mt-12 pt-6 pb-2 border-t border-white/10 text-xs text-slate-400 no-print relative z-10">
                        <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                            <!-- Kiri: Brand & Hak Cipta -->
                            <div class="flex flex-wrap items-center justify-center md:justify-start gap-2 text-center md:text-left">
                                <div class="flex items-center gap-2">
                                    <div class="w-5 h-5 rounded-md bg-gradient-to-br from-elevate-accent to-elevate-primary flex items-center justify-center text-[10px] text-white font-black shadow-sm">
                                        N
                                    </div>
                                    <span class="font-bold text-white tracking-wide">SIMADU-Netila</span>
                                </div>
                                <span class="text-slate-600 hidden sm:inline">&bull;</span>
                                <span class="text-slate-300 font-medium">SMP Negeri 3 Lakbok</span>
                                <span class="text-slate-600 hidden sm:inline">&bull;</span>
                                <span class="text-slate-400">&copy; {{ date('Y') }} All rights reserved.</span>
                            </div>

                            <!-- Kanan: Status Server, Versi, & Link Cepat -->
                            <div class="flex flex-wrap items-center justify-center md:justify-end gap-3 sm:gap-4">
                                <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-[11px] font-bold">
                                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                                    <span>Server Aktif</span>
                                </div>
                                <span class="px-2 py-0.5 rounded-md bg-white/5 border border-white/10 text-sky-300 font-mono text-[11px] font-bold" title="Versi Sistem">
                                    v7.0
                                </span>
                                <a href="{{ route('portal.index') }}" target="_blank" class="hover:text-sky-300 transition-colors flex items-center gap-1 text-slate-300">
                                    <i class="ph-bold ph-arrow-square-out text-sm text-sky-400"></i> Portal Siswa
                                </a>
                            </div>
                        </div>
                    </footer>
                </main>
            </div>
        </div>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const activeMenu = document.querySelector('nav .active'); 
                if (activeMenu) {
                    activeMenu.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            });
        </script>
        
        {{-- Widget Bantuan & Lapor Kendala --}}
        <x-student-help-widget />

        @stack('scripts')

        <script>
            if ('serviceWorker' in navigator && window.isSecureContext) {
                window.addEventListener('load', () => {
                    navigator.serviceWorker.register('{{ asset('sw-guru.js') }}')
                        .catch(err => console.warn('PWA Service Worker (Guru) gagal:', err));
                });
            }
        </script>
    </body>
</html>