<x-app-layout>
    {{-- CUSTOM STYLES & MICROSOFT FLUENT ELEVATION --}}
    <style>
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .animate-enter { opacity: 0; animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        .count-up { font-variant-numeric: tabular-nums; }
        @keyframes wiggle { 0%, 100% { transform: rotate(0deg); } 25% { transform: rotate(-10deg); } 75% { transform: rotate(10deg); } }
        .group:hover .animate-wiggle { animation: wiggle 0.5s ease-in-out; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        
        /* Microsoft Fluent Elevation Shadows */
        .fluent-card {
            box-shadow: 0 1.6px 3.6px 0 rgba(0, 0, 0, 0.132), 0 0.3px 0.9px 0 rgba(0, 0, 0, 0.108);
            border: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }
        .fluent-card:hover {
            box-shadow: 0 6.4px 14.4px 0 rgba(0, 0, 0, 0.132), 0 1.2px 3.6px 0 rgba(0, 0, 0, 0.108);
            transform: translateY(-2px);
        }
    </style>

    {{-- LOGIC JADWAL --}}
    @php
        $announcementTime = isset($scheduleData['announcement_date']) ? \Carbon\Carbon::parse($scheduleData['announcement_date']) : null;
        $isSet = $announcementTime != null;
        $isPast = $isSet && \Carbon\Carbon::now()->greaterThanOrEqualTo($announcementTime);
    @endphp

    <div class="relative space-y-6 md:space-y-8 min-h-screen pb-10 font-sans text-elevate-dark bg-elevate-surface">
        
        {{-- HERO SECTION (UNIFIED ELEVATE DARK GLASS - AQUALIFE & E-LEARNING) --}}
        <div class="animate-enter relative rounded-[2.5rem] bg-gradient-to-br from-[#0d52a1]/85 via-[#031d3d]/90 to-[#021124]/95 p-8 md:p-10 text-white shadow-2xl shadow-[#0d52a1]/25 border border-white/20 backdrop-blur-2xl overflow-hidden group">
            {{-- Specular Top Rim Light (Ref 2) --}}
            <div class="absolute inset-0 rounded-[2.5rem] pointer-events-none border-t border-l border-white/30"></div>
            <div class="absolute inset-0 opacity-[0.03] bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] pointer-events-none mix-blend-overlay"></div>

            {{-- Ambient Radiant Glow Orbs (Ref 1 & 2) --}}
            <div class="absolute -top-16 -right-16 w-80 h-80 bg-[#56bbf1]/20 rounded-full blur-[100px] pointer-events-none"></div>
            <div class="absolute -bottom-16 -left-16 w-72 h-72 bg-[#0d52a1]/30 rounded-full blur-[90px] pointer-events-none"></div>

            <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                {{-- KIRI: Judul, Intro, Chips & Dual CTA Buttons --}}
                <div class="lg:col-span-7 space-y-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 hover:bg-white/20 text-slate-300 hover:text-white border border-white/15 text-xs font-bold transition-all shadow-sm">
                            <i class="ph-bold ph-arrow-left text-sky-400"></i>
                            <span>Dashboard</span>
                        </a>
                        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 border border-white/20 text-sky-300 text-xs font-bold uppercase tracking-wider backdrop-blur-md shadow-sm">
                            <span class="relative flex h-2 w-2">
                                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-sky-400 opacity-75"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-sky-400"></span>
                            </span>
                            Portal Penerimaan Siswa Baru
                        </div>
                    </div>

                    <h1 class="text-3xl sm:text-4xl md:text-5xl font-black tracking-tight leading-snug sm:leading-snug md:leading-normal text-white">
                        <span class="block text-slate-100">Manajemen &</span>
                        <span class="block mt-1 sm:mt-1.5 text-transparent bg-clip-text bg-gradient-to-r from-[#56bbf1] via-sky-200 to-[#38bdf8]">PPDB Online Terpadu</span>
                    </h1>
                    <p class="text-slate-300 text-sm sm:text-base font-medium leading-relaxed max-w-xl">
                        Kelola data calon siswa, verifikasi kelengkapan berkas administrasi, dan jadwalkan publikasi pengumuman hasil seleksi secara terpusat.
                    </p>

                    {{-- Feature Highlight Chips (Ref 1 & 2) --}}
                    <div class="flex flex-wrap items-center gap-2.5 pt-1">
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-white/5 border border-white/10 text-slate-200 text-xs font-semibold backdrop-blur-sm shadow-sm">
                            <i class="ph-bold ph-check text-sky-400"></i> Verifikasi Berkas Online
                        </div>
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-white/5 border border-white/10 text-slate-200 text-xs font-semibold backdrop-blur-sm shadow-sm">
                            <i class="ph-bold ph-check text-sky-400"></i> Jalur Prestasi & Zonasi
                        </div>
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-xl bg-white/5 border border-white/10 text-slate-200 text-xs font-semibold backdrop-blur-sm shadow-sm">
                            <i class="ph-bold ph-check text-sky-400"></i> Pengumuman Real-time
                        </div>
                    </div>

                    {{-- Dual Action Buttons (Ref 2) --}}
                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <button onclick="window.scrollTo({top: 550, behavior: 'smooth'})" class="group bg-gradient-to-r from-[#0d52a1] via-sky-600 to-[#56bbf1] hover:from-sky-600 hover:to-sky-400 text-white shadow-lg shadow-sky-600/25 border border-white/20 px-6 py-3.5 rounded-2xl font-bold text-sm transition-all flex items-center justify-center gap-2 active:scale-95">
                            <i class="ph-bold ph-users-three text-lg"></i>
                            <span>Daftar Pendaftar</span>
                            <i class="ph-bold ph-arrow-down group-hover:translate-y-1 transition-transform"></i>
                        </button>
                        <a href="{{ route('ppdb.create') }}" target="_blank" class="bg-white/10 hover:bg-white/20 border border-white/15 hover:border-sky-400/40 text-white px-5 py-3.5 rounded-2xl font-bold text-sm transition-all flex items-center justify-center gap-2 shadow-sm backdrop-blur-md active:scale-95" style="color: #ffffff !important;">
                            <i class="ph-bold ph-globe text-lg text-sky-400"></i>
                            <span style="color: #ffffff !important;">Portal Publik PPDB</span>
                            <i class="ph-bold ph-arrow-up-right text-xs" style="color: #ffffff !important;"></i>
                        </a>
                    </div>
                </div>

                {{-- KANAN: Luminous Showcase & Widget Jadwal (Ref 1 & 2) --}}
                <div class="lg:col-span-5 relative">
                    {{-- Pulse Glow Rings behind card --}}
                    <div class="absolute -top-6 -right-6 w-56 h-56 rounded-full border border-[#56bbf1]/20 animate-pulse pointer-events-none"></div>
                    <div class="absolute -bottom-6 -left-6 w-48 h-48 rounded-full border border-sky-400/15 pointer-events-none"></div>

                    {{-- Floating Status Bubbles (Ref 1) --}}
                    <div class="absolute -top-3 right-4 z-20 flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#031d3d]/90 border border-white/20 text-white text-[11px] font-bold shadow-xl backdrop-blur-md" style="background-color: rgba(3, 29, 61, 0.92) !important; color: #ffffff !important;">
                        <i class="ph-bold ph-users text-sky-400"></i>
                        <span style="color: #ffffff !important;">{{ $stats['total'] ?? 0 }} Pendaftar</span>
                    </div>

                    <div class="absolute -bottom-3 left-4 z-20 flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#031d3d]/90 border border-white/20 text-white text-[11px] font-bold shadow-xl backdrop-blur-md" style="background-color: rgba(3, 29, 61, 0.92) !important; color: #ffffff !important;">
                        <i class="ph-bold ph-check-circle text-emerald-400"></i>
                        <span style="color: #ffffff !important;">{{ $stats['accepted'] ?? 0 }} Diterima</span>
                    </div>

                    {{-- Specular Frosted Schedule Card --}}
                    <div class="bg-[#031d3d]/90 backdrop-blur-2xl p-6 sm:p-7 rounded-[2rem] border border-white/20 shadow-2xl relative overflow-hidden" style="background-color: rgba(3, 29, 61, 0.9) !important;">
                        {{-- Top rim light --}}
                        <div class="absolute inset-0 rounded-[2rem] pointer-events-none border-t border-l border-white/25"></div>

                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-sky-400 to-[#0d52a1] flex items-center justify-center text-white shadow-md shadow-sky-400/30 border border-white/20">
                                <i class="ph-duotone ph-clock text-xl"></i>
                            </div>
                            <div>
                                <h3 class="text-base font-black text-white leading-tight" style="color: #ffffff !important;">Jadwal Pengumuman</h3>
                                <p class="text-slate-300 text-xs font-medium" style="color: #e2e8f0 !important;">Kapan hasil seleksi dapat dilihat publik.</p>
                            </div>
                        </div>
                        
                        <div class="my-4 p-4 rounded-2xl bg-[#021124]/80 border border-white/15 relative z-10 shadow-inner" style="background-color: rgba(2, 17, 36, 0.85) !important; border-color: rgba(255, 255, 255, 0.15) !important;">
                            @if($isSet)
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[10px] font-black uppercase tracking-wider px-2.5 py-1 rounded-full border {{ $isPast ? 'bg-emerald-500/20 text-emerald-300 border-emerald-400/30' : 'bg-sky-500/20 text-sky-300 border-sky-400/30' }}">
                                        {{ $isPast ? '● Pengumuman Dibuka' : '● Terjadwal Otomatis' }}
                                    </span>
                                    <i class="ph-bold ph-calendar-check text-sky-400"></i>
                                </div>
                                <p class="text-white text-base sm:text-lg font-black tracking-wide font-mono" style="color: #ffffff !important;">
                                    {{ $announcementTime->translatedFormat('d M Y, H:i') }} WIB
                                </p>
                            @else
                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-[10px] font-black uppercase tracking-wider px-2.5 py-1 rounded-full border bg-amber-500/20 text-amber-300 border-amber-400/30">
                                        ● Belum Diatur
                                    </span>
                                    <i class="ph-bold ph-warning-circle text-amber-400"></i>
                                </div>
                                <p class="text-slate-300 text-xs font-medium" style="color: #e2e8f0 !important;">Publik belum dapat melihat hasil seleksi.</p>
                            @endif
                        </div>

                        <form action="{{ route('admin.ppdb.set_schedule') }}" method="POST" class="space-y-2 relative z-10">
                            @csrf
                            <div class="flex flex-col sm:flex-row gap-2">
                                <input type="datetime-local" name="announcement_date" required 
                                       value="{{ $isSet ? $announcementTime->format('Y-m-d\TH:i') : '' }}"
                                       class="block w-full px-3.5 py-2.5 rounded-xl border-white/20 bg-[#021124]/90 focus:bg-[#021124] text-white text-xs font-bold shadow-inner focus:ring-2 focus:ring-[#56bbf1] focus:border-[#56bbf1] transition-all cursor-pointer">
                                <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-sky-500 to-[#0d52a1] hover:from-sky-400 hover:to-[#0d52a1] text-white font-bold rounded-xl shadow-md transition-all flex items-center justify-center gap-2 whitespace-nowrap text-xs border border-white/20 active:scale-95">
                                    <i class="ph-bold ph-floppy-disk text-sm"></i> Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        {{-- STATS CARDS --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 animate-enter" style="animation-delay: 100ms">
            <!-- Total Pendaftar -->
            <div class="group bg-white rounded-2xl p-5 fluent-card flex items-center gap-5 hover:border-elevate-primary">
                <div class="w-14 h-14 rounded-xl flex items-center justify-center shadow-sm border transition-all duration-300 bg-elevate-soft text-elevate-primary border-elevate-accent/20 group-hover:bg-elevate-primary group-hover:text-white group-hover:scale-110">
                    <i class="ph-duotone ph-users-three text-3xl animate-wiggle"></i>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-1">Total Pendaftar</p>
                    <h3 class="text-3xl font-black text-elevate-dark count-up" data-target="{{ $stats['total'] }}">0</h3>
                </div>
            </div>

            <!-- Diterima -->
            <div class="group bg-white rounded-2xl p-5 fluent-card flex items-center gap-5 hover:border-emerald-600">
                <div class="w-14 h-14 rounded-xl flex items-center justify-center shadow-sm border transition-all duration-300 bg-emerald-50 text-emerald-600 border-emerald-200 group-hover:bg-emerald-600 group-hover:text-white group-hover:scale-110">
                    <i class="ph-duotone ph-medal text-3xl animate-wiggle"></i>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-1">Lulus Seleksi</p>
                    <h3 class="text-3xl font-black text-elevate-dark count-up" data-target="{{ $stats['accepted'] }}">0</h3>
                </div>
            </div>

            <!-- Pending -->
            <div class="group bg-white rounded-2xl p-5 fluent-card flex items-center gap-5 hover:border-amber-500">
                <div class="w-14 h-14 rounded-xl flex items-center justify-center shadow-sm border transition-all duration-300 bg-amber-50 text-amber-600 border-amber-200 group-hover:bg-amber-500 group-hover:text-white group-hover:scale-110">
                    <i class="ph-duotone ph-clock-countdown text-3xl animate-wiggle"></i>
                </div>
                <div>
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mb-1">Perlu Verifikasi</p>
                    <h3 class="text-3xl font-black text-elevate-dark count-up" data-target="{{ $stats['pending'] }}">0</h3>
                </div>
            </div>
        </div>

        {{-- BAR PENGELOLAAN PERIODE & RIWAYAT PPDB --}}
        <div class="animate-enter bg-white rounded-2xl p-4 md:p-5 fluent-card flex flex-col lg:flex-row lg:items-center justify-between gap-4 border border-slate-100" style="animation-delay: 150ms">
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.ppdb.index', ['view_mode' => 'active']) }}"
                   class="px-4 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center gap-2 {{ $viewMode === 'active' ? 'bg-elevate-primary text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    <i class="ph-bold ph-lightning"></i>
                    <span>PPDB Aktif ({{ $activeYear }})</span>
                </a>
                <a href="{{ route('admin.ppdb.index', ['view_mode' => 'archive']) }}"
                   class="px-4 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center gap-2 {{ $viewMode === 'archive' ? 'bg-amber-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    <i class="ph-bold ph-archive-box"></i>
                    <span>Riwayat / Arsip PPDB</span>
                    @if($archivedYears->count() > 0)
                        <span class="px-1.5 py-0.5 rounded-md text-[10px] {{ $viewMode === 'archive' ? 'bg-white/20 text-white' : 'bg-slate-200 text-slate-700' }}">{{ $archivedYears->count() }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.ppdb.reports') }}"
                   class="px-4 py-2.5 rounded-xl text-xs font-bold transition-all flex items-center gap-2 bg-sky-50 text-sky-700 border border-sky-200 hover:bg-sky-100">
                    <i class="ph-bold ph-chart-line-up"></i>
                    <span>Perbandingan Antar Tahun</span>
                </a>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @if($viewMode === 'active')
                    <form action="{{ route('admin.ppdb.set_active_year') }}" method="POST" class="flex items-center gap-1.5 bg-slate-50 px-2.5 py-1.5 rounded-xl border border-slate-200">
                        @csrf
                        <label class="text-[11px] font-bold text-slate-500 whitespace-nowrap">TA Aktif:</label>
                        <input type="text" name="active_academic_year" value="{{ $activeYear }}" pattern="\d{4}/\d{4}" placeholder="2026/2027"
                               class="w-24 px-2 py-1 rounded-lg border border-slate-200 bg-white text-xs font-mono font-bold text-elevate-dark text-center">
                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-slate-800 hover:bg-slate-900 text-white text-[11px] font-bold transition">
                            Set
                        </button>
                    </form>

                    <button type="button" onclick="openArchiveModal()"
                            class="px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-xs font-bold shadow-sm transition flex items-center gap-2 active:scale-95">
                        <i class="ph-bold ph-archive"></i>
                        <span>Tutup & Arsipkan Periode {{ $year }}</span>
                    </button>
                @else
                    <div class="flex items-center gap-2">
                        <span class="px-3 py-1.5 rounded-lg bg-amber-50 border border-amber-200 text-amber-700 text-[11px] font-bold flex items-center gap-1.5">
                            <i class="ph-bold ph-lock-simple"></i> Mode Riwayat (Read-Only)
                        </span>
                        @if($archivedYears->count() > 0)
                            <form method="GET" class="flex items-center gap-1.5">
                                <input type="hidden" name="view_mode" value="archive">
                                <input type="hidden" name="status" value="{{ request('status') }}">
                                <select name="year" onchange="this.form.submit()" class="px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs font-bold text-elevate-dark cursor-pointer">
                                    @foreach($archivedYears as $archYear)
                                        <option value="{{ $archYear }}" {{ $archYear == $year ? 'selected' : '' }}>TA {{ $archYear }}</option>
                                    @endforeach
                                </select>
                            </form>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        {{-- MAIN CONTENT: TABEL DATA --}}
        <div class="animate-enter bg-white rounded-2xl fluent-card overflow-hidden flex flex-col min-h-[600px]" style="animation-delay: 200ms">
            
            {{-- Toolbar --}}
            <div class="p-5 md:p-6 border-b border-slate-100 flex flex-col xl:flex-row xl:items-center justify-between gap-5">
                
                {{-- Tabs Filter --}}
                <div class="bg-slate-50 p-1.5 rounded-xl flex flex-wrap gap-1 w-full md:w-auto overflow-x-auto border border-slate-200 no-scrollbar">
                    @php
                        $tabClass = "px-4 py-2 rounded-lg text-xs font-bold transition-all flex items-center gap-2 whitespace-nowrap";
                        $activeClass = "bg-white text-elevate-primary shadow-sm border border-slate-200";
                        $inactiveClass = "text-slate-500 hover:text-elevate-dark hover:bg-slate-100";
                        $baseParams = ['view_mode' => $viewMode, 'year' => $year];
                    @endphp

                    <a href="{{ route('admin.ppdb.index', $baseParams) }}" class="{{ $tabClass }} {{ !request('status') ? $activeClass : $inactiveClass }}">
                       <i class="ph-bold ph-squares-four"></i> Semua
                    </a>
                    <a href="{{ route('admin.ppdb.index', array_merge($baseParams, ['status' => 'pending'])) }}" class="{{ $tabClass }} {{ request('status') == 'pending' ? 'bg-amber-500 text-white shadow-sm' : $inactiveClass }}">
                       <i class="ph-bold ph-clock"></i> Pending
                    </a>
                    <a href="{{ route('admin.ppdb.index', array_merge($baseParams, ['status' => 'verified'])) }}" class="{{ $tabClass }} {{ request('status') == 'verified' ? 'bg-elevate-primary text-white shadow-sm' : $inactiveClass }}">
                       <i class="ph-bold ph-check-circle"></i> Verified
                    </a>
                    <a href="{{ route('admin.ppdb.index', array_merge($baseParams, ['status' => 'accepted'])) }}" class="{{ $tabClass }} {{ request('status') == 'accepted' ? 'bg-emerald-600 text-white shadow-sm' : $inactiveClass }}">
                       <i class="ph-bold ph-medal"></i> Diterima
                    </a>
                    <a href="{{ route('admin.ppdb.index', array_merge($baseParams, ['status' => 'rejected'])) }}" class="{{ $tabClass }} {{ request('status') == 'rejected' ? 'bg-rose-600 text-white shadow-sm' : $inactiveClass }}">
                       <i class="ph-bold ph-x-circle"></i> Ditolak
                    </a>
                </div>
                
                {{-- Fitur Aksi Massal & Pencarian --}}
                <div class="flex flex-col md:flex-row flex-wrap items-center gap-2 w-full xl:w-auto">

                    @if($viewMode === 'active')
                        {{-- Dropdown Aksi Massal (Hanya di Mode Aktif) --}}
                        <div class="flex items-center gap-1 bg-slate-50 p-1 rounded-xl border border-slate-200 w-full sm:w-auto">
                            <select id="bulkActionSelect" class="px-3 py-1.5 bg-white border border-slate-200 rounded-lg text-xs font-bold text-slate-600 focus:ring-elevate-accent/30 focus:border-elevate-accent outline-none shadow-sm cursor-pointer w-full sm:w-auto">
                                <option value="">-- Aksi Massal --</option>
                                <option value="status_verified">Set: Terverifikasi</option>
                                <option value="status_accepted">Set: Diterima</option>
                                <option value="status_rejected">Set: Ditolak</option>
                                @if(request('status') == 'accepted')
                                    <option value="promote" class="text-emerald-600 font-black">Promote ke Induk</option>
                                @endif
                            </select>
                            <button type="button" onclick="executeBulkAction()" class="px-4 py-2 bg-elevate-primary text-white rounded-lg font-bold text-xs hover:bg-elevate-dark transition shadow-sm whitespace-nowrap">
                                Terapkan
                            </button>
                        </div>
                    @endif
                    
                    <a href="{{ route('admin.ppdb.print_mpls', ['year' => $year]) }}" target="_blank" class="px-5 py-2.5 bg-sky-600 text-white rounded-xl font-bold text-xs hover:bg-sky-700 transition flex items-center justify-center gap-2 shadow-sm border border-sky-700 w-full md:w-auto">
                        <i class="ph-bold ph-identification-card text-base"></i> Cetak Kartu MPLS
                    </a>

                    {{-- Tombol-Tombol Khusus Tab "Diterima" --}}
                    @if(request('status') == 'accepted')
                        @if($viewMode === 'active')
                            {{-- Bagi Kelas --}}
                            <form action="{{ route('admin.ppdb.auto_distribute') }}" method="POST" id="autoDistributeForm" class="m-0 p-0 w-full sm:w-auto">
                                @csrf
                                <button type="button" onclick="confirmAutoDistribute()" class="w-full px-4 py-2 bg-indigo-600 text-white rounded-xl font-bold text-xs hover:bg-indigo-700 transition flex items-center justify-center gap-2 shadow-sm border border-indigo-700 whitespace-nowrap">
                                    <i class="ph-bold ph-magic-wand text-base"></i> Bagi Kelas
                                </button>
                            </form>
                        @endif

                        {{-- Cetak PDF Kelas --}}
                        <a href="{{ route('admin.ppdb.print.class_distribution', ['year' => $year]) }}" target="_blank" class="px-4 py-2 bg-sky-600 text-white rounded-xl font-bold text-xs hover:bg-sky-700 transition flex items-center justify-center gap-2 shadow-sm border border-sky-700 w-full sm:w-auto whitespace-nowrap">
                            <i class="ph-bold ph-printer text-base"></i> PDF Kelas
                        </a>
                        
                        {{-- Cetak Excel Kelas --}}
                        <a href="{{ route('admin.ppdb.export.class_distribution', ['year' => $year]) }}" class="px-4 py-2 bg-emerald-600 text-white rounded-xl font-bold text-xs hover:bg-emerald-700 transition flex items-center justify-center gap-2 shadow-sm border border-emerald-700 w-full sm:w-auto whitespace-nowrap">
                            <i class="ph-bold ph-microsoft-excel-logo text-base"></i> Excel Kelas
                        </a>
                    @else
                        {{-- Tombol Cetak Rekap & Export CSV (Hanya muncul jika bukan tab diterima) --}}
                        <a href="{{ route('admin.ppdb.export.excel', ['year' => $year]) }}" class="px-4 py-2.5 bg-emerald-600 text-white rounded-xl font-bold text-xs hover:bg-emerald-700 transition flex items-center justify-center gap-2 shadow-sm">
                            <i class="ph-bold ph-microsoft-excel-logo text-base"></i> Export CSV
                        </a>
                        <a href="{{ route('admin.ppdb.print.recap', ['year' => $year]) }}" target="_blank" class="px-5 py-2.5 bg-white border border-slate-200 text-elevate-dark rounded-xl font-bold text-xs hover:bg-slate-50 transition flex items-center justify-center gap-2 shadow-sm">
                            <i class="ph-bold ph-printer text-base"></i> Cetak Semua
                        </a>
                    @endif

                    {{-- Search Box --}}
                    <form method="GET" class="relative group w-full md:w-56 mt-2 xl:mt-0">
                        <input type="hidden" name="view_mode" value="{{ $viewMode }}">
                        <input type="hidden" name="year" value="{{ $year }}">
                        <input type="hidden" name="status" value="{{ request('status') }}">
                        <i class="ph-bold ph-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-elevate-primary transition-colors"></i>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Siswa..." 
                               class="w-full pl-10 pr-4 py-2.5 rounded-xl border-slate-200 bg-slate-50 focus:bg-white focus:border-elevate-accent focus:ring-elevate-accent/30 text-sm font-bold text-elevate-dark transition-all shadow-sm placeholder:font-medium">
                    </form>
                </div>
            </div>

            {{-- Table Wrapper --}}
            <div class="overflow-x-auto flex-1">
                {{-- Form Aksi Massal Dinamis --}}
                <form action="" method="POST" id="bulkForm">
                    @csrf
                    {{-- Input tersembunyi untuk mengirim target status ke Controller --}}
                    <input type="hidden" name="bulk_status" id="bulkStatusInput">

                    <table class="w-full text-sm text-left text-elevate-dark whitespace-nowrap md:whitespace-normal">
                        <thead class="bg-slate-50 text-xs font-bold text-slate-500 uppercase tracking-wider sticky top-0 z-10 border-b border-slate-100">
                            <tr>
                                <th class="px-5 py-4 w-10 text-center">
                                    <input type="checkbox" id="checkAll" class="rounded border-slate-300 text-elevate-primary focus:ring-elevate-primary w-4 h-4 cursor-pointer bg-white">
                                </th>
                                <th class="px-5 py-4">Data Siswa</th>
                                <th class="px-5 py-4 text-center hidden sm:table-cell">Jalur & Nilai</th>
                                <th class="px-5 py-4 text-center">Status</th>
                                <th class="px-5 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($registrants as $item)
                            
                            @php
                                // FIX C3: Gunakan $promotedStudents yang sudah di-load controller (1 query)
                                // bukan query per baris seperti sebelumnya (N+1 queries)
                                $studentData = $promotedStudents[$item->nisn] ?? null;
                                $isPromoted  = $studentData !== null;
                            @endphp

                            <tr class="hover:bg-slate-50/50 transition-colors group {{ $isPromoted ? 'bg-indigo-50/10' : '' }}">
                                <td class="px-5 py-4 text-center">
                                    {{-- Checkbox per item akan muncul asal siswa belum dipetakan ke Induk --}}
                                    @if(!$isPromoted)
                                        <input type="checkbox" name="selected_ids[]" value="{{ $item->id }}" class="check-item rounded border-slate-300 text-elevate-primary focus:ring-elevate-primary w-4 h-4 cursor-pointer">
                                    @else
                                        <i class="ph-fill ph-check-circle text-indigo-500 text-xl" title="Sudah Dipetakan"></i>
                                    @endif
                                </td>
                                
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 shrink-0 rounded-xl bg-slate-100 border border-slate-200 flex items-center justify-center text-slate-500 font-black text-sm group-hover:scale-110 transition-all shadow-sm">
                                            {{ substr($item->full_name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="font-bold text-elevate-dark mb-0.5 group-hover:text-elevate-primary transition-colors">{{ $item->full_name }}</div>
                                            <div class="text-[11px] text-slate-400 font-mono flex items-center gap-1.5 mb-1">
                                                <i class="ph-bold ph-identification-card"></i> {{ $item->registration_number }}
                                            </div>
                                            
                                            @if($isPromoted)
                                                <div class="inline-flex items-center gap-1.5 px-2 py-0.5 mt-0.5 rounded text-[10px] font-bold bg-indigo-100 text-indigo-700 border border-indigo-200 shadow-sm">
                                                    <i class="ph-fill ph-student"></i> NIS: {{ $studentData->nis }} | Kelas: {{ $studentData->schoolClass ? $studentData->schoolClass->name : 'Belum Ada' }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <td class="px-5 py-4 text-center hidden sm:table-cell">
                                    <div class="flex flex-col items-center gap-1.5">
                                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider border bg-elevate-soft text-elevate-primary border-elevate-accent/30">
                                            {{ $item->track }}
                                        </span>
                                        <span class="text-xs font-bold text-slate-500 bg-white border border-slate-200 px-2 py-0.5 rounded shadow-sm">{{ $item->average_grade }}</span>
                                    </div>
                                </td>

                                <td class="px-5 py-4 text-center">
                                    <div class="flex flex-col items-center gap-1.5">
                                        @if($item->status == 'pending')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[10px] font-bold bg-amber-50 text-amber-600 border border-amber-200">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span> Pending
                                            </span>
                                        @elseif($item->status == 'accepted')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[10px] font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">
                                                <i class="ph-fill ph-check-circle"></i> Diterima
                                            </span>
                                        @elseif($item->status == 'verified')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[10px] font-bold bg-elevate-soft text-elevate-primary border border-elevate-accent/30">
                                                <i class="ph-fill ph-shield-check"></i> Terverifikasi
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[10px] font-bold bg-rose-50 text-rose-600 border border-rose-200">
                                                <i class="ph-fill ph-x-circle"></i> Ditolak
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                <td class="px-5 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2 opacity-60 group-hover:opacity-100 transition-opacity">
                                        <a href="{{ route('admin.ppdb.show', $item->id) }}" class="p-2 rounded-lg text-slate-400 hover:text-elevate-primary hover:bg-elevate-soft hover:border-elevate-accent/30 border border-transparent transition-all" title="Detail">
                                            <i class="ph-bold ph-eye text-lg"></i>
                                        </a>
                                        <button type="button" onclick="confirmDelete('{{ $item->id }}', '{{ $item->full_name }}')" class="p-2 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 hover:border-rose-200 border border-transparent transition-all" title="Hapus">
                                            <i class="ph-bold ph-trash text-lg"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="py-16 text-center">
                                    <div class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-slate-200 text-slate-400 shadow-sm">
                                        <i class="ph-duotone ph-folder-notch-open text-3xl"></i>
                                    </div>
                                    <p class="text-sm font-bold text-elevate-dark">Belum ada data pendaftar ditemukan.</p>
                                    <p class="text-xs text-slate-400 mt-1">Cobalah mengubah filter status atau kata kunci pencarian Anda.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </form>

                @foreach($registrants as $item)
                    <form action="{{ route('admin.ppdb.destroy', $item->id) }}" method="POST" id="delete-form-{{ $item->id }}" class="hidden">
                        @csrf @method('DELETE')
                    </form>
                @endforeach
            </div>

            @if($registrants->hasPages())
            <div class="p-5 border-t border-slate-100 bg-white">
                {{ $registrants->withQueryString()->links() }}
            </div>
            @endif
        </div>
    </div>

    {{-- MODAL TUTUP & ARSIPKAN PERIODE PPDB --}}
    <div id="archivePeriodModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4">
        <div class="bg-white rounded-3xl max-w-lg w-full p-6 md:p-8 shadow-2xl border border-slate-200 space-y-5">
            <div class="flex items-start justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 border border-amber-200 text-amber-600 flex items-center justify-center text-2xl">
                        <i class="ph-duotone ph-archive-box"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-black text-elevate-dark">Tutup & Arsipkan Periode {{ $year }}</h3>
                        <p class="text-xs text-slate-500 font-medium">Pindahkan seluruh data pendaftar periode ini ke Riwayat PPDB.</p>
                    </div>
                </div>
                <button type="button" onclick="closeArchiveModal()" class="text-slate-400 hover:text-slate-600 p-1">
                    <i class="ph-bold ph-x text-lg"></i>
                </button>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 bg-slate-50 p-4 rounded-2xl border border-slate-200 text-center">
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase">Total</p>
                    <p class="text-lg font-black text-elevate-dark">{{ $stats['total'] }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-emerald-600 uppercase">Diterima</p>
                    <p class="text-lg font-black text-emerald-600">{{ $stats['accepted'] }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-sky-600 uppercase">Punya NIS</p>
                    <p class="text-lg font-black text-sky-600">{{ $stats['promoted'] ?? 0 }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-rose-600 uppercase">Ditolak</p>
                    <p class="text-lg font-black text-rose-600">{{ $stats['rejected'] ?? 0 }}</p>
                </div>
            </div>

            @if(($stats['accepted'] ?? 0) > ($stats['promoted'] ?? 0))
                <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-semibold flex items-start gap-2.5">
                    <i class="ph-fill ph-warning-circle text-lg text-amber-600 shrink-0 mt-0.5"></i>
                    <span>Masih ada <strong>{{ ($stats['accepted'] ?? 0) - ($stats['promoted'] ?? 0) }}</strong> siswa berstatus Diterima yang belum di-promote ke Data Siswa (belum dibuatkan NIS). Disarankan buat NIS terlebih dahulu sebelum mengarsipkan.</span>
                </div>
            @endif

            <form action="{{ route('admin.ppdb.archive_period') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="source_year" value="{{ $year }}">
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Tahun Ajaran Aktif Berikutnya</label>
                    <input type="text" name="next_academic_year" value="{{ \App\Models\PpdbRegistrant::nextAcademicYear($year) }}" required pattern="\d{4}/\d{4}"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 font-mono font-bold text-sm text-elevate-dark focus:bg-white focus:border-elevate-primary">
                    <p class="text-[11px] text-slate-400 mt-1">Seluruh pendaftar periode {{ $year }} (termasuk yang diterima & ditolak) akan tersimpan aman di Riwayat PPDB dan data siswa di Data Induk tidak terpengaruh.</p>
                </div>
                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="closeArchiveModal()" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold shadow-md transition flex items-center gap-2">
                        <i class="ph-bold ph-archive"></i> Ya, Arsipkan Periode {{ $year }}
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- SCRIPTS --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function openArchiveModal() {
            document.getElementById('archivePeriodModal').classList.remove('hidden');
        }
        function closeArchiveModal() {
            document.getElementById('archivePeriodModal').classList.add('hidden');
        }
        document.addEventListener('DOMContentLoaded', function() {
            // Animasi Angka
            const counters = document.querySelectorAll('.count-up');
            counters.forEach(counter => {
                const target = +counter.getAttribute('data-target');
                let count = 0; const inc = Math.max(1, target / 30);
                const updateCount = () => {
                    count += inc;
                    if (count < target) { counter.innerText = Math.ceil(count); requestAnimationFrame(updateCount); } 
                    else { counter.innerText = target; }
                };
                updateCount();
            });

            // Notifikasi Session
            @if(session('success'))
                Swal.fire({ icon: 'success', title: 'Berhasil!', text: '{{ session('success') }}', confirmButtonColor: '#10b981', customClass: { popup: 'rounded-[2rem]', confirmButton: 'px-6 py-2 rounded-xl font-bold' }});
            @endif
            @if(session('error'))
                Swal.fire({ icon: 'error', title: 'Error', text: '{{ session('error') }}', customClass: { popup: 'rounded-[2rem]'} });
            @endif
            @if(session('warning'))
                Swal.fire({ icon: 'warning', title: 'Perhatian!', text: '{!! session('warning') !!}', confirmButtonColor: '#f59e0b', customClass: { popup: 'rounded-[2rem]', confirmButton: 'px-6 py-2 rounded-xl font-bold' } });
            @endif

            // Logika Cek Semua (Check All)
            const checkAll = document.getElementById('checkAll');
            const checkItems = document.querySelectorAll('.check-item');
            if(checkAll) {
                checkAll.addEventListener('change', function() {
                    checkItems.forEach(item => item.checked = this.checked);
                });
            }
        });

        // =======================================================
        // FUNGSI BARU: EKSEKUSI AKSI MASSAL (UBAH STATUS / PROMOTE)
        // =======================================================
        function executeBulkAction() {
            const action = document.getElementById('bulkActionSelect').value;
            const selected = document.querySelectorAll('.check-item:checked').length;

            if (!action) {
                Swal.fire({ icon: 'warning', title: 'Pilih Aksi', text: 'Silakan pilih aksi massal pada dropdown terlebih dahulu.', confirmButtonColor: '#2c3f61', customClass: { popup: 'rounded-[2rem]' } });
                return;
            }

            if (selected === 0) {
                Swal.fire({ icon: 'warning', title: 'Pilih Data', text: 'Centang minimal satu siswa untuk diproses.', confirmButtonColor: '#2c3f61', customClass: { popup: 'rounded-[2rem]' } });
                return;
            }

            // Jika Action = Promote
            if (action === 'promote') {
                Swal.fire({
                    title: 'Promote Massal?',
                    text: `Pindahkan ${selected} siswa yang terpilih ke Data Induk Siswa Aktif?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Pindahkan',
                    confirmButtonColor: '#059669', // Emerald 600
                    cancelButtonColor: '#64748b',
                    customClass: { popup: 'rounded-[2rem]', confirmButton: 'rounded-xl font-bold', cancelButton: 'rounded-xl font-bold' }
                }).then((res) => {
                    if(res.isConfirmed) {
                        document.getElementById('bulkForm').action = "{{ route('admin.ppdb.bulk_promote') }}";
                        document.getElementById('bulkForm').submit();
                    }
                });
            } 
            // Jika Action = Ubah Status (verified, accepted, rejected)
            else if (action.startsWith('status_')) {
                const targetStatus = action.replace('status_', '');
                let statusLabel = targetStatus.toUpperCase();
                let confirmColor = '#3b82f6'; // Biru bawaan
                
                if(targetStatus === 'accepted') confirmColor = '#10b981'; // Hijau
                if(targetStatus === 'rejected') confirmColor = '#e11d48'; // Merah
                
                Swal.fire({
                    title: 'Ubah Status Massal?',
                    text: `Anda akan mengubah status ${selected} pendaftar menjadi ${statusLabel}.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Ubah Status',
                    confirmButtonColor: confirmColor,
                    cancelButtonColor: '#64748b',
                    customClass: { popup: 'rounded-[2rem]', confirmButton: 'rounded-xl font-bold', cancelButton: 'rounded-xl font-bold' }
                }).then((res) => {
                    if(res.isConfirmed) {
                        document.getElementById('bulkStatusInput').value = targetStatus;
                        // Pastikan Route ini sudah ditambahkan di web.php
                        document.getElementById('bulkForm').action = "{{ route('admin.ppdb.bulk_update_status') }}";
                        document.getElementById('bulkForm').submit();
                    }
                });
            }
        }

        function confirmDelete(id, name) {
            Swal.fire({
                title: 'Hapus Data?',
                html: `Data <b>${name}</b> akan dihapus permanen.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Hapus',
                confirmButtonColor: '#e11d48',
                customClass: { popup: 'rounded-[2rem]', confirmButton: 'rounded-xl font-bold', cancelButton: 'rounded-xl font-bold' }
            }).then((res) => {
                if(res.isConfirmed) document.getElementById('delete-form-'+id).submit();
            });
        }

        function confirmAutoDistribute() {
            Swal.fire({
                title: 'Eksekusi Pembagian Kelas?',
                text: "Sistem akan mengurutkan abjad seluruh siswa DITERIMA yang BELUM dipetakan, membuatkan NIS, membagi ke kelas 7A-7F secara merata, lalu memindahkannya ke Data Induk.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Ya, Proses Sekarang!',
                cancelButtonText: 'Batal',
                customClass: { popup: 'rounded-[2rem]', confirmButton: 'rounded-xl font-bold', cancelButton: 'rounded-xl font-bold' }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('autoDistributeForm').submit();
                }
            });
        }
    </script>
</x-app-layout>