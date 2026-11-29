<x-app-layout>
    {{-- CUSTOM STYLES DUAL THEME PORTOFOLIO --}}
    <style>
        html:not(.dark) .portfolio-tab-card {
            background-color: #ffffff !important;
            border-color: #e2e8f0 !important;
            color: #0f172a !important;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05) !important;
        }
        html:not(.dark) .portfolio-tab-card input,
        html:not(.dark) .portfolio-tab-card textarea,
        html:not(.dark) .portfolio-tab-card select {
            background-color: #f8fafc !important;
            border-color: #cbd5e1 !important;
            color: #0f172a !important;
        }
        html:not(.dark) .portfolio-tab-card input:focus,
        html:not(.dark) .portfolio-tab-card textarea:focus {
            background-color: #ffffff !important;
            border-color: #0284c7 !important;
        }
        html:not(.dark) .portfolio-item-card {
            background-color: #f8fafc !important;
            border-color: #e2e8f0 !important;
            color: #0f172a !important;
        }
        html:not(.dark) .portfolio-item-card:hover {
            background-color: #ffffff !important;
            border-color: #38bdf8 !important;
        }
        html:not(.dark) .portfolio-item-card h4 {
            color: #0f172a !important;
        }
        html:not(.dark) .portfolio-item-card p {
            color: #475569 !important;
        }
        html:not(.dark) .portfolio-empty-state {
            background-color: #f8fafc !important;
            border-color: #e2e8f0 !important;
        }
        html:not(.dark) .portfolio-empty-state p {
            color: #64748b !important;
        }
        html:not(.dark) .portfolio-divider {
            border-color: #e2e8f0 !important;
        }
        html:not(.dark) .portfolio-heading {
            color: #0f172a !important;
        }
        html:not(.dark) .portfolio-upload-box {
            background-color: #f8fafc !important;
            border-color: #cbd5e1 !important;
        }
    </style>

    <div class="py-8 sm:py-10 font-sans text-slate-800 dark:text-white bg-slate-50 dark:bg-elevate-surface min-h-screen relative overflow-hidden" 
         x-data="{ 
            // 1. TAB PERSISTENCE: Mengambil tab terakhir dari SessionStorage, default ke 'pendidikan'
            activeTab: sessionStorage.getItem('portfolioActiveTab') || 'pendidikan',
            
            editModalOpen: false,
            editType: '', 
            editData: {},
            editFormAction: '',
            
            init() {
                // Pantau perubahan activeTab, lalu simpan ke SessionStorage
                this.$watch('activeTab', value => {
                    sessionStorage.setItem('portfolioActiveTab', value);
                });
            },

            openEditModal(type, item, url) {
                this.editType = type;
                this.editData = JSON.parse(JSON.stringify(item)); 
                
                if (type === 'art' && this.editData.published_at) {
                    this.editData.published_at = this.editData.published_at.substring(0, 10);
                }
                
                this.editFormAction = url;
                this.editModalOpen = true;
                document.body.style.overflow = 'hidden';
            },
            
            closeEditModal() {
                this.editModalOpen = false;
                document.body.style.overflow = 'auto';
                setTimeout(() => { 
                    this.editData = {}; 
                    this.editType = ''; 
                    this.editFormAction = '';
                }, 300);
            },

            confirmDelete(event, message) {
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: message,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#f43f5e', 
                    cancelButtonColor: '#64748b', 
                    confirmButtonText: '<i class=\'ph-bold ph-trash\'></i> Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true, 
                    customClass: {
                        popup: 'rounded-[2rem] shadow-2xl bg-slate-900 border border-slate-700 text-white',
                        confirmButton: 'px-5 py-2.5 rounded-xl font-bold flex items-center gap-2 border border-transparent transition-all',
                        cancelButton: 'px-5 py-2.5 rounded-xl font-bold border border-transparent transition-all'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        event.target.submit(); 
                    }
                })
            }
         }">
         
        {{-- Efek Latar Belakang Halus --}}
        <div class="absolute top-0 left-0 w-full h-[400px] bg-elevate-gradient-main opacity-20 pointer-events-none -z-10 blur-3xl"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            
            {{-- HERO SECTION --}}
            @php
                $managedUser = $targetUser ?? auth()->user();
                $userRoles = is_string($managedUser->role) ? json_decode($managedUser->role, true) : $managedUser->role;
                if (!is_array($userRoles)) {
                    $userRoles = is_string($managedUser->role) ? explode(',', $managedUser->role) : [$managedUser->role];
                }
                $userRoles = array_filter(array_map('trim', $userRoles));
            @endphp
            <div class="mb-8 relative z-10">
                <x-hero-section
                    badge="PORTOFOLIO GURU & GTK"
                    badgeIcon="ph-fill ph-chart-polar"
                    showcaseIcon="ph-duotone ph-briefcase"
                    showcaseTitle="Portofolio GTK"
                    showcaseSubtitle="Karya & Rekam Jejak">
                    <x-slot:title>
                        <span class="block text-slate-100">Kelola Portofolio</span>
                        <span class="block mt-1 sm:mt-1.5 text-transparent bg-clip-text bg-gradient-to-r from-[#56bbf1] via-sky-200 to-[#38bdf8]">
                            {{ isset($targetUser) && $targetUser->id !== auth()->id() ? $targetUser->name : 'Pendidik & GTK' }}
                        </span>
                    </x-slot:title>
                    <x-slot:description>
                        Tambahkan karya, materi ajar, sertifikasi, dan rekam jejak profesional untuk ditampilkan pada direktori guru publik.
                    </x-slot:description>
                    <x-slot:chips>
                        @foreach($userRoles as $role)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border border-white/20 !text-slate-100 text-xs font-semibold" style="background-color: rgba(255, 255, 255, 0.1) !important;">
                                <i class="ph-bold ph-check-circle !text-sky-400"></i> {{ $role }}
                            </span>
                        @endforeach
                        @if(!empty($managedUser->position) && $managedUser->position !== '-')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border border-white/20 !text-slate-100 text-xs font-semibold" style="background-color: rgba(255, 255, 255, 0.1) !important;">
                                <i class="ph-bold ph-briefcase !text-emerald-400"></i> {{ $managedUser->position }}
                            </span>
                        @endif
                    </x-slot:chips>
                    <x-slot:cta>
                        <a href="{{ route('teachers.show', request('user_id') ?? auth()->id()) }}" target="_blank"
                           class="inline-flex items-center gap-2 px-5 py-3 rounded-2xl bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 !text-white font-bold text-sm shadow-lg shadow-sky-500/25 transition-all duration-300 hover:scale-[1.02] active:scale-[0.98]">
                            <i class="ph-bold ph-eye text-lg"></i>
                            <span>Lihat Profil Publik</span>
                        </a>
                    </x-slot:cta>
                    <x-slot:showcaseStats>
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-2xl border backdrop-blur-md" style="background-color: rgba(15, 23, 42, 0.75) !important; border-color: rgba(255, 255, 255, 0.2) !important;">
                            <i class="ph-fill ph-user-circle !text-sky-400 text-sm"></i>
                            <span class="text-xs font-bold !text-slate-200">Akun:</span>
                            <span class="text-xs font-black !text-white truncate max-w-[120px]">{{ $managedUser->name }}</span>
                        </div>
                    </x-slot:showcaseStats>
                </x-hero-section>
            </div>

            {{-- Toast Success --}}
            @if(session('success'))
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        Swal.mixin({
                            toast: true, position: 'top-end', showConfirmButton: false, timer: 3000, timerProgressBar: true,
                            customClass: { popup: 'rounded-2xl border border-sky-500/30 shadow-lg bg-slate-900 text-white' },
                            didOpen: (toast) => { toast.addEventListener('mouseenter', Swal.stopTimer); toast.addEventListener('mouseleave', Swal.resumeTimer); }
                        }).fire({ icon: 'success', title: '{{ session('success') }}', iconColor: '#38bdf8' });
                    });
                </script>
            @endif

            {{-- Pop-up Error Validasi --}}
            @if($errors->any())
                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({
                            icon: 'error', title: 'Gagal Menyimpan!',
                            html: `
                                <div class="text-left text-sm mt-2">
                                    <p class="text-slate-300 mb-2">Mohon perbaiki kesalahan berikut:</p>
                                    <ul class="list-disc pl-5 space-y-1">
                                        @foreach($errors->all() as $error)
                                            <li class="text-rose-400 font-bold">{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            `,
                            confirmButtonColor: '#0284c7', confirmButtonText: 'Tutup & Perbaiki', customClass: { popup: 'rounded-[2rem] shadow-2xl bg-slate-900 border border-slate-700 text-white' }
                        });
                    });
                </script>
            @endif

            {{-- MAIN PANEL CARD --}}
            <div class="bg-white dark:bg-slate-900/90 backdrop-blur-xl rounded-[2rem] border border-slate-200 dark:border-slate-700/80 shadow-xl dark:shadow-2xl flex flex-col md:flex-row min-h-[600px] relative mt-8 overflow-hidden text-slate-800 dark:text-white">
                
                {{-- SIDEBAR TABS --}}
                <div class="md:w-64 bg-slate-50/80 dark:bg-slate-950/60 border-b md:border-b-0 md:border-r border-slate-200 dark:border-slate-800/80 p-6 shrink-0 z-10">
                    <nav class="flex md:flex-col gap-2 overflow-x-auto custom-scrollbar pb-2 md:pb-0 hide-scroll-mobile">
                        <button @click="activeTab = 'pendidikan'" :class="activeTab === 'pendidikan' ? 'bg-sky-500 text-white shadow-lg shadow-sky-500/25 border-sky-400' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-200/70 dark:hover:bg-slate-800/80 hover:text-slate-900 dark:hover:text-white border border-transparent'" class="w-full text-left px-4 py-3.5 rounded-xl font-bold text-sm transition-all flex items-center gap-3 whitespace-nowrap">
                            <i class="ph-bold ph-graduation-cap text-lg"></i> Pendidikan
                        </button>
                        <button @click="activeTab = 'pengalaman'" :class="activeTab === 'pengalaman' ? 'bg-sky-500 text-white shadow-lg shadow-sky-500/25 border-sky-400' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-200/70 dark:hover:bg-slate-800/80 hover:text-slate-900 dark:hover:text-white border border-transparent'" class="w-full text-left px-4 py-3.5 rounded-xl font-bold text-sm transition-all flex items-center gap-3 whitespace-nowrap">
                            <i class="ph-bold ph-student text-lg"></i> Pengalaman
                        </button>
                        <button @click="activeTab = 'materi'" :class="activeTab === 'materi' ? 'bg-sky-500 text-white shadow-lg shadow-sky-500/25 border-sky-400' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-200/70 dark:hover:bg-slate-800/80 hover:text-slate-900 dark:hover:text-white border border-transparent'" class="w-full text-left px-4 py-3.5 rounded-xl font-bold text-sm transition-all flex items-center gap-3 whitespace-nowrap">
                            <i class="ph-bold ph-presentation-chart text-lg"></i> Materi & Media
                        </button>
                        <button @click="activeTab = 'portofolio'" :class="activeTab === 'portofolio' ? 'bg-sky-500 text-white shadow-lg shadow-sky-500/25 border-sky-400' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-200/70 dark:hover:bg-slate-800/80 hover:text-slate-900 dark:hover:text-white border border-transparent'" class="w-full text-left px-4 py-3.5 rounded-xl font-bold text-sm transition-all flex items-center gap-3 whitespace-nowrap">
                            <i class="ph-bold ph-trophy text-lg"></i> Prestasi / Galeri
                        </button>
                        <button @click="activeTab = 'artikel'" :class="activeTab === 'artikel' ? 'bg-sky-500 text-white shadow-lg shadow-sky-500/25 border-sky-400' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-200/70 dark:hover:bg-slate-800/80 hover:text-slate-900 dark:hover:text-white border border-transparent'" class="w-full text-left px-4 py-3.5 rounded-xl font-bold text-sm transition-all flex items-center gap-3 whitespace-nowrap">
                            <i class="ph-bold ph-article text-lg"></i> Artikel Tulisan
                        </button>
                    </nav>
                </div>

                {{-- KONTEN UTAMA --}}
                <div class="p-6 md:p-8 flex-1 overflow-hidden bg-transparent">

                    {{-- 1. TAB PENGALAMAN --}}
                    <div x-show="activeTab === 'pengalaman'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-200 dark:border-slate-800/80 portfolio-divider">
                            <div class="w-10 h-10 rounded-xl bg-sky-500/20 text-sky-400 border border-sky-500/30 flex items-center justify-center"><i class="ph-bold ph-student text-xl"></i></div>
                            <h3 class="text-xl font-black text-slate-800 dark:text-white portfolio-heading">Riwayat Pelatihan & Sertifikasi</h3>
                        </div>
                        
                        <form action="{{ route('portfolio.exp.store') }}" method="POST" enctype="multipart/form-data" x-data="{ isSubmitting: false }" @submit="isSubmitting = true" class="portfolio-tab-card bg-slate-800/50 backdrop-blur-md p-6 rounded-2xl border border-slate-700/80 shadow-md mb-8 grid grid-cols-1 md:grid-cols-4 gap-4">
                            @csrf
                            @if(request('user_id')) <input type="hidden" name="user_id" value="{{ request('user_id') }}"> @endif
                            <div>
                                <label class="block text-xs font-bold text-sky-600 dark:text-sky-400 uppercase tracking-wider mb-2 ml-1">Tahun</label>
                                <input type="number" name="year" value="{{ old('year') }}" placeholder="2023" class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/90 focus:bg-white dark:focus:bg-slate-900 focus:border-sky-400 focus:ring-sky-400/30 font-bold text-slate-800 dark:text-white placeholder:text-slate-400 dark:placeholder:text-slate-500 py-3 px-4 transition-all" required>
                            </div>
                            <div class="md:col-span-3">
                                <label class="block text-xs font-bold text-sky-600 dark:text-sky-400 uppercase tracking-wider mb-2 ml-1">Nama Pelatihan / Sertifikasi</label>
                                <input type="text" name="title" value="{{ old('title') }}" placeholder="Cth: Diklat Guru Penggerak..." class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/90 focus:bg-white dark:focus:bg-slate-900 focus:border-sky-400 focus:ring-sky-400/30 font-bold text-slate-800 dark:text-white placeholder:text-slate-400 dark:placeholder:text-slate-500 py-3 px-4 transition-all" required>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-sky-600 dark:text-sky-400 uppercase tracking-wider mb-2 ml-1">Penyelenggara</label>
                                <input type="text" name="organizer" value="{{ old('organizer') }}" placeholder="Cth: Kemdikbud..." class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/90 focus:bg-white dark:focus:bg-slate-900 focus:border-sky-400 focus:ring-sky-400/30 font-bold text-slate-800 dark:text-white placeholder:text-slate-400 dark:placeholder:text-slate-500 py-3 px-4 transition-all">
                            </div>
                            
                            {{-- UPLOAD SERTIFIKAT --}}
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-sky-600 dark:text-sky-400 uppercase tracking-wider mb-2 ml-1">Upload Sertifikat (PDF/Gambar)</label>
                                <input type="file" name="certificate" accept=".pdf,image/*" class="w-full text-sm text-slate-600 dark:text-slate-300 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:font-bold file:bg-sky-500/20 file:text-sky-600 dark:file:text-sky-300 hover:file:bg-sky-500/30 bg-slate-50 dark:bg-slate-900/90 rounded-xl border border-slate-200 dark:border-slate-700 transition-all cursor-pointer">
                            </div>

                            <div class="md:col-span-4 flex justify-end mt-2">
                                <button type="submit" :disabled="isSubmitting" :class="{'opacity-70 cursor-wait': isSubmitting}" class="w-full md:w-auto px-8 py-3.5 bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 text-white font-bold rounded-xl shadow-lg shadow-sky-500/25 transition-all flex justify-center items-center gap-2 active:scale-95 border border-transparent">
                                    <span x-show="!isSubmitting" class="flex items-center gap-2"><i class="ph-bold ph-plus text-lg"></i> Tambah</span>
                                    <span x-show="isSubmitting" x-cloak class="flex items-center gap-2"><i class="ph-bold ph-spinner animate-spin text-lg"></i> Loading...</span>
                                </button>
                            </div>
                        </form>

                        <div class="space-y-4">
                            @forelse($experiences ?? [] as $exp)
                                <div class="portfolio-item-card flex flex-col sm:flex-row sm:items-center justify-between p-5 bg-slate-800/60 border border-slate-700/70 rounded-2xl hover:border-sky-500/50 hover:bg-slate-800/90 transition-all duration-300 group gap-3 sm:gap-0 shadow-sm">
                                    <div class="flex items-start gap-4 pr-4">
                                        <div class="px-3 py-1.5 bg-sky-500/20 text-sky-600 dark:text-sky-300 border border-sky-500/30 rounded-lg text-xs font-black mt-1 shadow-sm">{{ $exp->year }}</div>
                                        <div>
                                            <h4 class="font-bold text-slate-900 dark:text-white text-lg group-hover:text-sky-500 dark:group-hover:text-sky-300 transition-colors">{{ $exp->title }}</h4>
                                            <p class="text-sm font-semibold text-slate-600 dark:text-slate-300 mt-0.5">{{ $exp->organizer }}</p>
                                            
                                            {{-- TOMBOL LIHAT SERTIFIKAT --}}
                                            @if($exp->certificate_path)
                                                <a href="{{ asset('storage/' . $exp->certificate_path) }}" target="_blank" class="inline-flex items-center gap-1.5 mt-3 text-xs font-bold text-sky-600 dark:text-sky-300 bg-sky-500/20 border border-sky-500/30 px-3 py-1.5 rounded-lg hover:bg-sky-500 hover:text-white transition-all shadow-sm">
                                                    <i class="ph-bold ph-certificate text-sm"></i> Lihat Sertifikat
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2 opacity-100 md:opacity-0 md:group-hover:opacity-100 transition-opacity justify-end border-t border-slate-200 dark:border-slate-700/60 sm:border-0 pt-3 sm:pt-0">
                                        <button type="button" @click="openEditModal('exp', @js($exp), '{{ route('portfolio.exp.update', ['id' => $exp->id, 'user_id' => request('user_id')]) }}')" class="w-10 h-10 flex items-center justify-center text-amber-500 dark:text-amber-300 bg-amber-500/20 border border-amber-500/30 hover:bg-amber-500 hover:text-white rounded-xl transition-all shadow-sm" title="Edit">
                                            <i class="ph-bold ph-pencil-simple text-lg"></i>
                                        </button>
                                        <form action="{{ route('portfolio.exp.destroy', ['id' => $exp->id, 'user_id' => request('user_id')]) }}" method="POST" @submit.prevent="confirmDelete($event, 'Menghapus riwayat pelatihan tidak dapat dibatalkan.')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="w-10 h-10 flex items-center justify-center text-rose-500 dark:text-rose-400 bg-rose-500/20 border border-rose-500/30 hover:bg-rose-600 hover:text-white rounded-xl transition-all shadow-sm" title="Hapus">
                                                <i class="ph-bold ph-trash text-lg"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <div class="portfolio-empty-state text-center py-12 bg-slate-900/50 rounded-[2.5rem] border-2 border-dashed border-slate-700/80">
                                    <div class="w-20 h-20 bg-sky-500/10 border border-sky-500/20 rounded-full flex items-center justify-center mx-auto mb-4 text-sky-400">
                                        <i class="ph-duotone ph-folder-dashed text-4xl"></i>
                                    </div>
                                    <p class="text-slate-600 dark:text-slate-300 text-sm font-medium">Belum ada data pengalaman ditambahkan.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    {{-- 2. TAB MATERI & MEDIA --}}
                    <div x-show="activeTab === 'materi'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-200 dark:border-slate-800/80 portfolio-divider">
                            <div class="w-10 h-10 rounded-xl bg-sky-500/20 text-sky-400 border border-sky-500/30 flex items-center justify-center"><i class="ph-bold ph-presentation-chart text-xl"></i></div>
                            <h3 class="text-xl font-black text-slate-800 dark:text-white portfolio-heading">Materi & Media Pembelajaran</h3>
                        </div>
                        
                        <form action="{{ route('portfolio.mat.store') }}" method="POST" enctype="multipart/form-data" x-data="{ isSubmitting: false, fileName: '' }" @submit="isSubmitting = true" class="portfolio-tab-card bg-slate-800/50 backdrop-blur-md p-6 rounded-2xl border border-slate-700/80 shadow-md mb-8 grid grid-cols-1 md:grid-cols-2 gap-5">
                            @csrf
                            @if(request('user_id')) <input type="hidden" name="user_id" value="{{ request('user_id') }}"> @endif
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-sky-600 dark:text-sky-400 uppercase tracking-wider mb-2 ml-1">Judul Materi</label>
                                <input type="text" name="title" value="{{ old('title') }}" class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/90 focus:bg-white dark:focus:bg-slate-900 focus:border-sky-400 focus:ring-sky-400/30 font-bold text-slate-800 dark:text-white placeholder:text-slate-400 dark:placeholder:text-slate-500 py-3 px-4 transition-all" required>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-sky-600 dark:text-sky-400 uppercase tracking-wider mb-2 ml-1">Tipe (Misal: Modul PDF, Slide PPT)</label>
                                <input type="text" name="type" value="{{ old('type') }}" class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/90 focus:bg-white dark:focus:bg-slate-900 focus:border-sky-400 focus:ring-sky-400/30 font-bold text-slate-800 dark:text-white placeholder:text-slate-400 dark:placeholder:text-slate-500 py-3 px-4 transition-all">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-sky-600 dark:text-sky-400 uppercase tracking-wider mb-2 ml-1">Link URL (Jika File di GDrive/Youtube)</label>
                                <input type="url" name="file_url" value="{{ old('file_url') }}" placeholder="https://..." class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/90 focus:bg-white dark:focus:bg-slate-900 focus:border-sky-400 focus:ring-sky-400/30 font-bold text-slate-800 dark:text-white placeholder:text-slate-400 dark:placeholder:text-slate-500 py-3 px-4 transition-all">
                            </div>
                            <div class="md:col-span-2 p-4 bg-slate-50 dark:bg-slate-900/60 border-2 border-dashed border-slate-300 dark:border-slate-700 rounded-2xl hover:border-sky-500 transition-colors portfolio-upload-box">
                                <label class="block text-xs font-bold text-sky-600 dark:text-sky-400 uppercase tracking-wider mb-2">Atau Upload File Langsung (Opsional)</label>
                                <div class="flex items-center gap-3">
                                    <input type="file" name="file" @change="fileName = $event.target.files[0].name" class="block w-full text-sm text-slate-600 dark:text-slate-300 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-sky-500/20 file:text-sky-600 dark:file:text-sky-300 hover:file:bg-sky-500/30 cursor-pointer transition-all">
                                </div>
                            </div>
                            <div class="md:col-span-2 flex justify-end mt-2">
                                <button type="submit" :disabled="isSubmitting" :class="{'opacity-70 cursor-wait': isSubmitting}" class="w-full md:w-auto px-8 py-3.5 bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 text-white font-bold rounded-xl shadow-lg shadow-sky-500/25 transition-all flex justify-center items-center gap-2 active:scale-95 border border-transparent">
                                    <span x-show="!isSubmitting" class="flex items-center gap-2"><i class="ph-bold ph-upload-simple text-lg"></i> Simpan Materi</span>
                                    <span x-show="isSubmitting" x-cloak class="flex items-center gap-2"><i class="ph-bold ph-spinner animate-spin text-lg"></i> Mengunggah...</span>
                                </button>
                            </div>
                        </form>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            @forelse($materials ?? [] as $mat)
                                <div class="portfolio-item-card flex flex-col sm:flex-row items-start gap-4 p-5 bg-slate-800/60 border border-slate-700/70 rounded-2xl hover:border-sky-500/50 hover:bg-slate-800/90 transition-all relative group shadow-sm">
                                    <div class="flex gap-4 w-full">
                                        <div class="w-14 h-14 rounded-2xl bg-white dark:bg-slate-900 flex items-center justify-center shrink-0 border border-slate-200 dark:border-slate-700 shadow-sm text-sky-500 dark:text-sky-400">
                                            <i class="{{ $mat->icon ?? 'ph-duotone ph-file-text' }} text-3xl"></i>
                                        </div>
                                        <div class="flex-1 sm:pr-14">
                                            <h4 class="font-bold text-base text-slate-900 dark:text-white line-clamp-2 leading-tight group-hover:text-sky-500 dark:group-hover:text-sky-300 transition-colors">{{ $mat->title }}</h4>
                                            <p class="text-xs font-semibold text-slate-600 dark:text-slate-300 mt-1 mb-3">{{ $mat->type }}</p>
                                            @if($mat->file_url) 
                                                <a href="{{ $mat->file_url }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-bold text-sky-600 dark:text-sky-300 bg-sky-500/20 border border-sky-500/30 shadow-sm px-3 py-1.5 rounded-lg hover:bg-sky-500 hover:text-white transition-all"><i class="ph-bold ph-link"></i> Buka Link</a>
                                            @elseif($mat->file_path)
                                                <a href="{{ asset('storage/'.$mat->file_path) }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-bold text-sky-600 dark:text-sky-300 bg-sky-500/20 border border-sky-500/30 shadow-sm px-3 py-1.5 rounded-lg hover:bg-sky-500 hover:text-white transition-all"><i class="ph-bold ph-download-simple"></i> Download</a>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="flex flex-row sm:flex-col gap-2 w-full sm:w-auto justify-end sm:absolute sm:top-5 sm:right-5 border-t sm:border-t-0 border-slate-200 dark:border-slate-700/60 pt-3 sm:pt-0 mt-2 sm:mt-0 opacity-100 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity">
                                        <button type="button" @click="openEditModal('mat', @js($mat), '{{ route('portfolio.mat.update', ['id' => $mat->id, 'user_id' => request('user_id')]) }}')" class="flex-1 sm:flex-none h-10 sm:w-10 flex items-center justify-center text-amber-500 dark:text-amber-300 bg-amber-500/20 border border-amber-500/30 hover:bg-amber-500 hover:text-white rounded-xl transition-all shadow-sm"><i class="ph-bold ph-pencil-simple text-lg"></i></button>
                                        <form action="{{ route('portfolio.mat.destroy', ['id' => $mat->id, 'user_id' => request('user_id')]) }}" method="POST" @submit.prevent="confirmDelete($event, 'File materi yang dihapus tidak dapat dikembalikan.')" class="flex-1 sm:flex-none">
                                            @csrf @method('DELETE')
                                            <button class="w-full h-10 sm:w-10 flex items-center justify-center text-rose-500 dark:text-rose-400 bg-rose-500/20 border border-rose-500/30 hover:bg-rose-600 hover:text-white rounded-xl transition-all shadow-sm"><i class="ph-bold ph-trash text-lg"></i></button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <div class="portfolio-empty-state sm:col-span-2 text-center py-12 bg-slate-900/50 rounded-[2.5rem] border-2 border-dashed border-slate-700/80">
                                    <div class="w-20 h-20 bg-sky-500/10 border border-sky-500/20 rounded-full flex items-center justify-center mx-auto mb-4 text-sky-400">
                                        <i class="ph-duotone ph-folder-dashed text-4xl"></i>
                                    </div>
                                    <p class="text-slate-600 dark:text-slate-300 text-sm font-medium">Belum ada materi/media dibagikan.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    {{-- 3. TAB PRESTASI / GALERI --}}
                    <div x-show="activeTab === 'portofolio'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-200 dark:border-slate-800/80 portfolio-divider">
                            <div class="w-10 h-10 rounded-xl bg-sky-500/20 text-sky-400 border border-sky-500/30 flex items-center justify-center"><i class="ph-bold ph-trophy text-xl"></i></div>
                            <h3 class="text-xl font-black text-slate-800 dark:text-white portfolio-heading">Galeri Portofolio & Pencapaian</h3>
                        </div>
                        
                        <form action="{{ route('portfolio.port.store') }}" method="POST" enctype="multipart/form-data" 
                              x-data="{ isSubmitting: false, imagePreviews: [] }" 
                              @submit.prevent="
                                  let fileInput = $el.querySelector('input[type=file]');
                                  let files = fileInput.files;
                                  let overSize = false;
                                  let totalSize = 0;
                                  for(let i=0; i<files.length; i++) {
                                      if(files[i].size > 2048 * 1024) overSize = true; // max 2MB/file
                                      totalSize += files[i].size;
                                  }
                                  
                                  if(overSize) {
                                      Swal.fire({ icon: 'warning', title: 'Foto Terlalu Besar', text: 'Ukuran maksimal 1 foto adalah 2MB. Silakan kompres foto Anda terlebih dahulu.', confirmButtonColor: '#0284c7', customClass: { popup: 'rounded-[2rem] shadow-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white' } });
                                      return;
                                  }
                                  if(totalSize > 8388608) { // 8MB
                                      Swal.fire({ icon: 'warning', title: 'Kapasitas Penuh', text: 'Total keseluruhan foto melebihi kapasitas memori server (8MB). Silakan kurangi jumlah foto yang diupload bersamaan.', confirmButtonColor: '#0284c7', customClass: { popup: 'rounded-[2rem] shadow-2xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white' } });
                                      return;
                                  }
                                  
                                  isSubmitting = true; 
                                  $el.submit();
                              " 
                              class="portfolio-tab-card bg-slate-800/50 backdrop-blur-md p-6 rounded-2xl border border-slate-700/80 shadow-md mb-8">
                            @csrf
                            @if(request('user_id')) <input type="hidden" name="user_id" value="{{ request('user_id') }}"> @endif
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 items-end">
                                <div class="md:col-span-2">
                                    <label class="block text-xs font-bold text-sky-600 dark:text-sky-400 uppercase tracking-wider mb-2 ml-1">Judul Kegiatan / Prestasi</label>
                                    <input type="text" name="title" value="{{ old('title') }}" class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/90 focus:bg-white dark:focus:bg-slate-900 focus:border-sky-400 focus:ring-sky-400/30 font-bold text-slate-800 dark:text-white placeholder:text-slate-400 dark:placeholder:text-slate-500 py-3 px-4 transition-all" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-sky-600 dark:text-sky-400 uppercase tracking-wider mb-2 ml-1">Tahun</label>
                                    <input type="text" name="year" value="{{ old('year') }}" class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/90 focus:bg-white dark:focus:bg-slate-900 focus:border-sky-400 focus:ring-sky-400/30 font-bold text-slate-800 dark:text-white placeholder:text-slate-400 dark:placeholder:text-slate-500 py-3 px-4 transition-all">
                                </div>
                                <div class="md:col-span-3 p-5 bg-slate-50 dark:bg-slate-900/60 border-2 border-dashed border-slate-300 dark:border-slate-700 rounded-2xl flex flex-col md:flex-row gap-5 items-center justify-between hover:border-sky-500 transition-colors portfolio-upload-box">
                                    <div class="flex-1 w-full">
                                        <label class="block text-xs font-bold text-sky-600 dark:text-sky-400 uppercase tracking-wider mb-2">Upload Foto Dokumentasi (Bisa Pilih Lebih Dari Satu)</label>
                                        <input type="file" name="images[]" accept="image/*" multiple @change="imagePreviews = Array.from($event.target.files).map(file => URL.createObjectURL(file))" class="w-full text-sm text-slate-600 dark:text-slate-300 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:font-bold file:bg-sky-500/20 file:text-sky-600 dark:file:text-sky-300 cursor-pointer transition-all" required>
                                    </div>
                                    
                                    {{-- Area Preview Multiple --}}
                                    <template x-if="imagePreviews.length > 0">
                                        <div class="flex gap-2 overflow-x-auto max-w-[200px] custom-scrollbar">
                                            <template x-for="img in imagePreviews">
                                                <div class="w-16 h-16 rounded-xl overflow-hidden border border-slate-300 dark:border-slate-700 shrink-0 shadow-sm">
                                                    <img :src="img" class="w-full h-full object-cover">
                                                </div>
                                            </template>
                                        </div>
                                    </template>

                                    <button type="submit" :disabled="isSubmitting" :class="{'opacity-70 cursor-wait': isSubmitting}" class="px-8 py-3.5 bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 text-white font-bold rounded-xl shadow-lg shadow-sky-500/25 transition-all shrink-0 w-full md:w-auto flex justify-center items-center gap-2 active:scale-95 border border-transparent">
                                        <span x-show="!isSubmitting" class="flex items-center gap-2"><i class="ph-bold ph-upload-simple text-lg"></i> Simpan</span>
                                        <span x-show="isSubmitting" x-cloak class="flex items-center gap-2"><i class="ph-bold ph-spinner animate-spin text-lg"></i> Uploading...</span>
                                    </button>
                                </div>
                            </div>
                        </form>

                        <div class="grid grid-cols-2 md:grid-cols-3 gap-5">
                            @forelse($portfolios ?? [] as $port)
                                @php
                                    $images = json_decode($port->image_path, true);
                                    if (!is_array($images)) {
                                        $images = $port->image_path ? [$port->image_path] : [];
                                    }
                                    $port->images_array = $images;
                                @endphp
                                <div class="portfolio-item-card relative group rounded-2xl overflow-hidden border border-slate-200 dark:border-slate-700/70 shadow-sm hover:shadow-2xl hover:border-sky-500/50 transition-all duration-300 bg-white dark:bg-slate-900">
                                    <div class="aspect-square bg-slate-100 dark:bg-slate-950 relative overflow-hidden">
                                        @if(count($images) > 0)
                                            <img src="{{ asset('storage/' . $images[0]) }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                            @if(count($images) > 1)
                                                <div class="absolute top-3 left-3 bg-slate-900/80 backdrop-blur-md text-white text-[10px] font-black px-2.5 py-1 rounded-lg flex items-center gap-1.5 shadow-sm border border-slate-700/60">
                                                    <i class="ph-bold ph-images"></i> +{{ count($images) - 1 }} Foto
                                                </div>
                                            @endif
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-slate-400">
                                                <i class="ph-duotone ph-image text-5xl"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/60 to-transparent opacity-100 md:opacity-0 md:group-hover:opacity-100 transition-opacity duration-300 flex flex-col justify-between p-5">
                                        <div class="flex justify-end gap-2">
                                            <button type="button" @click="openEditModal('port', @js($port), '{{ route('portfolio.port.update', ['id' => $port->id, 'user_id' => request('user_id')]) }}')" class="w-10 h-10 bg-slate-900/80 backdrop-blur-md border border-slate-700 text-amber-300 hover:bg-amber-500 hover:text-white transition-all flex items-center justify-center shadow-sm rounded-xl"><i class="ph-bold ph-pencil-simple text-lg"></i></button>
                                            <form action="{{ route('portfolio.port.destroy', ['id' => $port->id, 'user_id' => request('user_id')]) }}" method="POST" @submit.prevent="confirmDelete($event, 'Foto galeri yang dihapus tidak dapat dikembalikan.')">
                                                @csrf @method('DELETE')
                                                <button class="w-10 h-10 bg-slate-900/80 backdrop-blur-md border border-slate-700 text-rose-400 hover:bg-rose-600 hover:text-white transition-all flex items-center justify-center shadow-sm rounded-xl"><i class="ph-bold ph-trash text-lg"></i></button>
                                            </form>
                                        </div>
                                        <div>
                                            <span class="inline-block px-2.5 py-1 bg-sky-500 text-white text-[10px] font-black rounded-lg mb-2 shadow-sm">{{ $port->year }}</span>
                                            <h4 class="text-white font-bold text-base leading-tight line-clamp-2">{{ $port->title }}</h4>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="portfolio-empty-state col-span-2 md:col-span-3 text-center py-12 bg-slate-900/50 rounded-[2.5rem] border-2 border-dashed border-slate-700/80">
                                    <div class="w-20 h-20 bg-sky-500/10 border border-sky-500/20 rounded-full flex items-center justify-center mx-auto mb-4 text-sky-400">
                                        <i class="ph-duotone ph-folder-dashed text-4xl"></i>
                                    </div>
                                    <p class="text-slate-600 dark:text-slate-300 text-sm font-medium">Belum ada foto galeri.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    {{-- 4. TAB ARTIKEL --}}
                    <div x-show="activeTab === 'artikel'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-200 dark:border-slate-800/80 portfolio-divider">
                            <div class="w-10 h-10 rounded-xl bg-sky-500/20 text-sky-400 border border-sky-500/30 flex items-center justify-center"><i class="ph-bold ph-article text-xl"></i></div>
                            <h3 class="text-xl font-black text-slate-800 dark:text-white portfolio-heading">Artikel & Tulisan Terpublikasi</h3>
                        </div>
                        
                        <form action="{{ route('portfolio.art.store') }}" method="POST" enctype="multipart/form-data" x-data="{ isSubmitting: false, imagePreview: null }" @submit="isSubmitting = true" class="portfolio-tab-card bg-slate-800/50 backdrop-blur-md p-6 rounded-2xl border border-slate-700/80 shadow-md mb-8 grid grid-cols-1 md:grid-cols-2 gap-5">
                            @csrf
                            @if(request('user_id')) <input type="hidden" name="user_id" value="{{ request('user_id') }}"> @endif
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-sky-600 dark:text-sky-400 uppercase tracking-wider mb-2 ml-1">Judul Artikel / Opini</label>
                                <input type="text" name="title" value="{{ old('title') }}" class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/90 focus:bg-white dark:focus:bg-slate-900 focus:border-sky-400 focus:ring-sky-400/30 font-bold text-slate-800 dark:text-white placeholder:text-slate-400 dark:placeholder:text-slate-500 py-3 px-4 transition-all" required>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-sky-600 dark:text-sky-400 uppercase tracking-wider mb-2 ml-1">Kategori Topik</label>
                                <input type="text" name="category" value="{{ old('category') }}" placeholder="Pendidikan, Opini..." class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/90 focus:bg-white dark:focus:bg-slate-900 focus:border-sky-400 focus:ring-sky-400/30 font-bold text-slate-800 dark:text-white placeholder:text-slate-400 dark:placeholder:text-slate-500 py-3 px-4 transition-all">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-sky-600 dark:text-sky-400 uppercase tracking-wider mb-2 ml-1">Tanggal Publikasi</label>
                                <input type="date" name="published_at" value="{{ old('published_at') }}" class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/90 focus:bg-white dark:focus:bg-slate-900 focus:border-sky-400 focus:ring-sky-400/30 font-bold text-slate-800 dark:text-white py-3 px-4 transition-all text-sm">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-sky-600 dark:text-sky-400 uppercase tracking-wider mb-2 ml-1">Ringkasan / Excerpt</label>
                                <textarea name="excerpt" rows="2" class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/90 focus:bg-white dark:focus:bg-slate-900 focus:border-sky-400 focus:ring-sky-400/30 font-medium text-slate-800 dark:text-white placeholder:text-slate-400 dark:placeholder:text-slate-500 py-3 px-4 transition-all">{{ old('excerpt') }}</textarea>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-sky-600 dark:text-sky-400 uppercase tracking-wider mb-2 ml-1">Link URL Artikel Asli (Opsional)</label>
                                <input type="url" name="url" value="{{ old('url') }}" placeholder="https://..." class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/90 focus:bg-white dark:focus:bg-slate-900 focus:border-sky-400 focus:ring-sky-400/30 font-bold text-slate-800 dark:text-white placeholder:text-slate-400 dark:placeholder:text-slate-500 py-3 px-4 transition-all">
                            </div>
                            
                            <div class="flex items-center gap-4">
                                <div class="flex-1">
                                    <label class="block text-xs font-bold text-sky-600 dark:text-sky-400 uppercase tracking-wider mb-2 ml-1">Thumbnail Cover (Opsional)</label>
                                    <input type="file" name="image" accept="image/*" @change="imagePreview = URL.createObjectURL($event.target.files[0])" class="block w-full text-sm text-slate-600 dark:text-slate-300 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:font-bold file:bg-sky-500/20 file:text-sky-600 dark:file:text-sky-300 hover:file:bg-sky-500/30 transition-all bg-white dark:bg-slate-900/90 rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden">
                                </div>
                                <template x-if="imagePreview">
                                    <img :src="imagePreview" class="w-16 h-16 rounded-xl object-cover border border-slate-300 dark:border-slate-700 mt-6 shadow-sm">
                                </template>
                            </div>

                            <div class="md:col-span-2 flex justify-end mt-4">
                                <button type="submit" :disabled="isSubmitting" :class="{'opacity-70 cursor-wait': isSubmitting}" class="w-full md:w-auto px-8 py-3.5 bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 text-white font-bold rounded-xl shadow-lg shadow-sky-500/25 transition-all flex justify-center items-center gap-2 active:scale-95 border border-transparent">
                                    <span x-show="!isSubmitting" class="flex items-center gap-2"><i class="ph-bold ph-floppy-disk text-lg"></i> Simpan Artikel</span>
                                    <span x-show="isSubmitting" x-cloak class="flex items-center gap-2"><i class="ph-bold ph-spinner animate-spin text-lg"></i> Menyimpan...</span>
                                </button>
                            </div>
                        </form>

                        <div class="space-y-5">
                            @forelse($articles ?? [] as $art)
                                <div class="portfolio-item-card flex flex-col sm:flex-row items-stretch gap-5 p-5 bg-slate-800/60 border border-slate-700/70 rounded-2xl relative group hover:border-sky-500/50 hover:bg-slate-800/90 transition-all shadow-sm">
                                    <div class="flex gap-5 w-full">
                                        @if($art->image_path)
                                            <div class="w-28 h-28 rounded-2xl overflow-hidden shrink-0 bg-slate-100 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 shadow-sm">
                                                <img src="{{ asset('storage/' . $art->image_path) }}" class="w-full h-full object-cover">
                                            </div>
                                        @endif
                                        <div class="flex-1 py-1 sm:pr-16">
                                            <span class="inline-block px-2.5 py-1 bg-sky-500/20 border border-sky-500/30 text-sky-600 dark:text-sky-300 text-[10px] font-black rounded-lg uppercase tracking-wider mb-2 shadow-sm">{{ $art->category ?? 'Umum' }}</span>
                                            <h4 class="font-bold text-slate-900 dark:text-white text-lg leading-tight group-hover:text-sky-500 dark:group-hover:text-sky-300 transition-colors">{{ $art->title }}</h4>
                                            <p class="text-sm font-medium text-slate-600 dark:text-slate-300 mt-2 line-clamp-2">{{ $art->excerpt }}</p>
                                            @if($art->url) 
                                                <a href="{{ $art->url }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs font-bold text-sky-600 dark:text-sky-300 hover:text-sky-800 dark:hover:text-white mt-3 transition-colors"><i class="ph-bold ph-link"></i> Baca di Web Asli</a> 
                                            @endif
                                        </div>
                                    </div>
                                    <div class="flex flex-row sm:flex-col gap-2 justify-end sm:absolute sm:top-5 sm:right-5 border-t sm:border-t-0 border-slate-200 dark:border-slate-700/60 pt-3 sm:pt-0 opacity-100 sm:opacity-0 sm:group-hover:opacity-100 transition-opacity">
                                        <button type="button" @click="openEditModal('art', @js($art), '{{ route('portfolio.art.update', ['id' => $art->id, 'user_id' => request('user_id')]) }}')" class="flex-1 sm:flex-none h-10 sm:w-10 flex items-center justify-center text-amber-500 dark:text-amber-300 bg-amber-500/20 border border-amber-500/30 hover:bg-amber-500 hover:text-white rounded-xl transition-all shadow-sm"><i class="ph-bold ph-pencil-simple text-lg"></i></button>
                                        <form action="{{ route('portfolio.art.destroy', ['id' => $art->id, 'user_id' => request('user_id')]) }}" method="POST" @submit.prevent="confirmDelete($event, 'Menghapus data artikel tidak dapat dibatalkan.')" class="flex-1 sm:flex-none">
                                            @csrf @method('DELETE')
                                            <button class="w-full h-10 sm:w-10 flex items-center justify-center text-rose-500 dark:text-rose-400 bg-rose-500/20 border border-rose-500/30 hover:bg-rose-600 hover:text-white rounded-xl transition-all shadow-sm"><i class="ph-bold ph-trash text-lg"></i></button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <div class="portfolio-empty-state text-center py-12 bg-slate-900/50 rounded-[2.5rem] border-2 border-dashed border-slate-700/80">
                                    <div class="w-20 h-20 bg-sky-500/10 border border-sky-500/20 rounded-full flex items-center justify-center mx-auto mb-4 text-sky-400">
                                        <i class="ph-duotone ph-folder-dashed text-4xl"></i>
                                    </div>
                                    <p class="text-slate-600 dark:text-slate-300 text-sm font-medium">Belum ada tulisan artikel.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    {{-- 5. TAB PENDIDIKAN --}}
                    <div x-show="activeTab === 'pendidikan'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
                        <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-200 dark:border-slate-800/80 portfolio-divider">
                            <div class="w-10 h-10 rounded-xl bg-sky-500/20 text-sky-400 border border-sky-500/30 flex items-center justify-center"><i class="ph-bold ph-graduation-cap text-xl"></i></div>
                            <h3 class="text-xl font-black text-slate-800 dark:text-white portfolio-heading">Riwayat Pendidikan Formal</h3>
                        </div>
                        
                        <form action="{{ route('portfolio.edu.store') }}" method="POST" x-data="{ isSubmitting: false }" @submit="isSubmitting = true" class="portfolio-tab-card bg-slate-800/50 backdrop-blur-md p-6 rounded-2xl border border-slate-700/80 shadow-md mb-8 grid grid-cols-1 md:grid-cols-4 gap-4">
                            @csrf
                            @if(request('user_id')) <input type="hidden" name="user_id" value="{{ request('user_id') }}"> @endif
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-sky-600 dark:text-sky-400 uppercase tracking-wider mb-2 ml-1">Nama Institusi / Universitas</label>
                                <input type="text" name="institution" value="{{ old('institution') }}" placeholder="Cth: Universitas Pendidikan..." class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/90 focus:bg-white dark:focus:bg-slate-900 focus:border-sky-400 focus:ring-sky-400/30 font-bold text-slate-800 dark:text-white placeholder:text-slate-400 dark:placeholder:text-slate-500 py-3 px-4 transition-all" required>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-sky-600 dark:text-sky-400 uppercase tracking-wider mb-2 ml-1">Gelar / Jurusan</label>
                                <input type="text" name="degree" value="{{ old('degree') }}" placeholder="Cth: S1 Pendidikan Matematika" class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/90 focus:bg-white dark:focus:bg-slate-900 focus:border-sky-400 focus:ring-sky-400/30 font-bold text-slate-800 dark:text-white placeholder:text-slate-400 dark:placeholder:text-slate-500 py-3 px-4 transition-all">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-sky-600 dark:text-sky-400 uppercase tracking-wider mb-2 ml-1">Tahun Masuk</label>
                                <input type="number" name="start_year" value="{{ old('start_year') }}" placeholder="Cth: 2010" class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/90 focus:bg-white dark:focus:bg-slate-900 focus:border-sky-400 focus:ring-sky-400/30 font-bold text-slate-800 dark:text-white placeholder:text-slate-400 dark:placeholder:text-slate-500 py-3 px-4 transition-all">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-sky-600 dark:text-sky-400 uppercase tracking-wider mb-2 ml-1">Tahun Lulus</label>
                                <input type="number" name="end_year" value="{{ old('end_year') }}" placeholder="Cth: 2014" class="w-full rounded-xl border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900/90 focus:bg-white dark:focus:bg-slate-900 focus:border-sky-400 focus:ring-sky-400/30 font-bold text-slate-800 dark:text-white placeholder:text-slate-400 dark:placeholder:text-slate-500 py-3 px-4 transition-all">
                            </div>
                            <div class="md:col-span-2 flex items-end justify-end mt-2">
                                <button type="submit" :disabled="isSubmitting" :class="{'opacity-70 cursor-wait': isSubmitting}" class="w-full md:w-auto px-8 py-3.5 bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 text-white font-bold rounded-xl shadow-lg shadow-sky-500/25 transition-all flex justify-center items-center gap-2 active:scale-95 border border-transparent">
                                    <span x-show="!isSubmitting" class="flex items-center gap-2"><i class="ph-bold ph-plus text-lg"></i> Tambah Riwayat</span>
                                    <span x-show="isSubmitting" x-cloak class="flex items-center gap-2"><i class="ph-bold ph-spinner animate-spin text-lg"></i> Menyimpan...</span>
                                </button>
                            </div>
                        </form>

                        <div class="space-y-4">
                            @forelse($educations ?? [] as $edu)
                                <div class="portfolio-item-card flex flex-col sm:flex-row sm:items-center justify-between p-5 bg-slate-800/60 border border-slate-700/70 rounded-2xl hover:border-sky-500/50 hover:bg-slate-800/90 transition-all duration-300 group gap-3 sm:gap-0 shadow-sm">
                                    <div class="flex items-start gap-4 pr-4">
                                        <div class="px-3 py-1.5 bg-sky-500/20 text-sky-600 dark:text-sky-300 border border-sky-500/30 rounded-lg text-xs font-black mt-1 shadow-sm">{{ $edu->start_year ?? '-' }} - {{ $edu->end_year ?? 'Skrg' }}</div>
                                        <div>
                                            <h4 class="font-bold text-lg text-slate-900 dark:text-white group-hover:text-sky-500 dark:group-hover:text-sky-300 transition-colors">{{ $edu->institution }}</h4>
                                            <p class="text-sm font-semibold text-slate-600 dark:text-slate-300 mt-0.5">{{ $edu->degree }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2 opacity-100 md:opacity-0 md:group-hover:opacity-100 transition-opacity justify-end border-t border-slate-200 dark:border-slate-700/60 sm:border-0 pt-3 sm:pt-0">
                                        <button type="button" @click="openEditModal('edu', @js($edu), '{{ route('portfolio.edu.update', ['id' => $edu->id, 'user_id' => request('user_id')]) }}')" class="w-10 h-10 flex items-center justify-center text-amber-500 dark:text-amber-300 bg-amber-500/20 border border-amber-500/30 hover:bg-amber-500 hover:text-white rounded-xl transition-all shadow-sm" title="Edit"><i class="ph-bold ph-pencil-simple text-lg"></i></button>
                                        <form action="{{ route('portfolio.edu.destroy', ['id' => $edu->id, 'user_id' => request('user_id')]) }}" method="POST" @submit.prevent="confirmDelete($event, 'Apakah Anda ingin menghapus riwayat pendidikan ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="w-10 h-10 flex items-center justify-center text-rose-500 dark:text-rose-400 bg-rose-500/20 border border-rose-500/30 hover:bg-rose-600 hover:text-white rounded-xl transition-all shadow-sm" title="Hapus"><i class="ph-bold ph-trash text-lg"></i></button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <div class="portfolio-empty-state text-center py-12 bg-slate-900/50 rounded-[2.5rem] border-2 border-dashed border-slate-700/80">
                                    <div class="w-20 h-20 bg-sky-500/10 border border-sky-500/20 rounded-full flex items-center justify-center mx-auto mb-4 text-sky-400">
                                        <i class="ph-duotone ph-folder-dashed text-4xl"></i>
                                    </div>
                                    <p class="text-slate-600 dark:text-slate-300 text-sm font-medium">Belum ada riwayat pendidikan ditambahkan.</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                </div>
            </div>
            
            {{-- ========================================== --}}
            {{-- MODAL EDIT DINAMIS (GLOBAL UNTUK SEMUA TAB) --}}
            {{-- ========================================== --}}
            <div x-show="editModalOpen" x-cloak class="fixed inset-0 z-[60] flex items-center justify-center p-4 sm:p-6">
                <!-- Backdrop -->
                <div x-show="editModalOpen" 
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                     class="fixed inset-0 bg-slate-950/80 backdrop-blur-md" @click="closeEditModal()"></div>

                <!-- Modal Panel -->
                <div x-show="editModalOpen" 
                     x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     class="relative bg-slate-900 border border-slate-700/80 rounded-[2rem] shadow-2xl w-full max-w-2xl flex flex-col max-h-[90vh] overflow-hidden text-white" 
                     @click.away="closeEditModal()">
                     
                    <!-- Modal Header -->
                    <div class="px-6 py-5 border-b border-slate-800 flex items-center justify-between bg-slate-800/80 shrink-0">
                        <h3 class="text-xl font-black text-white flex items-center gap-3">
                            <div class="flex items-center justify-center w-10 h-10 bg-sky-500/20 rounded-xl text-sky-400 border border-sky-500/30">
                                <i class="ph-bold ph-pencil-simple text-xl"></i>
                            </div> 
                            Edit Data
                        </h3>
                        <button @click="closeEditModal()" type="button" class="text-slate-400 hover:text-white bg-slate-800 hover:bg-slate-700 p-2 rounded-full transition-colors">
                            <i class="ph-bold ph-x text-lg"></i>
                        </button>
                    </div>

                     <!-- Modal Body / Form -->
                    <form :action="editFormAction" method="POST" enctype="multipart/form-data" class="p-6 md:p-8 overflow-y-auto custom-scrollbar flex-1" 
                          x-data="{ isModalSubmitting: false, editImagePreview: null, editImagePreviews: [] }" 
                          @submit.prevent="
                              let fileInputs = $el.querySelectorAll('input[type=file]');
                              let overSize = false;
                              let totalSize = 0;
                              fileInputs.forEach(input => {
                                  let files = input.files;
                                  for(let i=0; i<files.length; i++) {
                                      if(files[i].size > 2048 * 1024) overSize = true; // max 2MB
                                      totalSize += files[i].size;
                                  }
                              });
                              if(overSize) {
                                  Swal.fire({ icon: 'warning', title: 'File Terlalu Besar', text: 'Ukuran maksimal per file adalah 2MB.', confirmButtonColor: '#0284c7', customClass: { popup: 'rounded-[2rem] shadow-2xl bg-slate-900 border border-slate-700 text-white' } });
                                  return;
                              }
                              if(totalSize > 8388608) { // 8MB
                                  Swal.fire({ icon: 'warning', title: 'Kapasitas Penuh', text: 'Total file melampaui batas server (8MB).', confirmButtonColor: '#0284c7', customClass: { popup: 'rounded-[2rem] shadow-2xl bg-slate-900 border border-slate-700 text-white' } });
                                  return;
                              }
                              isModalSubmitting = true; 
                              $el.submit();
                          ">
                        @csrf
                        @method('PUT')
                        @if(request('user_id')) <input type="hidden" name="user_id" value="{{ request('user_id') }}"> @endif

                        <!-- Form Edit: Pengalaman (exp) -->
                        <template x-if="editType === 'exp'">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-xs font-bold text-sky-400 uppercase tracking-wider mb-2">Tahun</label>
                                    <input type="number" name="year" x-model="editData.year" class="w-full rounded-xl border-slate-700 bg-slate-950 text-white font-bold py-3.5 px-5 transition-all focus:border-sky-400 focus:ring-sky-400/30" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-sky-400 uppercase tracking-wider mb-2">Nama Pelatihan / Sertifikasi</label>
                                    <input type="text" name="title" x-model="editData.title" class="w-full rounded-xl border-slate-700 bg-slate-950 text-white font-bold py-3.5 px-5 transition-all focus:border-sky-400 focus:ring-sky-400/30" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-sky-400 uppercase tracking-wider mb-2">Penyelenggara</label>
                                    <input type="text" name="organizer" x-model="editData.organizer" class="w-full rounded-xl border-slate-700 bg-slate-950 text-white font-bold py-3.5 px-5 transition-all focus:border-sky-400 focus:ring-sky-400/30">
                                </div>
                                
                                {{-- Upload Sertifikat di Modal Edit --}}
                                <div class="p-4 bg-slate-800/60 border border-slate-700 rounded-2xl">
                                    <label class="block text-xs font-bold text-sky-400 uppercase tracking-wider mb-1">Ganti Sertifikat (Opsional)</label>
                                    <p class="text-xs text-slate-400 mb-3">Biarkan kosong jika tidak ingin mengubah sertifikat.</p>
                                    <input type="file" name="certificate" accept=".pdf,image/*" class="block w-full text-sm text-slate-300 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:font-bold file:bg-sky-500/20 file:text-sky-300 hover:file:bg-sky-500/30 transition-all bg-slate-950 rounded-xl border border-slate-700">
                                    
                                    <template x-if="editData.certificate_path">
                                        <a :href="'{{ asset('storage') }}/' + editData.certificate_path" target="_blank" class="inline-flex items-center gap-1.5 mt-3 text-xs font-bold text-sky-400 hover:text-white transition-colors">
                                            <i class="ph-bold ph-link text-base"></i> Lihat Sertifikat Saat Ini
                                        </a>
                                    </template>
                                </div>
                            </div>
                        </template>

                        <!-- Form Edit: Materi (mat) -->
                        <template x-if="editType === 'mat'">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-xs font-bold text-sky-400 uppercase tracking-wider mb-2">Judul Materi</label>
                                    <input type="text" name="title" x-model="editData.title" class="w-full rounded-xl border-slate-700 bg-slate-950 text-white font-bold py-3.5 px-5 transition-all focus:border-sky-400 focus:ring-sky-400/30" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-sky-400 uppercase tracking-wider mb-2">Tipe</label>
                                    <input type="text" name="type" x-model="editData.type" class="w-full rounded-xl border-slate-700 bg-slate-950 text-white font-bold py-3.5 px-5 transition-all focus:border-sky-400 focus:ring-sky-400/30">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-sky-400 uppercase tracking-wider mb-2">Link URL</label>
                                    <input type="url" name="file_url" x-model="editData.file_url" class="w-full rounded-xl border-slate-700 bg-slate-950 text-white font-bold py-3.5 px-5 transition-all focus:border-sky-400 focus:ring-sky-400/30">
                                </div>
                                <div class="p-4 bg-slate-800/60 border border-slate-700 rounded-2xl">
                                    <label class="block text-xs font-bold text-sky-400 uppercase tracking-wider mb-1">Ganti File (Opsional)</label>
                                    <p class="text-xs text-slate-400 mb-3">Biarkan kosong jika tidak ingin mengubah file.</p>
                                    <input type="file" name="file" class="block w-full text-sm text-slate-300 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:font-bold file:bg-sky-500/20 file:text-sky-300 hover:file:bg-sky-500/30 transition-all bg-slate-950 rounded-xl border border-slate-700">
                                </div>
                            </div>
                        </template>

                       <!-- Form Edit: Portofolio/Galeri (port) -->
                        <template x-if="editType === 'port'">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-xs font-bold text-sky-400 uppercase tracking-wider mb-2">Judul Kegiatan</label>
                                    <input type="text" name="title" x-model="editData.title" class="w-full rounded-xl border-slate-700 bg-slate-950 text-white font-bold py-3.5 px-5 transition-all focus:border-sky-400 focus:ring-sky-400/30" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-sky-400 uppercase tracking-wider mb-2">Tahun</label>
                                    <input type="text" name="year" x-model="editData.year" class="w-full rounded-xl border-slate-700 bg-slate-950 text-white font-bold py-3.5 px-5 transition-all focus:border-sky-400 focus:ring-sky-400/30">
                                </div>
                                <div class="p-4 bg-slate-800/60 border border-slate-700 rounded-2xl flex flex-col gap-3">
                                    <div class="flex-1">
                                        <label class="block text-xs font-bold text-sky-400 uppercase tracking-wider mb-1">Ganti Foto (Opsional, Bisa Lebih Dari Satu)</label>
                                        <p class="text-xs text-slate-400 mb-3">Pilih beberapa foto sekaligus. Biarkan kosong jika tidak ingin mengubah foto lama.</p>
                                        <input type="file" name="images[]" multiple accept="image/*" @change="editImagePreviews = Array.from($event.target.files).map(file => URL.createObjectURL(file))" class="block w-full text-sm text-slate-300 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:font-bold file:bg-sky-500/20 file:text-sky-300 hover:file:bg-sky-500/30 transition-all bg-slate-950 rounded-xl border border-slate-700">
                                    </div>
                                    
                                    <!-- Preview Foto Baru -->
                                    <template x-if="editImagePreviews.length > 0">
                                        <div class="flex gap-3 overflow-x-auto custom-scrollbar pb-2 mt-2">
                                            <template x-for="img in editImagePreviews">
                                                <img :src="img" class="w-20 h-20 rounded-xl object-cover border border-slate-700 shrink-0 shadow-sm">
                                            </template>
                                        </div>
                                    </template>

                                    <!-- Preview Foto Lama -->
                                    <template x-if="editImagePreviews.length === 0 && editData.images_array && editData.images_array.length > 0">
                                        <div class="flex gap-3 overflow-x-auto custom-scrollbar pb-2 mt-2">
                                            <template x-for="img in editData.images_array">
                                                <img :src="'{{ asset('storage') }}/' + img" class="w-20 h-20 rounded-xl object-cover border border-slate-700 shrink-0 shadow-sm">
                                            </template>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>
                        
                        <!-- Form Edit: Artikel (art) -->
                        <template x-if="editType === 'art'">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-xs font-bold text-sky-400 uppercase tracking-wider mb-2">Judul Artikel</label>
                                    <input type="text" name="title" x-model="editData.title" class="w-full rounded-xl border-slate-700 bg-slate-950 text-white font-bold py-3.5 px-5 transition-all focus:border-sky-400 focus:ring-sky-400/30" required>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-sky-400 uppercase tracking-wider mb-2">Kategori</label>
                                        <input type="text" name="category" x-model="editData.category" class="w-full rounded-xl border-slate-700 bg-slate-950 text-white font-bold py-3.5 px-5 transition-all focus:border-sky-400 focus:ring-sky-400/30">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-sky-400 uppercase tracking-wider mb-2">Tanggal Publikasi</label>
                                        <input type="date" name="published_at" x-model="editData.published_at" class="w-full rounded-xl border-slate-700 bg-slate-950 text-white font-bold py-3.5 px-5 transition-all text-sm focus:border-sky-400 focus:ring-sky-400/30">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-sky-400 uppercase tracking-wider mb-2">Ringkasan</label>
                                    <textarea name="excerpt" x-model="editData.excerpt" rows="2" class="w-full rounded-xl border-slate-700 bg-slate-950 text-white font-medium py-3.5 px-5 transition-all focus:border-sky-400 focus:ring-sky-400/30"></textarea>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-sky-400 uppercase tracking-wider mb-2">Link URL Artikel</label>
                                    <input type="url" name="url" x-model="editData.url" class="w-full rounded-xl border-slate-700 bg-slate-950 text-white font-bold py-3.5 px-5 transition-all focus:border-sky-400 focus:ring-sky-400/30">
                                </div>
                                <div class="p-4 bg-slate-800/60 border border-slate-700 rounded-2xl flex flex-col sm:flex-row items-center gap-4">
                                    <div class="flex-1 w-full">
                                        <label class="block text-xs font-bold text-sky-400 uppercase tracking-wider mb-1">Ganti Thumbnail (Opsional)</label>
                                        <p class="text-xs text-slate-400 mb-3">Biarkan kosong jika tidak ingin mengubah thumbnail.</p>
                                        <input type="file" name="image" accept="image/*" @change="editImagePreview = URL.createObjectURL($event.target.files[0])" class="block w-full text-sm text-slate-300 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:font-bold file:bg-sky-500/20 file:text-sky-300 hover:file:bg-sky-500/30 transition-all bg-slate-950 rounded-xl border border-slate-700">
                                    </div>
                                    <template x-if="editImagePreview">
                                        <img :src="editImagePreview" class="w-20 h-20 rounded-xl object-cover border border-slate-700 shadow-sm shrink-0">
                                    </template>
                                </div>
                            </div>
                        </template>

                        <!-- Form Edit: Pendidikan (edu) -->
                        <template x-if="editType === 'edu'">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-xs font-bold text-sky-400 uppercase tracking-wider mb-2">Nama Institusi</label>
                                    <input type="text" name="institution" x-model="editData.institution" class="w-full rounded-xl border-slate-700 bg-slate-950 text-white font-bold py-3.5 px-5 transition-all focus:border-sky-400 focus:ring-sky-400/30" required>
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-sky-400 uppercase tracking-wider mb-2">Gelar / Jurusan</label>
                                    <input type="text" name="degree" x-model="editData.degree" class="w-full rounded-xl border-slate-700 bg-slate-950 text-white font-bold py-3.5 px-5 transition-all focus:border-sky-400 focus:ring-sky-400/30">
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-sky-400 uppercase tracking-wider mb-2">Tahun Masuk</label>
                                        <input type="number" name="start_year" x-model="editData.start_year" class="w-full rounded-xl border-slate-700 bg-slate-950 text-white font-bold py-3.5 px-5 transition-all focus:border-sky-400 focus:ring-sky-400/30">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-sky-400 uppercase tracking-wider mb-2">Tahun Lulus</label>
                                        <input type="number" name="end_year" x-model="editData.end_year" class="w-full rounded-xl border-slate-700 bg-slate-950 text-white font-bold py-3.5 px-5 transition-all focus:border-sky-400 focus:ring-sky-400/30">
                                    </div>
                                </div>
                            </div>
                        </template>

                        <!-- Submit Button -->
                        <div class="mt-8 pt-6 border-t border-slate-800 flex justify-end gap-3 shrink-0">
                            <button type="button" @click="closeEditModal()" class="px-6 py-3.5 rounded-xl font-bold text-slate-300 bg-slate-800 hover:bg-slate-700 border border-slate-700 transition-colors">Batal</button>
                            <button type="submit" :disabled="isModalSubmitting" :class="{'opacity-70 cursor-wait': isModalSubmitting}" class="px-8 py-3.5 rounded-xl font-bold text-white bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 shadow-lg shadow-sky-500/25 transition-all flex items-center gap-2 border border-transparent active:scale-95">
                                <span x-show="!isModalSubmitting" class="flex items-center gap-2"><i class="ph-bold ph-check text-lg"></i> Simpan Perubahan</span>
                                <span x-show="isModalSubmitting" x-cloak class="flex items-center gap-2"><i class="ph-bold ph-spinner animate-spin text-lg"></i> Menyimpan...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>