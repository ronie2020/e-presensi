<x-app-layout>
    {{-- CUSTOM STYLES & MICROSOFT FLUENT ELEVATION --}}
    <style>
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .animate-enter { opacity: 0; animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        .delay-100 { animation-delay: 100ms; }
        .delay-200 { animation-delay: 200ms; }
        @keyframes wiggle { 0%, 100% { transform: rotate(0deg); } 25% { transform: rotate(-10deg); } 75% { transform: rotate(10deg); } }
        .group:hover .animate-wiggle { animation: wiggle 0.5s ease-in-out; }
        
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

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <div class="relative space-y-6 md:space-y-8 min-h-screen pb-10 font-sans text-elevate-dark bg-elevate-surface">
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6 py-6 md:py-8">

            {{-- HERO SECTION --}}
            <div class="mb-8 relative z-10">
                <x-hero-section
                    badge="PUSAT DATA PPDB"
                    badgeIcon="ph-fill ph-chart-bar"
                    showcaseIcon="ph-duotone ph-file-arrow-down"
                    showcaseTitle="Laporan PPDB"
                    showcaseSubtitle="Arsip & Statistik">
                    <x-slot:title>
                        <span class="block text-slate-100">Laporan & Unduhan</span>
                        <span class="block mt-1 sm:mt-1.5 text-transparent bg-clip-text bg-gradient-to-r from-[#56bbf1] via-sky-200 to-[#38bdf8]">
                            Data PPDB Online
                        </span>
                    </x-slot:title>
                    <x-slot:description>
                        Pantau statistik pendaftar secara real-time dan unduh rekapitulasi data pendaftar untuk keperluan arsip sekolah.
                    </x-slot:description>
                    <x-slot:chips>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-800/80 border border-slate-700/60 text-slate-300 text-xs font-semibold">
                            <i class="ph-bold ph-chart-pie text-sky-400"></i> Statistik Real-time
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-800/80 border border-slate-700/60 text-slate-300 text-xs font-semibold">
                            <i class="ph-bold ph-file-xls text-emerald-400"></i> Rekap Excel
                        </span>
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-slate-800/80 border border-slate-700/60 text-slate-300 text-xs font-semibold">
                            <i class="ph-bold ph-calendar text-cyan-400"></i> Lintas Periode
                        </span>
                    </x-slot:chips>
                    <x-slot:cta>
                        <form method="GET" class="flex items-center gap-2.5 bg-slate-900/80 backdrop-blur-md border border-slate-700/80 rounded-2xl p-2 shadow-inner">
                            <label class="text-xs font-bold text-slate-300 whitespace-nowrap pl-2">Tahun Ajaran:</label>
                            <select name="year" onchange="this.form.submit()" class="px-3.5 py-2 bg-slate-800 border border-slate-700 rounded-xl text-xs font-bold text-white focus:ring-sky-500 focus:border-sky-500 outline-none cursor-pointer">
                                @foreach($availableYears as $yr)
                                    <option value="{{ $yr }}" {{ $yr == $year ? 'selected' : '' }}>{{ \App\Models\PpdbRegistrant::formatAcademicYear($yr) }}</option>
                                @endforeach
                            </select>
                        </form>
                    </x-slot:cta>
                    <x-slot:showcaseStats>
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-2xl bg-slate-900/80 border border-slate-700/80 backdrop-blur-md" style="background-color: rgba(15, 23, 42, 0.85) !important; color: #ffffff !important;">
                            <i class="ph-fill ph-calendar-check text-sky-400 text-sm"></i>
                            <span class="text-xs font-bold text-slate-300" style="color: #cbd5e1 !important;">Periode:</span>
                            <span class="text-sm font-black text-white font-mono" style="color: #ffffff !important;">{{ \App\Models\PpdbRegistrant::formatAcademicYear($year) }}</span>
                        </div>
                    </x-slot:showcaseStats>
                </x-hero-section>
            </div>

            {{-- 1. STATISTIK VISUAL --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                
                {{-- Chart Jalur --}}
                <div class="animate-enter delay-100 bg-white rounded-2xl p-6 md:p-8 fluent-card relative overflow-hidden group">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-12 h-12 rounded-xl bg-elevate-soft text-elevate-primary border border-elevate-accent/30 flex items-center justify-center text-2xl group-hover:scale-110 transition-transform duration-300 shadow-sm">
                            <i class="ph-duotone ph-chart-pie-slice animate-wiggle"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-elevate-dark text-lg">Sebaran Pendaftar</h3>
                            <p class="text-xs text-slate-400 font-bold uppercase tracking-wide">Berdasarkan jalur masuk</p>
                        </div>
                    </div>
                    
                    <div class="flex flex-col sm:flex-row items-center gap-8">
                        <div class="relative w-40 h-40 md:w-48 md:h-48 flex-shrink-0">
                            <canvas id="trackChart"></canvas>
                            <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                                <span class="text-3xl font-black text-elevate-dark">{{ $totalRegistrants }}</span>
                                <span class="text-[10px] uppercase font-bold text-slate-400">Siswa</span>
                            </div>
                        </div>
                        
                        <div class="flex-1 w-full space-y-3">
                            @foreach([
                                ['label' => 'Zonasi', 'val' => $trackStats['zonasi'], 'color' => 'bg-elevate-primary', 'bg' => 'bg-elevate-soft', 'text' => 'text-elevate-primary', 'border' => 'border-elevate-accent/30'],
                                ['label' => 'Prestasi', 'val' => $trackStats['prestasi'], 'color' => 'bg-emerald-600', 'bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'border' => 'border-emerald-200'],
                                ['label' => 'Afirmasi', 'val' => $trackStats['afirmasi'], 'color' => 'bg-amber-500', 'bg' => 'bg-amber-50', 'text' => 'text-amber-700', 'border' => 'border-amber-200'],
                                ['label' => 'Pindah Tugas', 'val' => $trackStats['pindah_tugas'], 'color' => 'bg-elevate-dark', 'bg' => 'bg-slate-50', 'text' => 'text-elevate-dark', 'border' => 'border-slate-200'],
                                ['label' => 'Kolektif (Guru SD)', 'val' => $trackStats['kolektif'] ?? 0, 'color' => 'bg-indigo-600', 'bg' => 'bg-indigo-50', 'text' => 'text-indigo-700', 'border' => 'border-indigo-200']
                            ] as $stat)
                            <div class="flex justify-between items-center p-3 rounded-xl border {{ $stat['bg'] }} {{ $stat['border'] }} hover:shadow-sm transition-shadow">
                                <div class="flex items-center gap-3">
                                    <span class="w-3 h-3 rounded-full {{ $stat['color'] }} shadow-sm border border-white"></span>
                                    <span class="text-xs font-bold {{ $stat['text'] }}">{{ $stat['label'] }}</span>
                                </div>
                                <span class="font-black text-elevate-dark text-sm">{{ $stat['val'] }}</span>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Demografi & Status --}}
                <div class="animate-enter delay-100 bg-white rounded-2xl p-6 md:p-8 fluent-card relative overflow-hidden flex flex-col group">
                    <div class="flex items-center gap-4 mb-8">
                        <div class="w-12 h-12 rounded-xl bg-elevate-peach-light/50 text-elevate-peach-dark border border-elevate-peach flex items-center justify-center text-2xl group-hover:scale-110 transition-transform duration-300 shadow-sm">
                            <i class="ph-duotone ph-users-three animate-wiggle"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-elevate-dark text-lg">Ringkasan Data</h3>
                            <p class="text-xs text-slate-400 font-bold uppercase tracking-wide">Gender & Kelulusan</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 flex-1">
                        {{-- Card Laki-laki --}}
                        <div class="bg-elevate-soft border border-elevate-accent/30 rounded-xl p-5 flex flex-col justify-center hover:bg-elevate-accent/10 transition-colors shadow-sm">
                            <div class="flex items-center justify-between mb-2">
                                <div class="w-10 h-10 rounded-lg bg-white text-elevate-primary border border-elevate-accent/30 flex items-center justify-center shadow-sm">
                                    <i class="ph-fill ph-gender-male text-xl"></i>
                                </div>
                            </div>
                            <span class="text-3xl font-extrabold text-elevate-dark">{{ $genderStats['L'] }}</span>
                            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mt-1">Laki-laki</span>
                        </div>

                        {{-- Card Perempuan --}}
                        <div class="bg-rose-50 border border-rose-200 rounded-xl p-5 flex flex-col justify-center hover:bg-rose-100 transition-colors shadow-sm">
                            <div class="flex items-center justify-between mb-2">
                                <div class="w-10 h-10 rounded-lg bg-white text-rose-500 border border-rose-200 flex items-center justify-center shadow-sm">
                                    <i class="ph-fill ph-gender-female text-xl"></i>
                                </div>
                            </div>
                            <span class="text-3xl font-extrabold text-elevate-dark">{{ $genderStats['P'] }}</span>
                            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mt-1">Perempuan</span>
                        </div>
                        
                        {{-- Card Total Diterima --}}
                        <div class="col-span-2 bg-emerald-50 border border-emerald-200 rounded-xl p-6 text-emerald-700 relative overflow-hidden flex items-center justify-between fluent-card">
                            <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>
                            <div class="absolute -right-10 -top-10 w-32 h-32 bg-white/40 rounded-full blur-xl"></div>
                            <div class="relative z-10">
                                <p class="text-xs font-bold text-emerald-700 uppercase mb-1 tracking-wider">Total Diterima</p>
                                <p class="text-4xl font-black text-emerald-700 tracking-tight">{{ $totalAccepted }} <span class="text-sm font-bold text-emerald-700/80">Siswa</span></p>
                            </div>
                            <i class="ph-duotone ph-check-circle text-6xl text-emerald-600/20 relative z-10"></i>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 2. DOWNLOAD CENTER --}}
            <div class="animate-enter delay-200 border-t border-slate-200 pt-8">
                <h3 class="text-sm font-bold text-elevate-dark mb-5 flex items-center gap-2">
                    <i class="ph-bold ph-download-simple"></i> Area Unduhan Dokumen
                </h3>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    
                    {{-- Excel --}}
                    <div class="bg-white rounded-2xl p-6 fluent-card group flex flex-col h-full hover:border-emerald-600">
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 border border-emerald-200 flex items-center justify-center text-2xl mb-4 group-hover:scale-110 transition-all duration-300 shadow-sm">
                            <i class="ph-duotone ph-microsoft-excel-logo"></i>
                        </div>
                        <h4 class="font-bold text-elevate-dark text-lg mb-2">Export Data (CSV)</h4>
                        <p class="text-xs text-slate-500 mb-6 flex-1 font-medium leading-relaxed">Download data lengkap seluruh pendaftar untuk diolah di Excel.</p>
                        <a href="{{ route('admin.ppdb.export.excel', ['year' => $year]) }}" class="flex items-center justify-center gap-2 w-full py-2.5 bg-emerald-600 text-white font-bold rounded-xl text-sm hover:bg-emerald-700 transition-all shadow-sm">
                            <i class="ph-bold ph-download-simple"></i> Download CSV
                        </a>
                    </div>

                    {{-- PDF Laporan --}}
                    <div class="bg-white rounded-2xl p-6 fluent-card group flex flex-col h-full hover:border-rose-600">
                        <div class="w-12 h-12 rounded-xl bg-rose-50 text-rose-600 border border-rose-200 flex items-center justify-center text-2xl mb-4 group-hover:scale-110 transition-all duration-300 shadow-sm">
                            <i class="ph-duotone ph-file-pdf"></i>
                        </div>
                        <h4 class="font-bold text-elevate-dark text-lg mb-2">Laporan Rekap</h4>
                        <p class="text-xs text-slate-500 mb-6 flex-1 font-medium leading-relaxed">Cetak rekapitulasi penerimaan siswa dengan Kop Resmi Dinas.</p>
                        <a href="{{ route('admin.ppdb.print.recap', ['year' => $year]) }}" target="_blank" class="flex items-center justify-center gap-2 w-full py-2.5 bg-rose-600 text-white font-bold rounded-xl text-sm hover:bg-rose-700 transition-all shadow-sm">
                            <i class="ph-bold ph-printer"></i> Preview Laporan
                        </a>
                    </div>

                    {{-- Surat Lulus --}}
                    <div class="bg-white rounded-2xl p-6 fluent-card group flex flex-col h-full hover:border-elevate-primary">
                        <div class="w-12 h-12 rounded-xl bg-elevate-soft text-elevate-primary border border-elevate-accent/30 flex items-center justify-center text-2xl mb-4 group-hover:scale-110 transition-all duration-300 shadow-sm">
                            <i class="ph-duotone ph-envelope-open"></i>
                        </div>
                        <h4 class="font-bold text-elevate-dark text-lg mb-2">Cetak SKL Massal</h4>
                        <p class="text-xs text-slate-500 mb-6 flex-1 font-medium leading-relaxed">Cetak Surat Keterangan Lulus untuk semua siswa yang Diterima.</p>
                        <a href="{{ route('admin.ppdb.print.mass_letters', ['year' => $year]) }}" target="_blank" class="flex items-center justify-center gap-2 w-full py-2.5 bg-elevate-primary text-white font-bold rounded-xl text-sm hover:bg-elevate-dark transition-all shadow-sm">
                            <i class="ph-bold ph-files"></i> Cetak Massal
                        </a>
                    </div>

                </div>
            </div>

            {{-- 3. PERBANDINGAN ANTAR TAHUN AJARAN --}}
            <div class="animate-enter delay-200 border-t border-slate-200 pt-8 space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <h3 class="text-base font-black text-elevate-dark flex items-center gap-2">
                            <i class="ph-duotone ph-chart-line-up text-elevate-primary text-xl"></i>
                            Perbandingan Pendaftar Antar Tahun Ajaran
                        </h3>
                        <p class="text-xs text-slate-500 font-medium">Referensi tren siswa masuk (termasuk pendaftar diterima, dibuatkan NIS, dan ditolak) dari arsip tiap tahun ajaran.</p>
                    </div>
                    <a href="{{ route('admin.ppdb.index', ['view_mode' => 'archive']) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-amber-50 text-amber-700 border border-amber-200 text-xs font-bold hover:bg-amber-100 transition">
                        <i class="ph-bold ph-archive-box"></i> Buka Riwayat PPDB
                    </a>
                </div>

                @if(!empty($yearlyComparison) && count($yearlyComparison) > 0)
                    <div class="bg-white rounded-2xl p-6 fluent-card">
                        <div class="h-64 w-full">
                            <canvas id="yearlyComparisonChart"></canvas>
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl fluent-card overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-black uppercase tracking-wider text-slate-600">
                                        <th class="px-5 py-3.5">Tahun Ajaran</th>
                                        <th class="px-4 py-3.5 text-center">Status Periode</th>
                                        <th class="px-4 py-3.5 text-center">Total Daftar</th>
                                        <th class="px-4 py-3.5 text-center">Tren</th>
                                        <th class="px-4 py-3.5 text-center">Diterima</th>
                                        <th class="px-4 py-3.5 text-center">Masuk NIS</th>
                                        <th class="px-4 py-3.5 text-center">Ditolak</th>
                                        <th class="px-4 py-3.5 text-center">Zonasi</th>
                                        <th class="px-4 py-3.5 text-center">Prestasi</th>
                                        <th class="px-4 py-3.5 text-center">Afirmasi</th>
                                        <th class="px-4 py-3.5 text-center">Pindah</th>
                                        <th class="px-4 py-3.5 text-center">Kolektif</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100 text-xs font-semibold">
                                    @foreach(array_reverse($yearlyComparison) as $row)
                                        <tr class="hover:bg-slate-50 transition-colors {{ $row['year'] === $year ? 'bg-sky-50/40' : '' }}">
                                            <td class="px-5 py-3.5 font-mono font-black text-elevate-dark">
                                                <a href="{{ route('admin.ppdb.reports', ['year' => $row['year']]) }}" class="hover:text-elevate-primary underline-offset-2 hover:underline">
                                                    {{ \App\Models\PpdbRegistrant::formatAcademicYear($row['year']) }}
                                                </a>
                                            </td>
                                            <td class="px-4 py-3.5 text-center">
                                                @if($row['is_archived'])
                                                    <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-bold">Arsip</span>
                                                @else
                                                    <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold">Aktif</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3.5 text-center font-black text-elevate-dark">{{ $row['total'] }}</td>
                                            <td class="px-4 py-3.5 text-center">
                                                @if($row['growth_pct'] === null)
                                                    <span class="text-slate-400">-</span>
                                                @elseif($row['growth_pct'] >= 0)
                                                    <span class="text-emerald-600 font-bold">+{{ $row['growth_pct'] }}%</span>
                                                @else
                                                    <span class="text-rose-600 font-bold">{{ $row['growth_pct'] }}%</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3.5 text-center font-bold text-emerald-600">{{ $row['accepted'] }}</td>
                                            <td class="px-4 py-3.5 text-center font-bold text-sky-600">{{ $row['promoted'] }}</td>
                                            <td class="px-4 py-3.5 text-center font-bold text-rose-600">{{ $row['rejected'] }}</td>
                                            <td class="px-4 py-3.5 text-center text-slate-600">{{ $row['zonasi'] }}</td>
                                            <td class="px-4 py-3.5 text-center text-slate-600">{{ $row['prestasi'] }}</td>
                                            <td class="px-4 py-3.5 text-center text-slate-600">{{ $row['afirmasi'] }}</td>
                                            <td class="px-4 py-3.5 text-center text-slate-600">{{ $row['pindah_tugas'] }}</td>
                                            <td class="px-4 py-3.5 text-center text-slate-600">{{ $row['kolektif'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @else
                    <div class="bg-white rounded-2xl p-8 text-center text-slate-400 text-sm font-semibold fluent-card">
                        Belum ada data PPDB untuk dibandingkan antar tahun ajaran.
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Script Chart.js --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('trackChart').getContext('2d');
            const trackData = {
                zonasi: {{ $trackStats['zonasi'] }},
                prestasi: {{ $trackStats['prestasi'] }},
                afirmasi: {{ $trackStats['afirmasi'] }},
                pindah: {{ $trackStats['pindah_tugas'] }},
                kolektif: {{ $trackStats['kolektif'] ?? 0 }}
            };

            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Zonasi', 'Prestasi', 'Afirmasi', 'Pindah Tugas', 'Kolektif (Guru)'],
                    datasets: [{
                        data: [trackData.zonasi, trackData.prestasi, trackData.afirmasi, trackData.pindah, trackData.kolektif],
                        // Diselaraskan dengan hex dari tema Elevate & Semantic
                        backgroundColor: ['#0d52a1', '#10b981', '#f59e0b', '#2c3f61', '#4f46e5'], 
                        borderWidth: 0, hoverOffset: 10
                    }]
                },
                options: {
                    cutout: '75%',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } }
                }
            });

            const compCanvas = document.getElementById('yearlyComparisonChart');
            if (compCanvas) {
                const yearlyRows = @json($yearlyComparison ?? []);
                new Chart(compCanvas.getContext('2d'), {
                    type: 'bar',
                    data: {
                        labels: yearlyRows.map(r => r.year),
                        datasets: [
                            {
                                label: 'Total Pendaftar',
                                data: yearlyRows.map(r => r.total),
                                backgroundColor: '#0d52a1',
                                borderRadius: 6
                            },
                            {
                                label: 'Diterima',
                                data: yearlyRows.map(r => r.accepted),
                                backgroundColor: '#10b981',
                                borderRadius: 6
                            },
                            {
                                label: 'Masuk Data Siswa (NIS)',
                                data: yearlyRows.map(r => r.promoted),
                                backgroundColor: '#38bdf8',
                                borderRadius: 6
                            },
                            {
                                label: 'Ditolak',
                                data: yearlyRows.map(r => r.rejected),
                                backgroundColor: '#f43f5e',
                                borderRadius: 6
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'bottom' }
                        },
                        scales: {
                            y: { beginAtZero: true, ticks: { precision: 0 } }
                        }
                    }
                });
            }
        });
    </script>
</x-app-layout>