{{-- Halaman ini adalah tampilan untuk resources/views/students/edit.blade.php --}}
<x-app-layout>
    {{-- Flatpickr CSS (Untuk Datepicker Cantik) --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/dark.css">

    <div class="py-8 sm:py-10 font-sans text-slate-100 bg-[#020b18] relative overflow-hidden min-h-screen">
        <div class="bg-gradient-to-b from-[#0d52a1]/20 via-[#031d3d]/10 to-transparent opacity-30 pointer-events-none -z-10 blur-3xl absolute inset-0"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            {{-- Tombol Kembali & Header Section --}}
            @php
                $backUrl = $student->status === 'graduated' ? route('admin.alumni.index') : route('students.index', request()->query());
            @endphp

            {{-- HERO HEADER --}}
            <div class="animate-enter relative rounded-[2.5rem] bg-gradient-to-br from-[#0d52a1]/85 via-[#031d3d]/90 to-[#021124]/95 p-6 md:p-8 mb-8 text-white shadow-2xl shadow-[#0d52a1]/25 border border-white/20 backdrop-blur-2xl overflow-hidden group">
                <div class="absolute inset-0 rounded-[2.5rem] pointer-events-none border-t border-l border-white/30"></div>
                <div class="absolute inset-0 opacity-[0.03] bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] pointer-events-none mix-blend-overlay"></div>

                <div class="absolute -top-16 -right-16 w-80 h-80 bg-[#56bbf1]/20 rounded-full blur-[100px] pointer-events-none"></div>
                <div class="absolute -bottom-16 -left-16 w-72 h-72 bg-[#0d52a1]/30 rounded-full blur-[90px] pointer-events-none"></div>

                <div class="relative z-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                    <div class="space-y-3 max-w-3xl">
                        <div class="flex flex-wrap items-center gap-2">
                            <a href="{{ $backUrl }}" class="btn-back-confirm inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/10 hover:bg-white/20 text-slate-300 hover:text-white border border-white/15 text-xs font-bold transition-all shadow-sm">
                                <i class="ph-bold ph-arrow-left text-sky-400"></i>
                                <span>Kembali</span>
                            </a>
                            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-sky-500/10 border border-sky-400/30 text-sky-300 text-xs font-bold uppercase tracking-wider backdrop-blur-md shadow-sm">
                                <i class="ph-bold ph-note-pencil text-sky-400"></i>
                                Edit Buku Induk Siswa
                            </div>
                        </div>

                        <h1 class="text-2xl sm:text-3xl md:text-4xl font-black tracking-tight leading-snug text-white">
                            <span class="block text-slate-100">Lengkapi & Perbarui Data Siswa</span>
                            <span class="block text-transparent bg-clip-text bg-gradient-to-r from-[#56bbf1] via-sky-200 to-[#38bdf8]">{{ $student->name }}</span>
                        </h1>
                        <div class="flex flex-wrap items-center gap-3 text-slate-300 text-xs sm:text-sm font-medium">
                            <span class="inline-flex items-center gap-1.5 bg-white/10 border border-white/15 px-3 py-1 rounded-xl">
                                <i class="ph-bold ph-identification-badge text-sky-400"></i>
                                NISN: <strong class="text-white font-mono ml-1">{{ $student->student_id }}</strong>
                            </span>
                            @if($student->nis)
                            <span class="inline-flex items-center gap-1.5 bg-white/10 border border-white/15 px-3 py-1 rounded-xl">
                                <i class="ph-bold ph-[#56bbf1] ph-hash text-sky-400"></i>
                                NIS: <strong class="text-white font-mono ml-1">{{ $student->nis }}</strong>
                            </span>
                            @endif
                            <span class="inline-flex items-center gap-1.5 bg-white/10 border border-white/15 px-3 py-1 rounded-xl">
                                <i class="ph-bold ph-chalkboard-teacher text-sky-400"></i>
                                Kelas: <strong class="text-sky-300 ml-1">{{ $student->class ? $student->class->name : '-' }}</strong>
                            </span>
                        </div>
                    </div>

                    <div class="shrink-0 flex items-center gap-3">
                        <a href="{{ route('students.show', $student->id) }}" target="_blank" class="px-5 py-3 bg-white/10 hover:bg-white/20 border border-white/20 text-white rounded-2xl font-bold text-sm transition-all flex items-center gap-2 shadow-sm backdrop-blur-md active:scale-95">
                            <i class="ph-bold ph-eye text-sky-400 text-lg"></i>
                            <span>Lihat Profil</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Tampilkan Error Validasi --}}
            @if ($errors->any())
                <div class="mb-6 p-4 bg-rose-500/10 border border-rose-500/30 text-rose-200 rounded-2xl text-sm flex items-start gap-3 shadow-xl backdrop-blur-md">
                    <i class="ph-fill ph-warning-circle text-2xl text-rose-400 shrink-0 mt-0.5"></i>
                    <div>
                        <span class="font-bold block mb-1 text-rose-300">Gagal Menyimpan Perubahan:</span>
                        <ul class="list-disc list-inside space-y-0.5 text-rose-200/90">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            {{-- BANNER PERINGATAN JIKA STATUS SISWA ADALAH ALUMNI / LULUS --}}
            @if($student->status === 'graduated')
                <div class="mb-6 p-5 bg-amber-500/10 border border-amber-500/30 rounded-2xl flex flex-col md:flex-row items-start md:items-center gap-4 shadow-xl relative overflow-hidden backdrop-blur-md">
                    <div class="w-12 h-12 bg-amber-500/20 rounded-xl flex items-center justify-center shrink-0 text-amber-400 border border-amber-400/30 relative z-10">
                        <i class="ph-duotone ph-warning text-2xl"></i>
                    </div>
                    <div class="relative z-10 flex-1">
                        <h3 class="font-black text-amber-300 text-base">Mode Edit Arsip Alumni Terbuka</h3>
                        <p class="text-amber-200/80 text-xs sm:text-sm font-medium mt-0.5">
                            Siswa ini telah berstatus <b>Alumni (Lulus)</b>. Segala perubahan yang Anda lakukan akan langsung memperbarui arsip permanen Buku Induk sekolah.
                        </p>
                    </div>
                    <div class="relative z-10 shrink-0 mt-2 md:mt-0">
                        <a href="{{ route('admin.alumni.edit', $student->id) }}" class="px-4 py-2 bg-amber-500/20 hover:bg-amber-500/30 border border-amber-400/40 text-amber-200 font-bold rounded-xl transition-all text-xs flex items-center gap-2 shadow-sm">
                            <i class="ph-bold ph-graduation-cap"></i> Form Tracer Study
                        </a>
                    </div>
                </div>
            @endif

            {{-- FORM MAIN CONTAINER CARD --}}
            <div class="bg-gradient-to-br from-[#031d3d]/90 via-[#021124]/95 to-[#021124] rounded-[2.5rem] shadow-2xl shadow-black/50 border border-white/15 overflow-hidden backdrop-blur-xl" x-data="{ tab: 'pribadi' }">
                
                {{-- TAB NAVIGATION --}}
                @php
                    $reportArchiveCount = isset($reportArchives) ? $reportArchives->count() : 0;
                @endphp
                <div class="bg-[#021124]/80 border-b border-white/10 px-4 sm:px-6 pt-4 flex gap-2 overflow-x-auto custom-scrollbar">
                    @foreach(['pribadi' => ['A. Pribadi', 'ph-user'], 'tempat_tinggal' => ['B. Alamat', 'ph-house-line'], 'kesehatan' => ['C. Kesehatan', 'ph-heartbeat'], 'pendidikan' => ['D. Pendidikan', 'ph-graduation-cap'], 'orangtua' => ['E. Ortu & Wali', 'ph-users'], 'tamat' => ['F. Mutasi & Tamat', 'ph-file-arrow-up'], 'rapor' => ['G. Arsip Rapor', 'ph-file-pdf'], 'ringkasan' => ['H. Ringkasan 360°', 'ph-chart-pie-slice']] as $key => [$label, $icon])
                        <button type="button" @click="tab = '{{ $key }}'" 
                            :class="{ 
                                'bg-gradient-to-r from-[#0d52a1] to-sky-600 text-white shadow-lg border-sky-400/40 border-b-transparent ring-1 ring-sky-400/40': tab === '{{ $key }}', 
                                'text-slate-400 hover:text-white hover:bg-white/5 border-transparent': tab !== '{{ $key }}' 
                            }" 
                            class="px-4 sm:px-5 py-3 rounded-t-xl border-t border-x font-bold text-xs sm:text-sm whitespace-nowrap transition-all relative z-10 flex items-center gap-2">
                            <i class="ph-bold {{ $icon }} text-base" :class="{ 'text-sky-300': tab === '{{ $key }}', 'text-slate-400': tab !== '{{ $key }}' }"></i>
                            <span>{{ $label }}</span>
                            @if($key === 'rapor' && $reportArchiveCount > 0)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-black bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">
                                    {{ $reportArchiveCount }}
                                </span>
                            @endif
                        </button>
                    @endforeach
                </div>

                {{-- FORM UPDATE --}}
                <form id="edit-student-form" x-show="tab !== 'rapor' && tab !== 'ringkasan'" action="{{ route('students.update', array_merge(['student' => $student->id], request()->query())) }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8 md:p-10">
                    @csrf
                    @method('PUT')
                    
                    {{-- TAB A: PRIBADI --}}
                    <div x-show="tab === 'pribadi'" class="space-y-8">
                        
                        {{-- FOTO & IDENTITAS --}}
                        <div class="flex flex-col md:flex-row gap-8 items-start border-b border-white/10 pb-8">
                            <div class="w-full md:w-1/4 flex flex-col items-center gap-4">
                                <div class="relative group">
                                    <div class="w-40 h-48 bg-[#021124] rounded-2xl border-2 border-dashed border-white/20 group-hover:border-sky-400 flex items-center justify-center overflow-hidden shadow-xl transition-all">
                                        @if($student->photo_path)
                                            <img id="photo-preview" src="{{ asset('storage/' . $student->photo_path) }}" alt="Foto Siswa" class="w-full h-full object-cover">
                                        @else
                                            <img id="photo-preview" src="https://ui-avatars.com/api/?name={{ urlencode($student->name) }}&background=0d52a1&color=fff&size=200" alt="Placeholder" class="w-full h-full object-cover opacity-80">
                                        @endif
                                    </div>
                                    <label for="photo-input" class="absolute inset-0 flex items-center justify-center bg-[#021124]/80 backdrop-blur-sm text-white text-xs font-bold opacity-0 group-hover:opacity-100 transition-all cursor-pointer rounded-2xl border border-sky-400/40">
                                        <i class="ph-bold ph-camera text-base mr-2 text-sky-400"></i> Ganti Foto
                                    </label>
                                </div>
                                <div class="text-center">
                                    <input type="file" name="photo" id="photo-input" accept="image/*" class="hidden"/>
                                    <p class="text-[11px] text-slate-400 font-medium">Format: JPG/PNG, Max: 2MB</p>
                                </div>

                                {{-- BIOMETRIK WAJAH (FACE RECOGNITION) & KONTROL VERIFIKASI / HAPUS FOTO --}}
                                @php
                                    $editFaceStatus = $student->face_status ?? 'unregistered';
                                    $editHasFace = !empty($student->face_descriptor);
                                @endphp
                                <div class="w-full bg-[#021124]/90 border border-white/10 rounded-2xl p-4 shadow-lg flex flex-col gap-3">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-1.5 text-xs font-black uppercase tracking-wider text-sky-400">
                                            <i class="ph-bold ph-scan text-sm"></i>
                                            <span>Biometrik Wajah</span>
                                        </div>
                                        <div id="face-status-badge">
                                            @if($editHasFace && $editFaceStatus === 'verified')
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">
                                                    <i class="ph-bold ph-seal-check text-xs"></i> Terverifikasi
                                                </span>
                                            @elseif($editHasFace && $editFaceStatus === 'pending')
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/15 text-amber-300 border border-amber-500/30">
                                                    <i class="ph-bold ph-clock-countdown text-xs"></i> Menunggu Verifikasi
                                                </span>
                                            @elseif($editHasFace)
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">
                                                    <i class="ph-bold ph-check-circle text-xs"></i> Terdaftar
                                                </span>
                                            @elseif($editFaceStatus === 'rejected')
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-500/15 text-rose-400 border border-rose-500/30">
                                                    <i class="ph-bold ph-warning-octagon text-xs"></i> Foto Direset
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/15 text-amber-400 border border-amber-500/30">
                                                    <i class="ph-bold ph-warning-circle text-xs"></i> Belum Ada
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <p class="text-[11px] text-slate-400 leading-relaxed">
                                        Daftarkan atau verifikasi pola wajah siswa untuk absensi otomatis via kamera HP guru / kiosk gerbang.
                                    </p>

                                    <div class="flex flex-col gap-2 pt-1">
                                        @if($editHasFace && $editFaceStatus === 'pending')
                                            <button type="button" onclick="document.getElementById('form-edit-verify-face').submit()"
                                                    class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-black transition-all shadow-md active:scale-95">
                                                <i class="ph-bold ph-seal-check text-sm"></i> Setujui Face ID Siswa
                                            </button>
                                        @endif

                                        {{-- Tombol Ambil via Kamera --}}
                                        <button type="button" id="btn-open-face-cam" class="w-full inline-flex items-center justify-center gap-2 px-3 py-2 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 text-white text-xs font-bold shadow-md shadow-sky-900/30 transition-all active:scale-95">
                                            <i class="ph-bold ph-camera text-sm"></i> Ambil via Kamera
                                        </button>

                                        {{-- Tombol Ekstrak dari Foto Profil --}}
                                        <button type="button" id="btn-extract-from-photo" class="w-full inline-flex items-center justify-center gap-2 px-3 py-2 rounded-xl bg-white/5 hover:bg-white/10 text-slate-300 hover:text-white border border-white/10 text-xs font-bold transition-all active:scale-95">
                                            <i class="ph-bold ph-sparkle text-sm text-sky-400"></i> Scan dari Foto Ini
                                        </button>

                                        {{-- Tombol Hapus Foto / Reset Face ID --}}
                                        @if($student->photo_path || $student->face_photo_path || $editHasFace)
                                            <button type="button" onclick="confirmResetStudentPhoto()" class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-rose-500/15 hover:bg-rose-500/25 border border-rose-500/30 text-rose-300 text-[11px] font-bold transition-all active:scale-95">
                                                <i class="ph-bold ph-trash"></i> Hapus Foto / Reset Face ID
                                            </button>
                                        @endif

                                        {{-- Tombol Hapus Data Wajah Saja (AJAX) --}}
                                        <button type="button" id="btn-delete-face" class="w-full inline-flex items-center justify-center gap-1.5 px-3 py-1.5 rounded-xl bg-rose-500/10 hover:bg-rose-500/20 text-rose-400 border border-rose-500/20 text-[11px] font-bold transition-all active:scale-95 {{ $student->face_embedding ? '' : 'hidden' }}">
                                            <i class="ph-bold ph-eraser"></i> Hapus Biometrik Saja
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="w-full md:w-3/4 grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Nama Lengkap *</label>
                                    <input type="text" name="name" value="{{ old('name', $student->name) }}" required class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white font-bold tracking-wide input-watch">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Nama Panggilan</label>
                                    <input type="text" name="nickname" value="{{ old('nickname', $student->nickname) }}" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch">
                                </div>
                                
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">NIS (Sekolah)</label>
                                    <input type="text" name="nis" value="{{ old('nis', $student->nis) }}" placeholder="Nomor Induk Sekolah" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white font-mono input-watch">
                                </div>
                                
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">NISN (Nasional) *</label>
                                    <input type="text" name="student_id" value="{{ old('student_id', $student->student_id) }}" required class="w-full rounded-xl bg-sky-500/10 border border-sky-400/30 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 font-mono text-sky-300 font-bold input-watch">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">NIK (Kependudukan)</label>
                                    <input type="text" name="nik" value="{{ old('nik', $student->nik) }}" placeholder="Nomor Induk Kependudukan 16 Digit" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white font-mono input-watch">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Kelas Saat Ini {{ $student->status === 'graduated' ? '' : '*' }}</label>
                                    <select name="class_id" {{ $student->status === 'graduated' ? '' : 'required' }} class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch">
                                        <option value="">-- Pilih Kelas --</option>
                                        @foreach($classes as $c)
                                            <option value="{{ $c->id }}" {{ old('class_id', $student->class_id) == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Tempat, Tanggal Lahir</label>
                                    <div class="flex gap-2">
                                        <input type="text" name="pob" value="{{ old('pob', $student->pob) }}" placeholder="Kota" class="w-1/2 rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch">
                                        <div class="relative w-1/2">
                                            <input type="text" name="dob" value="{{ old('dob', $student->dob ? \Carbon\Carbon::parse($student->dob)->format('Y-m-d') : '') }}" placeholder="dd/mm/yyyy" class="datepicker w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch">
                                            <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none text-slate-400"><i class="ph-bold ph-calendar-blank"></i></div>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Jenis Kelamin</label>
                                    <select name="gender" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch">
                                        <option value="L" {{ old('gender', $student->gender) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="P" {{ old('gender', $student->gender) == 'P' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Agama</label>
                                    <select name="religion" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch">
                                        <option value="Islam" {{ old('religion', $student->religion) == 'Islam' ? 'selected' : '' }}>Islam</option>
                                        <option value="Kristen" {{ old('religion', $student->religion) == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                                        <option value="Katolik" {{ old('religion', $student->religion) == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                                        <option value="Hindu" {{ old('religion', $student->religion) == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                        <option value="Buddha" {{ old('religion', $student->religion) == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                                        <option value="Konghucu" {{ old('religion', $student->religion) == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Kewarganegaraan</label>
                                    <input type="text" name="citizenship" value="{{ old('citizenship', $student->citizenship ?? 'WNI') }}" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Anak ke-</label>
                                    <input type="number" name="birth_order" value="{{ old('birth_order', $student->birth_order) }}" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Status Yatim</label>
                                    <select name="orphan_status" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch">
                                        <option value="Lengkap" {{ old('orphan_status', $student->orphan_status) == 'Lengkap' ? 'selected' : '' }}>Lengkap</option>
                                        <option value="Yatim" {{ old('orphan_status', $student->orphan_status) == 'Yatim' ? 'selected' : '' }}>Yatim</option>
                                        <option value="Piatu" {{ old('orphan_status', $student->orphan_status) == 'Piatu' ? 'selected' : '' }}>Piatu</option>
                                        <option value="Yatim Piatu" {{ old('orphan_status', $student->orphan_status) == 'Yatim Piatu' ? 'selected' : '' }}>Yatim Piatu</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Jumlah Saudara</label>
                                    <div class="flex gap-2 text-sm items-center">
                                        <input type="number" name="siblings_count" value="{{ old('siblings_count', $student->siblings_count) }}" placeholder="Kandung" class="w-1/3 rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] text-white text-center input-watch" title="Kandung">
                                        <input type="number" name="step_siblings_count" value="{{ old('step_siblings_count', $student->step_siblings_count) }}" placeholder="Tiri" class="w-1/3 rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] text-white text-center input-watch" title="Tiri">
                                        <input type="number" name="adoptive_siblings_count" value="{{ old('adoptive_siblings_count', $student->adoptive_siblings_count) }}" placeholder="Angkat" class="w-1/3 rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] text-white text-center input-watch" title="Angkat">
                                    </div>
                                    <p class="text-[11px] text-slate-400 mt-1 ml-1">Urutan: Kandung / Tiri / Angkat</p>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Bahasa Sehari-hari</label>
                                    <input type="text" name="daily_language" value="{{ old('daily_language', $student->daily_language) }}" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch">
                                </div>
                                
                                <div class="md:col-span-2">
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">RFID ID (Kartu Absensi / Perpus)</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-sky-400">
                                            <i class="ph-bold ph-identification-card text-lg"></i>
                                        </div>
                                        <input type="text" name="rfid_id" value="{{ old('rfid_id', $student->rfid_id) }}" placeholder="Tap Kartu RFID / Tempel ID" class="w-full pl-10 rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-sky-300 font-mono input-watch">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- TAB B: TEMPAT TINGGAL --}}
                    <div x-show="tab === 'tempat_tinggal'" class="space-y-6" style="display: none;">
                        <h3 class="text-lg font-bold text-sky-300 border-b border-white/10 pb-3 mb-6 flex items-center gap-2">
                            <i class="ph-bold ph-house-line text-sky-400"></i> Keterangan Tempat Tinggal
                        </h3>
                        <div>
                            <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Alamat Lengkap</label>
                            <textarea name="address" rows="3" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch">{{ old('address', $student->address) }}</textarea>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Nomor Telepon/HP (Siswa)</label>
                                <input type="text" name="phone" value="{{ old('phone', $student->phone) }}" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white font-mono input-watch">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Tinggal Bersama</label>
                                <select name="living_with" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch">
                                    <option value="Orang Tua" {{ old('living_with', $student->living_with) == 'Orang Tua' ? 'selected' : '' }}>Orang Tua</option>
                                    <option value="Wali" {{ old('living_with', $student->living_with) == 'Wali' ? 'selected' : '' }}>Wali</option>
                                    <option value="Asrama" {{ old('living_with', $student->living_with) == 'Asrama' ? 'selected' : '' }}>Asrama</option>
                                    <option value="Kost" {{ old('living_with', $student->living_with) == 'Kost' ? 'selected' : '' }}>Kost</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Jarak ke Sekolah</label>
                                <input type="text" name="distance_to_school" value="{{ old('distance_to_school', $student->distance_to_school) }}" placeholder="Contoh: 1 km" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Transportasi</label>
                                <input type="text" name="transport_mode" value="{{ old('transport_mode', $student->transport_mode) }}" placeholder="Jalan Kaki/Motor/Angkot" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch">
                            </div>
                        </div>
                    </div>

                    {{-- TAB C: KESEHATAN --}}
                    <div x-show="tab === 'kesehatan'" class="space-y-6" style="display: none;">
                        <h3 class="text-lg font-bold text-rose-300 border-b border-white/10 pb-3 mb-6 flex items-center gap-2">
                            <i class="ph-bold ph-heartbeat text-rose-400"></i> Keterangan Kesehatan
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Golongan Darah</label>
                                <select name="blood_type" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch">
                                    <option value="">-</option>
                                    @foreach(['A', 'B', 'AB', 'O'] as $b)
                                        <option value="{{ $b }}" {{ old('blood_type', $student->blood_type) == $b ? 'selected' : '' }}>{{ $b }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Berat Badan (kg)</label>
                                <input type="number" name="weight" value="{{ old('weight', $student->weight) }}" step="0.1" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Tinggi Badan (cm)</label>
                                <input type="number" name="height" value="{{ old('height', $student->height) }}" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Riwayat Penyakit</label>
                            <input type="text" name="history_disease" value="{{ old('history_disease', $student->history_disease) }}" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Kelainan Jasmani</label>
                            <input type="text" name="physical_abnormalities" value="{{ old('physical_abnormalities', $student->physical_abnormalities) }}" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch">
                        </div>
                    </div>

                    {{-- TAB D: PENDIDIKAN --}}
                    <div x-show="tab === 'pendidikan'" class="space-y-6" style="display: none;">
                        <h3 class="text-lg font-bold text-emerald-300 border-b border-white/10 pb-3 mb-6 flex items-center gap-2">
                            <i class="ph-bold ph-graduation-cap text-emerald-400"></i> Pendidikan Sebelumnya
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Asal Sekolah Dasar (SD)</label>
                                <input type="text" name="school_origin" value="{{ old('school_origin', $student->school_origin) }}" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">No. Ijazah</label>
                                <input type="text" name="prev_diploma_no" value="{{ old('prev_diploma_no', $student->prev_diploma_no) }}" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white font-mono input-watch">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Tanggal Ijazah</label>
                                <div class="relative">
                                    <input type="text" name="prev_exam_date" value="{{ old('prev_exam_date', $student->prev_exam_date ? \Carbon\Carbon::parse($student->prev_exam_date)->format('Y-m-d') : '') }}" class="datepicker w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch" placeholder="dd/mm/yyyy">
                                    <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none text-slate-400"><i class="ph-bold ph-calendar-blank"></i></div>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Tanggal Diterima di Sekolah Ini</label>
                                <div class="relative">
                                    <input type="text" name="accepted_date" value="{{ old('accepted_date', $student->accepted_date ? \Carbon\Carbon::parse($student->accepted_date)->format('Y-m-d') : '') }}" class="datepicker w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch" placeholder="dd/mm/yyyy">
                                    <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none text-slate-400"><i class="ph-bold ph-calendar-blank"></i></div>
                                </div>
                            </div>
                            
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Pindahan Dari Sekolah (Jika Pindahan)</label>
                                <input type="text" name="transfer_from_school" value="{{ old('transfer_from_school', $student->transfer_from_school) }}" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch">
                            </div>
                        </div>
                    </div>

                    {{-- TAB E: ORANG TUA & WALI --}}
                    <div x-show="tab === 'orangtua'" class="space-y-6" style="display: none;">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div class="space-y-4">
                                <h4 class="font-bold text-sky-300 border-b border-white/10 pb-2 flex items-center gap-2">
                                    <i class="ph-bold ph-user text-sky-400"></i> Data Ayah Kandung
                                </h4>
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Nama Ayah</label>
                                    <input type="text" name="father_name" value="{{ old('father_name', $student->father_name) }}" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Tempat, Tanggal Lahir</label>
                                    <div class="flex gap-2">
                                        <input type="text" name="father_pob" value="{{ old('father_pob', $student->father_pob) }}" placeholder="Kota" class="w-1/2 rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] text-white input-watch">
                                        <div class="relative w-1/2">
                                            <input type="text" name="father_birth_year" value="{{ old('father_birth_year', $student->father_birth_year ? \Carbon\Carbon::parse($student->father_birth_year)->format('Y-m-d') : '') }}" class="datepicker w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] text-white input-watch" placeholder="dd/mm/yyyy">
                                            <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none text-slate-400"><i class="ph-bold ph-calendar-blank"></i></div>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Pendidikan Tertinggi</label>
                                    <select name="father_education" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch">
                                        <option value="">- Pilih Pendidikan -</option>
                                        @foreach(['SD/Sederajat', 'SMP/Sederajat', 'SMA/Sederajat', 'D1/D2/D3', 'S1/D4', 'S2', 'S3'] as $edu)
                                            <option value="{{ $edu }}" {{ old('father_education', $student->father_education) == $edu ? 'selected' : '' }}>{{ $edu }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Pekerjaan</label>
                                    <input type="text" name="father_job" value="{{ old('father_job', $student->father_job) }}" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Penghasilan / Bulan</label>
                                    <input type="text" name="father_income" value="{{ old('father_income', $student->father_income) }}" placeholder="Misal: Rp 3.000.000" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch">
                                </div>
                            </div>

                            <div class="space-y-4">
                                <h4 class="font-bold text-pink-300 border-b border-white/10 pb-2 flex items-center gap-2">
                                    <i class="ph-bold ph-user-circle text-pink-400"></i> Data Ibu Kandung
                                </h4>
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Nama Ibu</label>
                                    <input type="text" name="mother_name" value="{{ old('mother_name', $student->mother_name) }}" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Tempat, Tanggal Lahir</label>
                                    <div class="flex gap-2">
                                        <input type="text" name="mother_pob" value="{{ old('mother_pob', $student->mother_pob) }}" placeholder="Kota" class="w-1/2 rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] text-white input-watch">
                                        <div class="relative w-1/2">
                                            <input type="text" name="mother_birth_year" value="{{ old('mother_birth_year', $student->mother_birth_year ? \Carbon\Carbon::parse($student->mother_birth_year)->format('Y-m-d') : '') }}" class="datepicker w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] text-white input-watch" placeholder="dd/mm/yyyy">
                                            <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none text-slate-400"><i class="ph-bold ph-calendar-blank"></i></div>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Pendidikan Tertinggi</label>
                                    <select name="mother_education" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch">
                                        <option value="">- Pilih Pendidikan -</option>
                                        @foreach(['SD/Sederajat', 'SMP/Sederajat', 'SMA/Sederajat', 'D1/D2/D3', 'S1/D4', 'S2', 'S3'] as $edu)
                                            <option value="{{ $edu }}" {{ old('mother_education', $student->mother_education) == $edu ? 'selected' : '' }}>{{ $edu }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Pekerjaan</label>
                                    <input type="text" name="mother_job" value="{{ old('mother_job', $student->mother_job) }}" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Penghasilan / Bulan</label>
                                    <input type="text" name="mother_income" value="{{ old('mother_income', $student->mother_income) }}" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch">
                                </div>
                            </div>
                        </div>

                        <div class="border-t border-white/10 pt-6 mt-4">
                            <h4 class="font-bold text-emerald-400 border-b border-white/10 pb-2 mb-4 flex items-center gap-2">
                                <i class="ph-bold ph-whatsapp-logo text-emerald-400 text-lg"></i> Kontak Utama Orang Tua (Notifikasi WA)
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">No. WhatsApp Wali Murid</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-emerald-400"><i class="ph-bold ph-whatsapp-logo"></i></div>
                                        <input type="text" name="parent_wa_number" value="{{ old('parent_wa_number', $student->parent_wa_number) }}" placeholder="Contoh: 081234567890" class="w-full pl-9 rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 input-watch font-mono text-emerald-300 font-bold">
                                    </div>
                                    <p class="text-[11px] text-slate-400 mt-1 ml-1">Digunakan sebagai tujuan utama notifikasi absensi dan broadcast.</p>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">No. Telepon Alternatif Ortu</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400"><i class="ph-bold ph-phone"></i></div>
                                        <input type="text" name="parent_phone" value="{{ old('parent_phone', $student->parent_phone) }}" placeholder="Contoh: 081234567890" class="w-full pl-9 rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 input-watch font-mono text-white">
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="border-t border-white/10 pt-6">
                            <h4 class="font-bold text-slate-200 border-b border-white/10 pb-2 mb-4 flex items-center gap-2">
                                <i class="ph-bold ph-users text-slate-400"></i> Data Wali (Jika Ada)
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Nama Wali</label>
                                    <input type="text" name="guardian_name" value="{{ old('guardian_name', $student->guardian_name) }}" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Tempat, Tanggal Lahir</label>
                                    <div class="flex gap-2">
                                        <input type="text" name="guardian_pob" value="{{ old('guardian_pob', $student->guardian_pob) }}" placeholder="Kota" class="w-1/2 rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] text-white input-watch">
                                        <div class="relative w-1/2">
                                            <input type="text" name="guardian_dob" value="{{ old('guardian_dob', $student->guardian_dob ? \Carbon\Carbon::parse($student->guardian_dob)->format('Y-m-d') : '') }}" class="datepicker w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] text-white input-watch" placeholder="dd/mm/yyyy">
                                            <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none text-slate-400"><i class="ph-bold ph-calendar-blank"></i></div>
                                        </div>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Kewarganegaraan</label>
                                    <input type="text" name="guardian_citizenship" value="{{ old('guardian_citizenship', $student->guardian_citizenship) }}" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch" placeholder="WNI">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Hubungan Keluarga</label>
                                    <input type="text" name="guardian_relationship" value="{{ old('guardian_relationship', $student->guardian_relationship) }}" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch" placeholder="Paman / Kakek">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Pekerjaan</label>
                                    <input type="text" name="guardian_job" value="{{ old('guardian_job', $student->guardian_job) }}" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Penghasilan / Bulan</label>
                                    <input type="text" name="guardian_income" value="{{ old('guardian_income', $student->guardian_income) }}" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">No. HP / Telepon Wali</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400"><i class="ph-bold ph-phone"></i></div>
                                        <input type="text" name="guardian_phone" value="{{ old('guardian_phone', $student->guardian_phone) }}" class="w-full pl-9 rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch font-mono">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Alamat Lengkap Wali</label>
                                    <input type="text" name="guardian_address" value="{{ old('guardian_address', $student->guardian_address) }}" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] focus:ring-2 focus:ring-[#56bbf1]/30 text-white input-watch">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- TAB F: MUTASI / TAMAT --}}
                    <div x-show="tab === 'tamat'" class="space-y-8" style="display: none;">
                        
                        {{-- MENINGGALKAN SEKOLAH (LULUS) --}}
                        <div class="bg-emerald-500/10 p-6 rounded-2xl border border-emerald-500/30 backdrop-blur-md">
                            <h3 class="font-bold text-emerald-300 text-base mb-4 flex items-center gap-2">
                                <i class="ph-bold ph-check-circle text-emerald-400"></i> I. Tamat Belajar (Lulus)
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs font-bold text-emerald-300 uppercase tracking-wider mb-2 ml-1">Tanggal Tamat</label>
                                    <div class="relative">
                                        <input type="text" name="graduated_date" value="{{ old('graduated_date', $student->graduated_date ? \Carbon\Carbon::parse($student->graduated_date)->format('Y-m-d') : '') }}" class="datepicker w-full rounded-xl bg-[#021124]/90 border border-emerald-500/40 focus:border-emerald-400 text-emerald-200 input-watch" placeholder="dd/mm/yyyy">
                                        <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none text-emerald-400"><i class="ph-bold ph-calendar-blank"></i></div>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-emerald-300 uppercase tracking-wider mb-2 ml-1">No. Ijazah</label>
                                    <input type="text" name="graduated_diploma_no" value="{{ old('graduated_diploma_no', $student->graduated_diploma_no) }}" class="w-full rounded-xl bg-[#021124]/90 border border-emerald-500/40 focus:border-emerald-400 text-emerald-200 font-mono input-watch">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-emerald-300 uppercase tracking-wider mb-2 ml-1">Melanjutkan Ke</label>
                                    <input type="text" name="continuing_to_school" value="{{ old('continuing_to_school', $student->continuing_to_school) }}" placeholder="Nama SMA/SMK" class="w-full rounded-xl bg-[#021124]/90 border border-emerald-500/40 focus:border-emerald-400 text-emerald-200 input-watch">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-emerald-300 uppercase tracking-wider mb-2 ml-1">Alamat Sekolah Lanjutan</label>
                                    <input type="text" name="continuing_school_address" value="{{ old('continuing_school_address', $student->continuing_school_address) }}" class="w-full rounded-xl bg-[#021124]/90 border border-emerald-500/40 focus:border-emerald-400 text-emerald-200 input-watch">
                                </div>
                            </div>
                        </div>

                        {{-- PINDAH SEKOLAH --}}
                        <div class="bg-amber-500/10 p-6 rounded-2xl border border-amber-500/30 backdrop-blur-md">
                            <h3 class="font-bold text-amber-300 text-base mb-4 flex items-center gap-2">
                                <i class="ph-bold ph-[#56bbf1] ph-warning-circle text-amber-400"></i> II. Pindah Sekolah (Mutasi Keluar)
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs font-bold text-amber-300 uppercase tracking-wider mb-2 ml-1">Tanggal Pindah</label>
                                    <div class="relative">
                                        <input type="text" name="leaving_date" value="{{ old('leaving_date', $student->leaving_date ? \Carbon\Carbon::parse($student->leaving_date)->format('Y-m-d') : '') }}" class="datepicker w-full rounded-xl bg-[#021124]/90 border border-amber-500/40 focus:border-amber-400 text-amber-200 input-watch" placeholder="dd/mm/yyyy">
                                        <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none text-amber-400"><i class="ph-bold ph-calendar-blank"></i></div>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-amber-300 uppercase tracking-wider mb-2 ml-1">Dari Kelas</label>
                                    <input type="text" name="leaving_class" value="{{ old('leaving_class', $student->leaving_class) }}" class="w-full rounded-xl bg-[#021124]/90 border border-amber-500/40 focus:border-amber-400 text-amber-200 input-watch">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-amber-300 uppercase tracking-wider mb-2 ml-1">Pindah Ke Sekolah</label>
                                    <input type="text" name="leaving_to_school" value="{{ old('leaving_to_school', $student->leaving_to_school) }}" class="w-full rounded-xl bg-[#021124]/90 border border-amber-500/40 focus:border-amber-400 text-amber-200 input-watch">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-amber-300 uppercase tracking-wider mb-2 ml-1">Alasan Pindah</label>
                                    <input type="text" name="leaving_reason" value="{{ old('leaving_reason', $student->leaving_reason) }}" class="w-full rounded-xl bg-[#021124]/90 border border-amber-500/40 focus:border-amber-400 text-amber-200 input-watch">
                                </div>
                            </div>
                        </div>
                        
                        {{-- PUTUS SEKOLAH --}}
                        <div class="bg-rose-500/10 p-6 rounded-2xl border border-rose-500/30 backdrop-blur-md">
                            <h3 class="font-bold text-rose-300 text-base mb-4 flex items-center gap-2">
                                <i class="ph-bold ph-x-circle text-rose-400"></i> III. Putus Sekolah
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-xs font-bold text-rose-300 uppercase tracking-wider mb-2 ml-1">Tanggal Putus</label>
                                    <div class="relative">
                                        <input type="text" name="dropout_date" value="{{ old('dropout_date', $student->dropout_date ? \Carbon\Carbon::parse($student->dropout_date)->format('Y-m-d') : '') }}" class="datepicker w-full rounded-xl bg-[#021124]/90 border border-rose-500/40 focus:border-rose-400 text-rose-200 input-watch" placeholder="dd/mm/yyyy">
                                        <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none text-rose-400"><i class="ph-bold ph-calendar-blank"></i></div>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-rose-300 uppercase tracking-wider mb-2 ml-1">Alasan</label>
                                    <input type="text" name="dropout_reason" value="{{ old('dropout_reason', $student->dropout_reason) }}" class="w-full rounded-xl bg-[#021124]/90 border border-rose-500/40 focus:border-rose-400 text-rose-200 input-watch">
                                </div>
                            </div>
                        </div>

                        {{-- LAIN-LAIN --}}
                        <div class="bg-white/5 p-6 rounded-2xl border border-white/10 backdrop-blur-md">
                            <h3 class="font-bold text-slate-200 text-base mb-4 flex items-center gap-2">
                                <i class="ph-bold ph-notebook text-slate-400"></i> IV. Lain-Lain
                            </h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Prestasi Siswa</label>
                                    <textarea name="achievements" rows="2" placeholder="Contoh: Juara 1 Lomba Pidato Tingkat Kabupaten" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] text-white input-watch">{{ old('achievements', $student->achievements) }}</textarea>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Beasiswa (Tahun / Kelas / Sumber)</label>
                                    <textarea name="scholarship_info" rows="2" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] text-white input-watch">{{ old('scholarship_info', $student->scholarship_info) }}</textarea>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-2 ml-1">Catatan Penting Selama Siswa Belajar</label>
                                    <textarea name="general_notes" rows="3" class="w-full rounded-xl bg-[#021124]/90 border border-white/15 focus:border-[#56bbf1] text-white input-watch">{{ old('general_notes', $student->general_notes) }}</textarea>
                                </div>
                            </div>
                        </div>

                    </div>

                    {{-- FOOTER ACTION BUTTONS --}}
                    <div class="mt-10 pt-6 border-t border-white/10 flex flex-col md:flex-row justify-between items-center gap-4">
                        <p class="text-xs text-slate-400 italic text-center md:text-left flex items-center gap-1.5">
                            <i class="ph-bold ph-info text-sky-400 text-base"></i>
                            <span>Pastikan data telah diverifikasi dengan benar sebelum menyimpan perubahan.</span>
                        </p>
                        <div class="flex items-center gap-3 w-full md:w-auto">
                            <a href="{{ $backUrl }}" class="btn-back-confirm px-6 py-3 bg-white/10 hover:bg-white/20 text-slate-200 border border-white/15 font-bold rounded-xl transition-all text-center flex-1 md:flex-none backdrop-blur-md shadow-sm">
                                Batal
                            </a>
                            <button type="submit" class="px-8 py-3 bg-gradient-to-r from-[#0d52a1] via-sky-600 to-[#56bbf1] hover:from-sky-600 hover:to-sky-400 text-white font-bold rounded-xl shadow-lg shadow-sky-600/30 border border-white/20 transition-all transform active:scale-95 flex items-center justify-center gap-2 flex-1 md:flex-none">
                                <i class="ph-bold ph-floppy-disk text-lg"></i>
                                <span>Simpan Perubahan</span>
                            </button>
                        </div>
                    </div>

                </form>

                {{-- TAB G: ARSIP RAPOR KEMENDIKDASMEN (READ-ONLY PREVIEW & UNDUH) --}}
                <div x-show="tab === 'rapor'" x-cloak style="display: none;" class="p-6 sm:p-8 md:p-10 space-y-6">
                    @php
                        $currentUser = auth()->user();
                        $canPreviewReportArchive = $currentUser && (
                            $currentUser->hasAnyRole(['Superadmin', 'Admin', 'Kepala Sekolah', 'TU']) ||
                            ($student->class && (int) $student->class->homeroom_teacher_id === (int) $currentUser->id)
                        );
                        $canOpenReportArchiveManager = $currentUser && (
                            $currentUser->hasAnyRole(['Superadmin', 'Admin', 'Kepala Sekolah']) ||
                            ($student->class && (int) $student->class->homeroom_teacher_id === (int) $currentUser->id)
                        );
                    @endphp

                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-5 border-b border-white/10">
                        <div>
                            <h3 class="text-lg font-black text-white flex items-center gap-2.5">
                                <span class="w-9 h-9 rounded-xl bg-sky-500/20 text-sky-400 border border-sky-400/30 flex items-center justify-center">
                                    <i class="ph-duotone ph-file-pdf text-xl"></i>
                                </span>
                                <span>Arsip Rapor Digital (e-Rapor Kemendikdasmen)</span>
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-300 mt-1.5">
                                Riwayat PDF rapor siswa yang diunggah wali kelas per semester dari kelas VII hingga kelas IX.
                            </p>
                        </div>

                        @if($canOpenReportArchiveManager && $student->class_id)
                            <a href="{{ route('report-archives.index', ['class_id' => $student->class_id]) }}"
                               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-[#0d52a1] to-sky-600 text-white font-bold text-xs shadow-lg transition-all active:scale-95 shrink-0">
                                <i class="ph-bold ph-folder-open text-base"></i>
                                <span>Kelola Arsip Rapor Kelas</span>
                            </a>
                        @endif
                    </div>

                    @if(!isset($reportArchives) || $reportArchives->isEmpty())
                        <div class="rounded-3xl border border-dashed border-white/15 bg-white/5 p-10 text-center">
                            <div class="w-16 h-16 mx-auto rounded-2xl bg-sky-500/10 border border-sky-400/20 text-sky-400 flex items-center justify-center mb-4">
                                <i class="ph-duotone ph-files text-3xl"></i>
                            </div>
                            <h4 class="text-base font-black text-white">Belum Ada Arsip Rapor</h4>
                            <p class="text-xs sm:text-sm text-slate-400 max-w-md mx-auto mt-1.5">
                                Wali kelas belum mengunggah file PDF e-Rapor Kemendikdasmen untuk siswa ini.
                            </p>
                        </div>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            @foreach($reportArchives as $archive)
                                @php
                                    $isReleased = $archive->isAccessibleByStudent();
                                    $hasReportFile = !empty($archive->report_path);
                                    $hasCoverFile = !empty($archive->cover_path);
                                    $canAccessThisArchive = $canPreviewReportArchive || ($currentUser && $archive->schoolClass && (int) $archive->schoolClass->homeroom_teacher_id === (int) $currentUser->id);
                                @endphp
                                <div class="rounded-3xl border border-white/15 bg-white/5 p-5 sm:p-6 flex flex-col justify-between gap-4 shadow-sm hover:border-sky-400/40 transition-all">
                                    <div class="space-y-3">
                                        <div class="flex items-start justify-between gap-3">
                                            <div>
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <span class="px-2.5 py-1 rounded-lg bg-sky-500/15 border border-sky-400/30 text-sky-300 text-[11px] font-black uppercase tracking-wider">
                                                        TA {{ $archive->academic_year }} • {{ $archive->semester }}
                                                    </span>
                                                    <span class="px-2.5 py-1 rounded-lg bg-white/10 border border-white/15 text-slate-200 text-[11px] font-bold">
                                                        Kelas {{ $archive->schoolClass->name ?? '-' }}
                                                    </span>
                                                </div>
                                                <h4 class="text-sm sm:text-base font-black text-white mt-2.5 break-all">
                                                    {{ $archive->report_original_name ?: 'Rapor-' . $student->name . '.pdf' }}
                                                </h4>
                                            </div>

                                            <span class="shrink-0 inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black uppercase tracking-wider border {{ $isReleased ? 'bg-emerald-500/15 text-emerald-300 border-emerald-400/30' : 'bg-amber-500/15 text-amber-300 border-amber-400/30' }}">
                                                <i class="ph-fill {{ $isReleased ? 'ph-lock-open' : 'ph-lock' }}"></i>
                                                {{ $isReleased ? 'Rilis Siswa' : 'Draft' }}
                                            </span>
                                        </div>

                                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs text-slate-400">
                                            @if($archive->report_page_count)
                                                <span class="inline-flex items-center gap-1">
                                                    <i class="ph-bold ph-files text-sky-400"></i>
                                                    {{ $archive->report_page_count }} Halaman
                                                </span>
                                            @endif
                                            <span class="inline-flex items-center gap-1">
                                                <i class="ph-bold ph-user-circle text-sky-400"></i>
                                                {{ $archive->uploader->name ?? 'Wali Kelas' }}
                                            </span>
                                            <span class="inline-flex items-center gap-1">
                                                <i class="ph-bold ph-clock text-sky-400"></i>
                                                {{ $archive->updated_at ? $archive->updated_at->translatedFormat('d M Y, H:i') : '-' }}
                                            </span>
                                        </div>
                                    </div>

                                    <div class="pt-3 border-t border-white/10 flex flex-wrap items-center gap-2">
                                        @if($canAccessThisArchive && $hasReportFile)
                                            <a href="{{ route('report-archives.student-file.preview', ['file' => $archive->id, 'type' => 'report']) }}" target="_blank"
                                               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-gradient-to-r from-[#0d52a1] to-sky-600 text-white text-xs font-bold shadow-sm transition-all active:scale-95">
                                                <i class="ph-bold ph-eye"></i>
                                                <span>Lihat Rapor</span>
                                            </a>
                                            <a href="{{ route('report-archives.student-file.preview', ['file' => $archive->id, 'type' => 'report', 'download' => 1]) }}"
                                               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 text-slate-200 text-xs font-bold transition-all active:scale-95">
                                                <i class="ph-bold ph-download-simple"></i>
                                                <span>Unduh</span>
                                            </a>
                                        @elseif(!$hasReportFile)
                                            <span class="text-xs font-semibold text-amber-300">File rapor utama belum tersedia (hanya cover).</span>
                                        @else
                                            <span class="text-xs font-semibold text-slate-400">Pratinjau dibatasi untuk Admin, TU, dan Wali Kelas terkait.</span>
                                        @endif

                                        @if($canAccessThisArchive && $hasCoverFile)
                                            <a href="{{ route('report-archives.student-file.preview', ['file' => $archive->id, 'type' => 'cover']) }}" target="_blank"
                                               class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 text-slate-200 text-xs font-bold transition-all active:scale-95">
                                                <i class="ph-bold ph-book-open"></i>
                                                <span>Cover</span>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- TAB H: RINGKASAN PROFIL 360° SISWA --}}
                <div x-show="tab === 'ringkasan'" x-cloak style="display: none;" class="p-5 sm:p-8 md:p-10 space-y-6">
                    @php
                        $p360 = $profile360 ?? [];
                        $att = $p360['attendance'] ?? ['hadir' => 0, 'terlambat' => 0, 'sakit' => 0, 'izin' => 0, 'alfa' => 0];
                        $totalAbsenMasuk = $att['hadir'] + $att['terlambat'] + $att['sakit'] + $att['izin'] + $att['alfa'];
                        $persenHadir = $totalAbsenMasuk > 0 ? round((($att['hadir'] + $att['terlambat']) / $totalAbsenMasuk) * 100) : 0;
                    @endphp

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-5 border-b border-white/10">
                        <div>
                            <h3 class="text-lg font-black text-white flex items-center gap-2.5">
                                <span class="w-9 h-9 rounded-xl bg-sky-500/20 text-sky-400 border border-sky-400/30 flex items-center justify-center">
                                    <i class="ph-duotone ph-chart-pie-slice text-xl"></i>
                                </span>
                                <span>Ringkasan Profil 360° Siswa</span>
                            </h3>
                            <p class="text-xs sm:text-sm text-slate-300 mt-1.5">
                                Gambaran terpadu kehadiran, kedisiplinan, konseling BK, pembiasaan karakter, prestasi, dan riwayat kelas.
                            </p>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <a href="{{ route('students.show', $student->id) }}" target="_blank"
                               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 text-slate-200 text-xs font-bold transition-all">
                                <i class="ph-bold ph-printer"></i>
                                <span>Cetak Buku Induk</span>
                            </a>
                            <button type="button" @click="tab = 'rapor'"
                               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-gradient-to-r from-[#0d52a1] to-sky-600 text-white text-xs font-bold shadow-sm transition-all">
                                <i class="ph-bold ph-file-pdf"></i>
                                <span>Lihat Arsip Rapor ({{ $reportArchiveCount }})</span>
                            </button>
                        </div>
                    </div>

                    {{-- KARTU RINGKASAN UTAMA (RESPONSIVE MOBILE-FIRST) --}}
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                        <div class="rounded-2xl border border-white/15 bg-white/5 p-4 sm:p-5">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-sky-300">Kehadiran Masuk</div>
                            <div class="text-2xl sm:text-3xl font-black text-white mt-1">{{ $persenHadir }}%</div>
                            <div class="text-[11px] text-slate-400 mt-1">{{ $att['hadir'] + $att['terlambat'] }} dari {{ $totalAbsenMasuk }} hari</div>
                        </div>

                        <div class="rounded-2xl border border-white/15 bg-white/5 p-4 sm:p-5">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-rose-300">Poin Pelanggaran</div>
                            <div class="text-2xl sm:text-3xl font-black text-white mt-1">{{ $p360['violation_points'] ?? 0 }}</div>
                            <div class="text-[11px] text-slate-400 mt-1">{{ $p360['discipline_count'] ?? 0 }} catatan • {{ $p360['bk_count'] ?? 0 }} sesi BK</div>
                        </div>

                        <div class="rounded-2xl border border-white/15 bg-white/5 p-4 sm:p-5">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-emerald-300">7 Kebiasaan &amp; Prestasi</div>
                            <div class="text-2xl sm:text-3xl font-black text-white mt-1">{{ $p360['habit_count'] ?? 0 }}</div>
                            <div class="text-[11px] text-slate-400 mt-1">Entri kebiasaan • {{ $p360['achievement_count'] ?? 0 }} prestasi</div>
                        </div>

                        <div class="rounded-2xl border border-white/15 bg-white/5 p-4 sm:p-5">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-amber-300">Arsip e-Rapor</div>
                            <div class="text-2xl sm:text-3xl font-black text-white mt-1">{{ $reportArchiveCount }}</div>
                            <div class="text-[11px] text-slate-400 mt-1">Status: {{ $student->status === 'graduated' ? 'Alumni' : 'Siswa Aktif' }}</div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                        {{-- RINCIAN PRESENSI --}}
                        <div class="rounded-3xl border border-white/15 bg-white/5 p-5 sm:p-6 space-y-4">
                            <h4 class="text-sm font-black text-white uppercase tracking-wider flex items-center gap-2">
                                <i class="ph-bold ph-calendar-check text-sky-400"></i>
                                <span>Rekap Presensi Masuk</span>
                            </h4>
                            <div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5 text-center">
                                <div class="rounded-xl border border-white/10 bg-white/5 p-3">
                                    <div class="text-lg font-black text-emerald-300">{{ $att['hadir'] }}</div>
                                    <div class="text-[10px] font-bold uppercase text-slate-400">Hadir</div>
                                </div>
                                <div class="rounded-xl border border-white/10 bg-white/5 p-3">
                                    <div class="text-lg font-black text-amber-300">{{ $att['terlambat'] }}</div>
                                    <div class="text-[10px] font-bold uppercase text-slate-400">Terlambat</div>
                                </div>
                                <div class="rounded-xl border border-white/10 bg-white/5 p-3">
                                    <div class="text-lg font-black text-sky-300">{{ $att['sakit'] }}</div>
                                    <div class="text-[10px] font-bold uppercase text-slate-400">Sakit</div>
                                </div>
                                <div class="rounded-xl border border-white/10 bg-white/5 p-3">
                                    <div class="text-lg font-black text-blue-300">{{ $att['izin'] }}</div>
                                    <div class="text-[10px] font-bold uppercase text-slate-400">Izin</div>
                                </div>
                                <div class="rounded-xl border border-white/10 bg-white/5 p-3 col-span-2 sm:col-span-1">
                                    <div class="text-lg font-black text-rose-300">{{ $att['alfa'] }}</div>
                                    <div class="text-[10px] font-bold uppercase text-slate-400">Alfa</div>
                                </div>
                            </div>
                        </div>

                        {{-- RIWAYAT KELAS & MUTASI --}}
                        <div class="rounded-3xl border border-white/15 bg-white/5 p-5 sm:p-6 space-y-4">
                            <h4 class="text-sm font-black text-white uppercase tracking-wider flex items-center gap-2">
                                <i class="ph-bold ph-path text-sky-400"></i>
                                <span>Riwayat Kelas &amp; Mutasi</span>
                            </h4>
                            @if(empty($p360['class_histories']) || $p360['class_histories']->isEmpty())
                                <p class="text-xs text-slate-400">
                                    Belum ada riwayat perpindahan atau kenaikan kelas yang tercatat. Kelas saat ini: <strong class="text-white">{{ $student->schoolClass->name ?? '-' }}</strong>.
                                </p>
                            @else
                                <div class="space-y-2.5">
                                    @foreach($p360['class_histories'] as $history)
                                        <div class="flex items-center justify-between gap-3 rounded-xl border border-white/10 bg-white/5 px-3.5 py-2.5 text-xs">
                                            <div>
                                                <span class="font-bold text-white">
                                                    {{ $history->fromClass->name ?? 'Awal' }} &rarr; {{ $history->schoolClass->name ?? ($history->action_type ?? '-') }}
                                                </span>
                                                <span class="block text-[11px] text-slate-400">
                                                    {{ $history->academic_year ?? '-' }} • {{ ucfirst($history->action_type ?? 'Mutasi') }}
                                                </span>
                                            </div>
                                            <span class="text-[11px] text-slate-400 shrink-0">
                                                {{ $history->created_at ? $history->created_at->translatedFormat('d M Y') : '-' }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Form Tersembunyi untuk Verifikasi & Reset Foto/Face ID --}}
                <form id="form-edit-verify-face" action="{{ route('students.face.verify', $student->id) }}" method="POST" class="hidden">
                    @csrf
                </form>
                <form id="form-edit-reset-face" action="{{ route('students.face.reset', $student->id) }}" method="POST" class="hidden">
                    @csrf
                    @method('DELETE')
                    <input type="hidden" name="delete_mode" id="edit-reset-type" value="both">
                    <input type="hidden" name="rejection_note" id="edit-rejection-note" value="">
                </form>
            </div>
        </div>
    </div>

    {{-- MODAL KAMERA DAFTAR WAJAH --}}
    <div id="face-cam-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/85 backdrop-blur-md hidden">
        <div class="bg-[#021124] border border-white/20 rounded-[2.5rem] max-w-lg w-full p-6 text-white shadow-2xl relative overflow-hidden">
            <div class="flex items-center justify-between pb-4 border-b border-white/10 mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-sky-500/20 text-sky-400 flex items-center justify-center border border-sky-400/30 shadow-inner">
                        <i class="ph-bold ph-scan text-xl"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm text-white">Perekaman Wajah Siswa</h4>
                        <p class="text-xs text-sky-400 font-semibold">{{ $student->name }} ({{ $student->student_id ?? $student->nisn }})</p>
                    </div>
                </div>
                <button type="button" id="btn-close-face-cam" class="text-slate-400 hover:text-white p-2 rounded-xl hover:bg-white/10 transition-colors">
                    <i class="ph-bold ph-x text-xl"></i>
                </button>
            </div>

            {{-- Video Container with Face Guide --}}
            <div class="relative w-full aspect-[4/3] bg-black rounded-2xl overflow-hidden border border-white/10 flex items-center justify-center">
                <video id="face-video" class="w-full h-full object-cover -scale-x-100" autoplay playsinline muted></video>
                <canvas id="face-canvas-overlay" class="absolute inset-0 w-full h-full pointer-events-none -scale-x-100"></canvas>
                
                {{-- Oval Guide Overlay --}}
                <div class="absolute inset-0 pointer-events-none flex items-center justify-center">
                    <div id="face-oval-guide" class="w-44 h-56 rounded-full border-2 border-dashed border-sky-400/70 shadow-[0_0_20px_rgba(56,189,248,0.3)] transition-all"></div>
                </div>

                {{-- Status Text & Camera Switch --}}
                <div class="absolute bottom-3 inset-x-3 flex justify-between items-center pointer-events-none">
                    <span id="face-detect-status" class="px-3 py-1 rounded-full text-[10px] font-bold bg-black/70 backdrop-blur-md text-amber-300 border border-white/10 flex items-center gap-1.5 shadow-md">
                        <span class="w-2 h-2 rounded-full bg-amber-400 animate-ping"></span> Menunggu Wajah...
                    </span>
                    <button type="button" id="btn-switch-camera" class="pointer-events-auto px-3 py-1.5 rounded-full text-[10px] font-bold bg-white/15 hover:bg-white/25 text-white backdrop-blur-md border border-white/20 flex items-center gap-1.5 transition-all shadow-md active:scale-95">
                        <i class="ph-bold ph-camera-rotate text-xs"></i> Putar Kamera
                    </button>
                </div>
            </div>

            <p class="text-[11px] text-slate-400 text-center mt-3 leading-relaxed">
                Posisikan wajah tepat di dalam lingkaran oval dengan pencahayaan yang terang dan pandangan lurus.
            </p>

            @if($student->photo_path)
                <div class="mt-3 p-3 rounded-2xl bg-emerald-500/10 border border-emerald-500/20 flex items-center gap-2.5 text-xs text-emerald-300">
                    <i class="ph-bold ph-shield-check text-lg text-emerald-400 shrink-0"></i>
                    <span>Pas foto resmi siswa aman & terlindungi (tidak akan tertimpa jepretan kamera).</span>
                </div>
            @else
                <div class="mt-3 p-3 rounded-2xl bg-slate-900/90 border border-slate-700/80 flex items-start gap-2.5 text-xs text-slate-300">
                    <input type="checkbox" id="check-save-profile-photo" class="mt-0.5 rounded border-slate-600 bg-slate-950 text-sky-500 focus:ring-sky-400 h-4 w-4">
                    <label for="check-save-profile-photo" class="cursor-pointer select-none">
                        <span class="font-bold text-white block">Jadikan juga sebagai Foto Profil Sementara</span>
                        <span class="text-[11px] text-slate-400">Siswa ini belum memiliki pas foto resmi. Centang jika ingin jepretan kamera ini digunakan sementara di Buku Induk & Kartu Siswa.</span>
                    </label>
                </div>
            @endif

            <div class="flex items-center gap-3 mt-5">
                <button type="button" id="btn-cancel-face-modal" class="flex-1 py-3 px-4 rounded-xl bg-white/5 hover:bg-white/10 text-slate-300 text-xs font-bold transition-all border border-white/10">
                    Batal
                </button>
                <button type="button" id="btn-capture-face" disabled class="flex-1 py-3 px-4 rounded-xl bg-sky-500 hover:bg-sky-400 disabled:opacity-30 disabled:cursor-not-allowed text-white text-xs font-bold transition-all flex items-center justify-center gap-2 shadow-lg shadow-sky-900/40">
                    <i class="ph-bold ph-check text-base"></i>
                    <span>Simpan Pola Wajah</span>
                </button>
            </div>
        </div>
    </div>

    {{-- MODAL CROPPER PAS FOTO 3X4 --}}
    <div id="crop-photo-modal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/85 backdrop-blur-md hidden">
        <div class="bg-[#021124] border border-white/20 rounded-[2.5rem] max-w-md w-full p-6 text-white shadow-2xl relative overflow-hidden flex flex-col max-h-[90vh]">
            <div class="flex items-center justify-between pb-3 border-b border-white/10 mb-4 shrink-0">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-sky-500/20 text-sky-400 flex items-center justify-center border border-sky-400/30">
                        <i class="ph-bold ph-crop text-lg"></i>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm text-white">Sesuaikan Pas Foto Resmi (3:4)</h4>
                        <p class="text-[11px] text-slate-400">Posisikan wajah siswa di tengah bingkai</p>
                    </div>
                </div>
                <button type="button" id="btn-cancel-crop" class="text-slate-400 hover:text-white p-1.5 rounded-xl hover:bg-white/10 transition-colors">
                    <i class="ph-bold ph-x text-lg"></i>
                </button>
            </div>

            {{-- Cropper Container --}}
            <div class="relative w-full aspect-[3/4] max-h-[380px] bg-black/90 rounded-2xl overflow-hidden border border-white/10 flex items-center justify-center">
                <img id="cropper-target-img" src="" class="max-w-full block">
            </div>

            {{-- Controls Toolbar --}}
            <div class="flex items-center justify-between gap-2 mt-4 px-1 shrink-0 text-xs text-slate-400">
                <div class="flex items-center gap-1.5">
                    <button type="button" id="btn-crop-zoom-in" class="p-2 rounded-xl bg-white/5 hover:bg-white/15 text-slate-300 hover:text-white border border-white/10 transition-all" title="Perbesar">
                        <i class="ph-bold ph-magnifying-glass-plus text-base"></i>
                    </button>
                    <button type="button" id="btn-crop-zoom-out" class="p-2 rounded-xl bg-white/5 hover:bg-white/15 text-slate-300 hover:text-white border border-white/10 transition-all" title="Perkecil">
                        <i class="ph-bold ph-magnifying-glass-minus text-base"></i>
                    </button>
                    <button type="button" id="btn-crop-rotate-left" class="p-2 rounded-xl bg-white/5 hover:bg-white/15 text-slate-300 hover:text-white border border-white/10 transition-all" title="Putar Kiri">
                        <i class="ph-bold ph-arrow-counter-clockwise text-base"></i>
                    </button>
                    <button type="button" id="btn-crop-rotate-right" class="p-2 rounded-xl bg-white/5 hover:bg-white/15 text-slate-300 hover:text-white border border-white/10 transition-all" title="Putar Kanan">
                        <i class="ph-bold ph-arrow-clockwise text-base"></i>
                    </button>
                    <button type="button" id="btn-crop-reset" class="px-2.5 py-2 rounded-xl bg-white/5 hover:bg-white/15 text-slate-300 hover:text-white border border-white/10 text-[11px] font-bold transition-all" title="Reset">
                        Reset
                    </button>
                </div>
                <span class="text-[11px] font-mono text-sky-400 bg-sky-500/10 px-2.5 py-1 rounded-lg border border-sky-400/20 font-bold">Rasio 3:4</span>
            </div>

            {{-- Action Buttons --}}
            <div class="flex items-center gap-3 mt-5 shrink-0">
                <button type="button" id="btn-crop-dismiss" class="flex-1 py-3 px-4 rounded-xl bg-white/5 hover:bg-white/10 text-slate-300 text-xs font-bold transition-all border border-white/10">
                    Batal
                </button>
                <button type="button" id="btn-crop-apply" class="flex-1 py-3 px-4 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 text-white text-xs font-bold transition-all flex items-center justify-center gap-2 shadow-lg shadow-sky-900/40">
                    <i class="ph-bold ph-check text-base"></i>
                    <span>Terapkan Pas Foto</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Script Flatpickr, SweetAlert, Cropper & Face-API --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.1/dist/cropper.min.css">
    <script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.1/dist/cropper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://npmcdn.com/flatpickr/dist/l10n/id.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('js/face-api.min.js') }}"></script>

    <script>
        function confirmResetStudentPhoto() {
            Swal.fire({
                title: 'Hapus Foto / Reset Face ID?',
                html: `
                    <p class="text-xs text-slate-300 mb-3">Foto yang tidak sesuai akan dihapus dan kunci perekaman Face ID di Portal Siswa akan dibuka kembali.</p>
                    <select id="swal-reset-type" class="w-full rounded-xl bg-slate-900 border border-white/15 text-white text-xs font-bold p-2.5 mb-2">
                        <option value="both">Hapus Foto + Reset Face ID (Buka Kunci)</option>
                        <option value="photo_only">Hapus Foto Profil Saja</option>
                        <option value="face_only">Reset Face ID Saja</option>
                    </select>
                    <input id="swal-rejection-note" type="text" placeholder="Catatan alasan untuk siswa (opsional)..." class="w-full rounded-xl bg-slate-900 border border-white/15 text-white text-xs p-2.5">
                `,
                icon: 'warning',
                background: '#021124',
                color: '#fff',
                showCancelButton: true,
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#334155',
                confirmButtonText: 'Ya, Hapus & Reset',
                cancelButtonText: 'Batal',
                preConfirm: () => {
                    return {
                        type: document.getElementById('swal-reset-type').value,
                        note: document.getElementById('swal-rejection-note').value
                    };
                }
            }).then((result) => {
                if (result.isConfirmed && result.value) {
                    document.getElementById('edit-reset-type').value = result.value.type;
                    document.getElementById('edit-rejection-note').value = result.value.note;
                    document.getElementById('form-edit-reset-face').submit();
                }
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            const MODEL_URL = "{{ asset('models') }}";
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            let modelsLoaded = false;
            let videoStream = null;
            let currentFacingMode = 'user';
            let detectInterval = null;
            let latestDescriptor = null;

            async function ensureModelsLoaded() {
                if (modelsLoaded) return true;
                Swal.fire({
                    title: 'Memuat Model AI...',
                    text: 'Menyiapkan modul deteksi wajah lokal (offline)...',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading(),
                    customClass: { popup: 'rounded-[2rem]' }
                });

                try {
                    await Promise.all([
                        faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL),
                        faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL),
                        faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL)
                    ]);
                    modelsLoaded = true;
                    Swal.close();
                    return true;
                } catch (e) {
                    console.error("Gagal load face models:", e);
                    Swal.fire('Gagal Memuat Model', 'Gagal memuat file model AI: ' + e.message, 'error');
                    return false;
                }
            }

            async function saveFaceEmbedding(embeddingArray, imageBase64 = null, setAsProfile = false) {
                Swal.fire({
                    title: 'Menyimpan Wajah...',
                    text: 'Menyimpan pola biometrik siswa ke database...',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading(),
                    customClass: { popup: 'rounded-[2rem]' }
                });

                try {
                    const res = await fetch("{{ route('students.updateFaceEmbedding', $student->id) }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({ 
                            embedding: embeddingArray,
                            image: imageBase64,
                            set_as_profile: setAsProfile
                        })
                    });
                    const data = await res.json();

                    if (data.success) {
                        document.getElementById('face-status-badge').innerHTML = `
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">
                                <i class="ph-bold ph-check-circle text-xs"></i> Terdaftar
                            </span>
                        `;
                        const delBtn = document.getElementById('btn-delete-face');
                        if (delBtn) delBtn.classList.remove('hidden');

                        if (data.photo_url) {
                            const photoPreview = document.getElementById('photo-preview');
                            if (photoPreview) {
                                photoPreview.src = data.photo_url;
                            }
                        }

                        Swal.fire({
                            icon: 'success',
                            title: 'Wajah Berhasil Didaftarkan!',
                            text: data.message,
                            confirmButtonColor: '#0284c7',
                            customClass: { popup: 'rounded-[2rem]' }
                        });
                    } else {
                        Swal.fire('Gagal', data.message || 'Gagal menyimpan wajah.', 'error');
                    }
                } catch (err) {
                    Swal.fire('Error Server', 'Terjadi kesalahan saat menyimpan data: ' + err.message, 'error');
                }
            }

            // A. EKSTRAKSI DARI FOTO PROFIL
            const btnExtract = document.getElementById('btn-extract-from-photo');
            if (btnExtract) {
                btnExtract.addEventListener('click', async function() {
                    const img = document.getElementById('photo-preview');
                    if (!img || !img.complete || img.naturalWidth === 0) {
                        Swal.fire('Foto Kosong', 'Foto profil belum tersedia atau belum termuat.', 'warning');
                        return;
                    }

                    const ok = await ensureModelsLoaded();
                    if (!ok) return;

                    Swal.fire({
                        title: 'Menganalisis Foto...',
                        text: 'Mendeteksi titik koordinat wajah siswa...',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading(),
                        customClass: { popup: 'rounded-[2rem]' }
                    });

                    try {
                        const detection = await faceapi.detectSingleFace(
                            img,
                            new faceapi.TinyFaceDetectorOptions({ inputSize: 416, scoreThreshold: 0.4 })
                        ).withFaceLandmarks(true).withFaceDescriptor();

                        if (!detection) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Wajah Tidak Ditemukan',
                                text: 'AI tidak dapat mendeteksi wajah dengan jelas dari foto ini. Pastikan foto menghadap depan, atau gunakan tombol "Ambil via Kamera".',
                                confirmButtonColor: '#0284c7',
                                customClass: { popup: 'rounded-[2rem]' }
                            });
                            return;
                        }

                        await saveFaceEmbedding(Array.from(detection.descriptor));
                    } catch (err) {
                        console.error(err);
                        Swal.fire('Gagal', 'Terjadi kesalahan saat memproses foto: ' + err.message, 'error');
                    }
                });
            }

            // B. AMBIL WAJAH VIA LIVE CAMERA
            const modalCam = document.getElementById('face-cam-modal');
            const videoEl = document.getElementById('face-video');
            const statusBadge = document.getElementById('face-detect-status');
            const ovalGuide = document.getElementById('face-oval-guide');
            const captureBtn = document.getElementById('btn-capture-face');

            async function startCamera() {
                if (videoStream) {
                    videoStream.getTracks().forEach(t => t.stop());
                }
                latestDescriptor = null;
                captureBtn.disabled = true;

                try {
                    videoStream = await navigator.mediaDevices.getUserMedia({
                        video: {
                            facingMode: currentFacingMode,
                            width: { ideal: 640 },
                            height: { ideal: 480 }
                        },
                        audio: false
                    });
                    videoEl.srcObject = videoStream;
                    await videoEl.play();
                    startDetectionLoop();
                } catch (err) {
                    console.error("Akses kamera gagal:", err);
                    Swal.fire('Izin Kamera Ditolak', 'Tidak dapat mengakses kamera. Pastikan browser diizinkan mengakses kamera.', 'error');
                    closeCameraModal();
                }
            }

            function startDetectionLoop() {
                if (detectInterval) clearInterval(detectInterval);

                detectInterval = setInterval(async () => {
                    if (videoEl.paused || videoEl.ended || !modelsLoaded) return;

                    const detection = await faceapi.detectSingleFace(
                        videoEl,
                        new faceapi.TinyFaceDetectorOptions({ inputSize: 320, scoreThreshold: 0.45 })
                    ).withFaceLandmarks(true).withFaceDescriptor();

                    if (detection) {
                        latestDescriptor = detection.descriptor;
                        captureBtn.disabled = false;
                        ovalGuide.classList.remove('border-sky-400/70', 'shadow-[0_0_20px_rgba(56,189,248,0.3)]');
                        ovalGuide.classList.add('border-emerald-400', 'shadow-[0_0_25px_rgba(52,211,153,0.6)]');
                        statusBadge.className = 'px-3 py-1 rounded-full text-[10px] font-bold bg-emerald-950/80 backdrop-blur-md text-emerald-300 border border-emerald-500/40 flex items-center gap-1.5 shadow-md';
                        statusBadge.innerHTML = '<span class="w-2 h-2 rounded-full bg-emerald-400"></span> Wajah Siap Direkam!';
                    } else {
                        latestDescriptor = null;
                        captureBtn.disabled = true;
                        ovalGuide.classList.remove('border-emerald-400', 'shadow-[0_0_25px_rgba(52,211,153,0.6)]');
                        ovalGuide.classList.add('border-sky-400/70', 'shadow-[0_0_20px_rgba(56,189,248,0.3)]');
                        statusBadge.className = 'px-3 py-1 rounded-full text-[10px] font-bold bg-black/70 backdrop-blur-md text-amber-300 border border-white/10 flex items-center gap-1.5 shadow-md';
                        statusBadge.innerHTML = '<span class="w-2 h-2 rounded-full bg-amber-400 animate-ping"></span> Menunggu Wajah...';
                    }
                }, 250);
            }

            function closeCameraModal() {
                if (detectInterval) {
                    clearInterval(detectInterval);
                    detectInterval = null;
                }
                if (videoStream) {
                    videoStream.getTracks().forEach(t => t.stop());
                    videoStream = null;
                }
                modalCam.classList.add('hidden');
            }

            const btnOpenCam = document.getElementById('btn-open-face-cam');
            if (btnOpenCam) {
                btnOpenCam.addEventListener('click', async function() {
                    const ok = await ensureModelsLoaded();
                    if (!ok) return;
                    modalCam.classList.remove('hidden');
                    startCamera();
                });
            }

            document.getElementById('btn-close-face-cam')?.addEventListener('click', closeCameraModal);
            document.getElementById('btn-cancel-face-modal')?.addEventListener('click', closeCameraModal);

            document.getElementById('btn-switch-camera')?.addEventListener('click', function() {
                currentFacingMode = currentFacingMode === 'user' ? 'environment' : 'user';
                startCamera();
            });

            captureBtn?.addEventListener('click', async function() {
                if (!latestDescriptor) return;

                const origBtnHtml = captureBtn.innerHTML;
                captureBtn.disabled = true;

                // Indikator Progress Multi-Sample
                const totalSamples = 3;
                const collectedDescriptors = [];
                let imageBase64 = null;

                const checkSaveProfile = document.getElementById('check-save-profile-photo');
                const setAsProfile = checkSaveProfile ? checkSaveProfile.checked : false;

                for (let sample = 1; sample <= totalSamples; sample++) {
                    captureBtn.innerHTML = `
                        <i class="ph-bold ph-circle-notch animate-spin text-base"></i>
                        <span>Sampel Biometrik ${sample}/${totalSamples}...</span>
                    `;
                    statusBadge.className = 'px-3 py-1 rounded-full text-[10px] font-bold bg-sky-950/90 backdrop-blur-md text-sky-300 border border-sky-500/40 flex items-center gap-1.5 shadow-md';
                    statusBadge.innerHTML = `<span class="w-2 h-2 rounded-full bg-sky-400 animate-ping"></span> Mengambil Sampel ${sample}/${totalSamples}...`;

                    try {
                        const detection = await faceapi.detectSingleFace(
                            videoEl,
                            new faceapi.TinyFaceDetectorOptions({ inputSize: 320, scoreThreshold: 0.45 })
                        ).withFaceLandmarks(true).withFaceDescriptor();

                        if (detection && detection.descriptor) {
                            collectedDescriptors.push(detection.descriptor);

                            // Simpan snapshot foto untuk profil jika dipilih
                            if (setAsProfile && (!imageBase64 || sample === 2) && videoEl) {
                                const snapCanvas = document.createElement('canvas');
                                snapCanvas.width = videoEl.videoWidth || 640;
                                snapCanvas.height = videoEl.videoHeight || 480;
                                const sCtx = snapCanvas.getContext('2d');
                                if (currentFacingMode === 'user') {
                                    sCtx.translate(snapCanvas.width, 0);
                                    sCtx.scale(-1, 1);
                                }
                                sCtx.drawImage(videoEl, 0, 0, snapCanvas.width, snapCanvas.height);
                                imageBase64 = snapCanvas.toDataURL('image/jpeg', 0.85);
                            }
                        }
                    } catch (err) {
                        console.warn(`Error on capture sample ${sample}:`, err);
                    }

                    if (sample < totalSamples) {
                        await new Promise(r => setTimeout(r, 220));
                    }
                }

                // Kalkulasi rata-rata vektor 128-D
                let finalDescriptor = null;
                if (collectedDescriptors.length > 0) {
                    const count = collectedDescriptors.length;
                    const avgVector = new Float32Array(128);
                    for (let i = 0; i < 128; i++) {
                        let sum = 0;
                        for (let k = 0; k < count; k++) {
                            sum += collectedDescriptors[k][i];
                        }
                        avgVector[i] = sum / count;
                    }
                    finalDescriptor = avgVector;
                } else if (latestDescriptor) {
                    finalDescriptor = latestDescriptor;
                } else {
                    captureBtn.disabled = false;
                    captureBtn.innerHTML = origBtnHtml;
                    Swal.fire('Gagal Merekam', 'AI tidak dapat merekam wajah. Pastikan wajah terlihat jelas di kamera.', 'warning');
                    return;
                }

                captureBtn.innerHTML = origBtnHtml;
                closeCameraModal();

                await saveFaceEmbedding(Array.from(finalDescriptor), imageBase64, setAsProfile);
            });

            // C. HAPUS DATA WAJAH
            const btnDeleteFace = document.getElementById('btn-delete-face');
            if (btnDeleteFace) {
                btnDeleteFace.addEventListener('click', async function() {
                    const result = await Swal.fire({
                        title: 'Hapus Pola Wajah?',
                        text: 'Siswa ini tidak akan dapat melakukan absensi via Face Recognition sampai didaftarkan kembali.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#e11d48',
                        cancelButtonColor: '#64748b',
                        confirmButtonText: 'Ya, Hapus Data',
                        cancelButtonText: 'Batal',
                        reverseButtons: true,
                        customClass: { popup: 'rounded-[2rem]' }
                    });

                    if (result.isConfirmed) {
                        try {
                            const res = await fetch("{{ route('students.deleteFaceEmbedding', $student->id) }}", {
                                method: 'DELETE',
                                headers: {
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': csrfToken
                                }
                            });
                            const data = await res.json();
                            if (data.success) {
                                document.getElementById('face-status-badge').innerHTML = `
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-500/15 text-amber-400 border border-amber-500/30">
                                        <i class="ph-bold ph-warning-circle text-xs"></i> Belum Ada
                                    </span>
                                `;
                                btnDeleteFace.classList.add('hidden');
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Terhapus',
                                    text: data.message,
                                    confirmButtonColor: '#0284c7',
                                    customClass: { popup: 'rounded-[2rem]' }
                                });
                            }
                        } catch (err) {
                            Swal.fire('Error', 'Gagal menghapus data wajah: ' + err.message, 'error');
                        }
                    }
                });
            }
            // 1. INISIALISASI DATEPICKER (Flatpickr)
            flatpickr(".datepicker", {
                altInput: true,
                altFormat: "d/m/Y",
                dateFormat: "Y-m-d",
                locale: "id",
                disableMobile: "true"
            });

            // 2. PREVIEW FOTO & CROPPER INTERAKTIF RASIO 3:4
            const photoInput = document.getElementById('photo-input');
            const cropModal = document.getElementById('crop-photo-modal');
            const cropperImg = document.getElementById('cropper-target-img');
            let cropperInstance = null;

            if (photoInput && cropModal) {
                photoInput.addEventListener('change', function(event) {
                    const file = event.target.files[0];
                    if (!file) return;

                    const reader = new FileReader();
                    reader.onload = function(e) {
                        cropperImg.src = e.target.result;
                        cropModal.classList.remove('hidden');

                        if (cropperInstance) {
                            cropperInstance.destroy();
                        }

                        // Inisialisasi Cropper dengan rasio terkunci 3:4 (standar pas foto)
                        setTimeout(() => {
                            cropperInstance = new Cropper(cropperImg, {
                                aspectRatio: 3 / 4,
                                viewMode: 1,
                                autoCropArea: 0.9,
                                background: false,
                                responsive: true,
                                checkOrientation: false,
                            });
                        }, 100);
                    };
                    reader.readAsDataURL(file);
                });

                function closeCropModal() {
                    if (cropperInstance) {
                        cropperInstance.destroy();
                        cropperInstance = null;
                    }
                    cropModal.classList.add('hidden');
                }

                document.getElementById('btn-cancel-crop')?.addEventListener('click', closeCropModal);
                document.getElementById('btn-crop-dismiss')?.addEventListener('click', closeCropModal);

                document.getElementById('btn-crop-zoom-in')?.addEventListener('click', () => cropperInstance?.zoom(0.1));
                document.getElementById('btn-crop-zoom-out')?.addEventListener('click', () => cropperInstance?.zoom(-0.1));
                document.getElementById('btn-crop-rotate-left')?.addEventListener('click', () => cropperInstance?.rotate(-90));
                document.getElementById('btn-crop-rotate-right')?.addEventListener('click', () => cropperInstance?.rotate(90));
                document.getElementById('btn-crop-reset')?.addEventListener('click', () => cropperInstance?.reset());

                document.getElementById('btn-crop-apply')?.addEventListener('click', function() {
                    if (!cropperInstance) return;

                    const canvas = cropperInstance.getCroppedCanvas({
                        width: 600,
                        height: 800,
                        imageSmoothingEnabled: true,
                        imageSmoothingQuality: 'high'
                    });

                    canvas.toBlob(function(blob) {
                        if (!blob) return;

                        // Perbarui elemen preview foto di halaman edit
                        const photoPreview = document.getElementById('photo-preview');
                        if (photoPreview) {
                            photoPreview.src = canvas.toDataURL('image/jpeg', 0.9);
                        }

                        // Gantikan file di photoInput dengan blob hasil crop via DataTransfer
                        try {
                            const croppedFile = new File([blob], 'pas_foto_3x4.jpg', { type: 'image/jpeg' });
                            const dataTransfer = new DataTransfer();
                            dataTransfer.items.add(croppedFile);
                            photoInput.files = dataTransfer.files;
                        } catch (err) {
                            console.warn('DataTransfer fallback:', err);
                        }

                        formIsDirty = true;
                        closeCropModal();

                        Swal.fire({
                            icon: 'success',
                            title: 'Pas Foto 3:4 Diterapkan',
                            text: 'Foto berhasil dipotong proporsional. Jangan lupa klik "Simpan Perubahan Data" di bawah.',
                            timer: 2200,
                            showConfirmButton: false,
                            background: '#0f172a',
                            color: '#fff'
                        });
                    }, 'image/jpeg', 0.9);
                });
            }

            // 3. LOGIKA PROTEKSI KEMBALI (DIRTY CHECKING)
            let formIsDirty = false;
            // Pantau semua input yang punya class 'input-watch'
            const watchElements = document.querySelectorAll('.input-watch');
            watchElements.forEach(el => {
                el.addEventListener('change', () => { formIsDirty = true; });
                el.addEventListener('input', () => { formIsDirty = true; });
            });

            const btnBackElements = document.querySelectorAll('.btn-back-confirm');
            btnBackElements.forEach(btnBack => {
                btnBack.addEventListener('click', function(e) {
                    if (formIsDirty) {
                        e.preventDefault();
                        const targetUrl = this.getAttribute('href');
                        
                        Swal.fire({
                            title: 'Belum Disimpan!',
                            text: 'Ada perubahan data yang belum disimpan. Yakin ingin kembali?',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#e11d48', // Merah (Rose 600)
                            cancelButtonColor: '#64748b', // Abu-abu (Slate 500)
                            confirmButtonText: 'Ya, Buang Perubahan',
                            cancelButtonText: 'Batal',
                            reverseButtons: true,
                            customClass: {
                                popup: 'rounded-[2rem]'
                            }
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = targetUrl;
                            }
                        });
                    }
                });
            });

            // 4. LOADING SAAT SIMPAN
            const form = document.getElementById('edit-student-form');
            if(form) {
                form.addEventListener('submit', function() {
                    formIsDirty = false; // Bypass peringatan saat submit murni
                    Swal.fire({
                        title: 'Menyimpan Data...',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        },
                        customClass: {
                            popup: 'rounded-[2rem]'
                        }
                    });
                });
            }
        });
    </script>
</x-app-layout>