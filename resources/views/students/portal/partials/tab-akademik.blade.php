@php
    $targetStudent = isset($student) ? $student : (auth()->check() ? auth()->user()->student : null);
@endphp

{{-- BAGIAN 0: ARSIP RAPOR RESMI (PDF e-RAPOR KEMENDIKDASMEN - MODE LIHAT SAJA) --}}
@if((isset($releasedReportFiles) && $releasedReportFiles->isNotEmpty()) || (isset($scheduledReportFiles) && $scheduledReportFiles->isNotEmpty()) || (isset($draftReportFiles) && $draftReportFiles->isNotEmpty()))
<div class="mb-8 space-y-4" x-data="portalReportPreview()">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h3 class="text-lg font-black text-elevate-dark flex items-center gap-2">
            <i class="ph-fill ph-file-pdf text-rose-500"></i> Arsip Rapor Digital (Pratinjau)
        </h3>
        <span class="text-[11px] font-bold px-3 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200">
            Hanya Lihat • Belum Bertanda Tangan Basah
        </span>
    </div>

    @if(isset($releasedReportFiles) && $releasedReportFiles->isNotEmpty())
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach($releasedReportFiles as $rf)
                <div class="bg-white rounded-[2rem] shadow-sm border border-slate-200/80 p-5 flex flex-col justify-between gap-4 hover:border-sky-300 transition-colors">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-sky-50 text-sky-700 border border-sky-200 text-[10px] font-black uppercase tracking-wider">
                                TA {{ $rf->academic_year }} • Semester {{ $rf->semester }}
                            </span>
                            <h4 class="text-base font-black text-slate-800 mt-2">
                                Rapor {{ optional($rf->schoolClass)->name ? 'Kelas ' . $rf->schoolClass->name : 'Semester ' . $rf->semester }}
                            </h4>
                            @if($rf->report_page_count)
                                <p class="text-xs text-slate-500 mt-0.5">{{ $rf->report_page_count }} halaman PDF</p>
                            @endif
                            @if(optional($rf->batch)->notes)
                                <p class="text-xs text-slate-500 mt-1.5 italic">"{{ $rf->batch->notes }}"</p>
                            @endif
                        </div>
                        <div class="w-11 h-11 rounded-2xl bg-rose-50 border border-rose-100 flex items-center justify-center text-rose-500 shrink-0">
                            <i class="ph-duotone ph-file-pdf text-2xl"></i>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 pt-2 border-t border-slate-100">
                        @if($rf->report_path)
                            <button type="button"
                                    @click="openPreview('{{ route('portal.report_archive.download', ['file' => $rf->id, 'type' => 'report']) }}', 'Pratinjau Rapor TA {{ $rf->academic_year }} Semester {{ $rf->semester }}')"
                                    class="px-4 py-2 rounded-xl bg-gradient-to-r from-sky-600 to-blue-700 hover:from-sky-500 hover:to-blue-600 text-white font-bold text-xs shadow-sm flex items-center gap-1.5 transition"
                                    style="color: #ffffff !important;">
                                <i class="ph-bold ph-eye" style="color: #ffffff !important;"></i>
                                <span style="color: #ffffff !important;">Lihat Rapor</span>
                            </button>
                        @endif

                        @if($rf->cover_path)
                            <button type="button"
                                    @click="openPreview('{{ route('portal.report_archive.download', ['file' => $rf->id, 'type' => 'cover']) }}', 'Pratinjau Cover Rapor TA {{ $rf->academic_year }} Semester {{ $rf->semester }}')"
                                    class="px-3.5 py-2 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 font-bold text-xs flex items-center gap-1.5 transition">
                                <i class="ph-bold ph-book-bookmark"></i>
                                <span>Lihat Cover</span>
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    @if(isset($scheduledReportFiles) && $scheduledReportFiles->isNotEmpty())
        @foreach($scheduledReportFiles as $sf)
            <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 flex items-center gap-3 text-xs sm:text-sm">
                <i class="ph-fill ph-clock-countdown text-2xl text-amber-500 shrink-0"></i>
                <div>
                    <p class="font-black">Rapor PDF TA {{ $sf->academic_year }} Semester {{ $sf->semester }} Sudah Disiapkan</p>
                    <p class="text-xs text-amber-700 mt-0.5">
                        Akan otomatis dibuka dan dapat dilihat pada <strong>{{ $sf->batch->release_at->timezone(config('app.timezone'))->translatedFormat('d F Y, H:i') }} WIB</strong>.
                    </p>
                </div>
            </div>
        @endforeach
    @endif

    @if(isset($draftReportFiles) && $draftReportFiles->isNotEmpty())
        @foreach($draftReportFiles as $df)
            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-slate-700 flex items-center gap-3 text-xs sm:text-sm">
                <i class="ph-fill ph-lock-key text-2xl text-slate-400 shrink-0"></i>
                <div>
                    <p class="font-black">Rapor PDF TA {{ $df->academic_year }} Semester {{ $df->semester }} Menunggu Publikasi</p>
                    <p class="text-xs text-slate-500 mt-0.5">
                        File rapor sudah diarsipkan oleh sekolah dan akan tampil setelah Wali Kelas / Admin mengaktifkan status publikasi di Arsip Rapor Digital.
                    </p>
                </div>
            </div>
        @endforeach
    @endif

    {{-- MODAL PRATINJAU PDF RAPOR (RESPONSIF HP & TANPA TOMBOL UNDUH) --}}
    <template x-teleport="body">
        <div x-show="pdfPreviewOpen" x-cloak style="display: none;"
             class="fixed inset-0 z-[99999] flex items-center justify-center bg-slate-950/80 backdrop-blur-sm p-0 sm:p-6">
            <div @click.away="closePreview()"
                 class="bg-white rounded-none sm:rounded-3xl w-full max-w-5xl h-[100dvh] sm:h-[90vh] flex flex-col overflow-hidden shadow-2xl border-0 sm:border sm:border-slate-200">
                <div class="px-4 sm:px-5 py-3 border-b border-slate-200 flex items-center justify-between gap-2 bg-slate-50 shrink-0">
                    <div class="min-w-0 flex-1">
                        <h4 class="font-black text-slate-800 text-xs sm:text-base truncate" x-text="pdfPreviewTitle"></h4>
                        <p class="text-[10px] sm:text-[11px] text-amber-700 font-semibold leading-tight">Mode Pratinjau Saja — Dokumen resmi bertanda tangan dibagikan oleh sekolah.</p>
                    </div>
                    <div class="flex items-center gap-1.5 shrink-0">
                        <button type="button" @click="changeZoom(-0.2)" class="w-8 h-8 rounded-lg bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 font-bold text-sm flex items-center justify-center" title="Perkecil">
                            <i class="ph-bold ph-minus"></i>
                        </button>
                        <span class="text-[11px] font-mono font-bold text-slate-600 w-10 text-center" x-text="Math.round(zoomScale * 100) + '%'"></span>
                        <button type="button" @click="changeZoom(0.2)" class="w-8 h-8 rounded-lg bg-white hover:bg-slate-100 text-slate-700 border border-slate-200 font-bold text-sm flex items-center justify-center" title="Perbesar">
                            <i class="ph-bold ph-plus"></i>
                        </button>
                        <button type="button" @click="closePreview()"
                                class="ml-1 w-8 h-8 sm:w-9 sm:h-9 rounded-xl bg-white hover:bg-rose-50 text-slate-500 hover:text-rose-600 border border-slate-200 transition flex items-center justify-center shrink-0" title="Tutup">
                            <i class="ph-bold ph-x text-base sm:text-lg"></i>
                        </button>
                    </div>
                </div>

                <div class="flex-1 bg-slate-200/80 overflow-y-auto overflow-x-auto p-2 sm:p-4 relative" @contextmenu.prevent>
                    <div x-show="loadingPdf" class="flex flex-col items-center justify-center h-full text-slate-600 gap-2">
                        <i class="ph-bold ph-spinner animate-spin text-3xl text-sky-600"></i>
                        <span class="text-xs font-bold">Memuat dokumen rapor...</span>
                    </div>

                    <div x-show="pdfError" x-cloak class="flex flex-col items-center justify-center h-full text-center p-6 gap-2">
                        <i class="ph-duotone ph-warning-circle text-4xl text-rose-500"></i>
                        <p class="text-sm font-bold text-slate-700" x-text="pdfError"></p>
                    </div>

                    <div id="portal-pdf-pages" class="flex flex-col items-center gap-3 w-full"></div>
                </div>
            </div>
        </div>
    </template>
