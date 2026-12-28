@extends('layouts.public')

@section('title', 'Pantau Orang Tua - Jurnal Ramadhan')

@section('content')
@php
    use Carbon\Carbon;
    $prayerLabels = ['subuh' => 'Subuh', 'dzuhur' => 'Dzuhur', 'ashar' => 'Ashar', 'maghrib' => 'Maghrib', 'isya' => 'Isya'];
@endphp

<style>
    #rmd-root .rmd-navy {
        background-color: #0f2a56 !important;
        color: #ffffff !important;
    }
    #rmd-root .rmd-hero {
        background: linear-gradient(90deg, #0f2a56 0%, #173e7a 55%, #1d56a8 100%) !important;
        color: #ffffff !important;
    }
    #rmd-root .rmd-navy h1,
    #rmd-root .rmd-navy h2,
    #rmd-root .rmd-navy h3,
    #rmd-root .rmd-navy p,
    #rmd-root .rmd-navy span,
    #rmd-root .rmd-navy a,
    #rmd-root .rmd-hero h1,
    #rmd-root .rmd-hero h2,
    #rmd-root .rmd-hero p,
    #rmd-root .rmd-hero span,
    #rmd-root .rmd-hero a {
        color: #ffffff !important;
    }
    #rmd-root .rmd-text-sky,
    #rmd-root .rmd-hero .rmd-text-sky {
        color: #dbeafe !important;
    }
    #rmd-root .rmd-text-gold,
    #rmd-root .rmd-hero .rmd-text-gold {
        color: #fde68a !important;
    }
    #rmd-root .rmd-glass,
    #rmd-root .rmd-navy .rmd-glass,
    #rmd-root .rmd-hero .rmd-glass {
        background-color: rgba(255, 255, 255, 0.16) !important;
        border-color: rgba(255, 255, 255, 0.28) !important;
        color: #ffffff !important;
        box-shadow: none !important;
    }
    #rmd-root .rmd-btn-primary {
        background: linear-gradient(90deg, #0f2a56 0%, #1d56a8 100%) !important;
        color: #ffffff !important;
    }
    #rmd-root .rmd-btn-emerald {
        background: linear-gradient(90deg, #10b981 0%, #0d9488 100%) !important;
        color: #ffffff !important;
    }
    #rmd-root .rmd-btn-emerald * {
        color: #ffffff !important;
    }
    #rmd-root .rmd-btn-amber {
        background-color: #fbbf24 !important;
        color: #0f2a56 !important;
    }
    #rmd-root .rmd-btn-amber * {
        color: #0f2a56 !important;
    }
    #rmd-root .rmd-badge-num {
        color: #0f2a56 !important;
    }
    #rmd-root .rmd-input-dark {
        background-color: rgba(255, 255, 255, 0.16) !important;
        border-color: rgba(255, 255, 255, 0.28) !important;
        color: #ffffff !important;
    }
</style>

