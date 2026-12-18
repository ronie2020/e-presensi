<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Arsip Rapor Digital (e-Rapor)') }}
        </h2>
    </x-slot>

    @php
        $defaultRelease23Dec = \Carbon\Carbon::create(
            (int) now(config('app.timezone'))->format('Y'),
            12,
            23,
            8,
            0,
            0,
            config('app.timezone')
        )->format('Y-m-d\TH:i');
        $currentReleaseInput = ($batch && $batch->release_at)
            ? $batch->release_at->timezone(config('app.timezone'))->format('Y-m-d\TH:i')
            : '';
    @endphp

    <div class="py-8 sm:py-10 font-sans min-h-screen text-slate-900 dark:text-slate-100 pb-20"
         x-data="reportArchiveApp()">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- HERO & FILTER BAR --}}
            <div class="relative rounded-[2.25rem] bg-gradient-to-br from-[#0d52a1] via-[#031d3d] to-[#021124] p-6 sm:p-8 text-white shadow-2xl border border-white/15 overflow-hidden">
                <div class="absolute -top-20 -right-20 w-72 h-72 bg-sky-400/20 rounded-full blur-[90px] pointer-events-none"></div>
                <div class="relative z-10 flex flex-col xl:flex-row xl:items-center justify-between gap-6">
                    <div class="space-y-2 max-w-2xl">
                        <div class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/10 border border-white/20 text-sky-300 text-[11px] font-bold uppercase tracking-wider">
                            <i class="ph-bold ph-file-pdf text-sky-300"></i>
                            <span>Arsip e-Rapor Kemendikdasmen</span>
                        </div>
                        <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white" style="color: #ffffff !important;">
                            Arsip Rapor &amp; Leger Kelas {{ $selectedClass->name }}
                        </h1>
                        <p class="text-slate-300 text-xs sm:text-sm leading-relaxed" style="color: #cbd5e1 !important;">
                            Unggah PDF rapor siswa (satuan atau gabungan 1 kelas otomatis pecah per siswa), cover depan khusus kelas 7, file leger kelas, serta atur jadwal buka akses siswa.
                        </p>
                    </div>

                    <form action="{{ route('report-archives.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:flex lg:flex-wrap xl:flex-nowrap items-end gap-3 bg-white/10 backdrop-blur-md p-3.5 rounded-2xl border border-white/15 w-full xl:w-auto shrink-0">
                        <div class="min-w-[130px]">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-sky-200 mb-1" style="color: #bae6fd !important;">Tahun Ajaran</label>
                            <select name="academic_year" class="w-full rounded-xl bg-slate-900/90 border border-white/15 text-white text-xs font-bold py-2.5 px-3 focus:ring-sky-400 focus:border-sky-400 cursor-pointer">
                                @foreach($academicYears as $yearOption)
                                    <option value="{{ $yearOption }}" {{ $selectedYear === $yearOption ? 'selected' : '' }}>{{ $yearOption }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="min-w-[105px]">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-sky-200 mb-1" style="color: #bae6fd !important;">Semester</label>
                            <select name="semester" class="w-full rounded-xl bg-slate-900/90 border border-white/15 text-white text-xs font-bold py-2.5 px-3 focus:ring-sky-400 focus:border-sky-400 cursor-pointer">
                                <option value="Ganjil" {{ $selectedSemester === 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                                <option value="Genap" {{ $selectedSemester === 'Genap' ? 'selected' : '' }}>Genap</option>
                            </select>
                        </div>

                        <div class="min-w-[95px]">
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-sky-200 mb-1" style="color: #bae6fd !important;">Kelas</label>
                            @if($accessibleClasses->count() > 1)
                                <select name="class_id" class="w-full rounded-xl bg-slate-900/90 border border-white/15 text-white text-xs font-bold py-2.5 px-3 focus:ring-sky-400 focus:border-sky-400 cursor-pointer">
                                    @foreach($accessibleClasses as $cls)
                                        <option value="{{ $cls->id }}" {{ $selectedClass->id === $cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                                    @endforeach
                                </select>
                            @else
                                <input type="hidden" name="class_id" value="{{ $selectedClass->id }}">
                                <div class="rounded-xl bg-slate-900/70 border border-white/15 text-white text-xs font-bold py-2.5 px-3" style="color: #ffffff !important;">
                                    {{ $selectedClass->name }}
                                </div>
                            @endif
                        </div>

                        <div class="sm:col-span-2 lg:col-span-1">
                            <button type="submit" class="w-full py-2.5 px-5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 text-white font-bold text-xs shadow-lg shadow-sky-500/25 transition flex items-center justify-center gap-1.5 whitespace-nowrap" style="color: #ffffff !important;">
                                <i class="ph-bold ph-funnel" style="color: #ffffff !important;"></i>
                                <span style="color: #ffffff !important;">Tampilkan</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- FLASH MESSAGES --}}
            @if(session('success'))
                <div class="p-4 rounded-2xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-700 dark:text-emerald-200 text-sm font-bold flex items-center gap-3">
                    <i class="ph-fill ph-check-circle text-xl text-emerald-500 shrink-0"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="p-4 rounded-2xl bg-rose-500/15 border border-rose-500/30 text-rose-700 dark:text-rose-200 text-sm font-bold flex items-center gap-3">
                    <i class="ph-fill ph-warning-circle text-xl text-rose-500 shrink-0"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif
            @if($errors->any())
                <div class="p-4 rounded-2xl bg-rose-500/15 border border-rose-500/30 text-rose-700 dark:text-rose-200 text-sm">
                    <p class="font-bold mb-1">Periksa kembali input Anda:</p>
                    <ul class="list-disc list-inside text-xs space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- RINGKASAN STATISTIK --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="p-5 rounded-2xl bg-white dark:bg-[#031d3d]/80 border border-slate-200 dark:border-white/10 shadow-sm">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Siswa Aktif</p>
                    <div class="mt-2 flex items-baseline justify-between">
                        <span class="text-3xl font-black text-slate-800 dark:text-white">{{ $students->count() }}</span>
                        <span class="text-xs font-bold text-sky-500 bg-sky-500/10 px-2.5 py-1 rounded-lg">Kelas {{ $selectedClass->name }}</span>
                    </div>
                </div>

                <div class="p-5 rounded-2xl bg-white dark:bg-[#031d3d]/80 border border-slate-200 dark:border-white/10 shadow-sm">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">PDF Rapor Terupload</p>
                    <div class="mt-2 flex items-baseline justify-between">
                        <span class="text-3xl font-black text-emerald-600 dark:text-emerald-400">{{ $uploadedReportCount }}<span class="text-base text-slate-400 font-bold">/{{ $students->count() }}</span></span>
                        <span class="text-xs font-semibold text-slate-400">2-4 lembar/siswa</span>
                    </div>
                </div>

                <div class="p-5 rounded-2xl bg-white dark:bg-[#031d3d]/80 border border-slate-200 dark:border-white/10 shadow-sm">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Cover Depan PDF</p>
                        @if($isGradeSeven)
                            <span class="text-[10px] font-extrabold uppercase px-2 py-0.5 rounded-full bg-amber-500/15 text-amber-600 dark:text-amber-300 border border-amber-500/30">Disarankan Kelas 7</span>
                        @endif
                    </div>
                    <div class="mt-2 flex items-baseline justify-between">
                        <span class="text-3xl font-black text-indigo-600 dark:text-indigo-400">{{ $uploadedCoverCount }}<span class="text-base text-slate-400 font-bold">/{{ $students->count() }}</span></span>
                        <span class="text-xs font-semibold text-slate-400">Opsional</span>
                    </div>
                </div>

                <div class="p-5 rounded-2xl bg-white dark:bg-[#031d3d]/80 border border-slate-200 dark:border-white/10 shadow-sm">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Leger &amp; Rilis Siswa</p>
                    <div class="mt-2 space-y-1.5">
                        <div class="flex items-center justify-between text-xs font-bold">
                            <span class="text-slate-500 dark:text-slate-300">File Leger:</span>
                            @if($batch && $batch->leger_path)
                                <span class="text-emerald-600 dark:text-emerald-400">Tersedia</span>
                            @else
                                <span class="text-amber-600 dark:text-amber-400">Belum diupload</span>
                            @endif
                        </div>
                        <div class="flex items-center justify-between text-xs font-bold">
                            <span class="text-slate-500 dark:text-slate-300">Akses Siswa:</span>
                            @if($isReleasedNow)
                                <span class="text-emerald-600 dark:text-emerald-400">Terbuka</span>
                            @elseif($batch && $batch->is_published && $batch->release_at)
                                <span class="text-sky-600 dark:text-sky-300">Terjadwal</span>
                            @else
                                <span class="text-slate-500 dark:text-slate-400">Draft (Terkunci)</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- PANEL KONTROL RILIS & LEGER (2 KOLOM) --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {{-- Panel Jadwal Rilis --}}
                <div class="p-6 rounded-3xl bg-white dark:bg-[#031d3d]/85 border border-slate-200 dark:border-white/10 shadow-lg space-y-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="text-base font-black text-slate-800 dark:text-white flex items-center gap-2">
                                <i class="ph-bold ph-calendar-check text-sky-500 text-xl"></i>
                                <span>Kontrol Jadwal Pembagian Rapor</span>
                            </h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                Siswa hanya dapat melihat/mengunduh PDF rapor apabila status diaktifkan dan waktu rilis sudah tercapai.
                            </p>
                        </div>
                        @if($isReleasedNow)
                            <span class="px-3 py-1 rounded-full bg-emerald-500/15 text-emerald-600 dark:text-emerald-300 border border-emerald-500/30 text-[11px] font-bold shrink-0">Sudah Dibuka</span>
                        @elseif($batch && $batch->is_published && $batch->release_at)
                            <span class="px-3 py-1 rounded-full bg-sky-500/15 text-sky-600 dark:text-sky-300 border border-sky-500/30 text-[11px] font-bold shrink-0">Terjadwal</span>
                        @else
                            <span class="px-3 py-1 rounded-full bg-slate-500/15 text-slate-600 dark:text-slate-300 border border-slate-500/30 text-[11px] font-bold shrink-0">Draft / Terkunci</span>
                        @endif
                    </div>

                    <form action="{{ route('report-archives.release') }}" method="POST" class="space-y-4">
                        @csrf
                        <input type="hidden" name="class_id" value="{{ $selectedClass->id }}">
                        <input type="hidden" name="academic_year" value="{{ $selectedYear }}">
                        <input type="hidden" name="semester" value="{{ $selectedSemester }}">

                        <label class="flex items-center gap-3 p-3.5 rounded-2xl bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/10 cursor-pointer">
                            <input type="checkbox" name="is_published" value="1" x-model="releasePublished"
                                   class="rounded border-slate-300 text-sky-600 focus:ring-sky-500 w-5 h-5">
                            <div>
                                <span class="block text-sm font-bold text-slate-800 dark:text-white">Publikasikan Rapor ke Portal Siswa</span>
                                <span class="block text-[11px] text-slate-500 dark:text-slate-400">Aktifkan agar siswa dapat melihat rapor sesuai tanggal pembagian.</span>
                            </div>
                        </label>

                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-1.5">
                                <label class="text-xs font-bold text-slate-700 dark:text-slate-200">Tanggal &amp; Jam Buka Akses (Opsional)</label>
                                <div class="flex items-center gap-2">
                                    <button type="button" @click="releasePublished = true; releaseAt = '{{ $defaultRelease23Dec }}'"
                                            class="px-2.5 py-1 rounded-lg bg-sky-500/15 hover:bg-sky-500/25 text-sky-600 dark:text-sky-300 text-[11px] font-bold border border-sky-500/30 transition">
                                        Set 23 Des 08:00
                                    </button>
                                    <button type="button" @click="releasePublished = true; releaseAt = ''"
                                            class="px-2.5 py-1 rounded-lg bg-emerald-500/15 hover:bg-emerald-500/25 text-emerald-600 dark:text-emerald-300 text-[11px] font-bold border border-emerald-500/30 transition">
                                        Buka Sekarang
                                    </button>
                                </div>
                            </div>
                            <input type="datetime-local" name="release_at" x-model="releaseAt"
                                   class="w-full rounded-xl border border-slate-300 dark:border-white/15 bg-white dark:bg-slate-900/90 text-slate-800 dark:text-white text-sm font-semibold px-3.5 py-2.5 focus:ring-sky-500 focus:border-sky-500 dark:[color-scheme:dark]">
                            <p class="text-[11px] text-slate-400 mt-1">Kosongkan tanggal jika ingin langsung bisa dibuka siswa saat dicentang Publikasikan.</p>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1.5">Catatan Wali Kelas (Opsional)</label>
                            <textarea name="notes" rows="2" placeholder="Misal: Pembagian rapor fisik dilaksanakan 23 Desember pukul 08.00 WIB."
                                      class="w-full rounded-xl border border-slate-300 dark:border-white/15 bg-white dark:bg-slate-900/90 text-slate-800 dark:text-white text-xs px-3.5 py-2 focus:ring-sky-500 focus:border-sky-500">{{ old('notes', optional($batch)->notes) }}</textarea>
                        </div>

                        <div class="flex flex-wrap items-center gap-2.5 pt-1">
                            <button type="submit" name="scope" value="class"
                                    class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 text-white font-bold text-xs shadow-lg shadow-sky-500/25 transition flex items-center justify-center gap-2"
                                    style="color: #ffffff !important;">
                                <i class="ph-bold ph-floppy-disk" style="color: #ffffff !important;"></i>
                                <span style="color: #ffffff !important;">Simpan Kelas {{ $selectedClass->name }}</span>
                            </button>

                            @if(!empty($canManageAllClasses))
                                <button type="submit" name="scope" value="all"
                                        onclick="return confirm('Terapkan pengaturan publikasi & jadwal rilis ini ke SELURUH KELAS pada TA {{ $selectedYear }} Semester {{ $selectedSemester }}?')"
                                        class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-400 hover:to-orange-500 text-white font-bold text-xs shadow-lg shadow-amber-500/25 transition flex items-center justify-center gap-2"
                                        style="color: #ffffff !important;">
                                    <i class="ph-bold ph-globe-hemisphere-east" style="color: #ffffff !important;"></i>
                                    <span style="color: #ffffff !important;">Terapkan ke Seluruh Kelas</span>
                                </button>
                            @endif
                        </div>
                    </form>
                </div>

                {{-- Panel File Leger Kelas --}}
                <div class="p-6 rounded-3xl bg-white dark:bg-[#031d3d]/85 border border-slate-200 dark:border-white/10 shadow-lg space-y-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="text-base font-black text-slate-800 dark:text-white flex items-center gap-2">
                                <i class="ph-bold ph-table text-emerald-500 text-xl"></i>
                                <span>Arsip Leger Kelas</span>
                            </h3>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                                Simpan file leger dari e-Rapor Kemendikdasmen (PDF / Excel). Disimpan privat di server.
                            </p>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-amber-500/15 text-amber-600 dark:text-amber-300 border border-amber-500/30 text-[10px] font-bold uppercase shrink-0">
                            Khusus Admin &amp; Wali Kelas
                        </span>
                    </div>

                    @if($batch && $batch->leger_path)
                        <div class="p-4 rounded-2xl bg-emerald-500/10 border border-emerald-500/25 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-xs font-black text-emerald-700 dark:text-emerald-300 truncate">
                                    <i class="ph-fill ph-file-check mr-1"></i>
                                    {{ $batch->leger_original_name ?: basename($batch->leger_path) }}
                                </p>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
                                    Diupload {{ optional($batch->leger_uploaded_at)->diffForHumans() ?? '-' }}
                                    @if($batch->legerUploader)
                                        oleh {{ $batch->legerUploader->name }}
                                    @endif
                                </p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <a href="{{ route('report-archives.leger.download', $batch->id) }}"
                                   class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold transition flex items-center gap-1.5">
                                    <i class="ph-bold ph-download-simple"></i>
                                    <span>Unduh</span>
                                </a>
                                <form action="{{ route('report-archives.leger.delete', $batch->id) }}" method="POST"
                                      onsubmit="return confirm('Hapus file leger kelas ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-2 rounded-xl bg-rose-500/15 hover:bg-rose-500/25 text-rose-600 dark:text-rose-300 border border-rose-500/30 text-xs font-bold transition">
                                        <i class="ph-bold ph-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="p-4 rounded-2xl bg-slate-50 dark:bg-white/5 border border-dashed border-slate-300 dark:border-white/15 text-xs text-slate-500 dark:text-slate-400">
                            Belum ada file leger yang diarsipkan untuk kelas <strong>{{ $selectedClass->name }}</strong> ({{ $selectedSemester }} {{ $selectedYear }}).
                        </div>
                    @endif

                    <form action="{{ route('report-archives.leger.upload') }}" method="POST" enctype="multipart/form-data" class="space-y-3 pt-2">
                        @csrf
                        <input type="hidden" name="class_id" value="{{ $selectedClass->id }}">
                        <input type="hidden" name="academic_year" value="{{ $selectedYear }}">
                        <input type="hidden" name="semester" value="{{ $selectedSemester }}">

                        <div>
                            <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1.5">
                                {{ ($batch && $batch->leger_path) ? 'Ganti File Leger' : 'Upload File Leger' }} (.pdf, .xlsx, .xls, .csv • Maks 20 MB)
                            </label>
                            <input type="file" name="leger_file" accept=".pdf,.xlsx,.xls,.csv" required
                                   class="block w-full text-xs text-slate-600 dark:text-slate-300 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-500/15 file:text-emerald-700 dark:file:text-emerald-300 hover:file:bg-emerald-500/25 border border-slate-300 dark:border-white/15 rounded-xl p-1.5 bg-white dark:bg-slate-900/70">
                        </div>

                        <button type="submit" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-400 hover:to-teal-500 text-white font-bold text-xs shadow-lg shadow-emerald-500/25 transition flex items-center justify-center gap-2">
                            <i class="ph-bold ph-upload-simple"></i>
                            <span>Simpan File Leger</span>
                        </button>
                    </form>
                </div>
            </div>

            {{-- PANEL UPLOAD MASSAL PDF GABUNGAN 1 KELAS (AUTO-SPLIT) --}}
            <div class="p-6 rounded-3xl bg-white dark:bg-[#031d3d]/85 border border-slate-200 dark:border-white/10 shadow-lg space-y-5">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
                    <div>
                        <h3 class="text-base sm:text-lg font-black text-slate-800 dark:text-white flex items-center gap-2">
                            <i class="ph-bold ph-scissors text-indigo-500 text-xl"></i>
                            <span>Upload Massal PDF Gabungan 1 Kelas (Pecah Otomatis Per Siswa)</span>
                        </h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                            Jika Anda mengunduh 1 file PDF berisi seluruh siswa dalam satu kelas (2-4 lembar per siswa atau cover depan kelas 7), sistem akan memecahkannya per siswa di browser lalu menyimpan masing-masing ke server.
                        </p>
                    </div>
                    <span class="px-3 py-1.5 rounded-xl bg-indigo-500/15 text-indigo-600 dark:text-indigo-300 border border-indigo-500/30 text-[11px] font-bold shrink-0">
                        Mode Otomatis &amp; Halaman Tetap
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1.5">Jenis Dokumen PDF</label>
                        <select x-model="bulkDocType" :disabled="isUploadingBulk || isParsingBulk"
                                class="w-full rounded-xl border border-slate-300 dark:border-white/15 bg-white dark:bg-slate-900/90 text-slate-800 dark:text-white text-xs font-bold py-2.5 px-3">
                            <option value="report">PDF Rapor Siswa (2-4 lembar)</option>
                            <option value="cover">Cover Depan PDF (Khusus Kelas 7 / 1 lembar)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1.5">Metode Pemecahan</label>
                        <select x-model="splitMode" @change="if (bulkFileBuffer) analyzeBulkPdf()" :disabled="isUploadingBulk || isParsingBulk"
                                class="w-full rounded-xl border border-slate-300 dark:border-white/15 bg-white dark:bg-slate-900/90 text-slate-800 dark:text-white text-xs font-bold py-2.5 px-3">
                            <option value="auto">Deteksi Otomatis NISN / NIS / Nama</option>
                            <option value="fixed">Jumlah Halaman Tetap (Urut Abjad)</option>
                        </select>
                    </div>

                    <div x-show="splitMode === 'fixed'" x-cloak>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1.5">Lembar Per Siswa</label>
                        <select x-model.number="fixedPagesPerStudent" @change="if (bulkFileBuffer) analyzeBulkPdf()" :disabled="isUploadingBulk || isParsingBulk"
                                class="w-full rounded-xl border border-slate-300 dark:border-white/15 bg-white dark:bg-slate-900/90 text-slate-800 dark:text-white text-xs font-bold py-2.5 px-3">
                            <option value="1">1 Halaman (Cover Depan)</option>
                            <option value="2">2 Halaman</option>
                            <option value="3">3 Halaman</option>
                            <option value="4">4 Halaman</option>
                        </select>
                    </div>

                    <div :class="splitMode === 'fixed' ? '' : 'md:col-span-2'">
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1.5">Pilih File PDF Gabungan</label>
                        <input type="file" accept="application/pdf,.pdf" @change="handleBulkFileSelected($event)" :disabled="isUploadingBulk || isParsingBulk"
                               class="block w-full text-xs text-slate-600 dark:text-slate-300 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-500/15 file:text-indigo-700 dark:file:text-indigo-300 hover:file:bg-indigo-500/25 border border-slate-300 dark:border-white/15 rounded-xl p-1.5 bg-white dark:bg-slate-900/70">
                    </div>
                </div>

                {{-- Status Analisis PDF --}}
                <div x-show="isParsingBulk" x-cloak class="p-4 rounded-2xl bg-indigo-500/10 border border-indigo-500/25 text-xs font-bold text-indigo-600 dark:text-indigo-300 flex items-center gap-3">
                    <i class="ph-bold ph-spinner animate-spin text-lg"></i>
                    <span x-text="parseStatusText"></span>
                </div>

                {{-- Preview Hasil Split --}}
                <template x-if="splitEntries.length > 0">
                    <div class="space-y-4 pt-2">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3.5 rounded-2xl bg-slate-50 dark:bg-white/5 border border-slate-200 dark:border-white/10">
                            <div class="text-xs space-y-0.5">
                                <p class="font-black text-slate-800 dark:text-white">
                                    Preview Pembagian Halaman (<span x-text="bulkTotalPages"></span> total halaman PDF &rarr; <span x-text="splitEntries.length"></span> bagian)
                                </p>
                                <p class="text-slate-500 dark:text-slate-400">
                                    Periksa kesesuaian nama siswa dan rentang halamannya sebelum menyimpan ke server.
                                </p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                <button type="button" @click="addManualSplitRow()" :disabled="isUploadingBulk"
                                        class="px-3 py-2 rounded-xl bg-slate-200 dark:bg-white/10 hover:bg-slate-300 dark:hover:bg-white/20 text-slate-700 dark:text-white text-xs font-bold transition">
                                    + Tambah Baris
                                </button>
                                <button type="button" @click="resetBulkSplit()" :disabled="isUploadingBulk"
                                        class="px-3 py-2 rounded-xl bg-rose-500/15 hover:bg-rose-500/25 text-rose-600 dark:text-rose-300 text-xs font-bold transition">
                                    Reset
                                </button>
                            </div>
                        </div>

                        <div class="overflow-x-auto max-h-96 rounded-2xl border border-slate-200 dark:border-white/10">
                            <table class="w-full text-left text-xs">
                                <thead class="sticky top-0 bg-slate-100 dark:bg-[#021124] text-[10px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-300 border-b border-slate-200 dark:border-white/10">
                                    <tr>
                                        <th class="px-3 py-3 w-12 text-center">No</th>
                                        <th class="px-3 py-3 min-w-[220px]">Siswa Tujuan</th>
                                        <th class="px-3 py-3 w-24 text-center">Hal Awal</th>
                                        <th class="px-3 py-3 w-24 text-center">Hal Akhir</th>
                                        <th class="px-3 py-3 w-24 text-center">Lembar</th>
                                        <th class="px-3 py-3 min-w-[180px]">Deteksi / Status</th>
                                        <th class="px-3 py-3 w-14 text-center">Hapus</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200 dark:divide-white/10">
                                    <template x-for="(entry, idx) in splitEntries" :key="entry.uid">
                                        <tr class="hover:bg-slate-50 dark:hover:bg-white/5">
                                            <td class="px-3 py-2.5 text-center font-bold text-slate-400" x-text="idx + 1"></td>
                                            <td class="px-3 py-2.5">
                                                <select x-model="entry.student_id" :disabled="isUploadingBulk"
                                                        class="w-full rounded-lg border border-slate-300 dark:border-white/15 bg-white dark:bg-slate-900 text-slate-800 dark:text-white text-xs font-semibold py-1.5 px-2.5">
                                                    <option value="">-- Pilih Siswa Manual --</option>
                                                    <template x-for="st in students" :key="st.id">
                                                        <option :value="st.id" x-text="st.name + (st.student_id ? ' (' + st.student_id + ')' : (st.nis ? ' (' + st.nis + ')' : ''))"></option>
                                                    </template>
                                                </select>
                                            </td>
                                            <td class="px-3 py-2.5 text-center">
                                                <input type="number" min="1" :max="bulkTotalPages" x-model.number="entry.startPage" :disabled="isUploadingBulk"
                                                       class="w-20 text-center rounded-lg border border-slate-300 dark:border-white/15 bg-white dark:bg-slate-900 text-slate-800 dark:text-white text-xs font-bold py-1.5">
                                            </td>
                                            <td class="px-3 py-2.5 text-center">
                                                <input type="number" min="1" :max="bulkTotalPages" x-model.number="entry.endPage" :disabled="isUploadingBulk"
                                                       class="w-20 text-center rounded-lg border border-slate-300 dark:border-white/15 bg-white dark:bg-slate-900 text-slate-800 dark:text-white text-xs font-bold py-1.5">
                                            </td>
                                            <td class="px-3 py-2.5 text-center font-bold">
                                                <span x-text="Math.max(0, (entry.endPage - entry.startPage + 1)) + ' lbr'"></span>
                                            </td>
                                            <td class="px-3 py-2.5">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold"
                                                      :class="{
                                                          'bg-emerald-500/15 text-emerald-600 dark:text-emerald-300': entry.uploadStatus === 'done' || (entry.uploadStatus === 'idle' && entry.student_id),
                                                          'bg-amber-500/15 text-amber-600 dark:text-amber-300': entry.uploadStatus === 'idle' && !entry.student_id,
                                                          'bg-sky-500/15 text-sky-600 dark:text-sky-300': entry.uploadStatus === 'uploading',
                                                          'bg-rose-500/15 text-rose-600 dark:text-rose-300': entry.uploadStatus === 'error'
                                                      }"
                                                      x-text="entry.statusLabel"></span>
                                            </td>
                                            <td class="px-3 py-2.5 text-center">
                                                <button type="button" @click="splitEntries.splice(idx, 1)" :disabled="isUploadingBulk"
                                                        class="p-1.5 rounded-lg text-rose-500 hover:bg-rose-500/15 transition">
                                                    <i class="ph-bold ph-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>

                        <div x-show="isUploadingBulk" x-cloak class="space-y-1.5">
                            <div class="flex justify-between text-xs font-bold text-slate-600 dark:text-slate-300">
                                <span>Mengunggah pecahan PDF ke server...</span>
                                <span x-text="bulkProgressDone + ' / ' + bulkProgressTotal"></span>
                            </div>
                            <div class="w-full h-2.5 rounded-full bg-slate-200 dark:bg-white/10 overflow-hidden">
                                <div class="h-full bg-gradient-to-r from-indigo-500 to-sky-500 transition-all duration-200"
                                     :style="'width: ' + (bulkProgressTotal > 0 ? Math.round((bulkProgressDone / bulkProgressTotal) * 100) : 0) + '%'"></div>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-end gap-3">
                            <button type="button" @click="submitBulkSplit()" :disabled="isUploadingBulk"
                                    class="px-6 py-3 rounded-xl bg-gradient-to-r from-indigo-500 to-sky-600 hover:from-indigo-400 hover:to-sky-500 disabled:opacity-60 text-white font-bold text-xs shadow-lg shadow-indigo-500/25 transition flex items-center gap-2">
                                <i class="ph-bold" :class="isUploadingBulk ? 'ph-spinner animate-spin' : 'ph-paper-plane-tilt'"></i>
                                <span x-text="isUploadingBulk ? 'Sedang Menyimpan...' : 'Pecah & Simpan Semua ke Server'"></span>
                            </button>
                        </div>
                    </div>
                </template>
            </div>

            {{-- TABEL DAFTAR SISWA & UPLOAD SATUAN --}}
            <div class="p-6 rounded-3xl bg-white dark:bg-[#031d3d]/85 border border-slate-200 dark:border-white/10 shadow-lg space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div>
                        <h3 class="text-base sm:text-lg font-black text-slate-800 dark:text-white flex items-center gap-2">
                            <i class="ph-bold ph-users-three text-sky-500 text-xl"></i>
                            <span>Daftar Arsip Rapor Per Siswa</span>
                        </h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                            Kelola atau unggah ulang file PDF rapor dan cover depan untuk masing-masing siswa.
                        </p>
                    </div>
                    @if($isGradeSeven)
                        <span class="px-3 py-1.5 rounded-xl bg-amber-500/15 text-amber-600 dark:text-amber-300 border border-amber-500/30 text-xs font-bold">
                            <i class="ph-bold ph-info mr-1"></i> Kelas 7: Jangan lupa unggah Cover Depan PDF
                        </span>
                    @endif
                </div>

                @if($students->isEmpty())
                    <div class="p-10 text-center text-sm text-slate-500 dark:text-slate-400 border border-dashed border-slate-300 dark:border-white/15 rounded-2xl">
                        Belum ada siswa aktif di kelas <strong>{{ $selectedClass->name }}</strong>.
                    </div>
                @else
                    <div class="overflow-x-auto rounded-2xl border border-slate-200 dark:border-white/10">
                        <table class="w-full text-left text-xs sm:text-sm">
                            <thead class="bg-slate-100 dark:bg-[#021124] text-[10px] font-black uppercase tracking-wider text-slate-500 dark:text-slate-300 border-b border-slate-200 dark:border-white/10">
                                <tr>
                                    <th class="px-4 py-3.5 w-12 text-center">No</th>
                                    <th class="px-4 py-3.5 min-w-[200px]">Nama Siswa</th>
                                    <th class="px-4 py-3.5 min-w-[240px]">PDF Rapor (2-4 Lembar)</th>
                                    <th class="px-4 py-3.5 min-w-[240px]">Cover Depan PDF {{ $isGradeSeven ? '(Kelas 7)' : '(Opsional)' }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 dark:divide-white/10">
                                @foreach($students as $index => $student)
                                    @php
                                        $fileRecord = $filesByStudent->get($student->id);
                                    @endphp
                                    <tr class="hover:bg-slate-50 dark:hover:bg-white/5 transition-colors">
                                        <td class="px-4 py-3.5 text-center font-bold text-slate-400">{{ $index + 1 }}</td>
                                        <td class="px-4 py-3.5">
                                            <p class="font-bold text-slate-800 dark:text-white">{{ $student->name }}</p>
                                            <p class="text-[11px] font-mono text-slate-500 dark:text-slate-400">
                                                NISN: {{ $student->student_id ?: '-' }} • NIS: {{ $student->nis ?: '-' }}
                                            </p>
                                        </td>

                                        {{-- Kolom PDF Rapor --}}
                                        <td class="px-4 py-3.5">
                                            @if($fileRecord && $fileRecord->report_path)
                                                <div class="space-y-1.5">
                                                    <div class="flex flex-wrap items-center gap-1.5">
                                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 text-[11px] font-bold">
                                                            <i class="ph-fill ph-check-circle"></i>
                                                            Tersimpan
                                                            @if($fileRecord->report_page_count)
                                                                ({{ $fileRecord->report_page_count }} lbr)
                                                            @endif
                                                        </span>
                                                        <span class="text-[11px] text-slate-500 dark:text-slate-400 truncate max-w-[170px]" title="{{ $fileRecord->report_original_name }}">
                                                            {{ $fileRecord->report_original_name ?: 'rapor.pdf' }}
                                                        </span>
                                                    </div>
                                                    <div class="flex flex-wrap items-center gap-1.5">
                                                        <a href="{{ route('report-archives.student-file.preview', ['file' => $fileRecord->id, 'type' => 'report']) }}" target="_blank"
                                                           class="px-2.5 py-1 rounded-lg bg-sky-500/15 hover:bg-sky-500/25 text-sky-700 dark:text-sky-300 text-[11px] font-bold transition">
                                                            Lihat
                                                        </a>
                                                        <a href="{{ route('report-archives.student-file.preview', ['file' => $fileRecord->id, 'type' => 'report', 'download' => 1]) }}"
                                                           class="px-2.5 py-1 rounded-lg bg-emerald-500/15 hover:bg-emerald-500/25 text-emerald-700 dark:text-emerald-300 text-[11px] font-bold transition">
                                                            Unduh
                                                        </a>
                                                        <button type="button" @click="openSingleUpload({{ $student->id }}, @js($student->name), 'report')"
                                                                class="px-2.5 py-1 rounded-lg bg-slate-200 dark:bg-white/10 hover:bg-slate-300 dark:hover:bg-white/20 text-slate-700 dark:text-white text-[11px] font-bold transition">
                                                            Ganti
                                                        </button>
                                                        <form action="{{ route('report-archives.student-file.delete', ['file' => $fileRecord->id, 'type' => 'report']) }}" method="POST"
                                                              onsubmit="return confirm('Hapus PDF Rapor milik {{ addslashes($student->name) }}?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="px-2 py-1 rounded-lg bg-rose-500/15 hover:bg-rose-500/25 text-rose-600 dark:text-rose-300 text-[11px] font-bold transition">
                                                                <i class="ph-bold ph-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            @else
                                                <button type="button" @click="openSingleUpload({{ $student->id }}, @js($student->name), 'report')"
                                                        class="px-3 py-1.5 rounded-xl bg-sky-500/15 hover:bg-sky-500/25 text-sky-700 dark:text-sky-300 border border-sky-500/30 text-xs font-bold transition inline-flex items-center gap-1.5">
                                                    <i class="ph-bold ph-upload-simple"></i>
                                                    <span>Upload Rapor PDF</span>
                                                </button>
                                            @endif
                                        </td>

                                        {{-- Kolom Cover Depan --}}
                                        <td class="px-4 py-3.5">
                                            @if($fileRecord && $fileRecord->cover_path)
                                                <div class="space-y-1.5">
                                                    <div class="flex flex-wrap items-center gap-1.5">
                                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md bg-indigo-500/15 text-indigo-700 dark:text-indigo-300 text-[11px] font-bold">
                                                            <i class="ph-fill ph-check-circle"></i>
                                                            Cover Ada
                                                        </span>
                                                        <span class="text-[11px] text-slate-500 dark:text-slate-400 truncate max-w-[170px]" title="{{ $fileRecord->cover_original_name }}">
                                                            {{ $fileRecord->cover_original_name ?: 'cover.pdf' }}
                                                        </span>
                                                    </div>
                                                    <div class="flex flex-wrap items-center gap-1.5">
                                                        <a href="{{ route('report-archives.student-file.preview', ['file' => $fileRecord->id, 'type' => 'cover']) }}" target="_blank"
                                                           class="px-2.5 py-1 rounded-lg bg-sky-500/15 hover:bg-sky-500/25 text-sky-700 dark:text-sky-300 text-[11px] font-bold transition">
                                                            Lihat
                                                        </a>
                                                        <a href="{{ route('report-archives.student-file.preview', ['file' => $fileRecord->id, 'type' => 'cover', 'download' => 1]) }}"
                                                           class="px-2.5 py-1 rounded-lg bg-emerald-500/15 hover:bg-emerald-500/25 text-emerald-700 dark:text-emerald-300 text-[11px] font-bold transition">
                                                            Unduh
                                                        </a>
                                                        <button type="button" @click="openSingleUpload({{ $student->id }}, @js($student->name), 'cover')"
                                                                class="px-2.5 py-1 rounded-lg bg-slate-200 dark:bg-white/10 hover:bg-slate-300 dark:hover:bg-white/20 text-slate-700 dark:text-white text-[11px] font-bold transition">
                                                            Ganti
                                                        </button>
                                                        <form action="{{ route('report-archives.student-file.delete', ['file' => $fileRecord->id, 'type' => 'cover']) }}" method="POST"
                                                              onsubmit="return confirm('Hapus Cover Depan milik {{ addslashes($student->name) }}?');">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="px-2 py-1 rounded-lg bg-rose-500/15 hover:bg-rose-500/25 text-rose-600 dark:text-rose-300 text-[11px] font-bold transition">
                                                                <i class="ph-bold ph-trash"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            @else
                                                <button type="button" @click="openSingleUpload({{ $student->id }}, @js($student->name), 'cover')"
                                                        class="px-3 py-1.5 rounded-xl bg-indigo-500/15 hover:bg-indigo-500/25 text-indigo-700 dark:text-indigo-300 border border-indigo-500/30 text-xs font-bold transition inline-flex items-center gap-1.5">
                                                    <i class="ph-bold ph-upload-simple"></i>
                                                    <span>Upload Cover</span>
                                                </button>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        {{-- MODAL UPLOAD SATUAN --}}
        <div x-show="singleModalOpen" x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70 backdrop-blur-sm">
            <div @click.away="singleModalOpen = false"
                 class="w-full max-w-md rounded-3xl bg-white dark:bg-[#031d3d] border border-slate-200 dark:border-white/15 p-6 shadow-2xl space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h4 class="text-base font-black text-slate-800 dark:text-white" x-text="singleDocType === 'report' ? 'Upload PDF Rapor Siswa' : 'Upload Cover Depan PDF'"></h4>
                        <p class="text-xs font-bold text-sky-500 mt-0.5" x-text="singleStudentName"></p>
                    </div>
                    <button type="button" @click="singleModalOpen = false" class="p-1.5 rounded-xl hover:bg-slate-100 dark:hover:bg-white/10 text-slate-400">
                        <i class="ph-bold ph-x text-lg"></i>
                    </button>
                </div>

                <form action="{{ route('report-archives.student-file.upload') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <input type="hidden" name="class_id" value="{{ $selectedClass->id }}">
                    <input type="hidden" name="academic_year" value="{{ $selectedYear }}">
                    <input type="hidden" name="semester" value="{{ $selectedSemester }}">
                    <input type="hidden" name="student_id" :value="singleStudentId">
                    <input type="hidden" name="doc_type" :value="singleDocType">

                    <div>
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1.5">File PDF (Maks 15 MB)</label>
                        <input type="file" name="file" accept="application/pdf,.pdf" required
                               class="block w-full text-xs text-slate-600 dark:text-slate-300 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-sky-500/15 file:text-sky-700 dark:file:text-sky-300 border border-slate-300 dark:border-white/15 rounded-xl p-1.5 bg-white dark:bg-slate-900/70">
                    </div>

                    <div x-show="singleDocType === 'report'">
                        <label class="block text-xs font-bold text-slate-700 dark:text-slate-200 mb-1.5">Jumlah Lembar (Opsional)</label>
                        <input type="number" name="page_count" min="1" max="50" placeholder="Misal: 3"
                               class="w-full rounded-xl border border-slate-300 dark:border-white/15 bg-white dark:bg-slate-900/90 text-slate-800 dark:text-white text-xs font-bold py-2.5 px-3">
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" @click="singleModalOpen = false"
                                class="px-4 py-2 rounded-xl bg-slate-100 dark:bg-white/10 text-slate-700 dark:text-slate-200 text-xs font-bold">
                            Batal
                        </button>
                        <button type="submit"
                                class="px-5 py-2 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 text-white text-xs font-bold shadow-lg shadow-sky-500/25">
                            Simpan PDF
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/pdf-lib@1.17.1/dist/pdf-lib.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/pdfjs-dist@3.11.174/build/pdf.min.js"></script>
        <script>
            if (window.pdfjsLib) {
                window.pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdn.jsdelivr.net/npm/pdfjs-dist@3.11.174/build/pdf.worker.min.js';
            }

            function reportArchiveApp() {
                return {
                    students: @json($studentsJson),
                    classId: {{ $selectedClass->id }},
                    academicYear: @json($selectedYear),
                    semester: @json($selectedSemester),
                    uploadEndpoint: @json(route('report-archives.student-file.upload')),
                    csrfToken: document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '',

                    releasePublished: {{ optional($batch)->is_published ? 'true' : 'false' }},
                    releaseAt: @json($currentReleaseInput),

                    singleModalOpen: false,
                    singleStudentId: '',
                    singleStudentName: '',
                    singleDocType: 'report',

                    bulkDocType: 'report',
                    splitMode: 'auto',
                    fixedPagesPerStudent: 2,
                    bulkFileBuffer: null,
                    bulkFileName: '',
                    bulkTotalPages: 0,
                    isParsingBulk: false,
                    parseStatusText: '',
                    splitEntries: [],

                    isUploadingBulk: false,
                    bulkProgressDone: 0,
                    bulkProgressTotal: 0,

                    openSingleUpload(studentId, studentName, docType) {
                        this.singleStudentId = studentId;
                        this.singleStudentName = studentName;
                        this.singleDocType = docType;
                        this.singleModalOpen = true;
                    },

                    normalizeText(str) {
                        return String(str || '')
                            .toLowerCase()
                            .replace(/[^a-z0-9\s]/g, ' ')
                            .replace(/\s+/g, ' ')
                            .trim();
                    },

                    async handleBulkFileSelected(event) {
                        const file = event.target.files?.[0];
                        if (!file) return;
                        this.bulkFileName = file.name;
                        this.bulkFileBuffer = await file.arrayBuffer();
                        await this.analyzeBulkPdf();
                    },

                    resetBulkSplit() {
                        this.bulkFileBuffer = null;
                        this.bulkFileName = '';
                        this.bulkTotalPages = 0;
                        this.splitEntries = [];
                    },

                    addManualSplitRow() {
                        const lastEnd = this.splitEntries.length > 0
                            ? Number(this.splitEntries[this.splitEntries.length - 1].endPage || 0)
                            : 0;
                        const nextPage = Math.min(this.bulkTotalPages || 1, lastEnd + 1);
                        this.splitEntries.push({
                            uid: Date.now() + Math.random(),
                            student_id: '',
                            startPage: nextPage,
                            endPage: nextPage,
                            statusLabel: 'Ditambahkan manual',
                            uploadStatus: 'idle',
                        });
                    },

                    findMatchingStudentOnPage(rawPageText) {
                        const normalizedPage = this.normalizeText(rawPageText);
                        const compactDigits = rawPageText.replace(/\D+/g, ' ');

                        for (const st of this.students) {
                            const nisn = String(st.student_id || '').trim();
                            if (nisn.length >= 6 && (rawPageText.includes(nisn) || compactDigits.includes(nisn))) {
                                return { student: st, reason: 'Cocok NISN (' + nisn + ')' };
                            }
                            const nis = String(st.nis || '').trim();
                            if (nis.length >= 4 && (rawPageText.includes(nis) || compactDigits.includes(nis))) {
                                return { student: st, reason: 'Cocok NIS (' + nis + ')' };
                            }
                        }

                        const sortedByNameLen = [...this.students].sort((a, b) => (b.name || '').length - (a.name || '').length);
                        for (const st of sortedByNameLen) {
                            const normName = this.normalizeText(st.name);
                            if (normName.length >= 4 && normalizedPage.includes(normName)) {
                                return { student: st, reason: 'Cocok Nama' };
                            }
                        }

                        return null;
                    },

                    async analyzeBulkPdf() {
                        if (!this.bulkFileBuffer) return;

                        if (!window.PDFLib || !window.pdfjsLib) {
                            Swal.fire('Library Belum Siap', 'Library pemecah PDF masih dimuat atau koneksi internet terganggu.', 'error');
                            return;
                        }

                        this.isParsingBulk = true;
                        this.parseStatusText = 'Membaca struktur halaman PDF...';
                        this.splitEntries = [];

                        try {
                            const srcDoc = await window.PDFLib.PDFDocument.load(this.bulkFileBuffer.slice(0));
                            const totalPages = srcDoc.getPageCount();
                            this.bulkTotalPages = totalPages;

                            if (this.splitMode === 'fixed') {
                                const perStudent = Math.max(1, Number(this.fixedPagesPerStudent) || 2);
                                const entries = [];
                                let studentIdx = 0;

                                for (let p = 1; p <= totalPages; p += perStudent) {
                                    const endP = Math.min(totalPages, p + perStudent - 1);
                                    const st = this.students[studentIdx] || null;
                                    entries.push({
                                        uid: p + '_' + Math.random(),
                                        student_id: st ? String(st.id) : '',
                                        startPage: p,
                                        endPage: endP,
                                        statusLabel: st ? 'Urutan abjad #' + (studentIdx + 1) : 'Perlu pilih siswa',
                                        uploadStatus: 'idle',
                                    });
                                    studentIdx++;
                                }
                                this.splitEntries = entries;
                                return;
                            }

                            const loadingTask = window.pdfjsLib.getDocument({ data: this.bulkFileBuffer.slice(0) });
                            const pdfDoc = await loadingTask.promise;
                            const entries = [];
                            let currentEntry = null;

                            for (let p = 1; p <= totalPages; p++) {
                                this.parseStatusText = `Menganalisis teks halaman ${p} dari ${totalPages}...`;
                                const page = await pdfDoc.getPage(p);
                                const textContent = await page.getTextContent();
                                const pageText = textContent.items.map(item => item.str).join(' ');
                                const match = this.findMatchingStudentOnPage(pageText);

                                if (match) {
                                    if (currentEntry && String(currentEntry.student_id) === String(match.student.id)) {
                                        currentEntry.endPage = p;
                                    } else {
                                        currentEntry = {
                                            uid: p + '_' + Math.random(),
                                            student_id: String(match.student.id),
                                            startPage: p,
                                            endPage: p,
                                            statusLabel: match.reason,
                                            uploadStatus: 'idle',
                                        };
                                        entries.push(currentEntry);
                                    }
                                } else if (currentEntry) {
                                    currentEntry.endPage = p;
                                } else {
                                    currentEntry = {
                                        uid: p + '_' + Math.random(),
                                        student_id: '',
                                        startPage: p,
                                        endPage: p,
                                        statusLabel: 'Tidak terdeteksi - pilih manual',
                                        uploadStatus: 'idle',
                                    };
                                    entries.push(currentEntry);
                                }
                            }

                            this.splitEntries = entries;
                        } catch (err) {
                            console.error(err);
                            Swal.fire('Gagal Membaca PDF', 'Pastikan file PDF valid dan tidak diproteksi kata sandi.', 'error');
                        } finally {
                            this.isParsingBulk = false;
                            this.parseStatusText = '';
                        }
                    },

                    async submitBulkSplit() {
                        const validEntries = this.splitEntries.filter(e => e.student_id && e.startPage >= 1 && e.endPage >= e.startPage);
                        if (validEntries.length === 0) {
                            Swal.fire('Belum Siap', 'Pilih minimal 1 siswa dan pastikan rentang halaman valid.', 'warning');
                            return;
                        }

                        if (!this.bulkFileBuffer) {
                            Swal.fire('File Hilang', 'Silakan pilih ulang file PDF gabungan.', 'error');
                            return;
                        }

                        this.isUploadingBulk = true;
                        this.bulkProgressDone = 0;
                        this.bulkProgressTotal = validEntries.length;

                        let successCount = 0;
                        let failedCount = 0;

                        try {
                            const srcDoc = await window.PDFLib.PDFDocument.load(this.bulkFileBuffer.slice(0));

                            for (const entry of validEntries) {
                                entry.uploadStatus = 'uploading';
                                entry.statusLabel = 'Mengunggah...';

                                try {
                                    const newDoc = await window.PDFLib.PDFDocument.create();
                                    const pageIndices = [];
                                    for (let p = Number(entry.startPage); p <= Number(entry.endPage); p++) {
                                        if (p >= 1 && p <= srcDoc.getPageCount()) {
                                            pageIndices.push(p - 1);
                                        }
                                    }

                                    const copiedPages = await newDoc.copyPages(srcDoc, pageIndices);
                                    copiedPages.forEach(page => newDoc.addPage(page));

                                    const pdfBytes = await newDoc.save();
                                    const blob = new Blob([pdfBytes], { type: 'application/pdf' });
                                    const st = this.students.find(s => String(s.id) === String(entry.student_id));
                                    const safeName = (st ? st.name : 'siswa').replace(/[^a-zA-Z0-9_-]+/g, '_');
                                    const fileName = `${this.bulkDocType}_${safeName}.pdf`;

                                    const formData = new FormData();
                                    formData.append('class_id', this.classId);
                                    formData.append('student_id', entry.student_id);
                                    formData.append('academic_year', this.academicYear);
                                    formData.append('semester', this.semester);
                                    formData.append('doc_type', this.bulkDocType);
                                    formData.append('page_count', pageIndices.length);
                                    formData.append('file', blob, fileName);

                                    const res = await fetch(this.uploadEndpoint, {
                                        method: 'POST',
                                        headers: {
                                            'X-CSRF-TOKEN': this.csrfToken,
                                            'Accept': 'application/json',
                                        },
                                        body: formData,
                                    });

                                    if (!res.ok) {
                                        throw new Error('HTTP ' + res.status);
                                    }

                                    entry.uploadStatus = 'done';
                                    entry.statusLabel = 'Tersimpan (' + pageIndices.length + ' lbr)';
                                    successCount++;
                                } catch (uploadErr) {
                                    console.error(uploadErr);
                                    entry.uploadStatus = 'error';
                                    entry.statusLabel = 'Gagal upload';
                                    failedCount++;
                                }

                                this.bulkProgressDone++;
                            }

                            await Swal.fire({
                                icon: failedCount === 0 ? 'success' : 'warning',
                                title: failedCount === 0 ? 'Semua PDF Berhasil Disimpan!' : 'Selesai Dengan Catatan',
                                text: `Berhasil disimpan: ${successCount} siswa. Gagal: ${failedCount} siswa.`,
                                confirmButtonText: 'Muat Ulang Halaman',
                            });

                            window.location.reload();
                        } finally {
                            this.isUploadingBulk = false;
                        }
                    },
                };
            }
        </script>
    @endpush
</x-app-layout>
