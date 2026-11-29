<x-app-layout>
    {{-- 
        X-DATA CONTEXT:
        Menambahkan state untuk tab navigasi antara Jam Sekolah (Absen) dan Jam Pembelajaran (Bel)
    --}}
    <div x-data="{ activeTab: localStorage.getItem('scheduleActiveTab') || 'jam_sekolah' }" 
         x-init="$watch('activeTab', value => localStorage.setItem('scheduleActiveTab', value))"
         class="py-8 sm:py-10 font-sans text-slate-100 bg-[#020b18] relative overflow-hidden min-h-screen">
        
        {{-- Efek Latar Belakang Halus --}}
        <div class="bg-gradient-to-b from-[#0d52a1]/20 via-[#031d3d]/10 to-transparent opacity-30 pointer-events-none -z-10 blur-3xl absolute inset-0"></div>

        {{-- HERO SECTION (ELEVATED DARK GLASS THEME) --}}
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-10 relative z-10">
            <div class="animate-enter relative rounded-[2.5rem] bg-gradient-to-br from-[#0d52a1]/85 via-[#031d3d]/90 to-[#021124]/95 p-8 sm:p-10 text-white shadow-2xl shadow-[#0d52a1]/25 border border-white/20 backdrop-blur-2xl overflow-hidden group">
                
                {{-- Background Decorations --}}
                <div class="absolute inset-0 rounded-[2.5rem] pointer-events-none border-t border-l border-white/30"></div>
                <div class="absolute inset-0 opacity-[0.03] bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] pointer-events-none mix-blend-overlay"></div>
                <div class="absolute -top-24 -right-24 w-80 h-80 bg-sky-400/20 rounded-full blur-3xl pointer-events-none group-hover:bg-sky-400/30 transition-all duration-700"></div>
                
                <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-8">
                    <div class="max-w-2xl">
                        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 border border-white/20 text-sky-300 text-xs font-bold uppercase tracking-wider backdrop-blur-md shadow-sm mb-4">
                            <i class="ph-fill ph-timer text-sky-400"></i> Konfigurasi Sistem
                        </div>
                        <h1 class="text-3xl md:text-5xl font-black tracking-tight mb-4 flex items-center gap-4 text-white">
                            Pengaturan Waktu
                        </h1>
                        <p class="text-slate-300 text-sm md:text-base font-medium leading-relaxed">
                            Atur batas waktu <i>Scan RFID</i> untuk kedatangan/kepulangan, serta tentukan jam bel otomatis untuk jam pelajaran.
                        </p>
                    </div>

                    {{-- Quick Stats --}}
                    <div class="flex gap-4 w-full md:w-auto">
                        <div class="bg-slate-900/80 backdrop-blur-md px-6 py-4 rounded-2xl border border-white/10 flex-1 md:flex-none text-center shadow-xl">
                            <span class="block text-3xl font-black text-white mb-1">{{ count($specialSchedules ?? []) }}</span>
                            <span class="text-[10px] font-bold uppercase tracking-wider text-sky-400">Libur Khusus</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            
            {{-- Alert Messages --}}
            @if (session('success'))
                <div x-data="{ show: true }" x-show="show" class="mb-8 p-4 bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 rounded-2xl flex items-center justify-between shadow-xl backdrop-blur-md animate-enter">
                    <span class="font-bold text-sm flex items-center gap-2"><i class="ph-fill ph-check-circle text-lg text-emerald-400"></i> {{ session('success') }}</span>
                    <button @click="show = false" class="text-emerald-400 hover:text-emerald-200 transition-colors"><i class="ph-bold ph-x"></i></button>
                </div>
            @endif
            @if (session('error') || $errors->any())
                <div x-data="{ show: true }" x-show="show" class="mb-8 p-4 bg-rose-500/10 border border-rose-500/30 text-rose-200 rounded-2xl flex items-center justify-between shadow-xl backdrop-blur-md animate-enter">
                    <span class="font-bold text-sm flex items-center gap-2"><i class="ph-fill ph-warning-circle text-lg text-rose-400"></i> {{ session('error') ?? 'Terdapat kesalahan pada input.' }}</span>
                    <button @click="show = false" class="text-rose-400 hover:text-rose-200 transition-colors"><i class="ph-bold ph-x"></i></button>
                </div>
            @endif

            {{-- MAIN CONTENT --}}
            <div class="bg-gradient-to-b from-[#031d3d]/90 via-[#021124]/95 to-[#020b18] rounded-[2.5rem] shadow-2xl border border-white/10 overflow-hidden relative backdrop-blur-xl">
                <div class="absolute top-0 right-0 w-96 h-96 bg-sky-400/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>

                {{-- TABS NAVIGATION --}}
                <div class="flex flex-wrap border-b border-white/10 px-6 sm:px-8 relative z-10 bg-[#021124]/80 backdrop-blur-md">
                    <button @click="activeTab = 'jam_sekolah'" :class="{ 'border-sky-400 text-sky-300 bg-sky-500/10': activeTab === 'jam_sekolah', 'border-transparent text-slate-400 hover:text-white hover:bg-white/5': activeTab !== 'jam_sekolah' }" class="px-6 py-5 font-black text-sm uppercase tracking-wider transition-all border-b-2 flex items-center gap-2 focus:outline-none">
                        <i class="ph-bold ph-timer text-lg"></i>
                        Jam Absen & Libur
                    </button>
                    <button @click="activeTab = 'jadwal_sesi'" :class="{ 'border-amber-400 text-amber-300 bg-amber-500/10': activeTab === 'jadwal_sesi', 'border-transparent text-slate-400 hover:text-white hover:bg-white/5': activeTab !== 'jadwal_sesi' }" class="px-6 py-5 font-black text-sm uppercase tracking-wider transition-all border-b-2 flex items-center gap-2 focus:outline-none">
                        <i class="ph-bold ph-stack text-lg"></i>
                        Jadwal Sesi / Shift
                        @if(isset($scheduleSessions) && $scheduleSessions->where('is_active', true)->count() > 0)
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-black bg-amber-500/20 text-amber-300 border border-amber-400/30">{{ $scheduleSessions->where('is_active', true)->count() }}</span>
                        @endif
                    </button>
                    <button @click="activeTab = 'jam_pembelajaran'" :class="{ 'border-sky-400 text-sky-300 bg-sky-500/10': activeTab === 'jam_pembelajaran', 'border-transparent text-slate-400 hover:text-white hover:bg-white/5': activeTab !== 'jam_pembelajaran' }" class="px-6 py-5 font-black text-sm uppercase tracking-wider transition-all border-b-2 flex items-center gap-2 focus:outline-none">
                        <i class="ph-bold ph-bell-ringing text-lg"></i>
                        Jadwal Bel & Pelajaran
                    </button>
                </div>

                {{-- TAB 1: JAM SEKOLAH & LIBUR --}}
                <div x-show="activeTab === 'jam_sekolah'" x-cloak class="p-6 sm:p-10 relative z-10 animate-enter">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12">
                        
                        {{-- LEFT COLUMN: JAM REGULER --}}
                        <div class="space-y-6">
                            <div class="flex items-center gap-3 mb-6">
                                <div class="w-12 h-12 rounded-2xl bg-[#0d52a1]/20 text-sky-400 flex items-center justify-center border border-sky-400/30 shadow-sm">
                                    <i class="ph-duotone ph-clock text-2xl"></i>
                                </div>
                                <div>
                                    <h3 class="text-xl font-black text-white">Jam Reguler</h3>
                                    <p class="text-xs font-semibold text-slate-400 mt-0.5">Batas waktu absensi harian</p>
                                </div>
                            </div>
                            
                            <form action="{{ route('schedules.regular.store') }}" method="POST" class="bg-slate-900/70 p-6 rounded-[2rem] border border-white/10 shadow-lg">
                                @csrf
                                <div class="space-y-6">
                                    
                                    {{-- Row 1: Hari Senin (Upacara) --}}
                                    <div class="bg-slate-900/90 p-5 rounded-2xl border border-white/10 shadow-sm relative overflow-hidden group hover:border-amber-400/50 transition-colors">
                                        <div class="absolute top-0 left-0 w-1 h-full bg-amber-500"></div>
                                        <h4 class="font-black text-sm text-white mb-4 flex items-center gap-2 pl-2">
                                            <i class="ph-fill ph-flag text-amber-400"></i> Hari Senin (Upacara)
                                        </h4>
                                        <input type="hidden" name="day_type[]" value="Senin">
                                        
                                        <div class="grid grid-cols-1 gap-4">
                                            <div class="bg-slate-950/60 p-4 rounded-xl border border-white/10">
                                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2">Scan Datang</label>
                                                <div class="flex items-center gap-2">
                                                    <input type="time" name="start_in[]" value="{{ old('start_in.0', optional($regularSchedules->get('Senin'))->start_in) }}" required class="w-full text-xs font-bold rounded-lg border-white/10 focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20 py-2.5 bg-slate-900 text-white shadow-sm [color-scheme:dark]">
                                                    <span class="text-slate-500 font-bold shrink-0">-</span>
                                                    <input type="time" name="end_in[]" value="{{ old('end_in.0', optional($regularSchedules->get('Senin'))->end_in) }}" required class="w-full text-xs font-bold rounded-lg border-white/10 focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20 py-2.5 bg-slate-900 text-white shadow-sm [color-scheme:dark]">
                                                </div>
                                            </div>
                                            <div class="bg-slate-950/60 p-4 rounded-xl border border-white/10">
                                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2">Scan Pulang</label>
                                                <div class="flex items-center gap-2">
                                                    <input type="time" name="start_out[]" value="{{ old('start_out.0', optional($regularSchedules->get('Senin'))->start_out) }}" required class="w-full text-xs font-bold rounded-lg border-white/10 focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20 py-2.5 bg-slate-900 text-white shadow-sm [color-scheme:dark]">
                                                    <span class="text-slate-500 font-bold shrink-0">-</span>
                                                    <input type="time" name="end_out[]" value="{{ old('end_out.0', optional($regularSchedules->get('Senin'))->end_out) }}" required class="w-full text-xs font-bold rounded-lg border-white/10 focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20 py-2.5 bg-slate-900 text-white shadow-sm [color-scheme:dark]">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Row 2: Hari Selasa - Kamis --}}
                                    <div class="bg-slate-900/90 p-5 rounded-2xl border border-white/10 shadow-sm relative overflow-hidden group hover:border-sky-400/50 transition-colors">
                                        <div class="absolute top-0 left-0 w-1 h-full bg-[#0d52a1]"></div>
                                        <h4 class="font-black text-sm text-white mb-4 flex items-center gap-2 pl-2">
                                            <i class="ph-fill ph-calendar-blank text-sky-400"></i> Hari Selasa - Kamis
                                        </h4>
                                        <input type="hidden" name="day_type[]" value="Selasa-Kamis">
                                        
                                        <div class="grid grid-cols-1 gap-4">
                                            <div class="bg-slate-950/60 p-4 rounded-xl border border-white/10">
                                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2">Scan Datang</label>
                                                <div class="flex items-center gap-2">
                                                    <input type="time" name="start_in[]" value="{{ old('start_in.1', optional($regularSchedules->get('Selasa-Kamis'))->start_in) }}" required class="w-full text-xs font-bold rounded-lg border-white/10 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 py-2.5 bg-slate-900 text-white shadow-sm [color-scheme:dark]">
                                                    <span class="text-slate-500 font-bold shrink-0">-</span>
                                                    <input type="time" name="end_in[]" value="{{ old('end_in.1', optional($regularSchedules->get('Selasa-Kamis'))->end_in) }}" required class="w-full text-xs font-bold rounded-lg border-white/10 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 py-2.5 bg-slate-900 text-white shadow-sm [color-scheme:dark]">
                                                </div>
                                            </div>
                                            <div class="bg-slate-950/60 p-4 rounded-xl border border-white/10">
                                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2">Scan Pulang</label>
                                                <div class="flex items-center gap-2">
                                                    <input type="time" name="start_out[]" value="{{ old('start_out.1', optional($regularSchedules->get('Selasa-Kamis'))->start_out) }}" required class="w-full text-xs font-bold rounded-lg border-white/10 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 py-2.5 bg-slate-900 text-white shadow-sm [color-scheme:dark]">
                                                    <span class="text-slate-500 font-bold shrink-0">-</span>
                                                    <input type="time" name="end_out[]" value="{{ old('end_out.1', optional($regularSchedules->get('Selasa-Kamis'))->end_out) }}" required class="w-full text-xs font-bold rounded-lg border-white/10 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 py-2.5 bg-slate-900 text-white shadow-sm [color-scheme:dark]">
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Row 3: Hari Jumat --}}
                                    <div class="bg-slate-900/90 p-5 rounded-2xl border border-white/10 shadow-sm relative overflow-hidden group hover:border-emerald-400/50 transition-colors">
                                        <div class="absolute top-0 left-0 w-1 h-full bg-emerald-500"></div>
                                        <h4 class="font-black text-sm text-white mb-4 flex items-center gap-2 pl-2">
                                            <i class="ph-fill ph-mosque text-emerald-400"></i> Hari Jumat (Dhuha & Jumatan)
                                        </h4>
                                        <input type="hidden" name="day_type[]" value="Jumat">
                                        
                                        <div class="grid grid-cols-1 gap-4">
                                            <div class="bg-slate-950/60 p-4 rounded-xl border border-white/10">
                                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2">Scan Datang</label>
                                                <div class="flex items-center gap-2">
                                                    <input type="time" name="start_in[]" value="{{ old('start_in.2', optional($regularSchedules->get('Jumat'))->start_in) }}" required class="w-full text-xs font-bold rounded-lg border-white/10 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20 py-2.5 bg-slate-900 text-white shadow-sm [color-scheme:dark]">
                                                    <span class="text-slate-500 font-bold shrink-0">-</span>
                                                    <input type="time" name="end_in[]" value="{{ old('end_in.2', optional($regularSchedules->get('Jumat'))->end_in) }}" required class="w-full text-xs font-bold rounded-lg border-white/10 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20 py-2.5 bg-slate-900 text-white shadow-sm [color-scheme:dark]">
                                                </div>
                                            </div>
                                            <div class="bg-slate-950/60 p-4 rounded-xl border border-white/10">
                                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2">Scan Pulang</label>
                                                <div class="flex items-center gap-2">
                                                    <input type="time" name="start_out[]" value="{{ old('start_out.2', optional($regularSchedules->get('Jumat'))->start_out) }}" required class="w-full text-xs font-bold rounded-lg border-white/10 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20 py-2.5 bg-slate-900 text-white shadow-sm [color-scheme:dark]">
                                                    <span class="text-slate-500 font-bold shrink-0">-</span>
                                                    <input type="time" name="end_out[]" value="{{ old('end_out.2', optional($regularSchedules->get('Jumat'))->end_out) }}" required class="w-full text-xs font-bold rounded-lg border-white/10 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20 py-2.5 bg-slate-900 text-white shadow-sm [color-scheme:dark]">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-6">
                                    <button type="submit" class="w-full bg-gradient-to-r from-[#0d52a1] via-[#0d52a1] to-sky-600 hover:from-sky-600 hover:to-[#0d52a1] text-white font-bold py-3.5 rounded-xl transition-all shadow-xl shadow-sky-950/40 active:scale-95 flex justify-center items-center gap-2 text-sm border border-sky-400/30">
                                        <i class="ph-bold ph-floppy-disk text-lg"></i> Simpan Jam Reguler
                                    </button>
                                </div>
                            </form>
                        </div>

                        {{-- RIGHT COLUMN: JADWAL KHUSUS / LIBUR --}}
                        <div class="space-y-6">
                            <div class="flex items-center justify-between mb-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-12 h-12 rounded-2xl bg-rose-500/10 text-rose-400 flex items-center justify-center border border-rose-500/30 shadow-sm">
                                        <i class="ph-duotone ph-calendar-x text-2xl"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-xl font-black text-white">Jadwal Khusus & Libur</h3>
                                        <p class="text-xs font-semibold text-slate-400 mt-0.5">Penyesuaian jam di hari tertentu</p>
                                    </div>
                                </div>
                            </div>
                            
                            {{-- Form Tambah Libur --}}
                            <form action="{{ route('schedules.special.store') }}" method="POST" class="bg-slate-900/70 p-6 rounded-[2rem] border border-white/10 shadow-lg" x-data="{ isHoliday: true }">
                                @csrf
                                <div class="space-y-5">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-[10px] font-bold text-sky-300 uppercase mb-2 ml-1">Tanggal</label>
                                            <input type="date" name="date" value="{{ old('date') }}" required class="w-full rounded-xl border-white/10 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 text-sm font-bold bg-slate-900 text-white py-3 px-4 [color-scheme:dark]">
                                        </div>
                                        <div>
                                            <label class="block text-[10px] font-bold text-sky-300 uppercase mb-2 ml-1">Keterangan / Acara</label>
                                            <input type="text" name="description" value="{{ old('description') }}" placeholder="Cth: Hari Pahlawan" class="w-full rounded-xl border-white/10 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 text-sm font-bold bg-slate-900 text-white py-3 px-4 placeholder-slate-500">
                                        </div>
                                    </div>
                                    
                                    <div class="flex items-center gap-3 bg-slate-950/60 p-3 rounded-xl border border-white/10">
                                        <input type="checkbox" name="is_holiday" id="is_holiday" x-model="isHoliday" class="w-5 h-5 text-rose-500 border-white/20 bg-slate-800 rounded focus:ring-rose-500 cursor-pointer">
                                        <label for="is_holiday" class="text-sm font-bold text-slate-200 cursor-pointer select-none">Tandai Sebagai Hari Libur (Sekolah Tutup)</label>
                                    </div>

                                    <div x-show="!isHoliday" x-collapse>
                                        <div class="p-4 sm:p-5 bg-slate-950/60 border border-white/10 rounded-xl mt-2 grid grid-cols-1 gap-4 relative overflow-hidden">
                                            <div class="absolute left-0 top-0 bottom-0 w-1 bg-[#0d52a1]"></div>
                                            
                                            <div class="bg-slate-900 p-3.5 rounded-xl border border-white/10 shadow-sm">
                                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2">Scan Datang Khusus</label>
                                                <div class="flex items-center gap-2">
                                                    <input type="time" name="start_in" class="w-full text-xs font-bold rounded-lg border-white/10 focus:border-sky-400 py-2.5 bg-slate-950 text-white [color-scheme:dark]">
                                                    <span class="text-slate-500 font-bold shrink-0">-</span>
                                                    <input type="time" name="end_in" class="w-full text-xs font-bold rounded-lg border-white/10 focus:border-sky-400 py-2.5 bg-slate-950 text-white [color-scheme:dark]">
                                                </div>
                                            </div>
                                            
                                            <div class="bg-slate-900 p-3.5 rounded-xl border border-white/10 shadow-sm">
                                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2">Scan Pulang Khusus</label>
                                                <div class="flex items-center gap-2">
                                                    <input type="time" name="start_out" class="w-full text-xs font-bold rounded-lg border-white/10 focus:border-sky-400 py-2.5 bg-slate-950 text-white [color-scheme:dark]">
                                                    <span class="text-slate-500 font-bold shrink-0">-</span>
                                                    <input type="time" name="end_out" class="w-full text-xs font-bold rounded-lg border-white/10 focus:border-sky-400 py-2.5 bg-slate-950 text-white [color-scheme:dark]">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="mt-5 text-right">
                                    <button type="submit" class="w-full sm:w-auto px-8 py-3.5 bg-gradient-to-r from-[#0d52a1] via-[#0d52a1] to-sky-600 hover:from-sky-600 hover:to-[#0d52a1] text-white font-bold rounded-xl transition-all shadow-xl shadow-sky-950/40 active:scale-95 text-sm inline-flex justify-center items-center gap-2 border border-sky-400/30">
                                        <i class="ph-bold ph-plus"></i> Tambahkan Jadwal
                                    </button>
                                </div>
                            </form>

                            {{-- Tabel Daftar Libur --}}
                            <div class="bg-slate-900/90 rounded-[2rem] border border-white/10 overflow-hidden shadow-lg">
                                <div class="overflow-x-auto overflow-y-auto max-h-[300px] custom-scrollbar">
                                    <table class="w-full text-left text-sm relative text-slate-200">
                                        <thead class="bg-[#021124]/90 backdrop-blur-sm text-xs font-bold text-sky-300 uppercase border-b border-white/10 sticky top-0 z-10">
                                            <tr>
                                                <th class="px-5 py-3">Tanggal</th>
                                                <th class="px-5 py-3">Keterangan</th>
                                                <th class="px-5 py-3 text-center">Tipe</th>
                                                <th class="px-5 py-3 text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-white/5">
                                            @forelse($specialSchedules ?? [] as $ss)
                                            <tr class="hover:bg-white/5 transition-colors">
                                                <td class="px-5 py-3 font-bold text-white whitespace-nowrap">
                                                    {{ \Carbon\Carbon::parse($ss->date)->locale('id')->translatedFormat('d M Y') }}
                                                </td>
                                                <td class="px-5 py-3 text-xs font-semibold text-slate-300">
                                                    {{ $ss->description ?? '-' }}
                                                </td>
                                                <td class="px-5 py-3 text-center">
                                                    @if($ss->is_holiday)
                                                        <span class="inline-flex px-2 py-1 bg-rose-500/10 text-rose-300 rounded-md text-[10px] font-bold border border-rose-500/30">Libur</span>
                                                    @else
                                                        <span class="inline-flex px-2 py-1 bg-sky-500/10 text-sky-300 rounded-md text-[10px] font-bold border border-sky-400/30">Khusus</span>
                                                    @endif
                                                </td>
                                                <td class="px-5 py-3 text-center">
                                                    <form id="delete-form-{{ $ss->id }}" action="{{ route('schedules.special.destroy', $ss->id) }}" method="POST">
                                                        @csrf @method('DELETE')
                                                        <button type="button" onclick="confirmDelete('delete-form-{{ $ss->id }}', 'Yakin ingin menghapus jadwal tanggal ini?')" class="w-7 h-7 inline-flex items-center justify-center rounded-lg bg-slate-800 text-rose-400 hover:bg-rose-500/20 hover:text-rose-300 transition-all border border-white/10">
                                                            <i class="ph-bold ph-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="4" class="px-5 py-8 text-center text-slate-400 font-bold text-sm bg-slate-900/50">Belum ada jadwal khusus / hari libur.</td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- TAB 2: JADWAL SESI / SHIFT PER TINGKAT & KELAS --}}
                <div x-show="activeTab === 'jadwal_sesi'" x-cloak class="p-6 sm:p-10 relative z-10 animate-enter">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                        {{-- FORM TAMBAH SESI --}}
                        <div class="lg:col-span-5 space-y-5">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-2xl bg-amber-500/15 text-amber-400 flex items-center justify-center border border-amber-400/30 shadow-sm">
                                    <i class="ph-duotone ph-stack text-2xl"></i>
                                </div>
                                <div>
                                    <h3 class="text-xl font-black text-white">Tambah Sesi / Shift</h3>
                                    <p class="text-xs font-semibold text-slate-400 mt-0.5">Atur beberapa sesi absen dalam 1 hari per tingkat atau kelas</p>
                                </div>
                            </div>

                            <form action="{{ route('schedules.sessions.store') }}" method="POST" class="bg-slate-900/70 p-6 rounded-[2rem] border border-white/10 shadow-lg space-y-4" x-data="{ schedType: '{{ old('schedule_type', 'regular') }}', tgtType: '{{ old('target_type', 'grade') }}' }">
                                @csrf
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Nama Sesi</label>
                                    <input type="text" name="session_name" value="{{ old('session_name') }}" required placeholder="Contoh: Sesi 1 (Kelas 9)"
                                           class="w-full rounded-xl border-white/15 bg-slate-900 text-white text-sm font-bold py-2.5 px-3.5 focus:ring-amber-400 focus:border-amber-400">
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Jenis Jadwal</label>
                                        <select name="schedule_type" x-model="schedType" class="w-full rounded-xl border-white/15 bg-slate-900 text-white text-xs font-bold py-2.5 px-3 cursor-pointer">
                                            <option value="regular">Reguler (Berulang)</option>
                                            <option value="special">Khusus (Tanggal)</option>
                                        </select>
                                    </div>
                                    <div x-show="schedType === 'regular'">
                                        <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Berlaku Hari</label>
                                        <select name="day_name" class="w-full rounded-xl border-white/15 bg-slate-900 text-white text-xs font-bold py-2.5 px-3 cursor-pointer">
                                            <option value="Semua">Semua Hari</option>
                                            <option value="Senin">Senin</option>
                                            <option value="Selasa-Kamis">Selasa - Kamis</option>
                                            <option value="Jumat">Jumat</option>
                                        </select>
                                    </div>
                                    <div x-show="schedType === 'special'" style="display: none;">
                                        <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Tanggal Khusus</label>
                                        <input type="date" name="special_date" value="{{ old('special_date') }}"
                                               class="w-full rounded-xl border-white/15 bg-slate-900 text-white text-xs font-bold py-2.5 px-3">
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Target Siswa</label>
                                        <select name="target_type" x-model="tgtType" class="w-full rounded-xl border-white/15 bg-slate-900 text-white text-xs font-bold py-2.5 px-3 cursor-pointer">
                                            <option value="grade">Per Tingkat (7/8/9)</option>
                                            <option value="class">Per Kelas Spesifik</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5">Pilih Tingkat / Kelas</label>
                                        <select x-show="tgtType === 'grade'" :disabled="tgtType !== 'grade'" name="target_value" class="w-full rounded-xl border-white/15 bg-slate-900 text-white text-xs font-bold py-2.5 px-3 cursor-pointer">
                                            <option value="7">Semua Kelas 7</option>
                                            <option value="8">Semua Kelas 8</option>
                                            <option value="9">Semua Kelas 9</option>
                                        </select>
                                        <select x-show="tgtType === 'class'" :disabled="tgtType !== 'class'" name="target_value" style="display: none;" class="w-full rounded-xl border-white/15 bg-slate-900 text-white text-xs font-bold py-2.5 px-3 cursor-pointer">
                                            @foreach($classes ?? [] as $cls)
                                                <option value="{{ $cls->id }}">{{ $cls->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-3 pt-1">
                                    <div>
                                        <label class="block text-[11px] font-bold text-emerald-300 uppercase tracking-wider mb-1">Buka Absen Masuk</label>
                                        <input type="time" name="start_in" value="{{ old('start_in', '07:00') }}" required class="w-full rounded-xl border-white/15 bg-slate-900 text-white text-xs font-mono font-bold py-2.5 px-3">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-amber-300 uppercase tracking-wider mb-1">Batas Tepat Waktu</label>
                                        <input type="time" name="end_in" value="{{ old('end_in', '07:30') }}" required class="w-full rounded-xl border-white/15 bg-slate-900 text-white text-xs font-mono font-bold py-2.5 px-3">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-sky-300 uppercase tracking-wider mb-1">Mulai Absen Pulang</label>
                                        <input type="time" name="start_out" value="{{ old('start_out', '10:00') }}" required class="w-full rounded-xl border-white/15 bg-slate-900 text-white text-xs font-mono font-bold py-2.5 px-3">
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-rose-300 uppercase tracking-wider mb-1">Tutup Absen Pulang</label>
                                        <input type="time" name="end_out" value="{{ old('end_out', '10:30') }}" required class="w-full rounded-xl border-white/15 bg-slate-900 text-white text-xs font-mono font-bold py-2.5 px-3">
                                    </div>
                                </div>

                                <div class="p-3 rounded-xl bg-sky-500/10 border border-sky-400/20 text-[11px] text-slate-300 leading-relaxed">
                                    <strong>Contoh 3 Sesi Sehari:</strong><br>
                                    • Sesi 1 (Kelas 9): Masuk 07:00–07:30, Pulang 10:00–10:30<br>
                                    • Sesi 2 (Kelas 8): Masuk 10:00–10:30, Pulang 12:30–13:00<br>
                                    • Sesi 3 (Kelas 7): Masuk 12:30–13:00, Pulang 15:00–15:30
                                </div>

                                <button type="submit" class="w-full py-3 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-400 hover:to-orange-400 text-white font-black text-xs uppercase tracking-wider rounded-xl shadow-lg transition flex items-center justify-center gap-2" style="color: #ffffff !important;">
                                    <i class="ph-bold ph-plus-circle text-base"></i> Simpan Jadwal Sesi
                                </button>
                            </form>
                        </div>

                        {{-- DAFTAR SESI TERPASANG --}}
                        <div class="lg:col-span-7 space-y-5">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-xl font-black text-white">Daftar Jadwal Sesi</h3>
                                    <p class="text-xs font-semibold text-slate-400 mt-0.5">Diprioritaskan di atas Jam Reguler jika berstatus Aktif</p>
                                </div>
                            </div>

                            <div class="bg-slate-900/70 rounded-[2rem] border border-white/10 shadow-lg overflow-hidden">
                                <div class="overflow-x-auto">
                                    <table class="w-full text-left text-xs text-slate-300">
                                        <thead class="bg-slate-950/60 text-[10px] font-black uppercase tracking-wider text-slate-400 border-b border-white/10">
                                            <tr>
                                                <th class="px-4 py-3.5">Sesi & Target</th>
                                                <th class="px-4 py-3.5">Hari / Tanggal</th>
                                                <th class="px-4 py-3.5">Jam Masuk</th>
                                                <th class="px-4 py-3.5">Jam Pulang</th>
                                                <th class="px-4 py-3.5 text-center">Status</th>
                                                <th class="px-4 py-3.5 text-right">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-white/10">
                                            @forelse($scheduleSessions ?? [] as $sess)
                                                <tr class="hover:bg-white/5 transition-colors">
                                                    <td class="px-4 py-3.5">
                                                        <div class="font-bold text-white">{{ $sess->session_name }}</div>
                                                        <span class="inline-block mt-1 px-2 py-0.5 rounded bg-sky-500/20 text-sky-300 border border-sky-400/30 text-[10px] font-bold">
                                                            {{ $sess->target_type === 'grade' ? 'Tingkat ' . $sess->target_value : 'Kelas ' . ($sess->schoolClass->name ?? $sess->target_value) }}
                                                        </span>
                                                    </td>
                                                    <td class="px-4 py-3.5 font-semibold">
                                                        @if($sess->schedule_type === 'special')
                                                            <span class="px-2 py-0.5 rounded bg-purple-500/20 text-purple-300 border border-purple-400/30 text-[10px] font-bold">
                                                                {{ $sess->special_date ? $sess->special_date->translatedFormat('d M Y') : '-' }}
                                                            </span>
                                                        @else
                                                            <span>{{ $sess->day_name }}</span>
                                                        @endif
                                                    </td>
                                                    <td class="px-4 py-3.5 font-mono font-bold text-emerald-300">
                                                        {{ \Carbon\Carbon::parse($sess->start_in)->format('H:i') }} - {{ \Carbon\Carbon::parse($sess->end_in)->format('H:i') }}
                                                    </td>
                                                    <td class="px-4 py-3.5 font-mono font-bold text-sky-300">
                                                        {{ \Carbon\Carbon::parse($sess->start_out)->format('H:i') }} - {{ \Carbon\Carbon::parse($sess->end_out)->format('H:i') }}
                                                    </td>
                                                    <td class="px-4 py-3.5 text-center">
                                                        <form action="{{ route('schedules.sessions.toggle', $sess->id) }}" method="POST" class="inline">
                                                            @csrf
                                                            <button type="submit" class="px-2.5 py-1 rounded-full text-[10px] font-black border transition {{ $sess->is_active ? 'bg-emerald-500/20 text-emerald-300 border-emerald-400/30 hover:bg-emerald-500/30' : 'bg-slate-700/50 text-slate-400 border-white/10 hover:bg-slate-700' }}">
                                                                {{ $sess->is_active ? 'Aktif' : 'Nonaktif' }}
                                                            </button>
                                                        </form>
                                                    </td>
                                                    <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                                        <button type="button"
                                                                @click="$dispatch('open-edit-session-modal', {
                                                                    id: {{ $sess->id }},
                                                                    session_name: @js($sess->session_name),
                                                                    schedule_type: @js($sess->schedule_type),
                                                                    day_name: @js($sess->day_name ?? 'Semua'),
                                                                    special_date: @js($sess->special_date ? $sess->special_date->format('Y-m-d') : ''),
                                                                    target_type: @js($sess->target_type),
                                                                    target_value: @js((string) $sess->target_value),
                                                                    start_in: @js(\Carbon\Carbon::parse($sess->start_in)->format('H:i')),
                                                                    end_in: @js(\Carbon\Carbon::parse($sess->end_in)->format('H:i')),
                                                                    start_out: @js(\Carbon\Carbon::parse($sess->start_out)->format('H:i')),
                                                                    end_out: @js(\Carbon\Carbon::parse($sess->end_out)->format('H:i'))
                                                                })"
                                                                class="p-2 rounded-lg bg-slate-800 hover:bg-sky-600 text-sky-400 hover:text-white border border-white/10 transition mr-1" title="Edit Sesi">
                                                            <i class="ph-bold ph-pencil-simple"></i>
                                                        </button>
                                                        <form action="{{ route('schedules.sessions.destroy', $sess->id) }}" method="POST" onsubmit="return confirm('Hapus jadwal sesi ini?')" class="inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="p-2 rounded-lg bg-rose-500/10 hover:bg-rose-500 text-rose-400 hover:text-white border border-rose-500/20 transition" title="Hapus Sesi">
                                                                <i class="ph-bold ph-trash"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="px-6 py-12 text-center text-slate-400">
                                                        <i class="ph-duotone ph-stack text-3xl text-amber-400 mb-2 block"></i>
                                                        Belum ada jadwal sesi khusus per tingkat/kelas. Sistem menggunakan Jam Reguler/Khusus global.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- TAB 3: JAM PEMBELAJARAN (BEL) --}}
                <div x-show="activeTab === 'jam_pembelajaran'" x-cloak class="p-6 sm:p-10 relative z-10 animate-enter">
                    <div class="max-w-4xl mx-auto space-y-6">
                        
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-12 h-12 rounded-2xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center border border-emerald-500/30 shadow-sm">
                                <i class="ph-duotone ph-speaker-hifi text-2xl"></i>
                            </div>
                            <div>
                                <h3 class="text-xl font-black text-white">Jadwal Bel & Pelajaran</h3>
                                <p class="text-xs font-semibold text-slate-400 mt-0.5">Atur waktu dan upload audio untuk memicu notifikasi otomatis di layar Kiosk/Scanner.</p>
                            </div>
                        </div>
                        
                        {{-- Pengaturan Sistem Bel --}}
                        <div class="bg-slate-900/70 p-5 rounded-[2rem] border border-white/10 shadow-lg mb-6 flex flex-col md:flex-row justify-between items-center gap-4 hover:border-emerald-500/40 transition-colors">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-xl bg-slate-800 text-slate-300 flex items-center justify-center border border-white/10">
                                    <i class="ph-duotone ph-sliders text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-black text-sm text-white">Pengaturan Master Bel</h4>
                                    <p class="text-[11px] font-semibold text-slate-400 mt-0.5">Aktifkan/nonaktifkan fungsi auto-play bel secara sistem</p>
                                </div>
                            </div>
                            <form action="{{ route('schedules.learning.settings') ?? '#' }}" method="POST" id="bell-settings-form">
                                @csrf
                                <label class="relative inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="is_bell_active" class="sr-only peer" onchange="document.getElementById('bell-settings-form').submit()" {{ ($bellSettings->is_active ?? true) ? 'checked' : '' }}>
                                    <div class="w-11 h-6 bg-slate-300 dark:bg-slate-800 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-emerald-500/20 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-emerald-500 shadow-inner border border-slate-300 dark:border-white/10"></div>
                                    <span class="ml-3 text-sm font-bold text-slate-600 dark:text-slate-300 peer-checked:text-emerald-600 dark:peer-checked:text-emerald-400 min-w-[80px]">{{ ($bellSettings->is_active ?? true) ? 'Bel Aktif' : 'Bel Mati' }}</span>
                                </label>
                            </form>
                        </div>

                        {{-- Sub-Tab Switcher: Bel Harian vs Bel Ujian --}}
                        <div x-data="{ bellSubTab: localStorage.getItem('bellSubTab') || 'regular' }"
                             x-init="$watch('bellSubTab', v => localStorage.setItem('bellSubTab', v))"
                             class="space-y-6">

                            <div class="flex flex-wrap items-center justify-between gap-3 bg-slate-900/60 p-2 rounded-2xl border border-white/10">
                                <div class="flex flex-wrap gap-2">
                                    <button type="button" @click="bellSubTab = 'regular'"
                                            :class="bellSubTab === 'regular' ? 'bg-[#0d52a1] text-white shadow-md border-sky-400/40' : 'text-slate-300 hover:bg-white/5 border-transparent'"
                                            class="px-4 py-2.5 rounded-xl border text-xs font-black uppercase tracking-wider transition flex items-center gap-2">
                                        <i class="ph-bold ph-bell"></i>
                                        <span>Bel Harian (Reguler)</span>
                                    </button>
                                    <button type="button" @click="bellSubTab = 'exam'"
                                            :class="bellSubTab === 'exam' ? 'bg-amber-600 text-white shadow-md border-amber-400/40' : 'text-slate-300 hover:bg-white/5 border-transparent'"
                                            class="px-4 py-2.5 rounded-xl border text-xs font-black uppercase tracking-wider transition flex items-center gap-2">
                                        <i class="ph-bold ph-exam"></i>
                                        <span>Bel Ujian (Tanggal Khusus)</span>
                                        @if(isset($examBells) && $examBells->where('is_active', true)->count() > 0)
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-black bg-white/20 text-white">{{ $examBells->where('is_active', true)->count() }}</span>
                                        @endif
                                    </button>
                                </div>
                                <span class="text-[11px] font-semibold text-slate-400 px-2">
                                    Bel Ujian otomatis menggantikan Bel Harian di tanggal tersebut tanpa menghapus Bel Harian.
                                </span>
                            </div>

                            {{-- SUB-TAB A: BEL HARIAN (REGULER) --}}
                            <div x-show="bellSubTab === 'regular'" class="space-y-6">

                        {{-- Form Input Bel (Dengan Pilihan Hari) --}}
                        <form action="{{ route('schedules.learning.store') }}" method="POST" enctype="multipart/form-data" class="bg-slate-900/70 p-6 rounded-[2rem] border border-white/10 shadow-lg">
                            @csrf
                            <div class="bg-slate-900 p-4 rounded-xl border border-white/10 shadow-sm space-y-3">

                                {{-- Baris 1: Hari + Nama Kegiatan + Waktu --}}
                                <div class="flex flex-col sm:flex-row items-start sm:items-end gap-3">
                                    <div class="shrink-0">
                                        <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2 ml-1">Hari <span class="normal-case text-slate-500">(bisa lebih dari 1)</span></label>
                                        <div class="flex gap-1.5">
                                            @foreach(['Senin' => 'Sen', 'Selasa' => 'Sel', 'Rabu' => 'Rab', 'Kamis' => 'Kam', 'Jumat' => 'Jum'] as $dayValue => $dayLabel)
                                            <label class="cursor-pointer select-none">
                                                <input type="checkbox" name="days[]" value="{{ $dayValue }}" class="peer sr-only" {{ in_array($dayValue, old('days', [])) ? 'checked' : '' }}>
                                                <span class="inline-flex items-center justify-center w-11 h-[42px] rounded-lg border border-white/10 text-[11px] font-bold text-slate-300 bg-slate-950/60 peer-checked:bg-[#0d52a1] peer-checked:text-white peer-checked:border-sky-400/40 transition-all">{{ $dayLabel }}</span>
                                            </label>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="flex-1 w-full">
                                        <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2 ml-1">Nama Kegiatan</label>
                                        <input type="text" name="activity_name" placeholder="Cth: Jam ke-1, Istirahat, dll..." required
                                               class="w-full text-sm font-bold rounded-lg border-white/10 bg-slate-950 text-white placeholder-slate-500 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 py-2.5">
                                    </div>
                                    <div class="w-full sm:w-32 shrink-0">
                                        <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2 ml-1">Waktu</label>
                                        <input type="time" name="trigger_time" required
                                               class="w-full text-sm font-bold rounded-lg border-white/10 bg-slate-950 text-white focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 py-2.5 [color-scheme:dark]">
                                    </div>
                                </div>

                                {{-- Pemisah --}}
                                <div class="border-t border-white/5"></div>

                                {{-- Baris 2: Audio + Ulangi Bel + Tombol Tambah --}}
                                <div class="flex flex-col sm:flex-row items-start sm:items-end gap-3">
                                    <div class="flex-1 w-full">
                                        <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2 ml-1">File Audio Bel <span class="normal-case text-slate-500">(Opsional — kosongkan untuk suara default)</span></label>
                                        <input type="file" name="audio_file" accept=".mp3,.wav"
                                               class="w-full text-xs font-bold rounded-lg border border-white/10 focus:border-sky-400 p-2 bg-slate-950 text-white file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-[11px] file:font-bold file:bg-[#0d52a1] file:text-white hover:file:bg-sky-600">
                                    </div>
                                    <div class="w-full sm:w-44 shrink-0">
                                        <label class="block text-[10px] font-bold text-emerald-400 uppercase mb-2 ml-1">Ulangi Bel</label>
                                        <select name="repeat_count"
                                                class="w-full text-sm font-bold rounded-lg border-white/10 bg-slate-950 text-white focus:border-emerald-400 focus:ring-2 focus:ring-emerald-400/20 py-2.5 [color-scheme:dark]">
                                            <option value="1">1&times; — Sekali saja</option>
                                            <option value="2">2&times; — Dua kali</option>
                                            <option value="3">3&times; — Tiga kali</option>
                                            <option value="4">4&times; — Empat kali</option>
                                            <option value="5">5&times; — Lima kali</option>
                                        </select>
                                    </div>
                                    <button type="submit"
                                            class="w-full sm:w-auto shrink-0 bg-gradient-to-r from-[#0d52a1] to-sky-600 hover:from-sky-600 hover:to-[#0d52a1] text-white px-6 py-2.5 rounded-lg font-bold transition-all shadow-md active:scale-95 flex justify-center items-center gap-2 border border-sky-400/30">
                                        <i class="ph-bold ph-plus"></i> Tambah Jadwal
                                    </button>
                                </div>

                            </div>
                        </form>

                        {{-- Salin Jadwal Antar Hari --}}
                        <div class="bg-slate-900/70 p-5 rounded-[2rem] border border-white/10 shadow-lg mt-4">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-9 h-9 rounded-xl bg-indigo-500/10 text-indigo-400 flex items-center justify-center border border-indigo-500/30 shrink-0">
                                    <i class="ph-duotone ph-copy text-lg"></i>
                                </div>
                                <div>
                                    <h4 class="font-black text-sm text-white">Salin Jadwal Antar Hari</h4>
                                    <p class="text-[11px] font-semibold text-slate-400 mt-0.5">Duplikat semua jam bel dari 1 hari ke hari lain, tidak perlu input ulang satu-satu.</p>
                                </div>
                            </div>
                            <form action="{{ route('schedules.learning.copy') }}" method="POST"
                                  onsubmit="return confirm('Jadwal bel yang SUDAH ADA di hari tujuan akan DIHAPUS dan diganti dengan salinan dari hari sumber. Lanjutkan?');"
                                  class="flex flex-col md:flex-row items-start md:items-end gap-4 bg-slate-900 p-4 rounded-xl border border-white/10">
                                @csrf
                                <div class="w-full md:w-40 shrink-0">
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2 ml-1">Salin Dari</label>
                                    <select name="source_day" required class="w-full text-sm font-bold rounded-lg border-white/10 bg-slate-950 text-white focus:border-sky-400 py-2.5 [color-scheme:dark]">
                                        <option value="Senin" class="bg-slate-900 text-white">Senin</option>
                                        <option value="Selasa" class="bg-slate-900 text-white">Selasa</option>
                                        <option value="Rabu" class="bg-slate-900 text-white">Rabu</option>
                                        <option value="Kamis" class="bg-slate-900 text-white">Kamis</option>
                                        <option value="Jumat" class="bg-slate-900 text-white">Jumat</option>
                                    </select>
                                </div>
                                <div class="w-full md:flex-1">
                                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-2 ml-1">Ke Hari <span class="normal-case text-slate-500 font-semibold">(bisa lebih dari 1)</span></label>
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach(['Senin' => 'Sen', 'Selasa' => 'Sel', 'Rabu' => 'Rab', 'Kamis' => 'Kam', 'Jumat' => 'Jum'] as $dayValue => $dayLabel)
                                        <label class="cursor-pointer select-none">
                                            <input type="checkbox" name="target_days[]" value="{{ $dayValue }}" class="peer sr-only">
                                            <span class="inline-flex items-center justify-center w-11 h-[42px] rounded-lg border border-white/10 text-[11px] font-bold text-slate-300 bg-slate-950/60 peer-checked:bg-indigo-600 peer-checked:text-white peer-checked:border-indigo-400 transition-all">{{ $dayLabel }}</span>
                                        </label>
                                        @endforeach
                                    </div>
                                </div>
                                <button type="submit" class="w-full md:w-auto bg-indigo-600 hover:bg-indigo-500 text-white px-5 py-2.5 rounded-lg font-bold transition-all shadow-md active:scale-95 flex justify-center items-center gap-2 h-[42px] shrink-0 border border-indigo-400/30">
                                    <i class="ph-bold ph-copy"></i> Salin
                                </button>
                            </form>
                            <p class="text-[10px] text-slate-400 font-semibold ml-2 mt-2">*Jadwal lama di hari tujuan akan ditimpa total, bukan digabung.</p>
                        </div>

                        {{-- Tabel Daftar Bel (Dikelompokkan Visual) --}}
                        @php
                            $dayBadgeStyles = [
                                'Senin'  => ['bg' => 'bg-amber-500/10', 'text' => 'text-amber-300', 'border' => 'border-amber-400/30', 'icon' => 'ph-flag'],
                                'Selasa' => ['bg' => 'bg-sky-500/10',   'text' => 'text-sky-300',   'border' => 'border-sky-400/30',   'icon' => 'ph-calendar-blank'],
                                'Rabu'   => ['bg' => 'bg-sky-500/10',   'text' => 'text-sky-300',   'border' => 'border-sky-400/30',   'icon' => 'ph-calendar-blank'],
                                'Kamis'  => ['bg' => 'bg-sky-500/10',   'text' => 'text-sky-300',   'border' => 'border-sky-400/30',   'icon' => 'ph-calendar-blank'],
                                'Jumat'  => ['bg' => 'bg-emerald-500/10', 'text' => 'text-emerald-300', 'border' => 'border-emerald-400/30', 'icon' => 'ph-mosque'],
                            ];
                        @endphp
                        <div class="bg-slate-900/90 rounded-[2rem] border border-white/10 overflow-hidden shadow-lg mt-6">
                            <div class="overflow-x-auto overflow-y-auto max-h-[500px] custom-scrollbar">
                                <table class="w-full text-left text-sm relative text-slate-200">
                                    <thead class="bg-[#021124]/90 backdrop-blur-sm text-xs font-bold text-sky-300 uppercase border-b border-white/10 sticky top-0 z-10">
                                        <tr>
                                            <th class="px-5 py-3">Hari</th>
                                            <th class="px-5 py-3">Waktu</th>
                                            <th class="px-5 py-3">Nama Kegiatan</th>
                                            <th class="px-5 py-3">Suara Bel</th>
                                            <th class="px-5 py-3 text-center text-emerald-400">Ulang</th>
                                            <th class="px-5 py-3 text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-white/5">
                                        @forelse($learningSchedules ?? [] as $ls)
                                        <tr class="hover:bg-white/5 transition-colors group">
                                            <td class="px-5 py-3">
                                                @php $style = $dayBadgeStyles[$ls->day_type ?? ''] ?? ['bg' => 'bg-slate-800', 'text' => 'text-slate-300', 'border' => 'border-white/10', 'icon' => 'ph-calendar-blank']; @endphp
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md {{ $style['bg'] }} {{ $style['text'] }} border {{ $style['border'] }} text-[10px] font-black uppercase tracking-wider"><i class="ph-fill {{ $style['icon'] }}"></i> {{ $ls->day_type ?? '-' }}</span>
                                            </td>
                                            <td class="px-5 py-3 font-bold text-white whitespace-nowrap">
                                                <i class="ph-fill ph-clock text-sky-400 mr-1 opacity-70 group-hover:opacity-100 transition-opacity"></i>
                                                {{ \Carbon\Carbon::parse($ls->trigger_time)->format('H:i') }}
                                            </td>
                                            <td class="px-5 py-3 text-xs font-bold text-slate-300">
                                                {{ $ls->activity_name }}
                                            </td>
                                            <td class="px-5 py-3">
                                                @if(isset($ls->audio_file) && $ls->audio_file)
                                                    <audio controls class="h-8 w-40 rounded-full [color-scheme:dark]">
                                                        <source src="{{ asset('storage/' . $ls->audio_file) }}" type="audio/mpeg">
                                                    </audio>
                                                @else
                                                    <span class="text-[10px] font-bold bg-slate-800 text-slate-400 px-2 py-1 rounded-md border border-white/10">Default Sound</span>
                                                @endif
                                            </td>
                                            <td class="px-5 py-3">
                                                @php $rc = $ls->repeat_count ?? 1; @endphp
                                                <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-1 rounded-md border
                                                    {{ $rc >= 3 ? 'bg-emerald-900/40 text-emerald-300 border-emerald-500/30' : ($rc == 2 ? 'bg-sky-900/40 text-sky-300 border-sky-500/30' : 'bg-slate-800 text-slate-400 border-white/10') }}">
                                                    <i class="ph-bold ph-repeat"></i> {{ $rc }}x
                                                </span>
                                            </td>
                                            <td class="px-5 py-3 flex items-center justify-center gap-2">
                                                <button type="button" @click="$dispatch('open-edit-bel-modal', {{ json_encode($ls) }})" class="w-7 h-7 inline-flex items-center justify-center rounded-lg bg-slate-800 text-amber-400 hover:bg-amber-500 hover:text-white transition-all border border-white/10">
                                                    <i class="ph-bold ph-pencil-simple"></i>
                                                </button>
                                                <form id="delete-bel-{{ $ls->id }}" action="{{ route('schedules.learning.destroy', $ls->id) }}" method="POST">
                                                    @csrf @method('DELETE')
                                                    <button type="button" onclick="confirmDelete('delete-bel-{{ $ls->id }}', 'Yakin ingin menghapus jadwal bel ini?')" class="w-7 h-7 inline-flex items-center justify-center rounded-lg bg-slate-800 text-rose-400 hover:bg-rose-500 hover:text-white transition-all border border-white/10">
                                                        <i class="ph-bold ph-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="5" class="px-5 py-8 text-center text-slate-400 font-bold text-sm bg-slate-900/50">Belum ada jadwal bel pembelajaran yang diatur.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                            </div> {{-- End Sub-Tab Regular --}}

                            {{-- SUB-TAB B: BEL UJIAN (BERDASARKAN TANGGAL KHUSUS) --}}
                            <div x-show="bellSubTab === 'exam'" x-cloak class="space-y-6">
                                <div class="p-4 rounded-2xl bg-amber-500/10 border border-amber-400/25 text-xs text-amber-200 font-semibold flex items-start gap-3">
                                    <i class="ph-fill ph-info text-lg text-amber-400 shrink-0 mt-0.5"></i>
                                    <span>Jadwal <strong>Bel Ujian</strong> diatur per tanggal tertentu. Pada tanggal yang memiliki Bel Ujian berstatus <strong>Aktif</strong>, Kiosk & Display otomatis memutar Bel Ujian dan menahan Bel Harian tanpa menghapus jadwal Bel Harian Anda.</span>
                                </div>

                                {{-- Form Tambah Bel Ujian --}}
                                <form action="{{ route('schedules.learning.store') }}" method="POST" enctype="multipart/form-data" class="bg-slate-900/70 p-6 rounded-[2rem] border border-white/10 shadow-lg">
                                    @csrf
                                    <input type="hidden" name="bell_category" value="exam">
                                    <div class="bg-slate-900 p-4 rounded-xl border border-white/10 shadow-sm space-y-4">
                                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                                            <div class="sm:col-span-3">
                                                <label class="block text-[10px] font-bold text-amber-300 uppercase mb-1.5 ml-1">Tanggal Ujian</label>
                                                <input type="date" name="special_date" value="{{ old('special_date') }}" required
                                                       class="w-full text-xs font-bold rounded-lg border-white/10 bg-slate-950 text-white focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20 py-2.5 px-3">
                                            </div>
                                            <div class="sm:col-span-5">
                                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5 ml-1">Nama Sesi / Kegiatan Bel Ujian</label>
                                                <input type="text" name="activity_name" placeholder="Cth: Bel Masuk Ruang Ujian, Mulai Sesi 1..." required
                                                       class="w-full text-sm font-bold rounded-lg border-white/10 bg-slate-950 text-white placeholder-slate-500 focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20 py-2.5 px-3">
                                            </div>
                                            <div class="sm:col-span-2">
                                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5 ml-1">Jam Bunyi</label>
                                                <input type="time" name="trigger_time" required
                                                       class="w-full text-sm font-mono font-bold rounded-lg border-white/10 bg-slate-950 text-white focus:border-amber-400 focus:ring-2 focus:ring-amber-400/20 py-2.5 px-3">
                                            </div>
                                            <div class="sm:col-span-2">
                                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5 ml-1">Ulangi</label>
                                                <select name="repeat_count" class="w-full text-xs font-bold rounded-lg border-white/10 bg-slate-950 text-white py-2.5 px-2.5 cursor-pointer">
                                                    <option value="1">1x</option>
                                                    <option value="2">2x</option>
                                                    <option value="3">3x</option>
                                                    <option value="4">4x</option>
                                                    <option value="5">5x</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 pt-1">
                                            <div class="flex-1">
                                                <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1.5 ml-1">Audio Bel Ujian (MP3/WAV, Opsional)</label>
                                                <input type="file" name="audio_file" accept=".mp3,.wav"
                                                       class="w-full text-xs text-slate-300 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-amber-500/20 file:text-amber-300 hover:file:bg-amber-500/30 bg-slate-950 rounded-lg border border-white/10">
                                            </div>
                                            <button type="submit" class="px-6 py-3 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-400 hover:to-orange-400 text-white font-black text-xs uppercase tracking-wider rounded-xl shadow-lg transition flex items-center justify-center gap-2 shrink-0" style="color: #ffffff !important;">
                                                <i class="ph-bold ph-plus-circle text-base"></i> Tambah Bel Ujian
                                            </button>
                                        </div>
                                    </div>
                                </form>

                                {{-- Daftar Bel Ujian --}}
                                <div class="bg-slate-900/70 rounded-[2rem] border border-white/10 overflow-hidden shadow-lg">
                                    <div class="overflow-x-auto">
                                        <table class="w-full text-left border-collapse">
                                            <thead>
                                                <tr class="bg-slate-950/60 border-b border-white/10 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                                    <th class="px-5 py-4">Hari & Tanggal</th>
                                                    <th class="px-5 py-4">Kegiatan Bel Ujian</th>
                                                    <th class="px-5 py-4">Jam & Ulang</th>
                                                    <th class="px-5 py-4 text-center">Audio</th>
                                                    <th class="px-5 py-4 text-center">Status</th>
                                                    <th class="px-5 py-4 text-right">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-white/10 text-xs font-bold text-slate-200">
                                                @forelse($examBells ?? [] as $eb)
                                                    <tr class="hover:bg-white/5 transition-colors">
                                                        <td class="px-5 py-3.5 whitespace-nowrap">
                                                            <span class="px-2.5 py-1 rounded-lg bg-amber-500/20 text-amber-300 border border-amber-400/30 font-bold">
                                                                {{ $eb->special_date ? \Carbon\Carbon::parse($eb->special_date)->translatedFormat('l, d M Y') : ($eb->day_type ?? '-') }}
                                                            </span>
                                                        </td>
                                                        <td class="px-5 py-3.5 text-white">{{ $eb->activity_name }}</td>
                                                        <td class="px-5 py-3.5 font-mono text-sky-300">
                                                            {{ \Carbon\Carbon::parse($eb->trigger_time)->format('H:i') }} WIB
                                                            <span class="ml-1 text-[10px] text-slate-400">({{ $eb->repeat_count ?? 1 }}x)</span>
                                                        </td>
                                                        <td class="px-5 py-3.5 text-center">
                                                            @if($eb->audio_file)
                                                                <audio controls class="h-7 w-40 mx-auto">
                                                                    <source src="{{ asset('storage/' . $eb->audio_file) }}">
                                                                </audio>
                                                            @else
                                                                <span class="text-slate-500 text-[11px]">Bawaan Sistem</span>
                                                            @endif
                                                        </td>
                                                        <td class="px-5 py-3.5 text-center">
                                                            <form action="{{ route('schedules.learning.toggle', $eb->id) }}" method="POST" class="inline">
                                                                @csrf
                                                                <button type="submit" class="px-2.5 py-1 rounded-full text-[10px] font-black border transition {{ ($eb->is_active ?? true) ? 'bg-emerald-500/20 text-emerald-300 border-emerald-400/30 hover:bg-emerald-500/30' : 'bg-slate-700/50 text-slate-400 border-white/10 hover:bg-slate-700' }}">
                                                                    {{ ($eb->is_active ?? true) ? 'Aktif' : 'Nonaktif' }}
                                                                </button>
                                                            </form>
                                                        </td>
                                                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                                            <button type="button"
                                                                    @click="$dispatch('open-edit-bel-modal', {
                                                                        id: {{ $eb->id }},
                                                                        bell_category: 'exam',
                                                                        special_date: @js($eb->special_date ?? ''),
                                                                        day_type: @js($eb->day_type ?? 'Senin'),
                                                                        activity_name: @js($eb->activity_name),
                                                                        trigger_time: @js($eb->trigger_time),
                                                                        repeat_count: {{ $eb->repeat_count ?? 1 }}
                                                                    })"
                                                                    class="w-7 h-7 inline-flex items-center justify-center rounded-lg bg-slate-800 text-sky-400 hover:bg-sky-600 hover:text-white transition-all border border-white/10 mr-1" title="Edit Bel Ujian">
                                                                <i class="ph-bold ph-pencil-simple"></i>
                                                            </button>
                                                            <form action="{{ route('schedules.learning.destroy', $eb->id) }}" method="POST" id="delete-exambel-{{ $eb->id }}" class="inline">
                                                                @csrf @method('DELETE')
                                                                <button type="button" onclick="confirmDelete('delete-exambel-{{ $eb->id }}', 'Yakin ingin menghapus bel ujian ini?')" class="w-7 h-7 inline-flex items-center justify-center rounded-lg bg-slate-800 text-rose-400 hover:bg-rose-500 hover:text-white transition-all border border-white/10" title="Hapus Bel Ujian">
                                                                    <i class="ph-bold ph-trash"></i>
                                                                </button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="6" class="px-5 py-10 text-center text-slate-400 font-semibold text-sm">
                                                            Belum ada jadwal Bel Ujian. Tambahkan tanggal ujian di form atas — Bel Harian Anda tetap aman tersimpan.
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div> {{-- End Sub-Tab Exam --}}

                        </div> {{-- End bellSubTab Wrapper --}}

                    </div>
                </div>
            </div>
        </div>

        {{-- Alpine Component: Edit Bel Modal (Reguler & Ujian) --}}
        <div x-data="{
                showModal: false,
                editId: '',
                editCategory: 'regular',
                editSpecialDate: '',
                editDay: 'Senin',
                editName: '',
                editTime: '',
                editRepeat: 1,
                formAction: ''
            }"
            @open-edit-bel-modal.window="
                showModal = true;
                editId = $event.detail.id;
                editCategory = $event.detail.bell_category ?? 'regular';
                editSpecialDate = $event.detail.special_date ?? '';
                editDay = $event.detail.day_type ?? 'Senin';
                editName = $event.detail.activity_name;
                editTime = $event.detail.trigger_time.substring(0, 5);
                editRepeat = parseInt($event.detail.repeat_count) || 1;
                formAction = '{{ url('schedules/learning') }}/' + editId;
            "
        >
            <div x-show="showModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto">
                <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                    <div x-show="showModal" 
                         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                         @click="showModal = false" class="fixed inset-0 transition-opacity bg-slate-950/80 backdrop-blur-md" aria-hidden="true"></div>

                    <div x-show="showModal"
                         x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                         x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                         class="inline-block w-full max-w-md p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-[#021124] text-white shadow-2xl rounded-[2rem] border border-white/10">
                        <div class="flex items-center justify-between mb-5">
                            <h3 class="text-lg font-black text-white" x-text="editCategory === 'exam' ? 'Edit Jadwal Bel Ujian' : 'Edit Jadwal Bel'"></h3>
                            <button @click="showModal = false" class="text-slate-400 hover:text-white transition-colors">
                                <i class="ph-bold ph-x text-xl"></i>
                            </button>
                        </div>
                        <form :action="formAction" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="bell_category" :value="editCategory">
                            <div class="space-y-4">
                                <div x-show="editCategory === 'exam'">
                                    <label class="block text-[10px] font-bold text-amber-300 uppercase mb-2 ml-1">Tanggal Ujian</label>
                                    <input type="date" name="special_date" x-model="editSpecialDate" :required="editCategory === 'exam'" :disabled="editCategory !== 'exam'" class="w-full text-sm font-bold rounded-lg border-white/10 focus:border-amber-400 py-2.5 bg-slate-900 text-white [color-scheme:dark]">
                                </div>
                                <div x-show="editCategory !== 'exam'">
                                    <label class="block text-[10px] font-bold text-sky-300 uppercase mb-2 ml-1">Hari</label>
                                    <select name="day_type" x-model="editDay" :required="editCategory !== 'exam'" :disabled="editCategory === 'exam'" class="w-full text-sm font-bold rounded-lg border-white/10 focus:border-sky-400 py-2.5 bg-slate-900 text-white [color-scheme:dark]">
                                        <option value="Senin" class="bg-slate-900 text-white">Senin</option>
                                        <option value="Selasa" class="bg-slate-900 text-white">Selasa</option>
                                        <option value="Rabu" class="bg-slate-900 text-white">Rabu</option>
                                        <option value="Kamis" class="bg-slate-900 text-white">Kamis</option>
                                        <option value="Jumat" class="bg-slate-900 text-white">Jumat</option>
                                    </select>
                                    <p class="text-[10px] text-slate-400 font-semibold ml-1 mt-1">*Edit hanya berlaku untuk 1 entri/hari ini. Kalau mau ubah beberapa hari sekaligus, hapus lalu tambah ulang lewat form di atas.</p>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-sky-300 uppercase mb-2 ml-1">Nama Kegiatan</label>
                                    <input type="text" name="activity_name" x-model="editName" required class="w-full text-sm font-bold rounded-lg border-white/10 focus:border-sky-400 py-2.5 bg-slate-900 text-white placeholder-slate-500">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-sky-300 uppercase mb-2 ml-1">Waktu</label>
                                    <input type="time" name="trigger_time" x-model="editTime" required class="w-full text-sm font-bold rounded-lg border-white/10 focus:border-sky-400 py-2.5 bg-slate-900 text-white [color-scheme:dark]">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-sky-300 uppercase mb-2 ml-1">File Audio Baru (Opsional)</label>
                                    <input type="file" name="audio_file" accept=".mp3,.wav" class="w-full text-xs font-bold rounded-lg border border-white/10 focus:border-sky-400 p-2 bg-slate-900 text-white file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-bold file:bg-[#0d52a1] file:text-white hover:file:bg-sky-600">
                                    <p class="text-[10px] text-slate-400 font-semibold ml-1 mt-1">*Kosongkan jika tidak ingin mengubah audio saat ini.</p>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-emerald-400 uppercase mb-2 ml-1">Ulangi Bel</label>
                                    <select name="repeat_count" x-model="editRepeat" class="w-full text-sm font-bold rounded-lg border-white/10 focus:border-emerald-400 py-2.5 bg-slate-900 text-white [color-scheme:dark]">
                                        <option value="1">1x (Sekali)</option>
                                        <option value="2">2x (Dua kali)</option>
                                        <option value="3">3x (Tiga kali)</option>
                                        <option value="4">4x (Empat kali)</option>
                                        <option value="5">5x (Lima kali)</option>
                                    </select>
                                </div>
                                <div class="mt-6 flex justify-end gap-3">
                                    <button type="button" @click="showModal = false" class="px-5 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold rounded-xl transition-all text-sm border border-white/10">Batal</button>
                                    <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-[#0d52a1] to-sky-600 hover:from-sky-600 hover:to-[#0d52a1] text-white font-bold rounded-xl transition-all shadow-md active:scale-95 text-sm inline-flex items-center gap-2 border border-sky-400/30">
                                        <i class="ph-bold ph-floppy-disk"></i> Simpan
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        {{-- End Edit Bel Modal --}}

        {{-- Alpine Component: Edit Sesi Modal --}}
        <div x-data="{
                showSessModal: false,
                sessId: '',
                sessName: '',
                sessSchedType: 'regular',
                sessDayName: 'Semua',
                sessSpecialDate: '',
                sessTargetType: 'grade',
                sessTargetValue: '7',
                sessStartIn: '',
                sessEndIn: '',
                sessStartOut: '',
                sessEndOut: '',
                sessAction: ''
            }"
            @open-edit-session-modal.window="
                showSessModal = true;
                sessId = $event.detail.id;
                sessName = $event.detail.session_name;
                sessSchedType = $event.detail.schedule_type;
                sessDayName = $event.detail.day_name || 'Semua';
                sessSpecialDate = $event.detail.special_date || '';
                sessTargetType = $event.detail.target_type;
                sessTargetValue = String($event.detail.target_value);
                sessStartIn = $event.detail.start_in;
                sessEndIn = $event.detail.end_in;
                sessStartOut = $event.detail.start_out;
                sessEndOut = $event.detail.end_out;
                sessAction = '{{ url('schedules/sessions') }}/' + sessId;
            "
        >
            <div x-show="showSessModal" style="display: none;" class="fixed inset-0 z-50 overflow-y-auto">
                <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                    <div x-show="showSessModal" @click="showSessModal = false" class="fixed inset-0 transition-opacity bg-slate-950/80 backdrop-blur-md"></div>

                    <div x-show="showSessModal" class="inline-block w-full max-w-lg p-6 my-8 overflow-hidden text-left align-middle transition-all transform bg-[#021124] text-white shadow-2xl rounded-[2rem] border border-white/10 relative z-10">
                        <div class="flex items-center justify-between mb-5">
                            <h3 class="text-lg font-black text-white">Edit Jadwal Sesi / Shift</h3>
                            <button type="button" @click="showSessModal = false" class="text-slate-400 hover:text-white transition-colors">
                                <i class="ph-bold ph-x text-xl"></i>
                            </button>
                        </div>
                        <form :action="sessAction" method="POST" class="space-y-4">
                            @csrf
                            @method('PUT')
                            <div>
                                <label class="block text-[10px] font-bold text-sky-300 uppercase mb-1.5 ml-1">Nama Sesi</label>
                                <input type="text" name="session_name" x-model="sessName" required class="w-full text-sm font-bold rounded-xl border-white/15 bg-slate-900 text-white py-2.5 px-3.5">
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[10px] font-bold text-sky-300 uppercase mb-1.5 ml-1">Jenis Jadwal</label>
                                    <select name="schedule_type" x-model="sessSchedType" class="w-full text-xs font-bold rounded-xl border-white/15 bg-slate-900 text-white py-2.5 px-3">
                                        <option value="regular">Reguler (Berulang)</option>
                                        <option value="special">Khusus (Tanggal)</option>
                                    </select>
                                </div>
                                <div x-show="sessSchedType === 'regular'">
                                    <label class="block text-[10px] font-bold text-sky-300 uppercase mb-1.5 ml-1">Berlaku Hari</label>
                                    <select name="day_name" x-model="sessDayName" :disabled="sessSchedType !== 'regular'" class="w-full text-xs font-bold rounded-xl border-white/15 bg-slate-900 text-white py-2.5 px-3">
                                        <option value="Semua">Semua Hari</option>
                                        <option value="Senin">Senin</option>
                                        <option value="Selasa-Kamis">Selasa - Kamis</option>
                                        <option value="Jumat">Jumat</option>
                                    </select>
                                </div>
                                <div x-show="sessSchedType === 'special'">
                                    <label class="block text-[10px] font-bold text-amber-300 uppercase mb-1.5 ml-1">Tanggal Khusus</label>
                                    <input type="date" name="special_date" x-model="sessSpecialDate" :disabled="sessSchedType !== 'special'" class="w-full text-xs font-bold rounded-xl border-white/15 bg-slate-900 text-white py-2.5 px-3 [color-scheme:dark]">
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[10px] font-bold text-sky-300 uppercase mb-1.5 ml-1">Target Siswa</label>
                                    <select name="target_type" x-model="sessTargetType" class="w-full text-xs font-bold rounded-xl border-white/15 bg-slate-900 text-white py-2.5 px-3">
                                        <option value="grade">Per Tingkat (7/8/9)</option>
                                        <option value="class">Per Kelas Spesifik</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-sky-300 uppercase mb-1.5 ml-1">Pilih Tingkat / Kelas</label>
                                    <select x-show="sessTargetType === 'grade'" :disabled="sessTargetType !== 'grade'" name="target_value" x-model="sessTargetValue" class="w-full text-xs font-bold rounded-xl border-white/15 bg-slate-900 text-white py-2.5 px-3">
                                        <option value="7">Semua Kelas 7</option>
                                        <option value="8">Semua Kelas 8</option>
                                        <option value="9">Semua Kelas 9</option>
                                    </select>
                                    <select x-show="sessTargetType === 'class'" :disabled="sessTargetType !== 'class'" name="target_value" x-model="sessTargetValue" class="w-full text-xs font-bold rounded-xl border-white/15 bg-slate-900 text-white py-2.5 px-3">
                                        @foreach($classes ?? [] as $cls)
                                            <option value="{{ $cls->id }}">{{ $cls->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-[10px] font-bold text-emerald-300 uppercase mb-1 ml-1">Buka Masuk</label>
                                    <input type="time" name="start_in" x-model="sessStartIn" required class="w-full text-xs font-mono font-bold rounded-xl border-white/15 bg-slate-900 text-white py-2.5 px-3 [color-scheme:dark]">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-amber-300 uppercase mb-1 ml-1">Batas Tepat Waktu</label>
                                    <input type="time" name="end_in" x-model="sessEndIn" required class="w-full text-xs font-mono font-bold rounded-xl border-white/15 bg-slate-900 text-white py-2.5 px-3 [color-scheme:dark]">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-sky-300 uppercase mb-1 ml-1">Mulai Pulang</label>
                                    <input type="time" name="start_out" x-model="sessStartOut" required class="w-full text-xs font-mono font-bold rounded-xl border-white/15 bg-slate-900 text-white py-2.5 px-3 [color-scheme:dark]">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-bold text-rose-300 uppercase mb-1 ml-1">Tutup Pulang</label>
                                    <input type="time" name="end_out" x-model="sessEndOut" required class="w-full text-xs font-mono font-bold rounded-xl border-white/15 bg-slate-900 text-white py-2.5 px-3 [color-scheme:dark]">
                                </div>
                            </div>

                            <div class="mt-6 flex justify-end gap-3 pt-2">
                                <button type="button" @click="showSessModal = false" class="px-5 py-2.5 bg-slate-800 hover:bg-slate-700 text-slate-300 font-bold rounded-xl transition-all text-sm border border-white/10">Batal</button>
                                <button type="submit" class="px-5 py-2.5 bg-gradient-to-r from-[#0d52a1] to-sky-600 hover:from-sky-600 hover:to-[#0d52a1] text-white font-bold rounded-xl transition-all shadow-md text-sm inline-flex items-center gap-2 border border-sky-400/30" style="color: #ffffff !important;">
                                    <i class="ph-bold ph-floppy-disk"></i> Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        {{-- End Edit Sesi Modal --}}

    </div>

    {{-- SweetAlert2 Library --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        function confirmDelete(formId, message) {
            Swal.fire({
                title: 'Hapus Data?',
                text: message,
                icon: 'warning',
                showCancelButton: true,
                background: '#021124',
                color: '#fff',
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#475569',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                customClass: {
                    popup: 'rounded-[2rem] font-sans border border-white/10 bg-[#021124] text-white shadow-2xl',
                    confirmButton: 'bg-rose-600 text-white px-6 py-3.5 rounded-xl font-bold hover:bg-rose-700 transition-colors mx-2 shadow-lg shadow-rose-950/40',
                    cancelButton: 'bg-slate-800 text-slate-300 px-6 py-3.5 rounded-xl font-bold hover:bg-slate-700 transition-colors mx-2 border border-white/10'
                },
                buttonsStyling: false
            }).then((result) => {
                if (result.isConfirmed) {
                    const form = document.getElementById(formId);
                    if (form) form.submit();
                }
            });
        }
    </script>
</x-app-layout>