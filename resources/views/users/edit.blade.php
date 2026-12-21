<x-app-layout>
    @php
        // Cek apakah user yang login adalah Admin
        $isAdmin = auth()->user()->hasRole('Admin');
        // Cek apakah user yang login sedang mengedit profilnya sendiri
        $isOwnProfile = auth()->id() == $user->id;
    @endphp

    <div class="py-8 sm:py-10 font-sans text-slate-100 bg-[#020b18] min-h-screen relative overflow-hidden">
        
        {{-- Efek Latar Belakang Halus --}}
        <div class="absolute top-0 left-0 w-full h-[400px] bg-gradient-to-b from-[#0d52a1]/20 via-[#031d3d]/10 to-transparent opacity-30 pointer-events-none -z-10 blur-3xl"></div>

        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            
            {{-- Tombol Kembali Dinamis --}}
            @if($isAdmin)
                <a href="{{ route('users.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-400 hover:text-sky-400 mb-6 transition-colors group">
                    <div class="w-8 h-8 rounded-full bg-white/5 border border-white/10 flex items-center justify-center group-hover:bg-sky-500/20 group-hover:border-sky-400/30 transition-all">
                        <i class="ph-bold ph-arrow-left group-hover:-translate-x-0.5 transition-transform text-slate-300 group-hover:text-white"></i>
                    </div>
                    Kembali ke Daftar Pengguna
                </a>
            @else
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-400 hover:text-sky-400 mb-6 transition-colors group">
                    <div class="w-8 h-8 rounded-full bg-white/5 border border-white/10 flex items-center justify-center group-hover:bg-sky-500/20 group-hover:border-sky-400/30 transition-all">
                        <i class="ph-bold ph-arrow-left group-hover:-translate-x-0.5 transition-transform text-slate-300 group-hover:text-white"></i>
                    </div>
                    Kembali ke Dashboard
                </a>
            @endif

            {{-- Form Card --}}
            <div class="bg-gradient-to-b from-[#031d3d]/90 via-[#021124]/95 to-[#020b18] rounded-[2rem] shadow-2xl border border-white/10 backdrop-blur-xl overflow-hidden relative">
                
                {{-- Card Header --}}
                <div class="bg-gradient-to-r from-[#0d52a1]/85 via-[#031d3d]/90 to-[#021124]/95 p-8 md:p-10 text-white relative overflow-hidden border-b border-white/10">
                    <div class="absolute inset-0 opacity-[0.03] bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] pointer-events-none mix-blend-overlay"></div>
                    <div class="absolute -right-6 -top-6 text-white/10 text-9xl pointer-events-none">
                        <i class="ph-fill {{ $isOwnProfile ? 'ph-user-circle' : 'ph-user-gear' }}"></i>
                    </div>
                    
                    {{-- Profile Preview di Header --}}
                    <div class="relative z-10 flex flex-col md:flex-row items-center gap-6">
                        <div class="shrink-0 relative group">
                            <div class="w-24 h-24 rounded-[1.5rem] overflow-hidden border-4 border-white/20 shadow-xl bg-[#021124] relative">
                                @if($user->photo_path)
                                    <img src="{{ asset('storage/' . $user->photo_path) }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-[#56bbf1] to-[#0284c7] text-white dark:bg-[#031d3d] dark:bg-none dark:text-[#56bbf1] flex items-center justify-center text-3xl font-black">
                                        {{ substr($user->name, 0, 2) }}
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="text-center md:text-left">
                            <h2 class="text-2xl md:text-3xl font-black tracking-tight text-white">{{ $isOwnProfile ? 'Profil Saya' : $user->name }}</h2>
                            <p class="text-slate-300 text-sm font-semibold mt-1">{{ $user->email }}</p>
                            
                            {{-- Tampilkan Role sebagai Badge menggunakan Spatie --}}
                            <div class="flex flex-wrap items-center justify-center md:justify-start gap-2 mt-3">
                                @foreach($user->roles as $role)
                                    <span class="inline-flex px-3 py-1.5 rounded-lg bg-white/10 text-slate-200 text-[10px] font-black uppercase tracking-wider border border-white/15 backdrop-blur-sm shadow-sm">
                                        {{ $role->name }}
                                    </span>
                                @endforeach

                                @if($user->nip)
                                    <span class="inline-flex px-3 py-1.5 rounded-lg bg-emerald-500/20 text-emerald-300 text-[10px] font-bold uppercase tracking-wider border border-emerald-500/30 backdrop-blur-sm shadow-sm">
                                        NIP. {{ $user->nip }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-6 md:p-10">
                    {{-- Alert Messages --}}
                    @if (session('success'))
                        <div x-data="{ show: true }" x-show="show" x-transition class="mb-8 p-4 bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 rounded-2xl flex items-center justify-between shadow-xl backdrop-blur-xl">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-emerald-500/20 rounded-xl text-emerald-400 border border-emerald-500/30"><i class="ph-bold ph-check-circle text-xl"></i></div>
                                <span class="font-bold text-sm text-slate-100">{{ session('success') }}</span>
                            </div>
                            <button @click="show = false" class="text-emerald-400 hover:bg-emerald-500/20 p-2 rounded-xl transition-colors"><i class="ph-bold ph-x"></i></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div x-data="{ show: true }" x-show="show" x-transition class="mb-8 p-4 bg-rose-500/10 border border-rose-500/30 text-rose-300 rounded-2xl flex items-center justify-between shadow-xl backdrop-blur-xl">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-rose-500/20 rounded-xl text-rose-400 border border-rose-500/30"><i class="ph-bold ph-warning-circle text-xl"></i></div>
                                <span class="font-bold text-sm text-slate-100">{{ session('error') }}</span>
                            </div>
                            <button @click="show = false" class="text-rose-400 hover:bg-rose-500/20 p-2 rounded-xl transition-colors"><i class="ph-bold ph-x"></i></button>
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mb-8 p-4 bg-rose-500/10 border border-rose-500/30 rounded-2xl flex items-start gap-4 shadow-xl backdrop-blur-xl">
                            <div class="p-2 bg-rose-500/20 rounded-xl text-rose-400 shrink-0 border border-rose-500/30 mt-0.5">
                                <i class="ph-bold ph-warning-circle text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-black text-rose-200 text-sm mb-1.5">Gagal Menyimpan Perubahan</h4>
                                <ul class="list-disc list-inside text-xs font-bold text-rose-300 space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    <form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data" class="space-y-10">
                        @csrf
                        @method('PUT')

                        <!-- 1. DATA AKUN UTAMA -->
                        <div>
                            <div class="flex items-center gap-4 mb-6 pb-4 border-b border-white/10">
                                <div class="w-10 h-10 rounded-xl bg-sky-500/20 text-sky-400 border border-sky-400/30 flex items-center justify-center text-xl shadow-sm">
                                    <i class="ph-bold ph-identification-card"></i>
                                </div>
                                <h4 class="text-sm font-black text-white uppercase tracking-wider">Data Akun & Login</h4>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-[10px] font-black text-sky-400 uppercase tracking-widest mb-2 ml-1">Nama Lengkap</label>
                                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                           class="w-full rounded-2xl border border-white/10 bg-slate-900/80 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 font-bold text-white py-3.5 px-4 transition-colors dark:[color-scheme:dark]">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-black text-sky-400 uppercase tracking-widest mb-2 ml-1">Email Login</label>
                                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                                           class="w-full rounded-2xl border border-white/10 bg-slate-900/80 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 font-bold text-white py-3.5 px-4 transition-colors dark:[color-scheme:dark]">
                                </div>
                                
                                {{-- AREA MULTI-SELECT ROLE (CHECKBOX) - HANYA ADMIN YANG BISA LIHAT & UBAH --}}
                                @if($isAdmin)
                                    <div class="md:col-span-2 mt-2">
                                        <label class="block text-[10px] font-black text-sky-400 uppercase tracking-widest mb-3 ml-1">Peran (Role) - Bisa pilih lebih dari satu</label>
                                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-3">
                                            @php
                                                $availableRoles = ['Guru', 'Wali Kelas', 'Guru Mata Pelajaran', 'Guru Piket', 'Kepala Sekolah', 'TU', 'Admin'];
                                                if (Auth::user()->hasRole('Superadmin')) {
                                                    $availableRoles[] = 'Superadmin';
                                                }
                                            @endphp

                                            @foreach($availableRoles as $option)
                                                <label class="relative flex items-center gap-3 p-3.5 rounded-2xl border cursor-pointer transition-all hover:bg-white/5
                                                    {{ $user->hasRole($option) ? 'border-sky-400/50 bg-sky-500/10 shadow-sm' : 'border-white/10 bg-slate-900/50' }}">
                                                    <input type="checkbox" name="role[]" value="{{ $option }}" 
                                                           class="w-5 h-5 rounded-lg text-sky-500 border-white/20 bg-slate-900 focus:ring-sky-400/30"
                                                           {{ $user->hasRole($option) ? 'checked' : '' }}>
                                                    <div>
                                                        <span class="block text-xs font-bold {{ $user->hasRole($option) ? 'text-sky-300' : 'text-slate-300' }}">
                                                            {{ $option }}
                                                        </span>
                                                    </div>
                                                </label>
                                            @endforeach
                                        </div>
                                        @error('role') <p class="text-rose-400 text-xs mt-2 font-bold">{{ $message }}</p> @enderror
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- 2. DATA PROFIL GURU -->
                        <div x-data="{ isTeacher: {{ $user->hasAnyRole(['Guru', 'Wali Kelas', 'Guru Mata Pelajaran', 'Kepala Sekolah']) ? 'true' : 'false' }} }">
                            <div class="flex items-center gap-4 mb-6 pb-4 border-b border-white/10">
                                <div class="w-10 h-10 rounded-xl bg-sky-500/20 text-sky-400 border border-sky-400/30 flex items-center justify-center text-xl shadow-sm">
                                    <i class="ph-bold ph-chalkboard-teacher"></i>
                                </div>
                                <h4 class="text-sm font-black text-white uppercase tracking-wider">Data Kepegawaian</h4>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-[10px] font-black text-sky-400 uppercase tracking-widest mb-2 ml-1">NIP (Opsional)</label>
                                    <input type="text" name="nip" value="{{ old('nip', $user->nip) }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/80 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 font-bold text-white py-3.5 px-4 transition-colors dark:[color-scheme:dark]">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-black text-sky-400 uppercase tracking-widest mb-2 ml-1">Pangkat/Golongan</label>
                                    <input type="text" name="pangkat" value="{{ old('pangkat', $user->pangkat) }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/80 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 font-bold text-white py-3.5 px-4 transition-colors dark:[color-scheme:dark]">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-[10px] font-black text-sky-400 uppercase tracking-widest mb-2 ml-1">Jabatan / Mapel Utama</label>
                                    <input type="text" name="position" value="{{ old('position', $user->position) }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/80 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 font-bold text-white py-3.5 px-4 transition-colors dark:[color-scheme:dark]">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-[10px] font-black text-sky-400 uppercase tracking-widest mb-2 ml-1">Bio Singkat (Slogan)</label>
                                    <textarea name="bio" rows="2" class="w-full rounded-2xl border border-white/10 bg-slate-900/80 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 font-medium text-white py-3.5 px-4 transition-colors dark:[color-scheme:dark]">{{ old('bio', $user->bio) }}</textarea>
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-[10px] font-black text-sky-400 uppercase tracking-widest mb-2 ml-1">Foto Profil Baru</label>
                                    <input type="file" name="photo" class="w-full text-sm text-slate-300 file:mr-4 file:py-3 file:px-5 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-sky-500/20 file:text-sky-300 hover:file:bg-sky-500/30 transition-all border border-white/10 rounded-2xl bg-slate-900/80 p-2">
                                </div>
                            </div>
                        
                            <!-- 2.5 DATA PRIBADI & CV -->
                            <div x-show="isTeacher" style="display: none;">
                                <div class="flex items-center gap-4 mb-6 pb-4 border-b border-white/10 mt-10">
                                    <div class="w-10 h-10 rounded-xl bg-sky-500/20 text-sky-400 border border-sky-400/30 flex items-center justify-center text-xl shadow-sm">
                                        <i class="ph-bold ph-address-book"></i>
                                    </div>
                                    <h4 class="text-sm font-black text-white uppercase tracking-wider">Data Pribadi (Untuk CV)</h4>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-[10px] font-black text-sky-400 uppercase tracking-widest mb-2 ml-1">Tempat Lahir</label>
                                        <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $user->tempat_lahir) }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/80 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 font-bold text-white py-3.5 px-4 transition-colors dark:[color-scheme:dark]">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-black text-sky-400 uppercase tracking-widest mb-2 ml-1">Tanggal Lahir</label>
                                        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $user->tanggal_lahir) }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/80 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 font-bold text-white py-3.5 px-4 transition-colors dark:[color-scheme:dark]">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-black text-sky-400 uppercase tracking-widest mb-2 ml-1">Jenis Kelamin</label>
                                        <div class="relative">
                                            <select name="jenis_kelamin" class="w-full rounded-2xl border border-white/10 bg-slate-900/80 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 font-bold text-white py-3.5 pl-4 pr-10 appearance-none cursor-pointer transition-colors dark:[color-scheme:dark]">
                                                <option value="" class="bg-slate-900 text-white">Pilih...</option>
                                                <option value="Laki-laki" class="bg-slate-900 text-white" {{ old('jenis_kelamin', $user->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                                <option value="Perempuan" class="bg-slate-900 text-white" {{ old('jenis_kelamin', $user->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                            </select>
                                            <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none text-slate-400"><i class="ph-bold ph-caret-down"></i></div>
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-black text-sky-400 uppercase tracking-widest mb-2 ml-1">Agama</label>
                                        <input type="text" name="agama" value="{{ old('agama', $user->agama) }}" class="w-full rounded-2xl border border-white/10 bg-slate-900/80 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 font-bold text-white py-3.5 px-4 transition-colors dark:[color-scheme:dark]">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-black text-sky-400 uppercase tracking-widest mb-2 ml-1">Status Pernikahan</label>
                                        <input type="text" name="status_pernikahan" value="{{ old('status_pernikahan', $user->status_pernikahan) }}" placeholder="Belum / Sudah Menikah" class="w-full rounded-2xl border border-white/10 bg-slate-900/80 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 font-bold text-white py-3.5 px-4 transition-colors placeholder:text-slate-500 dark:[color-scheme:dark]">
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="block text-[10px] font-black text-sky-400 uppercase tracking-widest mb-2 ml-1">Alamat Lengkap</label>
                                        <textarea name="alamat" rows="2" class="w-full rounded-2xl border border-white/10 bg-slate-900/80 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 font-medium text-white py-3.5 px-4 transition-colors dark:[color-scheme:dark]">{{ old('alamat', $user->alamat) }}</textarea>
                                    </div>
                                    
                                    {{-- Keahlian & Hobi (Card Khusus) --}}
                                    <div class="md:col-span-2 bg-white/5 p-6 rounded-2xl border border-white/10 mt-2">
                                        <label class="block text-[10px] font-black text-sky-400 uppercase tracking-widest mb-2 ml-1">Keahlian (Pisahkan dengan koma)</label>
                                        <input type="text" name="keahlian" value="{{ old('keahlian', $user->keahlian) }}" placeholder="Cth: Desain Grafis, Microsoft Office, Mengajar Matematika" class="w-full rounded-2xl border border-white/10 bg-slate-900/80 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 font-bold text-white py-3.5 px-4 transition-colors mb-5 shadow-sm placeholder:text-slate-500 dark:[color-scheme:dark]">
                                        
                                        <label class="block text-[10px] font-black text-sky-400 uppercase tracking-widest mb-2 ml-1">Hobi (Pisahkan dengan koma)</label>
                                        <input type="text" name="hobi" value="{{ old('hobi', $user->hobi) }}" placeholder="Cth: Membaca Buku, Traveling, Menulis" class="w-full rounded-2xl border border-white/10 bg-slate-900/80 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 font-bold text-white py-3.5 px-4 transition-colors shadow-sm placeholder:text-slate-500 dark:[color-scheme:dark]">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 3. KONTAK -->
                        <div>
                            <div class="flex items-center gap-4 mb-6 pb-4 border-b border-white/10 mt-10">
                                <div class="w-10 h-10 rounded-xl bg-sky-500/20 text-sky-400 border border-sky-400/30 flex items-center justify-center text-xl shadow-sm">
                                    <i class="ph-bold ph-share-network"></i>
                                </div>
                                <h4 class="text-sm font-black text-white uppercase tracking-wider">Sosial Media & Kontak</h4>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-slate-900/50 p-6 rounded-2xl border border-white/10">
                                <div>
                                    <label class="block text-[10px] font-black text-sky-400 uppercase tracking-widest mb-2 ml-1">Nomor WhatsApp</label>
                                    <div class="relative">
                                        <i class="ph-fill ph-whatsapp-logo absolute left-4 top-1/2 -translate-y-1/2 text-emerald-400 text-lg pointer-events-none"></i>
                                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full pl-11 rounded-2xl border border-white/10 bg-slate-900/80 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 font-bold text-white py-3.5 transition-colors shadow-sm placeholder:text-slate-500 dark:[color-scheme:dark]" placeholder="081234567890">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-black text-sky-400 uppercase tracking-widest mb-2 ml-1">Instagram Link</label>
                                    <div class="relative">
                                        <i class="ph-fill ph-instagram-logo absolute left-4 top-1/2 -translate-y-1/2 text-rose-400 text-lg pointer-events-none"></i>
                                        <input type="text" name="instagram" value="{{ old('instagram', $user->instagram) }}" class="w-full pl-11 rounded-2xl border border-white/10 bg-slate-900/80 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 font-bold text-white py-3.5 transition-colors shadow-sm placeholder:text-slate-500 dark:[color-scheme:dark]" placeholder="https://instagram.com/username">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-black text-sky-400 uppercase tracking-widest mb-2 ml-1">TikTok Link</label>
                                    <div class="relative">
                                        <i class="ph-fill ph-tiktok-logo absolute left-4 top-1/2 -translate-y-1/2 text-slate-300 text-lg pointer-events-none"></i>
                                        <input type="text" name="tiktok" value="{{ old('tiktok', $user->tiktok) }}" class="w-full pl-11 rounded-2xl border border-white/10 bg-slate-900/80 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 font-bold text-white py-3.5 transition-colors shadow-sm placeholder:text-slate-500 dark:[color-scheme:dark]" placeholder="https://tiktok.com/@username">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-[10px] font-black text-sky-400 uppercase tracking-widest mb-2 ml-1">Facebook Link</label>
                                    <div class="relative">
                                        <i class="ph-fill ph-facebook-logo absolute left-4 top-1/2 -translate-y-1/2 text-sky-400 text-lg pointer-events-none"></i>
                                        <input type="text" name="facebook" value="{{ old('facebook', $user->facebook) }}" class="w-full pl-11 rounded-2xl border border-white/10 bg-slate-900/80 focus:border-sky-400 focus:ring-2 focus:ring-sky-400/20 font-bold text-white py-3.5 transition-colors shadow-sm placeholder:text-slate-500 dark:[color-scheme:dark]" placeholder="https://facebook.com/username">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- 4. Password (Optional) -->
                        <div x-data="{ showPassword: false }" class="mt-8">
                             <div class="flex items-center justify-between p-5 bg-rose-500/10 border border-rose-500/30 rounded-2xl cursor-pointer hover:bg-rose-500/20 transition-colors shadow-sm group" @click="showPassword = !showPassword">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-xl bg-rose-500/20 text-rose-400 flex items-center justify-center shadow-sm border border-rose-500/30">
                                        <i class="ph-bold ph-lock-key text-lg"></i>
                                    </div>
                                    <span class="text-sm font-black text-rose-300">Ganti Password Akun?</span>
                                </div>
                                <div class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-rose-400 shadow-sm border border-white/10">
                                    <i class="ph-bold ph-caret-down transition-transform duration-300" :class="{'rotate-180': showPassword}"></i>
                                </div>
                            </div>
                            
                            <div x-show="showPassword" style="display: none;" class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-6 bg-slate-900/50 p-6 rounded-2xl border border-white/10">
                                <div>
                                    <label class="block text-[10px] font-black text-rose-400 uppercase tracking-widest mb-2 ml-1">Password Baru</label>
                                    <input type="password" name="password" class="w-full rounded-2xl border border-white/10 bg-slate-900/80 focus:border-rose-400 focus:ring-2 focus:ring-rose-400/20 font-bold text-white py-3.5 px-4 transition-colors shadow-sm dark:[color-scheme:dark]">
                                </div>
                                <div>
                                    <label class="block text-[10px] font-black text-rose-400 uppercase tracking-widest mb-2 ml-1">Konfirmasi Password Baru</label>
                                    <input type="password" name="password_confirmation" class="w-full rounded-2xl border border-white/10 bg-slate-900/80 focus:border-rose-400 focus:ring-2 focus:ring-rose-400/20 font-bold text-white py-3.5 px-4 transition-colors shadow-sm dark:[color-scheme:dark]">
                                </div>
                            </div>
                        </div>

                         <!-- 5. KELOLA PORTOFOLIO GURU -->
                        @if($user->hasAnyRole(['Guru', 'Wali Kelas', 'Kepala Sekolah', 'Guru Mata Pelajaran']))
                        <div class="mt-10 bg-white/5 p-6 md:p-8 rounded-[2rem] border border-white/10 flex flex-col md:flex-row items-center justify-between gap-6 shadow-sm">
                            <div class="flex items-start gap-4">
                                <div class="w-14 h-14 bg-gradient-to-tr from-sky-500 to-indigo-600 text-white rounded-2xl flex items-center justify-center shrink-0 shadow-lg shadow-sky-500/20 border border-white/20">
                                    <i class="ph-fill ph-medal text-3xl"></i>
                                </div>
                                <div>
                                    <h4 class="text-lg font-black text-white">Portofolio & Karya Guru</h4>
                                    <p class="text-sm text-slate-300 mt-1.5 font-medium leading-relaxed max-w-lg">
                                        @if($isOwnProfile)
                                            Kelola riwayat pendidikan, pelatihan, materi ajar, dan galeri prestasi milik <b>Anda sendiri</b>.
                                        @else
                                            Kelola riwayat pendidikan, pelatihan, materi ajar, dan galeri prestasi milik <b class="text-sky-300">{{ $user->name }}</b>.
                                        @endif
                                    </p>
                                </div>
                            </div>
                            <a href="{{ route('portfolio.index', $isOwnProfile ? [] : ['user_id' => $user->id]) }}" class="shrink-0 w-full md:w-auto px-8 py-4 bg-gradient-to-r from-[#0d52a1] to-[#56bbf1] hover:from-sky-600 hover:to-sky-400 text-white font-bold rounded-xl shadow-lg shadow-sky-600/25 transition-all flex items-center justify-center gap-2 group active:scale-95 text-sm border border-white/20">
                                Buka Panel Portofolio <i class="ph-bold ph-arrow-right group-hover:translate-x-1 transition-transform"></i>
                            </a>
                        </div>
                        @endif

                        <!-- Buttons Actions -->
                        <div class="flex justify-end gap-3 pt-8 border-t border-white/10">
                            @if($isAdmin)
                                <a href="{{ route('users.index') }}" class="px-6 py-3.5 rounded-xl bg-white/5 border border-white/10 text-slate-300 font-bold hover:bg-white/10 hover:text-white transition-colors text-sm flex items-center justify-center">Batal</a>
                            @else
                                <a href="{{ route('dashboard') }}" class="px-6 py-3.5 rounded-xl bg-white/5 border border-white/10 text-slate-300 font-bold hover:bg-white/10 hover:text-white transition-colors text-sm flex items-center justify-center">Batal</a>
                            @endif
                            
                            <button type="submit" class="px-8 py-3.5 rounded-xl bg-gradient-to-r from-[#0d52a1] to-[#56bbf1] hover:from-sky-600 hover:to-sky-400 text-white font-bold shadow-lg shadow-sky-600/25 text-sm flex items-center gap-2 active:scale-95 transition-all border border-white/20">
                                <i class="ph-bold ph-floppy-disk text-lg"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>