</div>
<script src="https://cdn.jsdelivr.net/npm/pdfjs-dist@3.11.174/build/pdf.min.js"></script>
<script>
    let portalActivePdfDoc = null;

    function portalReportPreview() {
        return {
            pdfPreviewOpen: false,
            pdfPreviewTitle: '',
            pdfUrl: '',
            loadingPdf: false,
            pdfError: '',
            zoomScale: 1,

            async openPreview(url, title) {
                this.pdfPreviewTitle = title;
                this.pdfUrl = url;
                this.pdfPreviewOpen = true;
                this.loadingPdf = true;
                this.pdfError = '';
                this.zoomScale = 1;
                portalActivePdfDoc = null;

                await this.$nextTick();
                const container = document.getElementById('portal-pdf-pages');
                if (container) container.innerHTML = '';

                if (!window.pdfjsLib) {
                    this.loadingPdf = false;
                    this.pdfError = 'Penampil PDF belum siap. Silakan muat ulang halaman.';
                    return;
                }

                window.pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdn.jsdelivr.net/npm/pdfjs-dist@3.11.174/build/pdf.worker.min.js';

                try {
                    const res = await fetch(url, { credentials: 'same-origin' });
                    if (!res.ok) throw new Error('Gagal memuat dokumen (' + res.status + ')');
                    const buffer = await res.arrayBuffer();

                    try {
                        portalActivePdfDoc = await window.pdfjsLib.getDocument({ data: buffer.slice(0) }).promise;
                    } catch (workerErr) {
                        portalActivePdfDoc = await window.pdfjsLib.getDocument({ data: buffer.slice(0), disableWorker: true }).promise;
                    }

                    await this.renderAllPages();
                } catch (e) {
                    console.error('Portal PDF preview error:', e);
                    this.pdfError = 'Tidak dapat menampilkan dokumen rapor saat ini (' + (e?.message || 'Error') + ').';
                } finally {
                    this.loadingPdf = false;
                }
            },

            async renderAllPages() {
                if (!portalActivePdfDoc) return;
                const container = document.getElementById('portal-pdf-pages');
                if (!container) return;
                container.innerHTML = '';

                const containerWidth = Math.max(280, (container.parentElement?.clientWidth || window.innerWidth) - 24);
                const dpr = Math.min(window.devicePixelRatio || 1, 2);

                for (let pageNum = 1; pageNum <= portalActivePdfDoc.numPages; pageNum++) {
                    const page = await portalActivePdfDoc.getPage(pageNum);
                    const unscaled = page.getViewport({ scale: 1 });
                    const fitScale = containerWidth / unscaled.width;
                    const displayScale = fitScale * this.zoomScale;
                    const viewport = page.getViewport({ scale: displayScale * dpr });

                    const canvas = document.createElement('canvas');
                    canvas.width = Math.floor(viewport.width);
                    canvas.height = Math.floor(viewport.height);
                    canvas.style.width = Math.floor(unscaled.width * displayScale) + 'px';
                    canvas.style.height = Math.floor(unscaled.height * displayScale) + 'px';
                    canvas.className = 'bg-white shadow-lg rounded-lg max-w-none';

                    const ctx = canvas.getContext('2d');
                    await page.render({ canvasContext: ctx, viewport }).promise;
                    container.appendChild(canvas);
                }
            },

            async changeZoom(delta) {
                const next = Math.max(0.75, Math.min(2.2, Number((this.zoomScale + delta).toFixed(2))));
                if (next === this.zoomScale) return;
                this.zoomScale = next;
                await this.renderAllPages();
            },

            closePreview() {
                this.pdfPreviewOpen = false;
                this.pdfUrl = '';
                portalActivePdfDoc = null;
                const container = document.getElementById('portal-pdf-pages');
                if (container) container.innerHTML = '';
            }
        };
    }
