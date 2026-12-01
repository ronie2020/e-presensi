<x-app-layout>
    {{-- Konfigurasi MathJax --}}
    <script>
        window.MathJax = {
            tex: { inlineMath: [['$', '$'], ['\\(', '\\)']] },
            svg: { fontCache: 'global' },
            startup: {
                ready: () => {
                    MathJax.startup.defaultReady();
                    window.renderMath = () => { MathJax.typesetPromise(); };
                }
            }
        };
    </script>
    <script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>

    <x-slot name="header">
        <div class="flex items-center justify-between print:hidden">
            <h2 class="font-semibold text-xl text-[#2c3f61] dark:text-white leading-tight">
                {{ __('Detail Hasil Ujian') }}
            </h2>
            <button onclick="window.print()" class="text-sm font-bold text-[#2c3f61] dark:text-white hover:text-[#0d52a1] dark:hover:text-[#56bbf1] flex items-center gap-2 transition bg-white dark:bg-white/10 px-4 py-2 rounded-xl border border-slate-200 dark:border-white/15 shadow-sm">
                <i class="ph-bold ph-printer text-lg"></i> Cetak Hasil
            </button>
        </div>
    </x-slot>

    {{-- Style Print --}}
    <style>
        @media print {
            body { background: white; -webkit-print-color-adjust: exact; }
            .no-print { display: none !important; }
            .print-break { page-break-inside: avoid; }
            ::-webkit-scrollbar { display: none; }
        }
    </style>

    <div class="py-8 sm:py-10 font-sans text-[#2c3f61] dark:text-slate-100">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            {{-- HEADER: INFO SISWA & SKOR --}}
            <div class="bg-white dark:bg-[#031d3d]/90 rounded-[2.5rem] shadow-xl shadow-[#56bbf1]/10 dark:shadow-2xl border border-slate-100 dark:border-white/10 backdrop-blur-xl overflow-hidden print:shadow-none print:border-black print:rounded-none">
                <div class="relative p-8 overflow-hidden">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-[#e5eff5] to-white dark:from-[#56bbf1]/15 dark:to-transparent rounded-bl-full opacity-60 pointer-events-none print:hidden"></div>
                    
                    <div class="relative z-10 flex flex-col md:flex-row gap-8 items-center md:items-start justify-between">
                        <div class="text-center md:text-left">
                            <div class="flex items-center gap-2 justify-center md:justify-start mb-2 no-print">
                                <a href="{{ route('cbt.recap', $exam->id) }}" class="text-xs font-bold text-slate-400 hover:text-[#0d52a1] dark:hover:text-[#56bbf1] transition flex items-center gap-1">
                                    <i class="ph-bold ph-arrow-left"></i> Kembali ke Rekap
                                </a>
                            </div>
                            <h1 class="text-3xl font-black text-[#2c3f61] dark:text-white mb-1">{{ $student->name }}</h1>
                            <p class="text-[#2c3f61]/60 dark:text-slate-300 font-medium mb-4">{{ $student->schoolClass->name ?? 'Kelas -' }} • NISN: {{ $student->student_id ?? '-' }}</p>
                            
                            <div class="inline-flex flex-col items-start gap-1">
                                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Ujian</span>
                                <span class="font-bold text-[#2c3f61] dark:text-slate-100">{{ $exam->title }} ({{ $exam->subject_name }})</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-6">
                            {{-- Score Display --}}
                            <div class="relative w-32 h-32 flex items-center justify-center rounded-full border-8 {{ $examSession->total_score >= $exam->passing_grade ? 'border-emerald-400/50 bg-emerald-50 dark:bg-emerald-500/15' : 'border-rose-400/50 bg-rose-50 dark:bg-rose-500/15' }} print:border-black print:bg-white transition-colors duration-500">
                                <div class="text-center">
                                    <span id="displayTotalScore" class="block text-4xl font-black {{ $examSession->total_score >= $exam->passing_grade ? 'text-emerald-500 dark:text-emerald-400' : 'text-rose-500 dark:text-rose-400' }} print:text-black transition-colors duration-500">
                                        {{ $examSession->total_score }}
                                    </span>
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 print:text-black">Nilai Akhir</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- LIST JAWABAN --}}
            <div class="space-y-6">
                <div class="flex items-center gap-2 mb-4 px-2 print:hidden">
                    <i class="ph-fill ph-list-magnifying-glass text-[#56bbf1] text-xl"></i>
                    <h3 class="font-bold text-[#2c3f61] dark:text-white text-lg">Analisis & Koreksi Soal</h3>
                </div>

                @forelse($answers as $index => $item)
                    @php
                        $qType = $item->question_type ?? 'choice';
                        $studentAns = is_string($item->student_answer) ? trim($item->student_answer) : '';
                        $correctAns = is_string($item->correct_answer) ? trim($item->correct_answer) : '';

                        $isSkipped = is_null($item->student_answer) || $studentAns === '' || $studentAns === '[]' || $studentAns === '{}';
                        $currentScore = $item->computed_score ?? ($item->score ?? 0);
                        $isCorrect = (bool) ($item->computed_is_correct ?? ($currentScore > 0));
                    @endphp

                    {{-- Card Soal --}}
                    <div class="bg-white dark:bg-[#031d3d]/90 rounded-[2rem] border {{ $isCorrect ? 'border-emerald-200 dark:border-emerald-500/30 bg-emerald-50/10 dark:bg-emerald-500/5' : ($isSkipped ? 'border-slate-100 dark:border-white/10' : ($qType == 'essay' ? 'border-[#56bbf1]/30' : 'border-rose-200 dark:border-rose-500/30 bg-rose-50/10 dark:bg-rose-500/5')) }} p-6 shadow-sm hover:shadow-md transition-shadow relative overflow-hidden print-break print:border-black print:rounded-none"
                         x-data="{ 
                            manualScore: {{ $item->score ?? 0 }}, 
                            maxScore: {{ $item->score_weight }},
                            isSaving: false 
                         }">
                        
                        {{-- Status Bar Kiri --}}
                        <div class="absolute left-0 top-0 bottom-0 w-1.5 {{ $isCorrect ? 'bg-emerald-400' : ($isSkipped ? 'bg-slate-200' : ($qType == 'essay' ? 'bg-[#56bbf1]' : 'bg-rose-400')) }} print:border-r print:border-black"></div>

                        {{-- Header Soal --}}
                        <div class="flex justify-between items-start mb-4 pl-4">
                            <div class="flex items-center gap-3">
                                <span class="w-8 h-8 rounded-lg flex items-center justify-center font-black text-sm {{ $isCorrect ? 'bg-emerald-100 text-emerald-700' : ($isSkipped ? 'bg-slate-100 text-slate-500' : ($qType == 'essay' ? 'bg-[#e5eff5] text-[#0d52a1]' : 'bg-rose-100 text-rose-700')) }} print:border print:border-black print:bg-white print:text-black">
                                    {{ $index + 1 }}
                                </span>
                                <div class="flex flex-col">
                                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">
                                        Bobot Maks: {{ $item->score_weight }}
                                    </span>
                                    <span class="text-[10px] font-bold text-slate-400 uppercase">
                                        {{ $qType == 'choice' ? 'Pilihan Ganda' : ($qType == 'essay' ? 'Essai' : ucfirst($qType)) }}
                                    </span>
                                </div>
                            </div>
                            
                            {{-- Nilai Perolehan (Pojok Kanan) --}}
                            <div class="text-right">
                                <span class="block text-2xl font-black {{ $currentScore > 0 ? 'text-emerald-500' : 'text-slate-300' }} transition-colors">
                                    {{ floatval($currentScore) }}
                                </span>
                                <span class="text-[10px] font-bold text-slate-400 uppercase">Nilai Diperoleh</span>
                            </div>
                        </div>

                        {{-- Konten Soal --}}
                        <div class="pl-4 mb-6">
                            @if($item->question_image)
                                <img src="{{ asset('storage/' . $item->question_image) }}" class="max-h-48 rounded-xl border border-slate-100 dark:border-white/10 mb-4 object-contain print:border-black">
                            @endif
                            <div class="text-[#2c3f61] dark:text-slate-100 dark:prose-invert font-medium text-base leading-relaxed prose prose-sm max-w-none">
                                {!! $item->question_text !!}
                            </div>
                        </div>

                        {{-- TAMPILAN JAWABAN --}}
                        <div class="pl-4">
                            
                            {{-- 1. PILIHAN GANDA BIASA --}}
                            @if($qType == 'choice')
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    @foreach(['A','B','C','D', 'E'] as $opt)
                                        @php $optionText = $item->{'option_'.$opt} ?? null; @endphp
                                        @if($optionText)
                                            @php
                                                $isKey = strcasecmp($opt, (string) $item->correct_answer) === 0;
                                                $isStudentChoice = strcasecmp($opt, (string) $item->student_answer) === 0;
                                                $bgClass = $isKey ? 'bg-emerald-50 dark:bg-emerald-500/15 border-emerald-200 dark:border-emerald-500/30 text-emerald-800 dark:text-emerald-200 ring-1 ring-emerald-200 dark:ring-emerald-500/30' 
                                                         : ($isStudentChoice ? 'bg-rose-50 dark:bg-rose-500/15 border-rose-200 dark:border-rose-500/30 text-rose-800 dark:text-rose-200 ring-1 ring-rose-200 dark:ring-rose-500/30' : 'bg-white dark:bg-slate-900/70 border-slate-100 dark:border-white/10 text-[#2c3f61]/80 dark:text-slate-300');
                                            @endphp
                                            <div class="flex items-start gap-3 p-3 rounded-xl border text-sm transition-colors {{ $bgClass }} print:border-black print:bg-white print:text-black">
                                                <div class="font-black text-xs pt-0.5 shrink-0 w-5">{{ $opt }}.</div>
                                                <div class="flex-1">{!! $optionText !!}</div>
                                                @if($isKey) <i class="ph-fill ph-check-circle text-emerald-500 text-lg shrink-0"></i>
                                                @elseif($isStudentChoice) <i class="ph-fill ph-x-circle text-rose-500 text-lg shrink-0"></i>
                                                @endif
                                            </div>
                                        @endif
                                    @endforeach
                                </div>

                            {{-- 1B. PILIHAN GANDA KOMPLEKS (MULTI-CENTANG) --}}
                            @elseif(in_array($qType, ['complex', 'multiple_choice', 'multiple_select']))
                                @php
                                    $studentChoices = json_decode((string) $item->student_answer, true);
                                    if (!is_array($studentChoices)) {
                                        $studentChoices = !empty($item->student_answer) ? [trim((string) $item->student_answer)] : [];
                                    }
                                    $correctChoices = json_decode((string) $item->correct_answer, true);
                                    if (!is_array($correctChoices)) {
                                        $correctChoices = !empty($item->correct_answer) ? [trim((string) $item->correct_answer)] : [];
                                    }
                                @endphp
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    @foreach(['A','B','C','D','E'] as $opt)
                                        @php $optionText = $item->{'option_'.$opt} ?? null; @endphp
                                        @if($optionText)
                                            @php
                                                $isKey = in_array($opt, $correctChoices);
                                                $isChosen = in_array($opt, $studentChoices);
                                                if ($isChosen && $isKey) {
                                                    $bgClass = 'bg-emerald-50 dark:bg-emerald-500/15 border-emerald-300 dark:border-emerald-500/30 text-emerald-900 dark:text-emerald-200 ring-1 ring-emerald-200 dark:ring-emerald-500/30';
                                                } elseif ($isChosen && !$isKey) {
                                                    $bgClass = 'bg-rose-50 dark:bg-rose-500/15 border-rose-300 dark:border-rose-500/30 text-rose-900 dark:text-rose-200 ring-1 ring-rose-200 dark:ring-rose-500/30';
                                                } elseif (!$isChosen && $isKey) {
                                                    $bgClass = 'bg-amber-50 dark:bg-amber-500/15 border-amber-300 dark:border-amber-500/30 border-dashed text-amber-900 dark:text-amber-200';
                                                } else {
                                                    $bgClass = 'bg-white dark:bg-slate-900/70 border-slate-100 dark:border-white/10 text-[#2c3f61]/80 dark:text-slate-300';
                                                }
                                            @endphp
                                            <div class="flex items-start gap-3 p-3 rounded-xl border text-sm transition-colors {{ $bgClass }} print:border-black print:bg-white print:text-black">
                                                <div class="font-black text-xs pt-0.5 shrink-0 w-5">{{ $opt }}.</div>
                                                <div class="flex-1">{!! $optionText !!}</div>
                                                <div class="shrink-0 flex items-center gap-1.5">
                                                    @if($isChosen && $isKey)
                                                        <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-emerald-100 text-emerald-700">Dipilih &bull; Benar</span>
                                                        <i class="ph-fill ph-check-circle text-emerald-500 text-lg"></i>
                                                    @elseif($isChosen && !$isKey)
                                                        <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-rose-100 text-rose-700">Dipilih &bull; Salah</span>
                                                        <i class="ph-fill ph-x-circle text-rose-500 text-lg"></i>
                                                    @elseif(!$isChosen && $isKey)
                                                        <span class="text-[10px] font-bold px-2 py-0.5 rounded bg-amber-100 text-amber-800">Kunci</span>
                                                    @endif
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>

                            {{-- 1C. BENAR / SALAH (TUNGGAL MAUPUN MULTI-PERNYATAAN AKM) --}}
                            @elseif($qType == 'true_false')
                                @php
                                    $statements = $item->options['statements'] ?? null;
                                    $studentMap = json_decode((string) $item->student_answer, true);
                                    $correctMap = json_decode((string) $item->correct_answer, true);
                                @endphp
                                @if(is_array($statements) && !empty($statements) && is_array($correctMap))
                                    <div class="space-y-2">
                                        @foreach($statements as $idx => $stmtText)
                                            @php
                                                $given = is_array($studentMap) ? ($studentMap[$idx] ?? ($studentMap[(string) $idx] ?? null)) : null;
                                                $expected = $correctMap[$idx] ?? ($correctMap[(string) $idx] ?? null);
                                                $stmtCorrect = $given !== null && strcasecmp((string) $given, (string) $expected) === 0;
                                            @endphp
                                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 p-3 rounded-xl border {{ $stmtCorrect ? 'bg-emerald-50 dark:bg-emerald-500/15 border-emerald-200 dark:border-emerald-500/30' : 'bg-rose-50 dark:bg-rose-500/15 border-rose-200 dark:border-rose-500/30' }}">
                                                <div class="text-sm font-medium text-[#2c3f61] dark:text-slate-100 flex-1">{!! $stmtText !!}</div>
                                                <div class="flex items-center gap-2 shrink-0 text-xs font-bold">
                                                    <span class="px-2.5 py-1 rounded-lg bg-white dark:bg-slate-900/80 border border-slate-200 dark:border-white/15 text-slate-700 dark:text-slate-200">
                                                        Siswa: <strong class="{{ $stmtCorrect ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">{{ $given ?: '-' }}</strong>
                                                    </span>
                                                    <span class="px-2.5 py-1 rounded-lg bg-emerald-100 dark:bg-emerald-500/20 text-emerald-800 dark:text-emerald-300">
                                                        Kunci: {{ $expected ?: '-' }}
                                                    </span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        @foreach(['A' => ($item->option_A ?: 'Benar'), 'B' => ($item->option_B ?: 'Salah')] as $opt => $optionText)
                                            @php
                                                $isKey = strcasecmp($opt, (string) $item->correct_answer) === 0;
                                                $isStudentChoice = strcasecmp($opt, (string) $item->student_answer) === 0;
                                                $bgClass = $isKey ? 'bg-emerald-50 dark:bg-emerald-500/15 border-emerald-200 dark:border-emerald-500/30 text-emerald-800 dark:text-emerald-200 ring-1 ring-emerald-200 dark:ring-emerald-500/30' 
                                                         : ($isStudentChoice ? 'bg-rose-50 dark:bg-rose-500/15 border-rose-200 dark:border-rose-500/30 text-rose-800 dark:text-rose-200 ring-1 ring-rose-200 dark:ring-rose-500/30' : 'bg-white dark:bg-slate-900/70 border-slate-100 dark:border-white/10 text-[#2c3f61]/80 dark:text-slate-300');
                                            @endphp
                                            <div class="flex items-start gap-3 p-3 rounded-xl border text-sm transition-colors {{ $bgClass }}">
                                                <div class="font-black text-xs pt-0.5 shrink-0 w-5">{{ $opt }}.</div>
                                                <div class="flex-1">{{ $optionText }}</div>
                                                @if($isKey) <i class="ph-fill ph-check-circle text-emerald-500 text-lg"></i>
                                                @elseif($isStudentChoice) <i class="ph-fill ph-x-circle text-rose-500 text-lg"></i>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                            {{-- 2. ESSAI (TEXT) --}}
                            @elseif($qType == 'essay')
                                <div class="space-y-4">
                                    {{-- Jawaban Siswa --}}
                                    <div class="p-5 rounded-2xl border bg-[#e5eff5]/50 dark:bg-slate-900/70 border-[#56bbf1]/30">
                                        <p class="text-[10px] font-bold text-[#0d52a1] dark:text-[#56bbf1] uppercase mb-2">Jawaban Siswa:</p>
                                        <p class="font-medium text-[#2c3f61] dark:text-slate-100 whitespace-pre-wrap leading-relaxed text-sm">{{ $item->student_answer ?: '(Tidak dijawab)' }}</p>
                                    </div>
                                    
                                    {{-- Kunci Jawaban (Hanya Guru yg lihat) --}}
                                    <div class="p-4 rounded-xl border bg-amber-50 dark:bg-amber-500/15 border-amber-200 dark:border-amber-500/30 border-dashed print:hidden">
                                        <p class="text-[10px] font-bold text-amber-600 dark:text-amber-400 uppercase mb-1 flex items-center gap-1"><i class="ph-bold ph-key"></i> Kunci Jawaban (Referensi):</p>
                                        <p class="font-medium text-slate-700 dark:text-amber-100 whitespace-pre-wrap text-sm">{{ $item->correct_answer ?: '-' }}</p>
                                    </div>

                                    {{-- INPUT KOREKSI MANUAL --}}
                                    <div class="flex items-center gap-4 bg-white dark:bg-slate-900/80 p-4 rounded-2xl border border-slate-200 dark:border-white/10 shadow-sm print:hidden">
                                        <div class="flex-1">
                                            <label class="block text-xs font-bold text-slate-500 dark:text-slate-300 uppercase mb-1">Berikan Nilai Manual:</label>
                                            <div class="flex items-center gap-2">
                                                <input type="number" x-model="manualScore" :max="maxScore" min="0" step="0.1"
                                                       @keydown.enter="saveEssayScore({{ $item->answer_id }}, manualScore)"
                                                       class="w-24 font-bold text-[#2c3f61] dark:text-white dark:bg-slate-950 text-center rounded-xl border-slate-200 dark:border-white/15 focus:ring-[#56bbf1] focus:border-[#56bbf1]">
                                                <span class="text-sm font-bold text-slate-400">/ <span x-text="maxScore"></span> Poin</span>
                                            </div>
                                        </div>
                                        <button @click="saveEssayScore({{ $item->answer_id }}, manualScore)" 
                                                :disabled="isSaving"
                                                class="px-5 py-3 bg-[#0d52a1] hover:bg-[#0a4282] text-white font-bold rounded-xl shadow-lg shadow-[#0d52a1]/30 transition flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                                            <i class="ph-bold" :class="isSaving ? 'ph-spinner animate-spin' : 'ph-floppy-disk'"></i>
                                            <span x-text="isSaving ? 'Menyimpan...' : 'Simpan Nilai'"></span>
                                        </button>
                                    </div>
                                </div>

                            {{-- 3. MATCHING --}}
                            @elseif($qType == 'matching')
                                @php
                                    $studentPairs = json_decode($item->student_answer, true) ?? [];
                                    $correctPairs = json_decode($item->correct_answer, true) ?? []; 
                                @endphp
                                <div class="bg-slate-50 dark:bg-slate-900/70 p-4 rounded-xl border border-slate-200 dark:border-white/10">
                                    <p class="text-[10px] font-bold text-slate-400 uppercase mb-2">Pencocokan Jawaban:</p>
                                    <div class="space-y-2">
                                        @foreach($correctPairs as $left => $right)
                                            @php
                                                $studentSelected = $studentPairs[$left] ?? '-';
                                                $isMatch = strtoupper($studentSelected) == strtoupper($right);
                                            @endphp
                                            <div class="flex flex-col sm:flex-row gap-2 items-center bg-white dark:bg-slate-950/80 p-2 rounded-lg border {{ $isMatch ? 'border-emerald-200 dark:border-emerald-500/30' : 'border-rose-200 dark:border-rose-500/30' }}">
                                                <div class="flex-1 text-sm font-bold text-[#2c3f61] dark:text-slate-100 text-center sm:text-left">{{ $left }}</div>
                                                <i class="ph-bold ph-arrow-right text-slate-300"></i>
                                                <div class="flex-1 text-sm text-center sm:text-right font-bold {{ $isMatch ? 'text-emerald-500' : 'text-rose-500 line-through' }}">
                                                    {{ $studentSelected }}
                                                </div>
                                                @if(!$isMatch)
                                                    <div class="text-xs bg-emerald-50 text-emerald-600 border border-emerald-100 px-2 py-1 rounded">{{ $right }}</div>
                                                @else
                                                    <i class="ph-fill ph-check-circle text-emerald-500"></i>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                        </div>
                    </div>
                @empty
                    <div class="text-center py-12 bg-white rounded-[2rem] border border-slate-100">
                        <p class="text-slate-500 font-bold">Data jawaban tidak ditemukan.</p>
                    </div>
                @endforelse

            </div>
        </div>
    </div>

    {{-- SCRIPT PENILAIAN MANUAL DENGAN LIVE COLOR UPDATE --}}
    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function saveEssayScore(answerId, score) {
            if (score < 0) return Swal.fire('Error', 'Nilai tidak boleh minus', 'error');

            fetch("{{ route('cbt.grade_essay') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ answer_id: answerId, score: score })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Tersimpan!',
                        text: 'Nilai berhasil diperbarui.',
                        toast: true, position: 'top-end', showConfirmButton: false, timer: 2000
                    });
                    
                    const displayTotal = document.getElementById('displayTotalScore');
                    if(displayTotal) {
                        displayTotal.innerText = data.new_total;
                        
                        const kkm = {{ $exam->passing_grade ?? 0 }};
                        const circleContainer = displayTotal.closest('.border-8');
                        if (data.new_total >= kkm) {
                            displayTotal.classList.replace('text-rose-500', 'text-emerald-500');
                            circleContainer.classList.replace('border-rose-400/50', 'border-emerald-400/50');
                            circleContainer.classList.replace('bg-rose-50', 'bg-emerald-50');
                        } else {
                            displayTotal.classList.replace('text-emerald-500', 'text-rose-500');
                            circleContainer.classList.replace('border-emerald-400/50', 'border-rose-400/50');
                            circleContainer.classList.replace('bg-emerald-50', 'bg-rose-50');
                        }
                    }
                } else {
                    Swal.fire('Gagal', data.message || 'Terjadi kesalahan.', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire('Error', 'Gagal menghubungi server.', 'error');
            });
        }
    </script>
    @endpush

</x-app-layout>