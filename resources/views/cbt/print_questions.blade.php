<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Soal - {{ $title }}</title>
    
    {{-- Tailwind CSS & Phosphor Icons --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    {{-- Script MathJax untuk Render Rumus MTK --}}
    <script>
        window.MathJax = { tex: { inlineMath: [['$', '$'], ['\\(', '\\)']] }, svg: { fontCache: 'global' } };
    </script>
    <script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>

    <style>
        /* PENGATURAN KERTAS F4 (Folio) */
        @page { 
            size: 21.5cm 33cm; 
            margin: 0; 
        }
        
        body {
            /* Font disesuaikan menjadi Bookman Old Style */
            font-family: 'Bookman Old Style', Bookman, Georgia, serif;
            background-color: #f1f5f9; /* Slate-100 */
            -webkit-print-color-adjust: exact;
            color: #000;
        }

        /* TAMPILAN KERTAS DI LAYAR */
        .sheet {
            background: white;
            width: 21.5cm;
            min-height: 33cm;
            margin: 30px auto;
            padding: 1.5cm 2cm;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            position: relative;
        }

        /* MODIFIKASI SAAT DICETAK (PRINT MODE) */
        @media print {
            body { background: none; margin: 0; }
            .sheet { width: 100%; margin: 0; padding: 1.5cm 2cm; box-shadow: none; border: none; }
            .no-print { display: none !important; }
        }

        /* --- KOP SURAT STYLE STANDAR --- */
        .kop-surat { width: 100%; border-collapse: collapse; margin-bottom: 2px; }
        .kop-surat td { padding: 0; vertical-align: middle; }
        .kop-dinas { font-size: 14pt; letter-spacing: 0.025em; margin-bottom: 4px; line-height: 1.1; font-family: 'Bookman Old Style', serif; }
        .kop-sekolah { font-size: 22pt; font-weight: bold; letter-spacing: 0.05em; margin-bottom: 4px; line-height: 1.1; font-family: 'Bookman Old Style', serif; }
        .kop-alamat { font-size: 12pt; font-style: normal; line-height: 1.2; font-family: 'Bookman Old Style', serif; }
        .kop-kontak { font-size: 11pt; margin-top: 4px; font-family: 'Bookman Old Style', serif; }
        .garis-kop { border: none; border-top: 4px solid #000; border-bottom: 1.5px solid #000; height: 2px; margin-bottom: 15px; }

        /* KUSTOMISASI LAYOUT SOAL */
        .question-container { page-break-inside: avoid; margin-bottom: 25px; }
        
        .question-meta { 
            font-size: 10pt; font-family: sans-serif;
            border-bottom: 1px dashed #cbd5e1; 
            padding-bottom: 6px; margin-bottom: 12px; 
            display: flex; justify-content: space-between; align-items: center;
        }
        .meta-badge { background: #f8fafc; padding: 2px 8px; border-radius: 4px; border: 1px solid #e2e8f0; font-size: 9pt; font-weight: bold; color: #475569; }

        .question-body { display: table; width: 100%; font-size: 12pt; }
        .question-number { display: table-cell; font-weight: bold; width: 35px; vertical-align: top; }
        .question-content { display: table-cell; vertical-align: top; }
        
        .question-content img { max-width: 300px; height: auto; max-height: 250px; display: block; margin: 10px 0; border: 1px solid #e2e8f0; border-radius: 8px; }
        .question-text p { margin-top: 0; line-height: 1.6; }
        
        /* Opsi Jawaban (Pilihan Ganda) */
        .options { margin-top: 12px; list-style-type: none; padding-left: 0; }
        .options li { margin-bottom: 10px; display: table; width: 100%; }
        .opt-label { display: table-cell; font-weight: bold; width: 30px; vertical-align: top; }
        .opt-content { display: table-cell; vertical-align: top; line-height: 1.5; }
        
        /* Indikator Kunci Jawaban */
        .correct-answer { font-weight: bold; color: #065f46; }
        .key-indicator { 
            color: #059669; font-family: sans-serif; font-weight: bold; font-size: 9pt; 
            background: #ecfdf5; padding: 2px 8px; border: 1px solid #a7f3d0; 
            border-radius: 6px; margin-left: 8px; display: inline-flex; align-items: center; gap: 4px; 
        }

        /* Tabel Menjodohkan */
        .matching-table { width: 100%; border-collapse: collapse; margin-top: 12px; font-size: 11pt; }
        .matching-table th, .matching-table td { border: 1px solid #94a3b8; padding: 8px; text-align: left; vertical-align: top; }
        .matching-table th { background-color: #f1f5f9; text-align: center; font-weight: bold; }

        /* Panduan Essai */
        .essay-key { margin-top: 12px; padding: 12px; background: #f8fafc; border-left: 4px solid #64748b; font-size: 11pt; border-radius: 0 8px 8px 0; }
    </style>
</head>
<body>

    <!-- TOOLBAR (Hanya Tampil di Layar) -->
    <div class="no-print fixed top-0 left-0 right-0 bg-white/90 backdrop-blur-md border-b border-slate-200 shadow-sm p-4 flex justify-between items-center z-50">
        <div class="flex items-center gap-4">
            <div class="bg-blue-900 p-2.5 rounded-xl text-white shadow-lg shadow-blue-900/20">
                <i class="ph-bold ph-files text-xl"></i>
            </div>
            <div>
                <h1 class="font-black text-slate-800 text-sm md:text-base font-sans">Pratinjau Laporan Butir Soal</h1>
                <p class="text-xs text-slate-500 font-sans font-bold">{{ $title }}</p>
            </div>
        </div>
        <div class="flex gap-3">
            <button onclick="window.close()" class="px-5 py-2.5 text-xs font-bold text-slate-600 bg-white border border-slate-300 rounded-xl hover:bg-slate-50 hover:text-slate-800 transition shadow-sm font-sans flex items-center gap-2">
                <i class="ph-bold ph-x"></i> Tutup
            </button>
            <button onclick="window.print()" class="px-5 py-2.5 text-xs font-bold text-white bg-blue-900 rounded-xl hover:bg-blue-800 transition shadow-lg shadow-blue-900/30 font-sans flex items-center gap-2">
                <i class="ph-bold ph-printer"></i> Cetak Sekarang
            </button>
        </div>
    </div>

    <!-- Spacer untuk Toolbar -->
    <div class="no-print h-24"></div>

    <!-- HALAMAN KERTAS (KONTEN CETAK) -->
    <div class="sheet">
        
        {{-- KOP SURAT RESMI STANDAR --}}
        <table class="kop-surat">
            <tr>
                <td width="15%" style="text-align: center;">
                    <img src="{{ asset('img/logo_ciamis.png') }}" alt="Logo Ciamis" style="width: 85px; height: auto; object-fit: contain;" onerror="this.style.display='none'">
                </td>
                <td width="70%" style="text-align: center;">
                    <div class="kop-dinas">PEMERINTAH KABUPATEN CIAMIS</div>
                    <div class="kop-sekolah">SMP NEGERI 3 LAKBOK</div>
                    <div class="kop-alamat">Jalan Mekarjaya No.199, Sidaharja</div>
                    <div class="kop-alamat">Kecamatan Lakbok, Kabupaten Ciamis 46385</div>
                    <div class="kop-kontak">
                        Laman: <a href="http://www.smpn3lakbok.sch.id" style="color: #1d4ed8; text-decoration: underline;">www.smpn3lakbok.sch.id</a> 
                        &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; 
                        E-mail: netila.smp@gmail.com
                    </div>
                </td>
                <td width="15%" style="text-align: center;">
                    <img src="{{ asset('img/logo_sekolah.png') }}" alt="Logo SMP" style="width: 90px; height: auto; object-fit: contain;" onerror="this.style.display='none'">
                </td>
            </tr>
        </table>
        <hr class="garis-kop">

        <!-- JUDUL LAPORAN -->
        <div class="text-center mb-6">
            <h2 class="m-0 text-[14pt] font-bold uppercase underline">Laporan Butir Soal ({{ $type }})</h2>
            <p class="text-[12pt] mt-1">{{ $title }}</p>
        </div>

        <!-- TABEL INFORMASI -->
        <table class="w-full mb-6 text-[11pt] border-collapse">
            <tr>
                <td class="w-[18%] py-1 font-bold">Mata Pelajaran</td>
                <td class="w-[2%] py-1">:</td>
                <td class="w-[40%] py-1">{{ $subject }}</td>
                
                <td class="w-[18%] py-1 font-bold">Jumlah Soal</td>
                <td class="w-[2%] py-1">:</td>
                <td class="w-[20%] py-1">{{ $questions->count() }} Butir</td>
            </tr>
            <tr>
                <td class="py-1 font-bold">Keterangan</td>
                <td class="py-1">:</td>
                <td class="py-1">{{ $info }}</td>
                
                <td class="py-1 font-bold">Waktu Cetak</td>
                <td class="py-1">:</td>
                <td class="py-1">{{ date('d/m/Y H:i') }}</td>
            </tr>
        </table>

        <div class="border-b-[3px] border-black mb-8"></div>

        <!-- DAFTAR SOAL -->
        @forelse($questions as $index => $q)
            @php
                $qType = $q->question_type ?? 'choice';
                $opts = is_string($q->options) ? json_decode($q->options, true) : ($q->options ?? []);
                
                $typeLabel = 'Pilihan Ganda';
                if($qType == 'complex') $typeLabel = 'Pilihan Ganda Kompleks';
                elseif($qType == 'true_false') $typeLabel = 'Benar / Salah';
                elseif($qType == 'matching') $typeLabel = 'Menjodohkan';
                elseif($qType == 'essay') $typeLabel = 'Isian / Essai';
            @endphp
            
            <div class="question-container">
                {{-- META DATA SOAL (KD, TIPE, BOBOT) --}}
                <div class="question-meta">
                    <div class="flex gap-2 items-center">
                        <span class="meta-badge">Tipe: {{ $typeLabel }}</span>
                        <span class="meta-badge bg-indigo-50 border-indigo-100 text-indigo-700">Materi/KD: {{ !empty($q->tags) ? $q->tags : '-' }}</span>
                    </div>
                    <div>
                        <span class="meta-badge bg-amber-50 border-amber-100 text-amber-700">Bobot: {{ $q->score_weight }} Poin</span>
                    </div>
                </div>

                <div class="question-body">
                    <div class="question-number">{{ $index + 1 }}.</div>
                    <div class="question-content">
                        
                        {{-- Gambar Utama Soal --}}
                        @if($q->question_image)
                            <img src="{{ asset('storage/' . $q->question_image) }}" alt="Gambar Soal">
                        @endif
                        
                        {{-- Teks Soal --}}
                        <div class="question-text">{!! $q->question_text !!}</div>
                        
                        {{-- 1. Pilihan Ganda --}}
                        @if($qType == 'choice')
                            <ul class="options">
                                @foreach(['A','B','C','D','E'] as $opt)
                                    @if(isset($opts[$opt]) || isset($opts['image_'.$opt]))
                                        <li class="{{ $q->correct_answer == $opt ? 'correct-answer' : '' }}">
                                            <div class="opt-label">{{ $opt }}.</div> 
                                            <div class="opt-content">
                                                @if(isset($opts[$opt])) <span>{{ $opts[$opt] }}</span> @endif
                                                
                                                @if(isset($opts['image_'.$opt]))
                                                    <img src="{{ asset('storage/' . $opts['image_'.$opt]) }}">
                                                @endif
                                                
                                                @if($q->correct_answer == $opt) 
                                                    <span class="key-indicator">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 256 256"><path d="M229.66,77.66l-128,128a8,8,0,0,1-11.32,0l-56-56a8,8,0,0,1,11.32-11.32L96,188.69,218.34,66.34a8,8,0,0,1,11.32,11.32Z"></path></svg>
                                                        Kunci Jawaban
                                                    </span> 
                                                @endif
                                            </div>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                        
                        {{-- 1.5 Pilihan Ganda Kompleks --}}
                        @elseif($qType == 'complex')
                            @php
                                $complexKeys = is_string($q->correct_answer) ? (json_decode($q->correct_answer, true) ?: [$q->correct_answer]) : (is_array($q->correct_answer) ? $q->correct_answer : []);
                            @endphp
                            <ul class="options">
                                @foreach(['A','B','C','D','E'] as $opt)
                                    @if(isset($opts[$opt]) || isset($opts['image_'.$opt]))
                                        @php $isCorrectComplex = in_array($opt, $complexKeys); @endphp
                                        <li class="{{ $isCorrectComplex ? 'correct-answer' : '' }}">
                                            <div class="opt-label">{{ $opt }}.</div>
                                            <div class="opt-content">
                                                @if(isset($opts[$opt])) <span>{{ $opts[$opt] }}</span> @endif
                                                @if(isset($opts['image_'.$opt]))
                                                    <img src="{{ asset('storage/' . $opts['image_'.$opt]) }}">
                                                @endif
                                                @if($isCorrectComplex)
                                                    <span class="key-indicator">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 256 256"><path d="M229.66,77.66l-128,128a8,8,0,0,1-11.32,0l-56-56a8,8,0,0,1,11.32-11.32L96,188.69,218.34,66.34a8,8,0,0,1,11.32,11.32Z"></path></svg>
                                                        Kunci Jawaban
                                                    </span>
                                                @endif
                                            </div>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>

                        {{-- 2. Benar Salah --}}
                        @elseif($qType == 'true_false')
                            @php
                                $tfStatements = $opts['statements'] ?? null;
                                $tfKeys = is_string($q->correct_answer) ? (json_decode($q->correct_answer, true) ?? []) : (is_array($q->correct_answer) ? $q->correct_answer : []);
                            @endphp
                            @if(is_array($tfStatements) && count($tfStatements) > 0)
                                <table class="matching-table">
                                    <thead>
                                        <tr>
                                            <th width="6%">No</th>
                                            <th width="74%">Pernyataan</th>
                                            <th width="20%">Kunci</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($tfStatements as $sIdx => $stmtText)
                                            @php $isTrue = ($tfKeys[(string)$sIdx] ?? 'true') === 'true'; @endphp
                                            <tr>
                                                <td align="center">{{ $sIdx + 1 }}</td>
                                                <td>{{ $stmtText }}</td>
                                                <td align="center"><strong>{{ $isTrue ? 'BENAR' : 'SALAH' }}</strong></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                <ul class="options">
                                    <li class="{{ $q->correct_answer == 'A' ? 'correct-answer' : '' }}">
                                        <div class="opt-label">A.</div>
                                        <div class="opt-content">Benar 
                                            @if($q->correct_answer == 'A') <span class="key-indicator"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 256 256"><path d="M229.66,77.66l-128,128a8,8,0,0,1-11.32,0l-56-56a8,8,0,0,1,11.32-11.32L96,188.69,218.34,66.34a8,8,0,0,1,11.32,11.32Z"></path></svg> Kunci</span> @endif
                                        </div>
                                    </li>
                                    <li class="{{ $q->correct_answer == 'B' ? 'correct-answer' : '' }}">
                                        <div class="opt-label">B.</div>
                                        <div class="opt-content">Salah 
                                            @if($q->correct_answer == 'B') <span class="key-indicator"><svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 256 256"><path d="M229.66,77.66l-128,128a8,8,0,0,1-11.32,0l-56-56a8,8,0,0,1,11.32-11.32L96,188.69,218.34,66.34a8,8,0,0,1,11.32,11.32Z"></path></svg> Kunci</span> @endif
                                        </div>
                                    </li>
                                </ul>
                            @endif
                        
                        {{-- 3. Menjodohkan --}}
                        @elseif($qType == 'matching')
                            <table class="matching-table">
                                <thead>
                                    <tr>
                                        <th width="5%">No</th>
                                        <th width="45%">Pernyataan (Kiri)</th>
                                        <th width="50%">Kunci Pasangan (Kanan)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @if(isset($opts['pairs']))
                                        @foreach($opts['pairs'] as $idx => $pair)
                                            <tr>
                                                <td align="center">{{ $idx + 1 }}</td>
                                                <td>
                                                    @if(isset($pair['left_image'])) <img src="{{ asset('storage/' . $pair['left_image']) }}" style="max-width: 150px; max-height: 100px;"> @endif
                                                    {{ $pair['left'] ?? '' }}
                                                </td>
                                                <td>
                                                    @if(isset($pair['right_image'])) <img src="{{ asset('storage/' . $pair['right_image']) }}" style="max-width: 150px; max-height: 100px;"> @endif
                                                    {{ $pair['right'] ?? '' }}
                                                </td>
                                            </tr>
                                        @endforeach
                                    @endif
                                </tbody>
                            </table>
                        
                        {{-- 4. Essai --}}
                        @elseif($qType == 'essay')
                            <div class="essay-key">
                                <b class="text-slate-800">Kunci Jawaban / Panduan Koreksi:</b><br>
                                <span class="text-slate-600">{{ $q->correct_answer ?: '(Koreksi secara manual / kebijaksanaan guru)' }}</span>
                            </div>
                        @endif

                    </div>
                </div>
            </div>
        @empty
            <div class="text-center p-10 text-slate-500">
                <h3>Paket Soal Masih Kosong</h3>
            </div>
        @endforelse

    </div>
</body>
</html>