@extends('layouts.public')

@section('title', 'Jurnal Ramadhan - ' . ($setting->hijri_label ?? '1448 H / 2027 M'))

@section('content')
<div class="min-h-[82vh] flex items-center justify-center px-4 py-12 relative">
    <div class="w-full max-w-2xl bg-white dark:bg-[#031d3d]/90 rounded-[2.5rem] border border-slate-200 dark:border-white/15 shadow-2xl overflow-hidden backdrop-blur-xl">
        {{-- Header --}}
        <div class="p-7 sm:p-9 text-white relative overflow-hidden" style="background: linear-gradient(135deg, #0f2a56 0%, #1b4a8c 60%, #1e5cb3 100%);">
            <div class="relative z-10 flex items-center justify-between gap-4">
                <div>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/15 border border-white/25 text-amber-200 text-[11px] font-black uppercase tracking-wider mb-3">
                        <i class="ph-fill ph-moon-stars"></i>
                        {{ $setting->hijri_label ?? '1448 H / 2027 M' }}
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white" style="color: #ffffff !important;">
                        Akses Langsung Jurnal Ramadhan
                    </h1>
                    <p class="text-xs sm:text-sm text-sky-100 mt-1.5" style="color: #dbeafe !important;">
                        Siswa dapat langsung mengisi Mutabaah Ramadhan tanpa harus masuk melalui Portal utama.
                    </p>
                </div>
                <div class="hidden sm:flex w-16 h-16 rounded-2xl bg-white/15 border border-white/25 items-center justify-center text-amber-200 shrink-0">
                    <i class="ph-duotone ph-mosque text-4xl"></i>
                </div>
            </div>
        </div>

        <div class="p-6 sm:p-9 space-y-6">
            @if (session('error'))
                <div class="p-4 rounded-2xl bg-rose-50 dark:bg-rose-500/15 border border-rose-200 dark:border-rose-500/30 text-rose-700 dark:text-rose-200 text-xs sm:text-sm font-bold flex items-center gap-2.5">
                    <i class="ph-fill ph-warning-circle text-lg shrink-0"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            {{-- Form Masuk Langsung Siswa --}}
            <form action="{{ route('student.login.post') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="intended_app" value="ramadan">

                <div>
                    <label for="ramadan_student_id" class="block text-xs font-black uppercase tracking-wider text-slate-600 dark:text-sky-300 mb-2">
                        Masuk Sebagai Siswa (NISN / NIS)
                    </label>
                    <div class="relative">
                        <i class="ph-bold ph-identification-card text-xl text-slate-400 absolute left-4 top-1/2 -translate-y-1/2"></i>
                        <input id="ramadan_student_id"
                               type="text"
                               name="student_id"
                               value="{{ old('student_id') }}"
                               required
                               autofocus
                               autocomplete="off"
                               placeholder="Masukkan 10 Digit NISN atau NIS..."
                               class="w-full pl-12 pr-4 py-3.5 rounded-2xl border border-slate-300 dark:border-white/15 bg-slate-50 dark:bg-[#021124] text-slate-900 dark:text-white font-bold text-sm focus:border-sky-500 focus:ring-4 focus:ring-sky-500/20 outline-none">
                    </div>
                </div>

                <button type="submit"
                        class="w-full py-3.5 px-6 rounded-2xl bg-gradient-to-r from-[#56bbf1] to-[#0284c7] hover:brightness-105 text-white font-black text-sm shadow-lg shadow-sky-500/25 transition-all flex items-center justify-center gap-2 active:scale-[0.99]">
                    <i class="ph-bold ph-sign-in text-lg"></i>
                    <span>Buka Jurnal Ramadhan Sekarang</span>
                </button>
            </form>

            {{-- Pembatas --}}
            <div class="relative flex items-center py-1">
                <div class="flex-grow border-t border-slate-200 dark:border-white/10"></div>
                <span class="shrink-0 mx-4 text-[11px] font-bold uppercase tracking-widest text-slate-400">atau</span>
                <div class="flex-grow border-t border-slate-200 dark:border-white/10"></div>
            </div>

            {{-- Akses Orang Tua & Portal --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <a href="{{ route('ramadan.parent.index') }}"
                   class="flex items-center justify-center gap-2 px-4 py-3 rounded-2xl border border-slate-200 dark:border-white/15 bg-slate-50 dark:bg-white/5 hover:bg-slate-100 dark:hover:bg-white/10 text-slate-800 dark:text-white text-xs font-bold transition-all">
                    <i class="ph-bold ph-users-three text-base text-amber-500"></i>
                    <span>Pantau &amp; TTD Orang Tua</span>
                </a>
                <a href="{{ route('portal.index') }}"
                   class="flex items-center justify-center gap-2 px-4 py-3 rounded-2xl border border-slate-200 dark:border-white/15 bg-slate-50 dark:bg-white/5 hover:bg-slate-100 dark:hover:bg-white/10 text-slate-800 dark:text-white text-xs font-bold transition-all">
                    <i class="ph-bold ph-squares-four text-base text-sky-500"></i>
                    <span>Kembali ke Portal Siswa</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
