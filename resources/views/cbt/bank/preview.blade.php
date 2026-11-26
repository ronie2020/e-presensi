<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pratinjau - {{ $bank->title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    
    {{-- MathJax Config --}}
    <script>
        window.MathJax = {
            tex: { inlineMath: [['$', '$'], ['\\(', '\\)']] },
            svg: { fontCache: 'global' }
        };
    </script>
    <script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>

    <style>
        .trix-content ul { list-style-type: disc; padding-left: 1.5rem; }
        .trix-content ol { list-style-type: decimal; padding-left: 1.5rem; }
    </style>
</head>
<body class="bg-[#e5eff5]/30 font-sans text-[#2c3f61] selection:bg-[#56bbf1]/30 selection:text-[#0d52a1]">

    {{-- HEADER MICROSOFT ELEVATE THEME --}}
    <div class="bg-white border-b border-slate-200 sticky top-0 z-50 shadow-sm">
        <div class="max-w-4xl mx-auto px-4 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-[#56bbf1] to-[#0d52a1] rounded-xl flex items-center justify-center text-white shadow-md shadow-[#56bbf1]/20">
                    <i class="ph-bold ph-desktop text-xl"></i>
                </div>
                <div>
                    <h1 class="font-black text-lg text-[#2c3f61] leading-tight">{{ $bank->title }}</h1>
                    <p class="text-[10px] font-bold text-[#0d52a1] uppercase tracking-wide">Mode Pratinjau Siswa • {{ $bank->subject_name }}</p>
                </div>
            </div>
            <button onclick="window.close()" class="px-5 py-2.5 bg-slate-100 text-slate-600 rounded-xl font-bold text-sm hover:bg-rose-50 hover:text-rose-600 transition-colors border border-transparent hover:border-rose-200">
                Tutup
            </button>
        </div>
    </div>

    {{-- CONTENT --}}
    <div class="max-w-4xl mx-auto px-4 py-8 space-y-6">
        @foreach($bank->questions as $index => $q)
            @php $qType = $q->question_type ?? 'choice'; @endphp
            
            <div class="bg-white rounded-[2rem] p-6 md:p-8 shadow-[0_2px_10px_-3px_rgba(86,187,241,0.1)] border border-slate-100 flex flex-col md:flex-row gap-4 md:gap-6 transition-all hover:border-[#56bbf1]/40 hover:shadow-[#56bbf1]/10">
                
                {{-- Nomer Soal --}}
                <div class="w-12 h-12 shrink-0 bg-[#56bbf1]/10 rounded-2xl flex items-center justify-center font-black text-[#0d52a1] border border-[#56bbf1]/20 shadow-sm">
                    {{ $index + 1 }}
                </div>

                {{-- Isi Soal --}}
                <div class="flex-1 overflow-hidden">
                    
                    {{-- Audio Soal Jika Ada (Listening) --}}
                    @if($q->audio_path)
                        <div class="mb-5 p-4 rounded-2xl bg-gradient-to-r from-[#56bbf1]/15 via-[#0d52a1]/5 to-transparent border border-[#56bbf1]/30 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-sm">
                            <div class="flex items-center gap-3">
                                <div class="w-11 h-11 rounded-xl bg-gradient-to-tr from-[#56bbf1] to-[#0d52a1] text-white flex items-center justify-center shrink-0 shadow-md shadow-[#56bbf1]/20">
                                    <i class="ph-fill ph-headphones text-xl"></i>
                                </div>
                                <div>
                                    <div class="flex items-center gap-2">
                                        <p class="text-xs font-black uppercase tracking-wider text-[#0d52a1]">Audio Listening Soal</p>
                                        <span class="px-2 py-0.5 rounded-full text-[9px] font-bold bg-[#56bbf1]/20 text-[#0d52a1] border border-[#56bbf1]/30">
                                            Preview Bank Soal
                                        </span>
                                    </div>
                                    <p class="text-[11px] text-[#2c3f61]/70 font-medium mt-0.5">
                                        Batas putar untuk siswa: <span class="font-bold text-[#0d52a1]">{{ $q->audio_play_limit ?? 2 }}x putaran</span>
                                    </p>
                                </div>
                            </div>
                            <div class="w-full sm:w-auto">
                                <audio controls class="h-10 w-full sm:w-72 rounded-lg">
                                    <source src="{{ asset('storage/' . $q->audio_path) }}">
                                    Browser tidak mendukung pemutar audio.
                                </audio>
                            </div>
                        </div>
                    @endif

                    {{-- Gambar Soal Jika Ada --}}
                    @if($q->question_image)
                        <div class="mb-5">
                            <img src="{{ asset('storage/' . $q->question_image) }}" class="max-h-64 rounded-2xl border border-slate-200 shadow-sm object-contain bg-slate-50">
                        </div>
                    @endif

                    {{-- Teks Soal --}}
                    <div class="prose prose-slate max-w-none mb-6 text-base leading-relaxed trix-content text-[#2c3f61]">
                        {!! $q->question_text !!}
                    </div>

                    {{-- Opsi Jawaban Berdasarkan Tipe --}}
                    @if($qType == 'choice')
                        <div class="space-y-3">
                            @foreach(['A','B','C','D', 'E'] as $opt)
                                @php 
                                    $val = isset($q->{'option_'.$opt}) ? $q->{'option_'.$opt} : ($q->options[$opt] ?? ''); 
                                    $imgVal = isset($q->{'image_'.$opt}) ? $q->{'image_'.$opt} : ($q->options['image_'.$opt] ?? null);
                                @endphp
                                @if($val !== '' || $imgVal)
                                    <label class="flex items-start gap-4 p-4 rounded-2xl border-2 border-slate-100 hover:border-[#56bbf1] hover:bg-[#e5eff5]/50 cursor-pointer transition-all group">
                                        <input type="radio" name="preview_ans_{{ $q->id }}" class="mt-1 w-5 h-5 border-slate-300 text-[#0d52a1] focus:ring-[#56bbf1]">
                                        <div class="flex-1">
                                            <span class="font-black text-slate-400 group-hover:text-[#0d52a1] transition-colors mr-2">{{ $opt }}.</span>
                                            <span class="font-medium text-[#2c3f61]">{!! $val !!}</span>
                                            @if($imgVal)
                                                <img src="{{ asset('storage/' . $imgVal) }}" class="mt-3 max-h-32 rounded-xl border border-slate-200 object-contain bg-white shadow-sm">
                                            @endif
                                        </div>
                                    </label>
                                @endif
                            @endforeach
                        </div>

                    @elseif($qType == 'complex')
                        <div class="space-y-3">
                            <div class="mb-2 flex items-center gap-2">
                                <span class="text-xs font-bold text-amber-800 bg-amber-50 px-3 py-1 rounded-xl border border-amber-200 flex items-center gap-1.5 shadow-sm">
                                    <i class="ph-bold ph-check-square-offset text-sm text-amber-600"></i> Pilihan Ganda Kompleks (Siswa dapat mencentang lebih dari 1 jawaban)
                                </span>
                            </div>
                            @foreach(['A','B','C','D', 'E'] as $opt)
                                @php 
                                    $val = isset($q->{'option_'.$opt}) ? $q->{'option_'.$opt} : ($q->options[$opt] ?? ''); 
                                    $imgVal = isset($q->{'image_'.$opt}) ? $q->{'image_'.$opt} : ($q->options['image_'.$opt] ?? null);
                                @endphp
                                @if($val !== '' || $imgVal)
                                    <label class="flex items-start gap-4 p-4 rounded-2xl border-2 border-slate-100 hover:border-amber-300 hover:bg-amber-50/40 cursor-pointer transition-all group">
                                        <input type="checkbox" name="preview_ans_{{ $q->id }}[]" class="mt-1 w-5 h-5 rounded border-slate-300 text-amber-600 focus:ring-amber-500">
                                        <div class="flex-1">
                                            <span class="font-black text-slate-400 group-hover:text-amber-700 transition-colors mr-2">{{ $opt }}.</span>
                                            <span class="font-medium text-[#2c3f61]">{!! $val !!}</span>
                                            @if($imgVal)
                                                <img src="{{ asset('storage/' . $imgVal) }}" class="mt-3 max-h-32 rounded-xl border border-slate-200 object-contain bg-white shadow-sm">
                                            @endif
                                        </div>
                                    </label>
                                @endif
                            @endforeach
                        </div>

                    @elseif($qType == 'true_false')
                        @php $tfStatements = $q->options['statements'] ?? null; @endphp
                        @if(is_array($tfStatements) && count($tfStatements) > 0)
                            <div class="overflow-hidden rounded-2xl border border-slate-200">
                                <table class="w-full text-left border-collapse text-sm">
                                    <thead class="bg-slate-50 border-b border-slate-200 text-xs font-black text-slate-600 uppercase">
                                        <tr>
                                            <th class="py-3 px-4 w-10 text-center">No</th>
                                            <th class="py-3 px-4">Pernyataan</th>
                                            <th class="py-3 px-4 w-24 text-center">Benar</th>
                                            <th class="py-3 px-4 w-24 text-center">Salah</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100">
                                        @foreach($tfStatements as $sIdx => $stmtText)
                                            <tr>
                                                <td class="py-3 px-4 text-center font-bold text-slate-500">{{ $sIdx + 1 }}</td>
                                                <td class="py-3 px-4 text-[#2c3f61] font-medium">{{ $stmtText }}</td>
                                                <td class="py-3 px-4 text-center"><input type="radio" name="preview_ans_{{ $q->id }}_{{ $sIdx }}" class="w-4 h-4 text-emerald-500"></td>
                                                <td class="py-3 px-4 text-center"><input type="radio" name="preview_ans_{{ $q->id }}_{{ $sIdx }}" class="w-4 h-4 text-rose-500"></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="flex flex-col sm:flex-row gap-4">
                                <label class="flex-1 flex items-center justify-center p-4 rounded-2xl border-2 border-slate-100 hover:border-emerald-300 hover:bg-emerald-50 cursor-pointer transition-all text-emerald-700 font-bold group shadow-sm">
                                    <input type="radio" name="preview_ans_{{ $q->id }}" class="mr-3 w-5 h-5 text-emerald-500 focus:ring-emerald-500"> BENAR
                                </label>
                                <label class="flex-1 flex items-center justify-center p-4 rounded-2xl border-2 border-slate-100 hover:border-rose-300 hover:bg-rose-50 cursor-pointer transition-all text-rose-700 font-bold group shadow-sm">
                                    <input type="radio" name="preview_ans_{{ $q->id }}" class="mr-3 w-5 h-5 text-rose-500 focus:ring-rose-500"> SALAH
                                </label>
                            </div>
                        @endif

                    @elseif($qType == 'matching')
                        <div class="bg-[#e5eff5]/40 p-6 rounded-[1.5rem] border border-[#56bbf1]/20 shadow-inner">
                            <p class="text-xs font-bold text-[#2c3f61]/60 mb-5 uppercase tracking-wide flex items-center gap-2"><i class="ph-bold ph-arrows-left-right text-[#0d52a1]"></i> Pasangkan Jawaban Berikut:</p>
                            @php 
                                $pairs = is_string($q->options) ? json_decode($q->options, true)['pairs'] ?? [] : $q->options['pairs'] ?? [];
                            @endphp
                            <div class="space-y-4">
                                @foreach($pairs as $p)
                                    <div class="flex flex-col sm:flex-row items-center gap-4">
                                        {{-- Kiri --}}
                                        <div class="flex-1 w-full bg-white p-4 rounded-2xl border border-slate-200 text-center font-medium shadow-sm text-[#2c3f61]">
                                            @if(isset($p['left_image']) && $p['left_image'])
                                                <img src="{{ asset('storage/' . $p['left_image']) }}" class="h-20 mx-auto mb-3 rounded-lg object-contain border border-slate-100">
                                            @endif
                                            {{ $p['left'] }}
                                        </div>
                                        <div class="shrink-0 text-[#56bbf1] rotate-90 sm:rotate-0"><i class="ph-bold ph-arrow-right text-2xl"></i></div>
                                        {{-- Kanan (Dropdown Mockup) --}}
                                        <div class="flex-1 w-full relative group">
                                            <select class="w-full bg-white p-4 rounded-2xl border-2 border-dashed border-slate-300 text-center font-bold text-[#2c3f61] appearance-none cursor-pointer hover:border-[#56bbf1] hover:text-[#0d52a1] transition-colors shadow-sm outline-none">
                                                <option>-- Pilih Pasangan --</option>
                                                <option>{{ $p['right'] }}</option>
                                            </select>
                                            <i class="ph-bold ph-caret-down absolute right-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none group-hover:text-[#0d52a1] transition-colors"></i>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                    @elseif($qType == 'essay')
                        <textarea rows="5" class="w-full p-5 rounded-[1.5rem] border-2 border-slate-200 bg-slate-50 focus:bg-white focus:border-[#56bbf1] focus:ring-4 focus:ring-[#56bbf1]/10 text-[#2c3f61] transition-all font-medium placeholder-slate-400 shadow-inner" placeholder="Ketik jawaban urain di sini..."></textarea>
                    @endif

                </div>
            </div>
        @endforeach

        <div class="text-center py-12">
            <div class="w-16 h-1 bg-slate-200 rounded-full mx-auto mb-4"></div>
            <p class="text-slate-400 font-bold text-sm uppercase tracking-widest">Akhir dari Pratinjau Soal</p>
        </div>
    </div>

</body>
</html>