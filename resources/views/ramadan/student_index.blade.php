@extends('layouts.public')

@section('title', 'Jurnal Ramadhan - ' . ($setting->hijri_label ?? '1448 H / 2027 M'))

@section('content')
@php
    use Carbon\Carbon;

    $today = $today ?? Carbon::now('Asia/Jakarta')->toDateString();
    $currentDateObj = Carbon::parse($today, 'Asia/Jakarta');
    $isFriday = $currentDateObj->isFriday();
    $startDate = $startDate ?? \App\Http\Controllers\RamadanLogController::getStartDate();
    $totalRamadanDays = (int) ($totalRamadanDays ?? ($setting->total_days ?? 30));
    $isRamadanEnded = $isRamadanEnded ?? false;
    $canFill = $isRamadanEnded ? false : ($canFill ?? true);
    $defaultCity = $setting->default_city ?? 'Ciamis';

    $existingLog = $todayRamadanLog ?? null;
    $existingPrayers = is_array(optional($existingLog)->prayers) ? $existingLog->prayers : [];
    $existingModes = is_array(optional($existingLog)->prayer_modes) ? $existingLog->prayer_modes : [];
    $existingSunnahs = is_array(optional($existingLog)->sunnah_deeds) ? $existingLog->sunnah_deeds : [];
    $existingGoodDeeds = is_array(optional($existingLog)->good_deeds) ? $existingLog->good_deeds : [];
    $existingSchoolActs = is_array(optional($existingLog)->school_activities) ? $existingLog->school_activities : [];

    // Nilai awal mode salat untuk 5 waktu
    $initialPrayerModes = [];
    foreach (['subuh', 'dzuhur', 'ashar', 'maghrib', 'isya'] as $pKey) {
        $isDone = !empty($existingPrayers[$pKey]);
        $mode = $existingModes[$pKey] ?? ($isDone ? 'sendiri' : 'none');
        if ($pKey === 'dzuhur' && !empty($schoolDzuhur) && empty($existingLog->is_exempt)) {
            $mode = ($mode === 'none') ? 'jamaah' : $mode;
        }
        $initialPrayerModes[$pKey] = in_array($mode, ['jamaah', 'sendiri'], true) ? $mode : 'none';
    }

    $defaultGoodDeedOptions = \App\Http\Controllers\RamadanLogController::DEFAULT_GOOD_DEEDS;
    $defaultSchoolActOptions = \App\Http\Controllers\RamadanLogController::DEFAULT_SCHOOL_ACTIVITIES;

    $customGoodDeeds = collect($existingGoodDeeds)->diff($defaultGoodDeedOptions)->values()->implode(', ');
    $customSchoolActs = collect($existingSchoolActs)->diff($defaultSchoolActOptions)->values()->implode(', ');

    $prayerLabels = [
        'subuh' => ['label' => 'Salat Subuh', 'icon' => 'ph-sun-horizon', 'color' => 'bg-emerald-100 text-emerald-600'],
        'dzuhur' => ['label' => 'Salat Dzuhur', 'icon' => 'ph-sun', 'color' => 'bg-sky-100 text-sky-600'],
        'ashar' => ['label' => 'Salat Ashar', 'icon' => 'ph-cloud-sun', 'color' => 'bg-amber-100 text-amber-600'],
        'maghrib' => ['label' => 'Salat Maghrib', 'icon' => 'ph-moon-stars', 'color' => 'bg-indigo-100 text-indigo-600'],
        'isya' => ['label' => 'Salat Isya', 'icon' => 'ph-moon', 'color' => 'bg-slate-200 text-slate-700'],
    ];

    $sunnahItems = [
        'tarawih' => ['label' => 'Tarawih', 'pts' => $setting->point_tarawih ?? 15],
        'witir' => ['label' => 'Witir', 'pts' => $setting->point_witir ?? 5],
        'dhuha' => ['label' => 'Dhuha', 'pts' => $setting->point_dhuha ?? 5],
        'rawatib' => ['label' => 'Rawatib', 'pts' => $setting->point_rawatib ?? 5],
    ];

    $studentPortalId = Auth::guard('student')->id() ?? 0;
    $kpiHariIni = $todaySummary['done_items'] ?? 0;
    $kpiTarget = $todaySummary['total_target'] ?? ($isFriday ? 15 : 14);
    $kpiShalat = $todaySummary['prayer_done'] ?? 0;
    $kpiTadarus = $todaySummary['tadarus_done'] ?? 0;
    $kpiKebaikan = $todaySummary['good_deeds_count'] ?? 0;
@endphp

<style>
    .rmd-shadow {
        box-shadow: 0 8px 30px rgba(15, 42, 86, 0.08);
    }
    .rmd-card-hover {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .rmd-card-hover:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 32px rgba(15, 42, 86, 0.12);
    }
    [x-cloak] { display: none !important; }

    /* Scoped protection agar warna navy, glass badge, dan teks putih tidak ditimpa Light Mode di app.css */
    #rmd-root .rmd-navy {
        background-color: #0f2a56 !important;
        color: #ffffff !important;
    }
    #rmd-root .rmd-sidebar {
        background: linear-gradient(180deg, #0f2a56 0%, #123368 55%, #0a1d3d 100%) !important;
        color: #ffffff !important;
    }
    #rmd-root .rmd-hero {
        background: linear-gradient(90deg, #0f2a56 0%, #1b4a8c 55%, #1e5cb3 100%) !important;
        color: #ffffff !important;
    }
    #rmd-root .rmd-navy h1,
    #rmd-root .rmd-navy h2,
    #rmd-root .rmd-navy h3,
    #rmd-root .rmd-navy p,
    #rmd-root .rmd-navy span,
    #rmd-root .rmd-navy a,
    #rmd-root .rmd-navy button,
    #rmd-root .rmd-navy i,
    #rmd-root .rmd-sidebar h1,
    #rmd-root .rmd-sidebar h2,
    #rmd-root .rmd-sidebar h3,
    #rmd-root .rmd-sidebar p,
    #rmd-root .rmd-sidebar span,
    #rmd-root .rmd-sidebar a,
    #rmd-root .rmd-sidebar button,
    #rmd-root .rmd-hero h1,
    #rmd-root .rmd-hero h2,
    #rmd-root .rmd-hero h3,
    #rmd-root .rmd-hero p,
    #rmd-root .rmd-hero span,
    #rmd-root .rmd-hero a,
    #rmd-root .rmd-hero button {
        color: #ffffff !important;
    }
    #rmd-root .rmd-text-sky,
    #rmd-root .rmd-navy .rmd-text-sky,
    #rmd-root .rmd-sidebar .rmd-text-sky,
    #rmd-root .rmd-hero .rmd-text-sky {
        color: #dbeafe !important;
    }
    #rmd-root .rmd-text-gold,
    #rmd-root .rmd-navy .rmd-text-gold,
    #rmd-root .rmd-sidebar .rmd-text-gold,
    #rmd-root .rmd-hero .rmd-text-gold {
        color: #fde68a !important;
    }
    #rmd-root .rmd-text-emerald,
    #rmd-root .rmd-navy .rmd-text-emerald,
    #rmd-root .rmd-sidebar .rmd-text-emerald {
        color: #6ee7b7 !important;
    }
    #rmd-root .rmd-text-amber,
    #rmd-root .rmd-sidebar .rmd-text-amber {
        color: #fcd34d !important;
    }
    #rmd-root .rmd-text-dark,
    #rmd-root .rmd-navy .rmd-text-dark,
    #rmd-root .rmd-hero .rmd-text-dark {
        color: #0f2a56 !important;
    }
    #rmd-root .rmd-navy .rmd-glass,
    #rmd-root .rmd-sidebar .rmd-glass,
    #rmd-root .rmd-hero .rmd-glass {
        background-color: rgba(255, 255, 255, 0.14) !important;
        border-color: rgba(255, 255, 255, 0.24) !important;
        color: #ffffff !important;
        box-shadow: none !important;
    }
    #rmd-root .rmd-sidebar-btn {
        background-color: transparent !important;
        color: #e2eeff !important;
        border-color: transparent !important;
        box-shadow: none !important;
    }
    #rmd-root .rmd-sidebar-btn:hover {
        background-color: rgba(255, 255, 255, 0.12) !important;
        color: #ffffff !important;
    }
    #rmd-root .rmd-sidebar-btn.rmd-active {
        background-color: #2c5aa0 !important;
        color: #ffffff !important;
        box-shadow: 0 8px 18px rgba(0, 0, 0, 0.22) !important;
    }
    #rmd-root .rmd-sidebar-btn.rmd-subtle {
        background-color: rgba(255, 255, 255, 0.08) !important;
        border: 1px solid rgba(255, 255, 255, 0.15) !important;
        color: #dbeafe !important;
    }
    #rmd-root .rmd-sidebar-btn.rmd-subtle:hover {
        background-color: rgba(255, 255, 255, 0.16) !important;
        color: #ffffff !important;
    }
    #rmd-root .rmd-sidebar-divider {
        border-top: 1px solid rgba(255, 255, 255, 0.16) !important;
    }
    #rmd-root .rmd-btn-primary {
        background: linear-gradient(90deg, #1d63dc 0%, #0f48b5 100%) !important;
        color: #ffffff !important;
        border-color: transparent !important;
    }
    #rmd-root .rmd-btn-primary * {
        color: #ffffff !important;
    }
    #rmd-root .rmd-btn-amber {
        background-color: #fbbf24 !important;
        color: #0f2a56 !important;
        border-color: transparent !important;
    }
    #rmd-root .rmd-btn-amber * {
        color: #0f2a56 !important;
    }
    #rmd-root .rmd-btn-emerald {
        background-color: #10b981 !important;
        color: #ffffff !important;
        border-color: #10b981 !important;
    }
    #rmd-root .rmd-btn-blue {
        background-color: #2563eb !important;
        color: #ffffff !important;
        border-color: #2563eb !important;
    }
    #rmd-root .rmd-input-dark {
        background-color: rgba(255, 255, 255, 0.16) !important;
        border-color: rgba(255, 255, 255, 0.28) !important;
        color: #ffffff !important;
    }
    #rmd-root .rmd-input-dark::placeholder {
        color: #cbd5e1 !important;
    }