<div id="rmd-root" class="min-h-screen bg-[#f0f5fc] font-sans text-slate-800 py-6 px-4 pb-24">
    <div class="max-w-5xl mx-auto space-y-5">

        {{-- HEADER --}}
        <div class="rmd-hero rounded-3xl p-5 sm:p-7 shadow-xl flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-1">
                <div class="rmd-glass inline-flex items-center gap-1.5 px-3 py-1 rounded-full border rmd-text-gold text-[11px] font-bold uppercase tracking-wider">
                    <i class="ph-fill ph-users rmd-text-gold"></i> Portal Orang Tua • Ramadhan {{ $setting->hijri_label ?? '1448 H / 2027 M' }}
                </div>
                <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white">Pantau &amp; Paraf Ibadah Anak</h1>
                <p class="text-xs sm:text-sm rmd-text-sky">
                    1) Cek perkembangan ibadah harian anak secara langsung, dan 2) Berikan tanda tangan serta catatan motivasi.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <a href="{{ route('student.ramadan.index') }}" class="rmd-glass px-4 py-2 rounded-xl border text-xs font-bold flex items-center gap-1.5">
                    <i class="ph-bold ph-arrow-left"></i> Halaman Siswa
                </a>
                @if($student)
                    <a href="{{ route('ramadan.parent.index', ['switch' => 1]) }}" class="rmd-btn-amber px-4 py-2 rounded-xl text-xs font-black flex items-center gap-1.5">
                        <i class="ph-bold ph-swap"></i> Ganti Siswa
                    </a>
                @endif
            </div>
        </div>

        {{-- FLASH --}}
        @if(session('success'))
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-bold flex items-center gap-3">
                <i class="ph-fill ph-check-circle text-2xl text-emerald-500"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if(session('error'))
            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-bold flex items-center gap-3">
                <i class="ph-fill ph-warning-circle text-2xl text-rose-500"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if(!$student)
            {{-- FORM VERIFIKASI ANAK --}}
            <div class="max-w-lg mx-auto bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-lg space-y-5 mt-8">
                <div class="text-center space-y-1">
                    <div class="w-14 h-14 rounded-2xl bg-blue-50 text-[#0f2a56] flex items-center justify-center mx-auto mb-3 border border-blue-100">
                        <i class="ph-fill ph-identification-card text-3xl"></i>
                    </div>
                    <h2 class="text-xl font-black text-slate-800">Cek Jurnal Ramadhan Anak</h2>
                    <p class="text-xs text-slate-500">Masukkan NISN atau NIS anak beserta tanggal lahir untuk membuka catatan ibadahnya.</p>
                </div>

                <form action="{{ route('ramadan.parent.lookup') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">NISN / NIS Siswa</label>
                        <input type="text" name="student_code" value="{{ old('student_code') }}" required placeholder="Contoh: 0091234567"
                               class="w-full rounded-xl border-slate-300 text-sm font-bold px-4 py-3 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Tanggal Lahir Anak</label>
                        <input type="date" name="birth_date" value="{{ old('birth_date') }}"
                               class="w-full rounded-xl border-slate-300 text-sm font-bold px-4 py-3 focus:ring-blue-500 focus:border-blue-500">
                        <p class="text-[11px] text-slate-400 mt-1">Wajib diisi apabila tanggal lahir anak sudah terdaftar di sekolah.</p>
                    </div>
                    <button type="submit" class="rmd-btn-primary w-full py-3 rounded-xl hover:brightness-110 font-black text-sm shadow-lg transition">
                        Buka Pantauan Anak
                    </button>
                </form>
            </div>
        @else
            {{-- PROFIL ANAK --}}
            <div class="bg-white rounded-3xl p-5 border border-slate-200 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3.5">
                    <div class="w-12 h-12 rounded-2xl bg-[#0f2a56] text-amber-300 flex items-center justify-center font-black text-xl shrink-0">
                        {{ strtoupper(substr($student->name, 0, 1)) }}
                    </div>
                    <div>
                        <h2 class="text-lg font-black text-slate-800">{{ $student->name }}</h2>
                        <p class="text-xs font-semibold text-slate-500">
                            Kelas {{ optional($student->schoolClass)->name ?? '-' }} • NISN: {{ $student->student_id ?? $student->nisn ?? '-' }}
                        </p>
                    </div>
                </div>
                <div class="px-4 py-2 rounded-2xl bg-amber-50 border border-amber-200 text-center">
                    <p class="text-[10px] font-bold uppercase text-amber-700">Total Poin Ramadhan</p>
                    <p class="text-xl font-black text-amber-600">{{ number_format($parentSummary['points'] ?? 0) }} Pts</p>
                </div>
            </div>

            {{-- RINGKASAN 4 KARTU --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
                <div class="rounded-2xl bg-[#eafbf1] border border-emerald-200 p-4">
                    <p class="text-[11px] font-bold text-emerald-700">Hari Puasa</p>
                    <p class="text-2xl font-black text-slate-800 mt-1">{{ $parentSummary['total_fasting'] ?? 0 }}</p>
                </div>
                <div class="rounded-2xl bg-[#eaf4ff] border border-sky-200 p-4">
                    <p class="text-[11px] font-bold text-blue-700">Salat (Jamaah / Sendiri)</p>
                    <p class="text-2xl font-black text-slate-800 mt-1">{{ $parentSummary['total_prayer_jamaah'] ?? 0 }}<span class="text-sm text-slate-500"> / {{ $parentSummary['total_prayer_alone'] ?? 0 }}</span></p>
                </div>
                <div class="rounded-2xl bg-[#f3eefe] border border-purple-200 p-4">
                    <p class="text-[11px] font-bold text-purple-700">Hari Tadarus</p>
                    <p class="text-2xl font-black text-slate-800 mt-1">{{ $parentSummary['total_tadarus'] ?? 0 }}</p>
                </div>
                <div class="rounded-2xl bg-[#fff4e6] border border-orange-200 p-4">
                    <p class="text-[11px] font-bold text-orange-700">Sudah Diparaf Ortu</p>
                    <p class="text-2xl font-black text-slate-800 mt-1">{{ $parentSummary['total_parent_signed'] ?? 0 }} <span class="text-xs text-slate-500">hari</span></p>
                </div>
            </div>

            {{-- 2 POIN UTAMA: (1) CEK & PANTAU, (2) TANDA TANGAN & CATATAN --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

                {{-- POIN 1: CEK & PANTAU SAJA --}}
                <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="rmd-navy px-5 py-3.5 flex flex-wrap items-center justify-between gap-2">
                        <h3 class="font-black text-sm sm:text-base flex items-center gap-2 text-white">
                            <span class="rmd-badge-num w-6 h-6 rounded-full bg-amber-400 text-xs font-black flex items-center justify-center">1</span>
                            <span>Cek &amp; Pantau Ibadah Anak</span>
                        </h3>
                        <form action="{{ route('ramadan.parent.index') }}" method="GET" class="flex items-center gap-2">
                            <input type="date" name="date" value="{{ $selectedDate }}" onchange="this.form.submit()"
                                   class="rmd-input-dark rounded-lg border text-xs font-bold px-2.5 py-1 [color-scheme:dark]">
                        </form>
                    </div>

                    <div class="p-5 space-y-4">
                        <p class="text-xs font-bold text-slate-500">
                            Menampilkan catatan tanggal: <span class="text-[#0f2a56]">{{ Carbon::parse($selectedDate)->translatedFormat('l, d F Y') }}</span>
                        </p>

                        @if($selectedLog)
                            @if($selectedLog->is_exempt)
                                <div class="p-4 rounded-2xl bg-amber-50 border border-amber-300 text-amber-900 text-xs font-bold">
                                    <i class="ph-fill ph-prohibit mr-1"></i>
                                    Status: <strong>Tidak Wajib Hari Ini</strong> ({{ $selectedLog->exempt_reason ?: 'Uzur Syar\'i' }}).
                                </div>
                            @endif

                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 text-xs">
                                <div class="p-3 rounded-xl border {{ $selectedLog->is_fasting ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-slate-50 border-slate-200 text-slate-500' }}">
                                    <p class="font-bold">Puasa</p>
                                    <p class="font-black mt-0.5">{{ $selectedLog->is_fasting ? 'Ya' : ($selectedLog->is_exempt ? 'Uzur' : 'Tidak') }}</p>
                                </div>
                                @foreach($prayerLabels as $pk => $pl)
                                    @php
                                        $pDone = !empty(($selectedLog->prayers ?? [])[$pk]);
                                        $pMode = ($selectedLog->prayer_modes ?? [])[$pk] ?? ($pDone ? 'sendiri' : null);
                                    @endphp
                                    <div class="p-3 rounded-xl border {{ $pDone ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-slate-50 border-slate-200 text-slate-500' }}">
                                        <p class="font-bold">Salat {{ $pl }}</p>
                                        <p class="font-black mt-0.5">{{ $pDone ? ucfirst($pMode ?? 'Sudah') : 'Belum' }}</p>
                                    </div>
                                @endforeach
                            </div>

                            <div class="space-y-2 text-xs pt-2 border-t border-slate-100">
                                <p><strong class="text-slate-700">Tadarus:</strong> {{ $selectedLog->tadarus_surah ? ($selectedLog->tadarus_surah . ($selectedLog->tadarus_ayah ? ' Ayat ' . $selectedLog->tadarus_ayah : '')) : 'Belum dicatat' }}</p>
                                <p><strong class="text-slate-700">Kebaikan:</strong> {{ !empty($selectedLog->good_deeds) ? implode(', ', $selectedLog->good_deeds) : 'Belum dicatat' }}</p>
                                <p><strong class="text-slate-700">Kegiatan Sekolah:</strong> {{ !empty($selectedLog->school_activities) ? implode(', ', $selectedLog->school_activities) : 'Belum dicatat' }}</p>
                                @if($selectedLog->kultum_summary)
                                    <p><strong class="text-slate-700">Ringkasan Kultum:</strong> {{ $selectedLog->kultum_summary }}</p>
                                @endif
                            </div>
                        @else
                            <div class="p-6 rounded-2xl bg-slate-50 border border-dashed border-slate-300 text-center text-xs text-slate-500">
                                Belum ada catatan ibadah dari anak pada tanggal ini. Orang tua tetap dapat memberikan catatan atau paraf di panel sebelah kanan.
                            </div>
                        @endif

                        {{-- RIWAYAT SINGKAT --}}
                        @if($logs->isNotEmpty())
                            <div class="pt-3 border-t border-slate-200">
                                <h4 class="text-xs font-black uppercase tracking-wider text-slate-500 mb-2">Riwayat Terbaru</h4>
                                <div class="overflow-x-auto rounded-xl border border-slate-200">
                                    <table class="w-full text-left text-xs">
                                        <thead class="bg-slate-50 text-[10px] font-black uppercase text-slate-500">
                                            <tr>
                                                <th class="px-3 py-2">Tanggal</th>
                                                <th class="px-3 py-2 text-center">Puasa</th>
                                                <th class="px-3 py-2 text-center">Salat</th>
                                                <th class="px-3 py-2 text-center">Paraf Ortu</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100">
                                            @foreach($logs->take(10) as $row)
                                                @php
                                                    $rDate = $row->date->toDateString();
                                                    $rPrayers = is_array($row->prayers) ? count(array_filter($row->prayers)) : 0;
                                                @endphp
                                                <tr class="hover:bg-sky-50/60">
                                                    <td class="px-3 py-2 font-bold">
                                                        <a href="{{ route('ramadan.parent.index', ['date' => $rDate]) }}" class="text-blue-700 hover:underline">
                                                            {{ $row->date->translatedFormat('d M Y') }}
                                                        </a>
                                                    </td>
                                                    <td class="px-3 py-2 text-center">{{ $row->is_exempt ? 'Uzur' : ($row->is_fasting ? 'Ya' : '-') }}</td>
                                                    <td class="px-3 py-2 text-center font-bold">{{ $rPrayers }}/5</td>
                                                    <td class="px-3 py-2 text-center">
                                                        @if($row->parent_signed_at)
                                                            <span class="px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-700 font-bold text-[10px]">Sudah</span>
                                                        @else
                                                            <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-500 font-bold text-[10px]">Belum</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- POIN 2: TANDA TANGAN & CATATAN ORANG TUA --}}
                <div class="lg:col-span-5 bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden" x-data="signaturePadApp()">
                    <div class="rmd-navy px-5 py-3.5">
                        <h3 class="font-black text-sm sm:text-base flex items-center gap-2 text-white">
                            <span class="rmd-badge-num w-6 h-6 rounded-full bg-emerald-400 text-xs font-black flex items-center justify-center">2</span>
                            <span>Tanda Tangan &amp; Catatan Orang Tua</span>
                        </h3>
                    </div>

                    <form action="{{ route('ramadan.parent.sign') }}" method="POST" @submit="prepareSubmit($event)" class="p-5 space-y-4">
                        @csrf
                        <input type="hidden" name="student_id" value="{{ $student->id }}">
                        <input type="hidden" name="log_date" value="{{ $selectedDate }}">
                        <input type="hidden" name="parent_signature" x-model="signatureData">

                        <div class="text-xs bg-sky-50 border border-sky-200 text-sky-900 rounded-xl p-3 font-semibold">
                            Paraf untuk tanggal <strong>{{ Carbon::parse($selectedDate)->translatedFormat('d F Y') }}</strong>
                            (+{{ $setting->point_parent_verified ?? 10 }} poin untuk anak).
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Orang Tua / Wali</label>
                            <input type="text" name="parent_name" value="{{ old('parent_name', optional($selectedLog)->parent_name) }}" required placeholder="Misal: Budi Santoso (Ayah)"
                                   class="w-full rounded-xl border-slate-300 text-sm font-semibold px-3.5 py-2.5 focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">Catatan / Pesan Motivasi Orang Tua</label>
                            <textarea name="parent_note" rows="3" placeholder="Misal: Alhamdulillah hari ini rajin shalat tepat waktu. Terus semangat ya nak!"
                                      class="w-full rounded-xl border-slate-300 text-xs font-medium px-3.5 py-2.5 focus:ring-blue-500 focus:border-blue-500">{{ old('parent_note', optional($selectedLog)->parent_note) }}</textarea>
                        </div>

                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <label class="text-xs font-bold text-slate-700">Tanda Tangan Digital</label>
                                <button type="button" @click="clearCanvas()" class="text-[11px] font-bold text-rose-600 hover:underline">
                                    Ulangi / Hapus
                                </button>
                            </div>
                            <div class="border-2 border-dashed border-slate-300 rounded-2xl bg-slate-50 overflow-hidden touch-none">
                                <canvas x-ref="canvas" width="420" height="160" class="w-full h-40 cursor-crosshair block"
                                        @mousedown="start($event)" @mousemove="draw($event)" @mouseup="stop()" @mouseleave="stop()"
                                        @touchstart.prevent="start($event)" @touchmove.prevent="draw($event)" @touchend.prevent="stop()"></canvas>
                            </div>
                            @if($selectedLog && $selectedLog->parent_signature)
                                <div class="mt-2.5 p-2.5 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-between gap-2">
                                    <span class="text-[11px] font-bold text-emerald-700">Tanda tangan tersimpan:</span>
                                    <img src="{{ $selectedLog->parent_signature }}" alt="Tanda tangan tersimpan" class="h-10 bg-white rounded border border-emerald-200 px-2">
                                </div>
                            @endif
                        </div>

                        <button type="submit" class="rmd-btn-emerald w-full py-3 rounded-xl font-black text-sm shadow-lg shadow-emerald-600/20 flex items-center justify-center gap-2 transition">
                            <i class="ph-bold ph-signature text-lg"></i>
                            <span>Simpan Tanda Tangan &amp; Catatan</span>
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</div>

<script>
    function signaturePadApp() {
        return {
            drawing: false,
            hasDrawn: false,
            signatureData: '',
            hasExisting: {{ ($selectedLog && $selectedLog->parent_signature) ? 'true' : 'false' }},

            getPos(e) {
                const canvas = this.$refs.canvas;
                const rect = canvas.getBoundingClientRect();
                const scaleX = canvas.width / rect.width;
                const scaleY = canvas.height / rect.height;
                const clientX = e.touches ? e.touches[0].clientX : e.clientX;
                const clientY = e.touches ? e.touches[0].clientY : e.clientY;
                return {
                    x: (clientX - rect.left) * scaleX,
                    y: (clientY - rect.top) * scaleY,
                };
            },

            start(e) {
                const ctx = this.$refs.canvas.getContext('2d');
                const p = this.getPos(e);
                this.drawing = true;
                this.hasDrawn = true;
                ctx.beginPath();
                ctx.moveTo(p.x, p.y);
                ctx.lineWidth = 2.6;
                ctx.lineCap = 'round';
                ctx.strokeStyle = '#0f2a56';
            },

            draw(e) {
                if (!this.drawing) return;
                const ctx = this.$refs.canvas.getContext('2d');
                const p = this.getPos(e);
                ctx.lineTo(p.x, p.y);
                ctx.stroke();
            },

            stop() {
                this.drawing = false;
            },

            clearCanvas() {
                const canvas = this.$refs.canvas;
                canvas.getContext('2d').clearRect(0, 0, canvas.width, canvas.height);
                this.hasDrawn = false;
                this.signatureData = '';
            },

            prepareSubmit(event) {
                if (this.hasDrawn) {
                    this.signatureData = this.$refs.canvas.toDataURL('image/png');
                } else if (!this.hasExisting) {
                    event.preventDefault();
                    alert('Silakan buat tanda tangan terlebih dahulu pada kotak tanda tangan.');
                }
            },
        };
    }
</script>
@endsection