</script>
@endif

{{-- BAGIAN 1: NILAI SEMESTER BERJALAN (Bawaan Sistem) --}}
<div class="mb-8">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-4 gap-4">
        <h3 class="text-lg font-black text-elevate-dark flex items-center gap-2">
            <i class="ph-fill ph-book-open text-elevate-primary"></i> Laporan Nilai Siswa
        </h3>

        <div class="flex flex-wrap items-center gap-2.5">
            @if($targetStudent)
            <a href="{{ route('portal.report_card', ['id' => $targetStudent->id, 'year' => $selectedYear ?? ($academic_record->academic_year ?? (\App\Models\AcademicYear::active()->name ?? '2026/2027')), 'semester' => $selectedSemester ?? ($academic_record->semester ?? '1')]) }}" 
               target="_blank"
               class="px-4 py-2 rounded-xl bg-gradient-to-r from-sky-600 to-blue-700 hover:from-sky-500 hover:to-blue-600 text-white font-bold text-xs shadow-md shadow-sky-600/20 flex items-center gap-2 transition active:scale-95 border border-sky-400/30">
                <i class="ph-bold ph-printer text-base"></i>
                <span>Cetak Rapor Digital</span>
            </a>
            @endif

            {{-- TAMBAHAN: FORM FILTER TAHUN & SEMESTER --}}
            <form action="{{ url()->current() }}" method="GET" class="flex flex-wrap items-center gap-2 bg-white p-1.5 rounded-xl border border-slate-200 shadow-sm">
            
            {{-- FIX: Pertahankan parameter query (seperti active tab) agar tidak ter-reset saat reload --}}
            @foreach(request()->except(['academic_year', 'semester']) as $key => $value)
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endforeach
            
            {{-- FIX: Paksa kembali ke tab akademik setelah data difilter --}}
            @if(!request()->has('tab'))
                <input type="hidden" name="tab" value="akademik">
            @endif

            <div class="flex items-center pl-2">
                <i class="ph-bold ph-calendar text-slate-400"></i>
            </div>
            <select name="academic_year" onchange="this.form.submit()" class="border-transparent bg-transparent text-sm font-bold text-elevate-dark focus:ring-0 py-1.5 cursor-pointer hover:text-elevate-primary transition-colors">
                @if(isset($years))
                    @foreach($years as $year)
                        <option value="{{ $year->name }}" {{ (isset($selectedYear) && $selectedYear == $year->name) ? 'selected' : '' }}>
                            TA. {{ $year->name }}
                        </option>
                    @endforeach
                @else
                    <!-- Fallback jika variabel $years tidak dikirim -->
                    @php
                        $fallbackYears = \App\Models\AcademicYear::orderBy('name', 'desc')->get();
                    @endphp
                    @forelse($fallbackYears as $fy)
                        <option value="{{ $fy->name }}" {{ (isset($selectedYear) ? $selectedYear == $fy->name : $fy->is_active) ? 'selected' : '' }}>
                            TA. {{ $fy->name }}
                        </option>
                    @empty
                        <option value="2026/2027" selected>TA. 2026/2027</option>
                    @endforelse
                @endif
            </select>
            
            <span class="text-slate-300">|</span>
            
            <select name="semester" onchange="this.form.submit()" class="border-transparent bg-transparent text-sm font-bold text-elevate-dark focus:ring-0 py-1.5 cursor-pointer hover:text-elevate-primary transition-colors pr-8">
                <option value="1" {{ (isset($selectedSemester) && $selectedSemester == '1') ? 'selected' : '' }}>Smt Ganjil</option>
                <option value="2" {{ (isset($selectedSemester) && $selectedSemester == '2') ? 'selected' : '' }}>Smt Genap</option>
            </select>
        </form>
        </div>
    </div>

    @if($academic_record)
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 p-6 mb-6 relative overflow-hidden group hover:border-elevate-accent/30 transition-colors">
            <div class="absolute top-0 right-0 p-4 opacity-[0.03] group-hover:opacity-[0.08] transition-opacity pointer-events-none">
                <i class="ph-fill ph-chart-line-up text-9xl text-elevate-primary"></i>
            </div>
            <div class="h-72 w-full relative z-10">
                <canvas id="academicChart"></canvas>
            </div>
        </div>
        
        <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 p-4 md:p-6">
            <!-- Tambahan max-h dan overflow-auto untuk scroll -->
            <div class="overflow-auto max-h-[500px] w-full custom-scrollbar rounded-xl border border-slate-100">
                <table class="w-full text-left border-collapse min-w-[600px] relative">
                    <!-- Tambahan sticky top-0 agar header tetap terlihat saat scroll -->
                    <thead class="sticky top-0 z-10 bg-slate-50 text-[10px] font-black text-slate-500 uppercase tracking-widest shadow-sm">
                        <tr>
                            <th class="px-6 py-5 border-b border-slate-200">Mata Pelajaran</th>
                            <th class="px-6 py-5 text-center border-b border-slate-200">Nilai</th>
                            <th class="px-6 py-5 text-center border-b border-slate-200">Predikat</th>
                            <th class="px-6 py-5 hidden md:table-cell border-b border-slate-200">Deskripsi Capaian</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm bg-white">
                        @php $totalScore = 0; $countScore = 0; @endphp
                        @foreach($academic_record->items as $item)
                            @php 
                                if(is_numeric($item->score)) {
                                    $totalScore += $item->score;
                                    $countScore++;
                                }
                            @endphp
                            <tr class="hover:bg-elevate-soft/30 transition-colors group">
                                <!-- KOLOM 1: MATA PELAJARAN -->
                                <td class="px-6 py-5 font-bold text-elevate-dark group-hover:text-elevate-primary transition-colors">
                                    {{ $item->subject->name ?? 'Mapel Dihapus' }}
                                </td>
                                
                                <!-- KOLOM 2: NILAI ANGKA (INI YANG SEBELUMNYA HILANG) -->
                                <td class="px-6 py-5 text-center font-bold text-elevate-dark">
                                    {{ $item->score ?? '-' }}
                                </td>

                                <!-- KOLOM 3: PREDIKAT (DENGAN BADGE WARNA) -->
                                <td class="px-6 py-5 text-center">
                                    @php 
                                        $gradeColor = match($item->predicate) { 
                                            'A' => 'bg-emerald-50 text-emerald-600 border-emerald-200', 
                                            'B' => 'bg-elevate-soft text-elevate-primary border-elevate-accent/30', 
                                            'C' => 'bg-elevate-peach-light/20 text-elevate-peach-dark border-elevate-peach/30', 
                                            default => 'bg-rose-50 text-rose-600 border-rose-200' 
                                        }; 
                                    @endphp
                                    <span class="px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-wider border {{ $gradeColor }} shadow-sm">
                                        {{ $item->predicate ?? '-' }}
                                    </span>
                                </td>

                                <!-- KOLOM 4: DESKRIPSI -->
                                <td class="px-6 py-5 text-slate-500 hidden md:table-cell max-w-sm leading-relaxed text-xs font-medium">
                                    {{Str::limit($item->description, 100) ?? '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    
                    {{-- TAMBAHAN: BARIS RATA-RATA NILAI SEMESTER BERJALAN --}}
                    <tfoot class="bg-slate-50 border-t-2 border-slate-200 sticky bottom-0 z-10">
                        <tr>
                            <td class="px-6 py-4 font-black text-right text-elevate-dark uppercase tracking-wider text-xs">Rata-rata Nilai:</td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-block font-black text-elevate-primary text-xl">
                                    {{ $countScore > 0 ? round($totalScore / $countScore, 1) : '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center"></td>
                            <td class="hidden md:table-cell px-6 py-4"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    @else
        <div class="bg-white rounded-[3rem] border-2 border-dashed border-slate-200 p-16 text-center group hover:border-elevate-accent transition-colors flex flex-col items-center">
            <div class="w-20 h-20 bg-elevate-soft rounded-full flex items-center justify-center mb-4 text-elevate-primary group-hover:scale-110 transition-transform">
                <i class="ph-duotone ph-exam text-4xl"></i>
            </div>
            <h3 class="font-black text-elevate-dark text-lg">Belum Ada Data Nilai</h3>
            <p class="text-sm text-slate-400 mt-1 max-w-xs mx-auto">Data akademik semester ini akan muncul setelah guru mempublikasikan nilai.</p>
        </div>
    @endif
</div>

{{-- BAGIAN 2: RIWAYAT BUKU INDUK (Data 6 Semester) --}}
<div class="mt-12">
    <h3 class="text-lg font-black text-elevate-dark mb-4 flex items-center gap-2">
        <i class="ph-fill ph-clock-counter-clockwise text-elevate-primary"></i> Riwayat Nilai Raport (Buku Induk)
    </h3>
    
    <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 p-4 md:p-6">
        <!-- Tambahan max-h-[600px] dan overflow-auto -->
        <div class="overflow-auto max-h-[600px] w-full custom-scrollbar rounded-xl border border-slate-200">
            <table class="w-full text-center text-xs md:text-sm border-collapse min-w-[800px] relative">
                <!-- Tambahan sticky top-0 dan z-10 -->
                <thead class="sticky top-0 z-10 font-bold text-elevate-dark bg-white shadow-sm">
                    <tr>
                        <th rowspan="2" class="border border-slate-200 p-3 w-12 bg-slate-50">No</th>
                        <th rowspan="2" class="border border-slate-200 p-3 text-left bg-slate-50">Mata Pelajaran</th>
                        <!-- Menggunakan warna solid agar baris di bawahnya tidak tembus saat scroll -->
                        <th colspan="2" class="border border-slate-200 p-3 bg-blue-100">Kelas VII</th>
                        <th colspan="2" class="border border-slate-200 p-3 bg-emerald-100">Kelas VIII</th>
                        <th colspan="2" class="border border-slate-200 p-3 bg-amber-100">Kelas IX</th>
                    </tr>
                     <tr class="text-[10px] md:text-xs uppercase tracking-wider text-slate-600">
                        <th class="border border-slate-200 p-2 bg-blue-50">Smt 1</th>
                        <th class="border border-slate-200 p-2 bg-blue-50">Smt 2</th>
                        <th class="border border-slate-200 p-2 bg-emerald-50">Smt 1</th>
                        <th class="border border-slate-200 p-2 bg-emerald-50">Smt 2</th>
                        <th class="border border-slate-200 p-2 bg-amber-50">Smt 1</th>
                        <th class="border border-slate-200 p-2 bg-amber-50">Smt 2</th>
                    </tr>
                </thead>
                <tbody class="text-slate-600 bg-white">
                    @php
                        // Memastikan variabel $student ada (di portal biasanya dikirim dengan nama $student atau Auth::user()->student)
                        $targetStudent = isset($student) ? $student : auth()->user()->student;
                        
                        // --- LOGIKA CERDAS PENCARIAN NILAI BERDASARKAN TAHUN AJARAN ---
                        $activeYearStr = \App\Models\AcademicYear::where('is_active', true)->first()->name ?? '2024/2025';
                        $activeStartYear = (int) substr($activeYearStr, 0, 4);

                        $ta7 = ''; $ta8 = ''; $ta9 = '';
                        
                        // Jika Alumni, hitung mundur dari tahun lulus
                        if ($targetStudent && ($targetStudent->status === 'graduated' || !empty($targetStudent->graduated_date))) {
                            $gradYear = !empty($targetStudent->graduated_date) 
                                ? (int) \Carbon\Carbon::parse($targetStudent->graduated_date)->format('Y') 
                                : $activeStartYear;
                            
                            $ta9 = ($gradYear - 1) . '/' . $gradYear;
                            $ta8 = ($gradYear - 2) . '/' . ($gradYear - 1);
                            $ta7 = ($gradYear - 3) . '/' . ($gradYear - 2);
                        } elseif ($targetStudent) {
                            $level = 7;
                            $className = $targetStudent->schoolClass->name ?? '';
                            if (preg_match('/^VIII|^8/i', $className)) $level = 8;
                            if (preg_match('/^IX|^9/i', $className)) $level = 9;

                            $ta7 = ($activeStartYear - ($level - 7)) . '/' . ($activeStartYear - ($level - 7) + 1);
                            $ta8 = ($activeStartYear - ($level - 8)) . '/' . ($activeStartYear - ($level - 8) + 1);
                            $ta9 = ($activeStartYear - ($level - 9)) . '/' . ($activeStartYear - ($level - 9) + 1);
                        }

                        // Ambil SEMUA nilai siswa ini sekaligus
                        $mappedScores = [];
                        if ($targetStudent) {
                            $allGrades = \App\Models\GradeRecord::with('items.subject')->where('student_id', $targetStudent->id)->get();
                            foreach($allGrades as $rec) {
                                foreach($rec->items as $item) {
                                    $subjName = strtolower(trim($item->subject->name ?? ''));
                                    $mappedScores[$rec->academic_year][$rec->semester][$subjName] = $item->score;
                                }
                            }
                        }

                        $mapelInduk = \App\Models\Subject::orderBy('order')->get();
                        $no = 1;

                        // Siapkan array untuk menampung total nilai & jumlah mapel per semester
                        $totals = ['71' => 0, '72' => 0, '81' => 0, '82' => 0, '91' => 0, '92' => 0];
                        $counts = ['71' => 0, '72' => 0, '81' => 0, '82' => 0, '91' => 0, '92' => 0];
                    @endphp

                    @if($targetStudent)
                        @foreach($mapelInduk as $mapel)
                        @php
                            $mName = strtolower(trim($mapel->name));
                            // Petakan nilai langsung dari dictionary tahun ajaran
                            $v71 = $mappedScores[$ta7][1][$mName] ?? '-';
                            $v72 = $mappedScores[$ta7][2][$mName] ?? '-';
                            $v81 = $mappedScores[$ta8][1][$mName] ?? '-';
                            $v82 = $mappedScores[$ta8][2][$mName] ?? '-';
                            $v91 = $mappedScores[$ta9][1][$mName] ?? '-';
                            $v92 = $mappedScores[$ta9][2][$mName] ?? '-';

                            // Akumulasi rata-rata
                            if(is_numeric($v71)) { $totals['71'] += (float)$v71; $counts['71']++; }
                            if(is_numeric($v72)) { $totals['72'] += (float)$v72; $counts['72']++; }
                            if(is_numeric($v81)) { $totals['81'] += (float)$v81; $counts['81']++; }
                            if(is_numeric($v82)) { $totals['82'] += (float)$v82; $counts['82']++; }
                            if(is_numeric($v91)) { $totals['91'] += (float)$v91; $counts['91']++; }
                            if(is_numeric($v92)) { $totals['92'] += (float)$v92; $counts['92']++; }
                        @endphp
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="border border-slate-200 p-2">{{ $no++ }}</td>
                            <td class="border border-slate-200 p-2 text-left font-semibold text-elevate-dark">{{ $mapel->name }}</td>
                            
                            <td class="border border-slate-200 p-2 font-mono">{{ $v71 }}</td>
                            <td class="border border-slate-200 p-2 font-mono">{{ $v72 }}</td>
                            
                            <td class="border border-slate-200 p-2 font-mono">{{ $v81 }}</td>
                            <td class="border border-slate-200 p-2 font-mono">{{ $v82 }}</td>
                            
                            <td class="border border-slate-200 p-2 font-mono">{{ $v91 }}</td>
                            <td class="border border-slate-200 p-2 font-mono">{{ $v92 }}</td>
                        </tr>
                        @endforeach
                        
                        {{-- TAMBAHAN: BARIS RATA-RATA RIWAYAT 6 SEMESTER --}}
                        <tr class="bg-slate-50 font-bold text-elevate-dark">
                            <td colspan="2" class="border border-slate-200 p-3 text-right">Rata-rata Nilai</td>
                            <td class="border border-slate-200 p-3 font-mono text-elevate-primary">{{ $counts['71'] > 0 ? round($totals['71'] / $counts['71'], 1) : '-' }}</td>
                            <td class="border border-slate-200 p-3 font-mono text-elevate-primary">{{ $counts['72'] > 0 ? round($totals['72'] / $counts['72'], 1) : '-' }}</td>
                            <td class="border border-slate-200 p-3 font-mono text-elevate-primary">{{ $counts['81'] > 0 ? round($totals['81'] / $counts['81'], 1) : '-' }}</td>
                            <td class="border border-slate-200 p-3 font-mono text-elevate-primary">{{ $counts['82'] > 0 ? round($totals['82'] / $counts['82'], 1) : '-' }}</td>
                            <td class="border border-slate-200 p-3 font-mono text-elevate-primary">{{ $counts['91'] > 0 ? round($totals['91'] / $counts['91'], 1) : '-' }}</td>
                            <td class="border border-slate-200 p-3 font-mono text-elevate-primary">{{ $counts['92'] > 0 ? round($totals['92'] / $counts['92'], 1) : '-' }}</td>
                        </tr>
                    @else
                        <tr>
                            <td colspan="8" class="border border-slate-200 p-4 text-slate-400 italic">Data profil siswa tidak ditemukan.</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>