</style>

<div id="rmd-root" class="min-h-screen bg-[#f0f5fc] font-sans text-slate-800 pb-28 lg:pb-12"
     x-data="ramadanApp()"
     x-init="init()">

    <div class="max-w-[1400px] mx-auto lg:flex lg:gap-5 lg:p-4">

        {{-- ================================================= --}}
        {{-- SIDEBAR KIRI (NAVY #0f2a56) - DESKTOP              --}}
        {{-- ================================================= --}}
        <aside class="rmd-sidebar hidden lg:flex lg:flex-col lg:w-64 xl:w-72 shrink-0 text-white rounded-3xl overflow-hidden shadow-2xl sticky top-4 self-start min-h-[calc(100vh-2rem)]">
            <div class="p-5 flex items-center gap-3 border-b border-white/15">
                <div class="rmd-glass w-10 h-10 rounded-xl border flex items-center justify-center shrink-0">
                    <i class="ph-fill ph-moon-stars rmd-text-gold text-2xl"></i>
                </div>
                <div class="min-w-0">
                    <p class="font-black text-sm leading-tight truncate text-white">Jurnal Ramadhan</p>
                    <p class="text-[11px] rmd-text-sky font-semibold truncate">{{ optional($student)->name ?? 'Portal Siswa' }}</p>
                </div>
            </div>

            <div role="navigation" class="p-3 space-y-1.5 flex-1">
                <button type="button" @click="activeTab = 'hari_ini'"
                        :class="activeTab === 'hari_ini' ? 'rmd-active' : ''"
                        class="rmd-sidebar-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all text-left">
                    <i class="ph-fill ph-house text-lg"></i>
                    <span>Hari Ini</span>
                </button>
                <button type="button" @click="activeTab = 'jadwal'"
                        :class="activeTab === 'jadwal' ? 'rmd-active' : ''"
                        class="rmd-sidebar-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all text-left">
                    <i class="ph-fill ph-mosque text-lg"></i>
                    <span>Jadwal Salat</span>
                </button>
                <button type="button" @click="activeTab = 'kalender'"
                        :class="activeTab === 'kalender' ? 'rmd-active' : ''"
                        class="rmd-sidebar-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all text-left">
                    <i class="ph-fill ph-calendar-dots text-lg"></i>
                    <span>Kalender</span>
                </button>
                <button type="button" @click="activeTab = 'rekap'"
                        :class="activeTab === 'rekap' ? 'rmd-active' : ''"
                        class="rmd-sidebar-btn w-full flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-bold transition-all text-left">
                    <i class="ph-fill ph-chart-bar text-lg"></i>
                    <span>Rekap Saya</span>
                </button>

                <div class="my-4 rmd-sidebar-divider"></div>

                <a href="{{ route('ramadan.parent.index') }}"
                   class="rmd-sidebar-btn w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-bold transition-all">
                    <i class="ph-fill ph-users text-lg rmd-text-emerald"></i>
                    <span>Untuk Orang Tua</span>
                </a>
                <a href="{{ route('admin.ramadan.reports') }}"
                   class="rmd-sidebar-btn w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-bold transition-all">
                    <i class="ph-fill ph-graduation-cap text-lg rmd-text-amber"></i>
                    <span>Untuk Guru</span>
                </a>
                <a href="{{ route('admin.ramadan.reports', ['tab' => 'settings']) }}"
                   class="rmd-sidebar-btn w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-bold transition-all">
                    <i class="ph-fill ph-gear text-lg rmd-text-sky"></i>
                    <span>Untuk Admin</span>
                </a>

                <div class="pt-3 space-y-2">
                    <a href="{{ route('student.habits.dashboard') }}"
                       class="rmd-sidebar-btn rmd-subtle w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-xs font-bold transition-all">
                        <i class="ph-bold ph-sparkle text-base rmd-text-amber"></i>
                        <span>Sinkron 7 Kebiasaan</span>
                    </a>
                    <a href="{{ route('portal.show', $studentPortalId) }}?tab=ramadan_jurnal"
                       class="rmd-sidebar-btn w-full flex items-center gap-3 px-4 py-2.5 rounded-xl text-xs font-bold transition-all">
                        <i class="ph-bold ph-arrow-left text-base"></i>
                        <span>Kembali ke Portal</span>
                    </a>
                </div>
            </div>

            {{-- Footer Sidebar: Ilustrasi Masjid --}}
            <div class="p-4 pt-2 text-center relative overflow-hidden">
                <svg viewBox="0 0 220 90" class="w-full h-20 mx-auto opacity-90" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="178" cy="24" r="14" fill="#FDE68A" opacity="0.9"/>
                    <circle cx="184" cy="20" r="12" fill="#0d2650"/>
                    <path d="M0 90V72C25 70 40 60 55 58V44L61 36L67 44V58H80C80 42 96 28 110 24C124 28 140 42 140 58H153V44L159 36L165 44V58C180 60 198 70 220 72V90H0Z" fill="#1d4ed8" fill-opacity="0.55"/>
                    <path d="M88 90V64C88 50 98 40 110 36C122 40 132 50 132 64V90H88Z" fill="#0a1d3d"/>
                    <path d="M102 90V74C102 68 106 64 110 64C114 64 118 68 118 74V90H102Z" fill="#FDE68A" fill-opacity="0.7"/>
                    <circle cx="42" cy="20" r="2" fill="#FDE68A"/>
                    <circle cx="72" cy="14" r="1.5" fill="#FDE68A"/>
                    <circle cx="145" cy="16" r="1.8" fill="#FDE68A"/>
                </svg>
                <p class="font-black rmd-text-gold text-sm tracking-wide leading-tight mt-1">Marhaban Ya Ramadan</p>
                <p class="text-[11px] rmd-text-sky font-bold mt-0.5">{{ $setting->hijri_label ?? '1448 H / 2027 M' }}</p>
            </div>
        </aside>

        {{-- ================================================= --}}
        {{-- KONTEN UTAMA                                       --}}
        {{-- ================================================= --}}
        <main class="flex-1 min-w-0 p-3 sm:p-4 lg:p-0 space-y-5">

            {{-- TOP BAR MOBILE --}}
            <div class="lg:hidden rmd-navy flex items-center justify-between px-4 py-3 rounded-2xl shadow-lg">
                <a href="{{ route('portal.show', $studentPortalId) }}?tab=ramadan_jurnal" class="flex items-center gap-2 text-xs font-bold rmd-text-sky">
                    <i class="ph-bold ph-arrow-left text-base"></i>
                    <span>Portal</span>
                </a>
                <div class="text-center">
                    <p class="text-sm font-black leading-none text-white">Jurnal Ramadhan</p>
                    <p class="text-[10px] rmd-text-gold font-bold mt-0.5">{{ $setting->hijri_label ?? '1448 H / 2027 M' }}</p>
                </div>
                <a href="{{ route('ramadan.parent.index') }}" class="rmd-glass flex items-center gap-1 text-[11px] font-bold px-2.5 py-1.5 rounded-lg border">
                    <i class="ph-fill ph-users rmd-text-emerald"></i>
                    <span>Ortu</span>
                </a>
            </div>

            {{-- FLASH MESSAGES --}}
            @if(session('success'))
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-bold flex items-center gap-3 shadow-sm">
                    <i class="ph-fill ph-check-circle text-2xl text-emerald-500 shrink-0"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-bold flex items-center gap-3 shadow-sm">
                    <i class="ph-fill ph-warning-circle text-2xl text-rose-500 shrink-0"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            {{-- HERO BANNER ATAS --}}
            <div class="rmd-hero relative rounded-3xl overflow-hidden text-white p-5 sm:p-7 shadow-xl border border-white/20">
                <div class="absolute inset-0 pointer-events-none opacity-25">
                    <div class="absolute -top-10 left-1/3 w-64 h-64 bg-amber-300/40 rounded-full blur-3xl"></div>
                    <div class="absolute bottom-0 right-10 w-72 h-72 bg-sky-300/30 rounded-full blur-3xl"></div>
                </div>

                {{-- Siluet Masjid Dekoratif --}}
                <svg viewBox="0 0 500 130" class="hidden sm:block absolute right-0 bottom-0 h-full w-auto opacity-30 pointer-events-none" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="320" cy="30" r="18" fill="#FDE68A"/>
                    <circle cx="327" cy="25" r="15" fill="#1b4a8c"/>
                    <path d="M120 130V95C160 92 180 78 205 74V46L215 30L225 46V74H245C245 48 270 28 295 22C320 28 345 48 345 74H365V46L375 30L385 46V74C415 78 445 92 500 95V130H120Z" fill="#0f2a56"/>
                    <circle cx="170" cy="26" r="2.5" fill="#FDE68A"/>
                    <circle cx="250" cy="18" r="2" fill="#FDE68A"/>
                    <circle cx="420" cy="22" r="2.5" fill="#FDE68A"/>
                    <circle cx="455" cy="40" r="1.8" fill="#FDE68A"/>
                </svg>

                <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1.5 max-w-xl">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rmd-glass inline-flex items-center gap-1.5 px-3 py-1 rounded-full border text-[11px] font-black uppercase tracking-wider rmd-text-gold">
                                <i class="ph-fill ph-sparkle rmd-text-gold"></i>
                                @if($isRamadanEnded)
                                    Periode Ditutup Admin
                                @elseif($isBeforeRamadan)
                                    Persiapan {{ $setting->hijri_label }}
                                @else
                                    Ramadhan Hari ke-{{ $ramadanDay }}
                                @endif
                            </span>
                            <span class="rmd-glass text-xs font-bold px-3 py-1 rounded-full border">
                                <i class="ph-fill ph-star rmd-text-gold"></i> {{ number_format($recapSummary['points'] ?? 0) }} Poin
                            </span>
                        </div>
                        <h1 class="text-2xl sm:text-3xl font-black tracking-tight leading-tight text-white">
                            &ldquo;Ramadan, Saatnya <span class="rmd-text-gold">Menjadi Lebih Baik</span>&rdquo;
                        </h1>
                        <p class="text-xs sm:text-sm rmd-text-sky font-medium">
                            Yuk, catat setiap ibadahmu dengan semangat! Setiap catatan otomatis tersinkron ke 7 Kebiasaan Hebat.
                        </p>
                    </div>

                    <div class="hidden md:flex items-center gap-2 shrink-0">
                        <div class="rmd-glass px-4 py-3 rounded-2xl backdrop-blur-md border text-center">
                            <p class="text-[10px] font-bold uppercase tracking-widest rmd-text-gold">Tanggal</p>
                            <p class="text-sm font-black mt-0.5 text-white">{{ $currentDateObj->translatedFormat('D, d M Y') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- BANNER JIKA RAMADHAN DITUTUP ADMIN --}}
            @if($isRamadanEnded)
                <div class="bg-gradient-to-br from-amber-50 to-orange-50 rounded-3xl p-6 border border-amber-200 shadow-sm">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div>
                            <h2 class="text-lg sm:text-xl font-black text-slate-800">Alhamdulillah, Pengisian Jurnal Saat Ini Ditutup</h2>
                            <p class="text-xs sm:text-sm text-slate-600 mt-1">
                                Admin sedang menutup sementara atau telah mengakhiri periode pengisian. Kamu tetap dapat melihat <strong>Kalender</strong>, <strong>Rekap Saya</strong>, dan <strong>Jadwal Salat</strong>.
                            </p>
                        </div>
                        <a href="{{ route('ramadan.leaderboard') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#0f2a56] hover:bg-[#1a3f7e] text-white text-xs font-bold shrink-0">
                            <i class="ph-fill ph-trophy text-amber-300"></i> Peringkat Kebaikan
                        </a>
                    </div>
                    @if(isset($topStudents) && $topStudents->isNotEmpty())
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-4">
                            @foreach($topStudents as $idx => $top)
                                <div class="bg-white rounded-2xl p-3.5 border border-amber-200/70 flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl flex items-center justify-center font-black text-white {{ $idx === 0 ? 'bg-amber-500' : ($idx === 1 ? 'bg-sky-600' : 'bg-emerald-600') }}">
                                        #{{ $idx + 1 }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-slate-800 truncate">{{ $top->name }}</p>
                                        <p class="text-[11px] font-bold text-amber-600">{{ number_format($top->ramadan_points ?? 0) }} Poin</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif

            {{-- 4 KARTU KPI PASTEL --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                {{-- Hari Ini --}}
                <div class="rounded-2xl bg-[#eafbf1] border border-emerald-200/70 p-4 rmd-shadow rmd-card-hover">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-full bg-emerald-500 text-white flex items-center justify-center shrink-0 shadow-md shadow-emerald-500/25">
                            <i class="ph-fill ph-star text-xl"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xl sm:text-2xl font-black text-slate-800 leading-none">
                                <span x-text="liveDoneCount">{{ $kpiHariIni }}</span><span class="text-sm text-slate-400 font-bold"> / {{ $kpiTarget }}</span>
                            </p>
                            <p class="text-xs font-bold text-emerald-700 mt-1">Hari Ini</p>
                        </div>
                    </div>
                    <div class="mt-3 h-2 rounded-full bg-emerald-200/70 overflow-hidden">
                        <div class="h-full rounded-full bg-emerald-500 transition-all duration-300"
                             :style="'width: ' + Math.min(100, Math.round((liveDoneCount / {{ $kpiTarget }}) * 100)) + '%'"></div>
                    </div>
                </div>

                {{-- Salat 5 Waktu --}}
                <div class="rounded-2xl bg-[#eaf4ff] border border-sky-200/70 p-4 rmd-shadow rmd-card-hover">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-full bg-blue-600 text-white flex items-center justify-center shrink-0 shadow-md shadow-blue-600/25">
                            <i class="ph-fill ph-mosque text-xl"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xl sm:text-2xl font-black text-slate-800 leading-none">
                                <span x-text="livePrayerCount">{{ $kpiShalat }}</span><span class="text-sm text-slate-400 font-bold"> / 5</span>
                            </p>
                            <p class="text-xs font-bold text-blue-700 mt-1">Salat 5 Waktu</p>
                        </div>
                    </div>
                    <div class="mt-3 h-2 rounded-full bg-blue-200/70 overflow-hidden">
                        <div class="h-full rounded-full bg-blue-600 transition-all duration-300"
                             :style="'width: ' + Math.min(100, Math.round((livePrayerCount / 5) * 100)) + '%'"></div>
                    </div>
                </div>

                {{-- Tadarus --}}
                <div class="rounded-2xl bg-[#f3eefe] border border-purple-200/70 p-4 rmd-shadow rmd-card-hover">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-full bg-purple-600 text-white flex items-center justify-center shrink-0 shadow-md shadow-purple-600/25">
                            <i class="ph-fill ph-book-open-text text-xl"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xl sm:text-2xl font-black text-slate-800 leading-none">
                                <span x-text="tadarusSurah.trim() ? 1 : 0">{{ $kpiTadarus }}</span><span class="text-sm text-slate-400 font-bold"> / 1</span>
                            </p>
                            <p class="text-xs font-bold text-purple-700 mt-1">Tadarus</p>
                        </div>
                    </div>
                    <div class="mt-3 h-2 rounded-full bg-purple-200/70 overflow-hidden">
                        <div class="h-full rounded-full bg-purple-600 transition-all duration-300"
                             :style="'width: ' + (tadarusSurah.trim() ? 100 : 0) + '%'"></div>
                    </div>
                </div>

                {{-- Kebaikan --}}
                <div class="rounded-2xl bg-[#fff4e6] border border-orange-200/70 p-4 rmd-shadow rmd-card-hover">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-full bg-orange-500 text-white flex items-center justify-center shrink-0 shadow-md shadow-orange-500/25">
                            <i class="ph-fill ph-heart text-xl"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-xl sm:text-2xl font-black text-slate-800 leading-none">
                                <span x-text="liveGoodDeedsCount">{{ $kpiKebaikan }}</span>
                            </p>
                            <p class="text-xs font-bold text-orange-700 mt-1">Kebaikan</p>
                        </div>
                    </div>
                    <div class="mt-3 h-2 rounded-full bg-orange-200/70 overflow-hidden">
                        <div class="h-full rounded-full bg-orange-500 transition-all duration-300"
                             :style="'width: ' + Math.min(100, liveGoodDeedsCount * 33) + '%'"></div>
                    </div>
                </div>
            </div>

            {{-- ================================================= --}}
            {{-- TAB 1: HARI INI (2 KOLOM)                          --}}
            {{-- ================================================= --}}
            <div x-show="activeTab === 'hari_ini'" x-transition class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">

                {{-- KOLOM KIRI: CATATAN HARI INI --}}
                <div class="xl:col-span-7 bg-white rounded-3xl overflow-hidden border border-slate-200 rmd-shadow">
                    <div class="rmd-navy px-5 py-3.5 flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2.5">
                            <i class="ph-fill ph-clipboard-text text-xl rmd-text-gold"></i>
                            <h2 class="font-black text-base text-white">Catatan Hari Ini</h2>
                        </div>
                        <span class="rmd-glass px-3 py-1 rounded-full border text-[11px] font-bold">
                            <i class="ph-bold ph-calendar-blank mr-1"></i>
                            {{ $currentDateObj->translatedFormat('D, d M Y') }}
                        </span>
                    </div>

                    <form action="{{ route('student.ramadan.save') }}" method="POST" id="ramadanForm" @submit="isSaving = true" class="p-4 sm:p-5 space-y-3">
                        @csrf
                        <input type="hidden" name="date" value="{{ $today }}">
                        <input type="hidden" name="is_exempt" :value="isExempt ? 1 : 0">
                        <input type="hidden" name="exempt_reason" :value="exemptReason">

                        {{-- Banner Tidak Wajib Hari Ini --}}
                        <div x-show="isExempt" x-cloak class="p-4 rounded-2xl bg-amber-50 border border-amber-300 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="flex items-start gap-3">
                                <div class="w-9 h-9 rounded-full bg-amber-500 text-white flex items-center justify-center shrink-0">
                                    <i class="ph-bold ph-prohibit text-lg"></i>
                                </div>
                                <div>
                                    <p class="text-sm font-black text-amber-900">Status: Tidak Wajib Hari Ini</p>
                                    <p class="text-xs text-amber-800">Alasan: <span class="font-bold" x-text="exemptReason || 'Uzur Syar\'i / Berhalangan'"></span>. Puasa &amp; salat wajib dinonaktifkan serta tersinkron ke Jurnal Kebiasaan.</p>
                                </div>
                            </div>
                            <button type="button" @click="isExempt = false; exemptReason = ''" class="px-3 py-1.5 rounded-xl bg-white border border-amber-300 text-amber-800 text-xs font-bold hover:bg-amber-100 shrink-0">
                                Batalkan
                            </button>
                        </div>

                        {{-- 1. PUASA --}}
                        <label class="flex items-center justify-between gap-3 p-3.5 rounded-2xl border transition-all cursor-pointer"
                               :class="isExempt ? 'opacity-50 pointer-events-none bg-slate-50 border-slate-200' : (isFasting ? 'bg-emerald-50/70 border-emerald-200' : 'bg-slate-50/70 border-slate-200 hover:border-sky-300')">
                            <input type="checkbox" name="is_fasting" value="1" x-model="isFasting" class="sr-only">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-10 h-10 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                                    <i class="ph-fill ph-fork-knife text-xl"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="font-bold text-sm text-slate-800">Puasa</p>
                                    <p class="text-[11px] text-slate-500 font-semibold">+{{ $setting->point_fasting }} poin</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <span class="w-7 h-7 rounded-full flex items-center justify-center border transition-all"
                                      :class="isFasting && !isExempt ? 'bg-emerald-500 border-emerald-500 text-white' : 'bg-white border-slate-300 text-transparent'">
                                    <i class="ph-bold ph-check text-sm"></i>
                                </span>
                                <span class="text-xs font-bold w-24 text-right"
                                      :class="isFasting && !isExempt ? 'text-emerald-700' : 'text-slate-400'"
                                      x-text="isFasting && !isExempt ? 'Sudah dilakukan' : 'Catat sekarang'"></span>
                            </div>
                        </label>

                        {{-- 2. SALAT 5 WAKTU (Pilihan Jamaah / Sendiri) --}}
                        <div class="space-y-2" :class="isExempt ? 'opacity-50 pointer-events-none' : ''">
                            @foreach($prayerLabels as $pKey => $pMeta)
                                <div class="p-3 rounded-2xl border transition-all"
                                     :class="prayerModes['{{ $pKey }}'] !== 'none' ? 'bg-emerald-50/50 border-emerald-200' : 'bg-slate-50/60 border-slate-200'">
                                    <input type="hidden" name="prayer_mode_{{ $pKey }}" :value="prayerModes['{{ $pKey }}']">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <div class="w-10 h-10 rounded-full {{ $pMeta['color'] }} flex items-center justify-center shrink-0">
                                                <i class="ph-fill {{ $pMeta['icon'] }} text-xl"></i>
                                            </div>
                                            <div class="min-w-0">
                                                <p class="font-bold text-sm text-slate-800 flex flex-wrap items-center gap-1.5">
                                                    <span>{{ $pMeta['label'] }}</span>
                                                    <span x-show="prayerModes['{{ $pKey }}'] === 'jamaah'" x-cloak class="text-emerald-700 font-extrabold">(Jamaah)</span>
                                                    <span x-show="prayerModes['{{ $pKey }}'] === 'sendiri'" x-cloak class="text-blue-700 font-extrabold">(Sendiri)</span>
                                                    @if($pKey === 'dzuhur' && !empty($schoolDzuhur))
                                                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-sky-100 text-sky-700 border border-sky-200">Hadir Sekolah</span>
                                                    @endif
                                                </p>
                                                <p class="text-[11px] text-slate-500 font-semibold">
                                                    Jamaah +{{ $setting->point_prayer_jamaah }} • Sendiri +{{ $setting->point_prayer_alone }}
                                                </p>
                                            </div>
                                        </div>

                                        <div class="flex items-center gap-1.5 shrink-0">
                                            <button type="button" @click="prayerModes['{{ $pKey }}'] = 'jamaah'"
                                                    :class="prayerModes['{{ $pKey }}'] === 'jamaah' ? 'rmd-btn-emerald shadow-sm' : 'bg-white text-slate-600 border-slate-300 hover:border-emerald-400'"
                                                    class="px-2.5 py-1.5 rounded-xl border text-[11px] font-bold transition">
                                                Jamaah
                                            </button>
                                            <button type="button" @click="prayerModes['{{ $pKey }}'] = 'sendiri'"
                                                    :class="prayerModes['{{ $pKey }}'] === 'sendiri' ? 'rmd-btn-blue shadow-sm' : 'bg-white text-slate-600 border-slate-300 hover:border-blue-400'"
                                                    class="px-2.5 py-1.5 rounded-xl border text-[11px] font-bold transition">
                                                Sendiri
                                            </button>
                                            <button type="button" @click="prayerModes['{{ $pKey }}'] = 'none'"
                                                    :class="prayerModes['{{ $pKey }}'] === 'none' ? 'bg-slate-200 text-slate-700 border-slate-300' : 'bg-white text-slate-400 border-slate-200 hover:text-rose-500'"
                                                    class="px-2 py-1.5 rounded-xl border text-[11px] font-bold transition" title="Belum dilaksanakan">
                                                <i class="ph-bold ph-x"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- 3. IBADAH SUNNAH --}}
                        <div class="p-3.5 rounded-2xl border border-slate-200 bg-slate-50/60 space-y-2.5">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-9 h-9 rounded-full bg-teal-100 text-teal-600 flex items-center justify-center">
                                        <i class="ph-fill ph-hands-praying text-lg"></i>
                                    </div>
                                    <span class="font-bold text-sm text-slate-800">Salat Sunnah</span>
                                </div>
                                @if(!empty($schoolDhuha))
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-sky-100 text-sky-700 border border-sky-200">Dhuha Hadir Sekolah</span>
                                @endif
                            </div>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
                                @foreach($sunnahItems as $sKey => $sMeta)
                                    @php
                                        $sChecked = !empty($existingSunnahs[$sKey]) || ($sKey === 'dhuha' && !empty($schoolDhuha) && empty($existingLog->is_exempt));
                                    @endphp
                                    <label class="flex items-center justify-between gap-2 px-3 py-2 rounded-xl border bg-white cursor-pointer transition"
                                           :class="sunnah['{{ $sKey }}'] ? 'border-emerald-400 bg-emerald-50 text-emerald-800' : 'border-slate-200 text-slate-600'">
                                        <input type="checkbox" name="sunnah_{{ $sKey }}" value="1" x-model="sunnah['{{ $sKey }}']" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                        <span class="text-xs font-bold truncate">{{ $sMeta['label'] }}</span>
                                        <span class="text-[10px] font-bold text-slate-400">+{{ $sMeta['pts'] }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        {{-- 4. TADARUS AL-QUR'AN --}}
                        <div class="rounded-2xl border transition-all overflow-hidden"
                             :class="tadarusSurah.trim() ? 'bg-purple-50/50 border-purple-200' : 'bg-slate-50/60 border-slate-200'">
                            <button type="button" @click="openSection = (openSection === 'tadarus' ? '' : 'tadarus')"
                                    class="w-full p-3.5 flex items-center justify-between gap-3 text-left">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-10 h-10 rounded-full bg-purple-100 text-purple-600 flex items-center justify-center shrink-0">
                                        <i class="ph-fill ph-book-open-text text-xl"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-bold text-sm text-slate-800">Tadarus Al-Qur&rsquo;an</p>
                                        <p class="text-[11px] text-slate-500 font-semibold truncate"
                                           x-text="tadarusSurah.trim() ? (tadarusSurah + (tadarusAyah ? ' Ayat ' + tadarusAyah : '')) : 'Klik untuk catat surah & ayat (+{{ $setting->point_tadarus }} poin)'"></p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <span class="w-7 h-7 rounded-full flex items-center justify-center border"
                                          :class="tadarusSurah.trim() ? 'bg-emerald-500 border-emerald-500 text-white' : 'bg-white border-slate-300 text-transparent'">
                                        <i class="ph-bold ph-check text-sm"></i>
                                    </span>
                                    <i class="ph-bold text-slate-400" :class="openSection === 'tadarus' ? 'ph-caret-up' : 'ph-caret-down'"></i>
                                </div>
                            </button>
                            <div x-show="openSection === 'tadarus'" x-cloak class="px-3.5 pb-4 pt-1 border-t border-slate-200/70 grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                                <div>
                                    <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Nama Surah</label>
                                    <input type="text" name="tadarus_surah" x-model="tadarusSurah" placeholder="Misal: Al-Baqarah"
                                           class="w-full rounded-xl border-slate-300 text-xs font-semibold py-2 px-3 focus:ring-purple-500 focus:border-purple-500">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Sampai Ayat</label>
                                    <input type="number" name="tadarus_ayah" value="{{ old('tadarus_ayah', optional($existingLog)->tadarus_ayah) }}" x-model="tadarusAyah" placeholder="Misal: 25"
                                           class="w-full rounded-xl border-slate-300 text-xs font-semibold py-2 px-3 focus:ring-purple-500 focus:border-purple-500">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Murojaah (Opsional)</label>
                                    <input type="text" name="murojaah_surah" value="{{ old('murojaah_surah', optional($existingLog)->murojaah_surah) }}" placeholder="Misal: Juz 30"
                                           class="w-full rounded-xl border-slate-300 text-xs font-semibold py-2 px-3 focus:ring-purple-500 focus:border-purple-500">
                                </div>
                            </div>
                        </div>

                        {{-- 5. SEDEKAH / KEBAIKAN --}}
                        <div class="rounded-2xl border transition-all overflow-hidden"
                             :class="liveGoodDeedsCount > 0 ? 'bg-orange-50/50 border-orange-200' : 'bg-slate-50/60 border-slate-200'">
                            <button type="button" @click="openSection = (openSection === 'kebaikan' ? '' : 'kebaikan')"
                                    class="w-full p-3.5 flex items-center justify-between gap-3 text-left">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-10 h-10 rounded-full bg-orange-100 text-orange-500 flex items-center justify-center shrink-0">
                                        <i class="ph-fill ph-heart text-xl"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-bold text-sm text-slate-800">Sedekah / Kebaikan</p>
                                        <p class="text-[11px] text-slate-500 font-semibold"
                                           x-text="liveGoodDeedsCount > 0 ? liveGoodDeedsCount + ' kebaikan dicatat' : 'Klik untuk catat kebaikan (+{{ $setting->point_sedekah }} poin)'"></p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <span class="w-7 h-7 rounded-full flex items-center justify-center border"
                                          :class="liveGoodDeedsCount > 0 ? 'bg-emerald-500 border-emerald-500 text-white' : 'bg-white border-slate-300 text-transparent'">
                                        <i class="ph-bold ph-check text-sm"></i>
                                    </span>
                                    <i class="ph-bold text-slate-400" :class="openSection === 'kebaikan' ? 'ph-caret-up' : 'ph-caret-down'"></i>
                                </div>
                            </button>
                            <div x-show="openSection === 'kebaikan'" x-cloak class="px-3.5 pb-4 pt-2 border-t border-slate-200/70 space-y-2.5">
                                <div class="flex flex-wrap gap-2">
                                    @foreach($defaultGoodDeedOptions as $deed)
                                        <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border text-xs font-bold cursor-pointer bg-white transition"
                                               :class="goodDeeds.includes(@js($deed)) ? 'border-orange-400 bg-orange-50 text-orange-800' : 'border-slate-200 text-slate-600'">
                                            <input type="checkbox" name="good_deeds[]" value="{{ $deed }}" x-model="goodDeeds" class="rounded border-slate-300 text-orange-500 focus:ring-orange-400">
                                            <span>{{ $deed }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                <div>
                                    <input type="text" name="good_deed_note" x-model="goodDeedNote" placeholder="Kebaikan lainnya (opsional)..."
                                           class="w-full rounded-xl border-slate-300 text-xs font-semibold py-2 px-3 focus:ring-orange-400 focus:border-orange-400">
                                </div>
                            </div>
                        </div>

                        {{-- 6. KEGIATAN SEKOLAH & KULTUM / JUMAT --}}
                        <div class="rounded-2xl border transition-all overflow-hidden"
                             :class="liveSchoolActCount > 0 ? 'bg-indigo-50/50 border-indigo-200' : 'bg-slate-50/60 border-slate-200'">
                            <button type="button" @click="openSection = (openSection === 'sekolah' ? '' : 'sekolah')"
                                    class="w-full p-3.5 flex items-center justify-between gap-3 text-left">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-10 h-10 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center shrink-0">
                                        <i class="ph-fill ph-bank text-xl"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-bold text-sm text-slate-800">Kegiatan Sekolah &amp; Kultum</p>
                                        <p class="text-[11px] text-slate-500 font-semibold"
                                           x-text="liveSchoolActCount > 0 ? liveSchoolActCount + ' kegiatan dicatat' : 'Pesantren kilat, tadarus pagi, kultum (+{{ $setting->point_school_activity }} poin)'"></p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    <span class="w-7 h-7 rounded-full flex items-center justify-center border"
                                          :class="liveSchoolActCount > 0 ? 'bg-emerald-500 border-emerald-500 text-white' : 'bg-white border-slate-300 text-transparent'">
                                        <i class="ph-bold ph-check text-sm"></i>
                                    </span>
                                    <i class="ph-bold text-slate-400" :class="openSection === 'sekolah' ? 'ph-caret-up' : 'ph-caret-down'"></i>
                                </div>
                            </button>
                            <div x-show="openSection === 'sekolah'" x-cloak class="px-3.5 pb-4 pt-2 border-t border-slate-200/70 space-y-3">
                                <div class="flex flex-wrap gap-2">
                                    @foreach($defaultSchoolActOptions as $act)
                                        <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl border text-xs font-bold cursor-pointer bg-white transition"
                                               :class="schoolActivities.includes(@js($act)) ? 'border-indigo-400 bg-indigo-50 text-indigo-800' : 'border-slate-200 text-slate-600'">
                                            <input type="checkbox" name="school_activities[]" value="{{ $act }}" x-model="schoolActivities" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                            <span>{{ $act }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                <input type="text" name="school_activity_note" x-model="schoolActivityNote" placeholder="Kegiatan sekolah lainnya (opsional)..."
                                       class="w-full rounded-xl border-slate-300 text-xs font-semibold py-2 px-3 focus:ring-indigo-500 focus:border-indigo-500">

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-2 border-t border-slate-200/70">
                                    <div>
                                        <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Penceramah Kultum (Opsional)</label>
                                        <input type="text" name="kultum_penceramah" value="{{ old('kultum_penceramah', optional($existingLog)->kultum_penceramah) }}" placeholder="Nama penceramah"
                                               class="w-full rounded-xl border-slate-300 text-xs font-semibold py-2 px-3">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold uppercase text-slate-500 mb-1">Ringkasan Kultum (+{{ $setting->point_kultum }} poin)</label>
                                        <input type="text" name="kultum_summary" value="{{ old('kultum_summary', optional($existingLog)->kultum_summary) }}" placeholder="Poin penting ceramah"
                                               class="w-full rounded-xl border-slate-300 text-xs font-semibold py-2 px-3">
                                    </div>
                                </div>

                                @if($isFriday)
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-2 border-t border-emerald-200">
                                        <div>
                                            <label class="block text-[10px] font-bold uppercase text-emerald-700 mb-1">Khotib Jumat (+{{ $setting->point_friday }} poin)</label>
                                            <input type="text" name="friday_khotib" value="{{ old('friday_khotib', optional($existingLog)->friday_khotib) }}" placeholder="Nama khotib"
                                                   class="w-full rounded-xl border-emerald-300 text-xs font-semibold py-2 px-3">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold uppercase text-emerald-700 mb-1">Ringkasan Khutbah Jumat</label>
                                            <input type="text" name="friday_summary" value="{{ old('friday_summary', optional($existingLog)->friday_summary) }}" placeholder="Intisari khutbah"
                                                   class="w-full rounded-xl border-emerald-300 text-xs font-semibold py-2 px-3">
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- TOMBOL BAWAH: TIDAK WAJIB HARI INI & SIMPAN CATATAN --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-3 border-t border-slate-200">
                            <button type="button" @click="exemptModalOpen = true" {{ !$canFill ? 'disabled' : '' }}
                                    class="w-full py-3 px-4 rounded-xl border-2 border-slate-300 hover:border-amber-400 bg-white hover:bg-amber-50 disabled:opacity-50 text-slate-700 font-bold text-xs sm:text-sm flex items-center justify-center gap-2 transition">
                                <i class="ph-bold ph-prohibit text-base text-slate-500"></i>
                                <span>Tidak Wajib Hari Ini</span>
                            </button>

                            <button type="submit" {{ !$canFill ? 'disabled' : '' }} :disabled="isSaving"
                                    class="rmd-btn-primary w-full py-3 px-4 rounded-xl disabled:opacity-50 font-bold text-xs sm:text-sm shadow-lg shadow-blue-600/25 flex items-center justify-center gap-2 transition active:scale-[0.99]">
                                <i class="ph-bold" :class="isSaving ? 'ph-spinner animate-spin' : 'ph-check'"></i>
                                <span x-text="isSaving ? 'Menyimpan...' : 'Simpan Catatan'"></span>
                            </button>
                        </div>

                        {{-- Status Paraf Orang Tua Hari Ini --}}
                        @if($existingLog && $existingLog->parent_signed_at)
                            <div class="mt-2 p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 flex items-center justify-between gap-3">
                                <div class="text-xs">
                                    <p class="font-black text-emerald-800"><i class="ph-fill ph-seal-check mr-1"></i> Sudah Diparaf Orang Tua ({{ $existingLog->parent_name }})</p>
                                    @if($existingLog->parent_note)
                                        <p class="text-emerald-700 mt-0.5 italic">&ldquo;{{ $existingLog->parent_note }}&rdquo;</p>
                                    @endif
                                </div>
                                @if($existingLog->parent_signature)
                                    <img src="{{ $existingLog->parent_signature }}" alt="Tanda tangan orang tua" class="h-10 bg-white rounded-lg border border-emerald-200 px-2 py-0.5">
                                @endif
                            </div>
                        @endif
                    </form>
                </div>

                {{-- KOLOM KANAN: JADWAL SALAT HARI INI --}}
                <div class="xl:col-span-5 bg-white rounded-3xl overflow-hidden border border-slate-200 rmd-shadow">
                    <div class="rmd-navy px-5 py-3.5 flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <i class="ph-fill ph-mosque text-xl rmd-text-gold"></i>
                            <h2 class="font-black text-base text-white">Jadwal Salat Hari Ini</h2>
                        </div>
                        <button type="button" @click="detectLocation()" class="rmd-glass px-2.5 py-1 rounded-full border text-[11px] font-bold flex items-center gap-1">
                            <i class="ph-fill ph-map-pin rmd-text-gold"></i>
                            <span x-text="locationLabel"></span>
                        </button>
                    </div>

                    <div class="p-4 sm:p-5">
                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-center">
                            {{-- Daftar Waktu Salat --}}
                            <div class="sm:col-span-7 space-y-1.5">
                                <template x-for="item in prayerSchedule" :key="item.key">
                                    <div class="flex items-center justify-between px-3.5 py-2.5 rounded-xl border transition-all"
                                         :class="nextPrayerKey === item.key ? 'bg-[#e6f0ff] border-blue-300 text-blue-900 font-black shadow-sm' : 'bg-slate-50/70 border-slate-100 text-slate-700 font-semibold'">
                                        <div class="flex items-center gap-2.5 text-sm">
                                            <i class="ph-fill text-base" :class="[item.icon, nextPrayerKey === item.key ? 'text-blue-600' : 'text-[#0f2a56]']"></i>
                                            <span x-text="item.name"></span>
                                        </div>
                                        <div class="flex items-center gap-1.5 font-mono text-sm">
                                            <span x-text="item.time"></span>
                                            <i x-show="nextPrayerKey === item.key" class="ph-bold ph-caret-right text-blue-600 text-xs"></i>
                                        </div>
                                    </div>
                                </template>
                                <p x-show="scheduleError" x-cloak class="text-[11px] text-rose-500 font-semibold pt-1" x-text="scheduleError"></p>
                            </div>

                            {{-- Motivasi & Ilustrasi Karakter --}}
                            <div class="sm:col-span-5 flex flex-col items-center justify-center text-center bg-gradient-to-b from-sky-50 to-blue-50/60 rounded-2xl p-4 border border-sky-100">
                                <div class="bg-white rounded-2xl px-3.5 py-2 shadow-sm border border-sky-200/80 text-xs font-black text-[#0f2a56] mb-3 relative">
                                    Ayo tepat waktu shalatnya!
                                    <span class="block text-[10px] font-bold text-blue-600 mt-0.5" x-text="nextCountdownLabel"></span>
                                </div>
                                <svg viewBox="0 0 120 120" class="w-28 h-28" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <circle cx="60" cy="60" r="52" fill="#dbeafe"/>
                                    <path d="M22 106C28 84 44 76 60 76C76 76 92 84 98 106" fill="#ffffff" stroke="#1e3a8a" stroke-width="2"/>
                                    <circle cx="60" cy="52" r="21" fill="#fde6d2"/>
                                    <path d="M39 46C39 32 48 24 60 24C72 24 81 32 81 46H39Z" fill="#0f2a56"/>
                                    <rect x="38" y="42" width="44" height="5" rx="2.5" fill="#1d4ed8"/>
                                    <circle cx="52" cy="53" r="2.2" fill="#1e293b"/>
                                    <circle cx="68" cy="53" r="2.2" fill="#1e293b"/>
                                    <path d="M53 62C56 66 64 66 67 62" stroke="#b45309" stroke-width="2.2" stroke-linecap="round"/>
                                    <circle cx="47" cy="58" r="2.8" fill="#fca5a5" opacity="0.6"/>
                                    <circle cx="73" cy="58" r="2.8" fill="#fca5a5" opacity="0.6"/>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ================================================= --}}
            {{-- TAB 2: JADWAL SALAT LENGKAP                        --}}
            {{-- ================================================= --}}
            <div x-show="activeTab === 'jadwal'" x-cloak x-transition class="bg-white rounded-3xl border border-slate-200 rmd-shadow overflow-hidden">
                <div class="rmd-navy px-6 py-4 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="font-black text-lg text-white">Jadwal Salat &amp; Imsakiyah</h2>
                        <p class="text-xs rmd-text-sky">Wilayah: <span class="font-bold text-white" x-text="locationLabel"></span> (Standar Kemenag RI)</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <input type="text" x-model="manualCity" @keydown.enter.prevent="fetchByCity(manualCity)" placeholder="Cari kota..."
                               class="rmd-input-dark rounded-xl border text-xs font-bold px-3 py-2 focus:ring-amber-300 focus:border-amber-300">
                        <button type="button" @click="fetchByCity(manualCity)" class="rmd-btn-amber px-3.5 py-2 rounded-xl text-xs font-black">
                            Cari
                        </button>
                        <button type="button" @click="detectLocation()" class="rmd-glass px-3 py-2 rounded-xl border text-xs font-bold">
                            <i class="ph-bold ph-crosshair"></i> GPS
                        </button>
                    </div>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
                        <template x-for="item in prayerSchedule" :key="item.key">
                            <div class="p-5 rounded-2xl border text-center transition"
                                 :class="nextPrayerKey === item.key ? 'bg-blue-600 text-white border-blue-600 shadow-lg' : 'bg-slate-50 text-slate-800 border-slate-200'">
                                <i class="ph-fill text-3xl mb-2" :class="[item.icon, nextPrayerKey === item.key ? 'text-amber-300' : 'text-[#0f2a56]']"></i>
                                <p class="text-xs font-bold uppercase tracking-wider opacity-80" x-text="item.name"></p>
                                <p class="text-2xl font-black font-mono mt-1" x-text="item.time"></p>
                            </div>
                        </template>
                    </div>
                    <p class="text-center text-xs font-bold text-slate-500 mt-5" x-text="nextCountdownLabel"></p>
                </div>
            </div>

            {{-- ================================================= --}}
            {{-- TAB 3: KALENDER RAMADHAN                           --}}
            {{-- ================================================= --}}
            <div x-show="activeTab === 'kalender'" x-cloak x-transition class="bg-white rounded-3xl border border-slate-200 rmd-shadow overflow-hidden">
                <div class="rmd-navy px-6 py-4 flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="font-black text-lg text-white">Kalender Ibadah Ramadhan</h2>
                        <p class="text-xs rmd-text-sky">Mulai {{ Carbon::parse($startDate)->translatedFormat('d F Y') }} • {{ $totalRamadanDays }} hari</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 text-[11px] font-bold">
                        <span class="rmd-glass px-2.5 py-1 rounded-full border rmd-text-emerald">Lengkap</span>
                        <span class="rmd-glass px-2.5 py-1 rounded-full border rmd-text-sky">Terisi</span>
                        <span class="rmd-glass px-2.5 py-1 rounded-full border rmd-text-gold">Uzur</span>
                    </div>
                </div>
                <div class="p-5 sm:p-6">
                    <div class="grid grid-cols-3 sm:grid-cols-5 md:grid-cols-6 gap-3">
                        @for($d = 1; $d <= $totalRamadanDays; $d++)
                            @php
                                $cellDate = Carbon::parse($startDate, 'Asia/Jakarta')->addDays($d - 1);
                                $cellDateStr = $cellDate->toDateString();
                                $cellLog = $logsByDate->get($cellDateStr);
                                $isTodayCell = $cellDateStr === $today;
                                $prayerCountCell = $cellLog && is_array($cellLog->prayers) ? count(array_filter($cellLog->prayers)) : 0;

                                if ($cellLog && $cellLog->is_exempt) {
                                    $cellClass = 'bg-amber-50 border-amber-300 text-amber-900';
                                    $statusText = 'Uzur';
                                } elseif ($cellLog && $prayerCountCell === 5 && $cellLog->is_fasting) {
                                    $cellClass = 'bg-emerald-50 border-emerald-300 text-emerald-900';
                                    $statusText = 'Lengkap';
                                } elseif ($cellLog) {
                                    $cellClass = 'bg-sky-50 border-sky-300 text-sky-900';
                                    $statusText = $prayerCountCell . '/5 Salat';
                                } else {
                                    $cellClass = 'bg-slate-50 border-slate-200 text-slate-500';
                                    $statusText = 'Belum';
                                }
                            @endphp
                            <div class="rounded-2xl border p-3 text-center relative {{ $cellClass }} {{ $isTodayCell ? 'ring-2 ring-blue-600 ring-offset-1' : '' }}">
                                @if($cellLog && $cellLog->parent_signed_at)
                                    <span class="absolute top-1.5 right-1.5 text-emerald-600" title="Sudah diparaf orang tua">
                                        <i class="ph-fill ph-seal-check text-sm"></i>
                                    </span>
                                @endif
                                <p class="text-[10px] font-bold uppercase opacity-75">Hari {{ $d }}</p>
                                <p class="text-sm font-black mt-0.5">{{ $cellDate->translatedFormat('d M') }}</p>
                                <p class="text-[10px] font-bold mt-1">{{ $statusText }}</p>
                            </div>
                        @endfor
                    </div>
                </div>
            </div>

            {{-- ================================================= --}}
            {{-- TAB 4: REKAP SAYA & BOBOT POIN                     --}}
            {{-- ================================================= --}}
            <div x-show="activeTab === 'rekap'" x-cloak x-transition class="space-y-5">
                <div class="bg-white rounded-3xl border border-slate-200 rmd-shadow overflow-hidden">
                    <div class="rmd-navy px-6 py-4 flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="font-black text-lg text-white">Rekap Ibadah Saya</h2>
                            <p class="text-xs rmd-text-sky">Total poin saat ini: <strong class="rmd-text-gold">{{ number_format($recapSummary['points']) }} Poin</strong></p>
                        </div>
                        <a href="{{ route('ramadan.leaderboard') }}" class="rmd-btn-amber px-4 py-2 rounded-xl text-xs font-black flex items-center gap-1.5">
                            <i class="ph-fill ph-trophy"></i> Leaderboard
                        </a>
                    </div>
                    <div class="p-5 sm:p-6 grid grid-cols-2 sm:grid-cols-4 gap-3">
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                            <p class="text-[11px] font-bold text-slate-500">Hari Mengisi</p>
                            <p class="text-2xl font-black text-slate-800 mt-1">{{ $recapSummary['total_days'] }}</p>
                        </div>
                        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200">
                            <p class="text-[11px] font-bold text-emerald-700">Puasa</p>
                            <p class="text-2xl font-black text-emerald-800 mt-1">{{ $recapSummary['total_fasting'] }} <span class="text-xs">hr</span></p>
                        </div>
                        <div class="p-4 rounded-2xl bg-blue-50 border border-blue-200">
                            <p class="text-[11px] font-bold text-blue-700">Salat (Jamaah / Sendiri)</p>
                            <p class="text-2xl font-black text-blue-800 mt-1">{{ $recapSummary['total_prayer_jamaah'] }}<span class="text-sm text-blue-500"> / {{ $recapSummary['total_prayer_alone'] }}</span></p>
                        </div>
                        <div class="p-4 rounded-2xl bg-purple-50 border border-purple-200">
                            <p class="text-[11px] font-bold text-purple-700">Tadarus</p>
                            <p class="text-2xl font-black text-purple-800 mt-1">{{ $recapSummary['total_tadarus'] }} <span class="text-xs">hr</span></p>
                        </div>
                        <div class="p-4 rounded-2xl bg-orange-50 border border-orange-200">
                            <p class="text-[11px] font-bold text-orange-700">Kebaikan</p>
                            <p class="text-2xl font-black text-orange-800 mt-1">{{ $recapSummary['total_good_deeds'] }}</p>
                        </div>
                        <div class="p-4 rounded-2xl bg-indigo-50 border border-indigo-200">
                            <p class="text-[11px] font-bold text-indigo-700">Kegiatan Sekolah</p>
                            <p class="text-2xl font-black text-indigo-800 mt-1">{{ $recapSummary['total_school_activities'] }}</p>
                        </div>
                        <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200">
                            <p class="text-[11px] font-bold text-amber-700">Tidak Wajib / Uzur</p>
                            <p class="text-2xl font-black text-amber-800 mt-1">{{ $recapSummary['total_exempt'] }} <span class="text-xs">hr</span></p>
                        </div>
                        <div class="p-4 rounded-2xl bg-teal-50 border border-teal-200">
                            <p class="text-[11px] font-bold text-teal-700">Paraf Orang Tua</p>
                            <p class="text-2xl font-black text-teal-800 mt-1">{{ $recapSummary['total_parent_signed'] }} <span class="text-xs">hr</span></p>
                        </div>
                    </div>
                </div>

                {{-- Daftar Aturan Poin (Diatur Admin) --}}
                <div class="bg-white rounded-3xl border border-slate-200 rmd-shadow p-5 sm:p-6">
                    <h3 class="font-black text-sm text-[#0f2a56] mb-3 flex items-center gap-2">
                        <i class="ph-fill ph-medal text-amber-500"></i> Bobot Poin Ramadhan (Diatur Admin)
                    </h3>
                    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-6 gap-2.5 text-xs">
                        <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200 flex justify-between"><span class="font-semibold text-slate-600">Puasa</span><strong class="text-blue-700">+{{ $setting->point_fasting }}</strong></div>
                        <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200 flex justify-between"><span class="font-semibold text-slate-600">Jamaah</span><strong class="text-blue-700">+{{ $setting->point_prayer_jamaah }}</strong></div>
                        <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200 flex justify-between"><span class="font-semibold text-slate-600">Sendiri</span><strong class="text-blue-700">+{{ $setting->point_prayer_alone }}</strong></div>
                        <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200 flex justify-between"><span class="font-semibold text-slate-600">Tarawih</span><strong class="text-blue-700">+{{ $setting->point_tarawih }}</strong></div>
                        <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200 flex justify-between"><span class="font-semibold text-slate-600">Tadarus</span><strong class="text-blue-700">+{{ $setting->point_tadarus }}</strong></div>
                        <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200 flex justify-between"><span class="font-semibold text-slate-600">Kebaikan</span><strong class="text-blue-700">+{{ $setting->point_sedekah }}</strong></div>
                        <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200 flex justify-between"><span class="font-semibold text-slate-600">Keg. Sekolah</span><strong class="text-blue-700">+{{ $setting->point_school_activity }}</strong></div>
                        <div class="p-2.5 rounded-xl bg-slate-50 border border-slate-200 flex justify-between"><span class="font-semibold text-slate-600">Paraf Ortu</span><strong class="text-blue-700">+{{ $setting->point_parent_verified }}</strong></div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    {{-- BOTTOM NAV MOBILE --}}
    <div role="navigation" class="rmd-navy lg:hidden fixed bottom-0 inset-x-0 z-40 border-t border-white/15 px-2 py-2 grid grid-cols-4 gap-1 shadow-2xl">
        <button type="button" @click="activeTab = 'hari_ini'" :class="activeTab === 'hari_ini' ? 'rmd-active' : ''" class="rmd-sidebar-btn flex flex-col items-center py-1.5 rounded-xl text-[10px] font-bold">
            <i class="ph-fill ph-house text-lg"></i><span>Hari Ini</span>
        </button>
        <button type="button" @click="activeTab = 'jadwal'" :class="activeTab === 'jadwal' ? 'rmd-active' : ''" class="rmd-sidebar-btn flex flex-col items-center py-1.5 rounded-xl text-[10px] font-bold">
            <i class="ph-fill ph-mosque text-lg"></i><span>Jadwal</span>
        </button>
        <button type="button" @click="activeTab = 'kalender'" :class="activeTab === 'kalender' ? 'rmd-active' : ''" class="rmd-sidebar-btn flex flex-col items-center py-1.5 rounded-xl text-[10px] font-bold">
            <i class="ph-fill ph-calendar-dots text-lg"></i><span>Kalender</span>
        </button>
        <button type="button" @click="activeTab = 'rekap'" :class="activeTab === 'rekap' ? 'rmd-active' : ''" class="rmd-sidebar-btn flex flex-col items-center py-1.5 rounded-xl text-[10px] font-bold">
            <i class="ph-fill ph-chart-bar text-lg"></i><span>Rekap</span>
        </button>
    </div>

    {{-- MODAL TIDAK WAJIB HARI INI --}}
    <div x-show="exemptModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
        <div @click.away="exemptModalOpen = false" class="w-full max-w-md bg-white rounded-3xl p-6 shadow-2xl space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-lg font-black text-slate-800">Tidak Wajib Hari Ini</h3>
                <button type="button" @click="exemptModalOpen = false" class="text-slate-400 hover:text-slate-700"><i class="ph-bold ph-x text-xl"></i></button>
            </div>
            <p class="text-xs text-slate-600">
                Pilih alasan udzur syar&rsquo;i. Puasa &amp; salat wajib hari ini akan otomatis dinonaktifkan (dan disinkronkan ke <strong>Jurnal 7 Kebiasaan</strong>).
            </p>
            <div class="space-y-2">
                <button type="button" @click="applyExempt('Berhalangan / Haid')" class="w-full text-left p-3.5 rounded-2xl border border-slate-200 hover:border-amber-400 hover:bg-amber-50 font-bold text-sm text-slate-700 flex items-center justify-between">
                    <span>Berhalangan / Haid</span><i class="ph-bold ph-caret-right text-amber-500"></i>
                </button>
                <button type="button" @click="applyExempt('Sakit')" class="w-full text-left p-3.5 rounded-2xl border border-slate-200 hover:border-amber-400 hover:bg-amber-50 font-bold text-sm text-slate-700 flex items-center justify-between">
                    <span>Sakit</span><i class="ph-bold ph-caret-right text-amber-500"></i>
                </button>
                <button type="button" @click="applyExempt('Musafir / Safar')" class="w-full text-left p-3.5 rounded-2xl border border-slate-200 hover:border-amber-400 hover:bg-amber-50 font-bold text-sm text-slate-700 flex items-center justify-between">
                    <span>Musafir / Perjalanan Jauh</span><i class="ph-bold ph-caret-right text-amber-500"></i>
                </button>
            </div>
            <p class="text-[11px] text-slate-400 text-center">Jangan lupa tekan tombol <strong>Simpan Catatan</strong> setelah memilih.</p>
        </div>
    </div>
</div>

<script>
    function ramadanApp() {
        return {
            activeTab: 'hari_ini',
            isSaving: false,
            openSection: 'tadarus',
            exemptModalOpen: false,

            isExempt: {{ optional($existingLog)->is_exempt ? 'true' : 'false' }},
            exemptReason: @json(optional($existingLog)->exempt_reason ?? ''),
            isFasting: {{ (!empty($existingLog) ? ($existingLog->is_fasting ? 'true' : 'false') : 'true') }},
            prayerModes: @json($initialPrayerModes),
            sunnah: {
                tarawih: {{ !empty($existingSunnahs['tarawih']) ? 'true' : 'false' }},
                witir: {{ !empty($existingSunnahs['witir']) ? 'true' : 'false' }},
                dhuha: {{ (!empty($existingSunnahs['dhuha']) || (!empty($schoolDhuha) && empty($existingLog->is_exempt))) ? 'true' : 'false' }},
                rawatib: {{ !empty($existingSunnahs['rawatib']) ? 'true' : 'false' }},
            },
            tadarusSurah: @json(old('tadarus_surah', optional($existingLog)->tadarus_surah ?? '')),
            tadarusAyah: @json(old('tadarus_ayah', optional($existingLog)->tadarus_ayah ?? '')),
            goodDeeds: @json(array_values(array_intersect($existingGoodDeeds, $defaultGoodDeedOptions))),
            goodDeedNote: @json($customGoodDeeds),
            schoolActivities: @json(array_values(array_intersect($existingSchoolActs, $defaultSchoolActOptions))),
            schoolActivityNote: @json($customSchoolActs),

            // Jadwal Salat
            defaultCity: @json($defaultCity),
            manualCity: @json($defaultCity),
            locationLabel: @json($defaultCity),
            scheduleError: '',
            nextPrayerKey: 'subuh',
            nextCountdownLabel: 'Memuat jadwal salat...',
            prayerSchedule: [
                { key: 'imsak', name: 'Imsak', time: '--:--', icon: 'ph-moon' },
                { key: 'subuh', name: 'Subuh', time: '--:--', icon: 'ph-mosque' },
                { key: 'dzuhur', name: 'Dzuhur', time: '--:--', icon: 'ph-sun' },
                { key: 'ashar', name: 'Ashar', time: '--:--', icon: 'ph-cloud-sun' },
                { key: 'maghrib', name: 'Maghrib', time: '--:--', icon: 'ph-sun-horizon' },
                { key: 'isya', name: 'Isya', time: '--:--', icon: 'ph-moon-stars' },
            ],
            rawTimings: null,

            get livePrayerCount() {
                if (this.isExempt) return 0;
                return Object.values(this.prayerModes).filter(v => v === 'jamaah' || v === 'sendiri').length;
            },
            get liveGoodDeedsCount() {
                let count = this.goodDeeds.length;
                if (this.goodDeedNote.trim() !== '') count++;
                return count;
            },
            get liveSchoolActCount() {
                let count = this.schoolActivities.length;
                if (this.schoolActivityNote.trim() !== '') count++;
                return count;
            },
            get liveDoneCount() {
                let score = 0;
                if (!this.isExempt) {
                    if (this.isFasting) score++;
                    score += this.livePrayerCount;
                }
                Object.values(this.sunnah).forEach(v => { if (v) score++; });
                if (this.tadarusSurah.trim() !== '') score++;
                if (this.liveGoodDeedsCount > 0) score++;
                if (this.liveSchoolActCount > 0) score++;
                return score;
            },

            applyExempt(reason) {
                this.isExempt = true;
                this.exemptReason = reason;
                this.isFasting = false;
                ['subuh', 'dzuhur', 'ashar', 'maghrib', 'isya'].forEach(k => this.prayerModes[k] = 'none');
                this.exemptModalOpen = false;
            },

            init() {
                this.fetchByCity(this.defaultCity);
                setInterval(() => this.updateNextPrayer(), 30000);
            },

            detectLocation() {
                if (!navigator.geolocation) {
                    this.fetchByCity(this.defaultCity);
                    return;
                }
                this.nextCountdownLabel = 'Mendeteksi lokasi GPS...';
                navigator.geolocation.getCurrentPosition(
                    async (pos) => {
                        try {
                            const ts = Math.floor(Date.now() / 1000);
                            const url = `https://api.aladhan.com/v1/timings/${ts}?latitude=${pos.coords.latitude}&longitude=${pos.coords.longitude}&method=20`;
                            const res = await fetch(url);
                            const data = await res.json();
                            this.locationLabel = 'Lokasi GPS';
                            this.applyTimings(data.data?.timings);
                        } catch (e) {
                            this.fetchByCity(this.defaultCity);
                        }
                    },
                    () => this.fetchByCity(this.defaultCity)
                );
            },

            async fetchByCity(city) {
                if (!city || !city.trim()) return;
                this.scheduleError = '';
                try {
                    const d = new Date();
                    const url = `https://api.aladhan.com/v1/timingsByCity/${d.getDate()}-${d.getMonth() + 1}-${d.getFullYear()}?city=${encodeURIComponent(city.trim())}&country=Indonesia&method=20`;
                    const res = await fetch(url);
                    const data = await res.json();
                    if (data.code === 200 && data.data?.timings) {
                        this.locationLabel = city.trim();
                        this.applyTimings(data.data.timings);
                    } else {
                        this.scheduleError = 'Kota tidak ditemukan, coba nama kota lain.';
                    }
                } catch (e) {
                    this.scheduleError = 'Tidak dapat memuat jadwal salat online.';
                }
            },

            applyTimings(t) {
                if (!t) return;
                this.rawTimings = t;
                const clean = (v) => String(v || '--:--').split(' ')[0];
                this.prayerSchedule = [
                    { key: 'imsak', name: 'Imsak', time: clean(t.Imsak), icon: 'ph-moon' },
                    { key: 'subuh', name: 'Subuh', time: clean(t.Fajr), icon: 'ph-mosque' },
                    { key: 'dzuhur', name: 'Dzuhur', time: clean(t.Dhuhr), icon: 'ph-sun' },
                    { key: 'ashar', name: 'Ashar', time: clean(t.Asr), icon: 'ph-cloud-sun' },
                    { key: 'maghrib', name: 'Maghrib', time: clean(t.Maghrib), icon: 'ph-sun-horizon' },
                    { key: 'isya', name: 'Isya', time: clean(t.Isha), icon: 'ph-moon-stars' },
                ];
                this.updateNextPrayer();
            },

            updateNextPrayer() {
                if (!this.prayerSchedule.length || this.prayerSchedule[0].time === '--:--') return;
                const now = new Date();
                const nowMin = now.getHours() * 60 + now.getMinutes();

                let found = null;
                for (const item of this.prayerSchedule) {
                    const [h, m] = item.time.split(':').map(Number);
                    if (isNaN(h) || isNaN(m)) continue;
                    const tMin = h * 60 + m;
                    if (tMin > nowMin) {
                        found = { item, diff: tMin - nowMin };
                        break;
                    }
                }

                if (found) {
                    this.nextPrayerKey = found.item.key;
                    const hrs = Math.floor(found.diff / 60);
                    const mins = found.diff % 60;
                    this.nextCountdownLabel = `Menuju ${found.item.name}: ${hrs > 0 ? hrs + ' jam ' : ''}${mins} menit lagi`;
                } else {
                    this.nextPrayerKey = 'imsak';
                    this.nextCountdownLabel = 'Menuju Imsak esok hari';
                }
            },
        };
    }
</script>
@endsection
