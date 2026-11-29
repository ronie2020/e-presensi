<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Katalog Perpustakaan</title>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#020b18] font-sans text-slate-100 min-h-screen">

    {{-- HERO SECTION (ELEVATED THEME) --}}
    <div class="bg-gradient-to-r from-[#031d3d] via-[#021124] to-[#020b18] pt-16 pb-24 px-4 sm:px-6 lg:px-8 relative overflow-hidden border-b border-white/10">
        <div class="absolute inset-0 opacity-[0.03] bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] pointer-events-none mix-blend-overlay"></div>
        <div class="absolute top-0 left-1/2 w-96 h-96 bg-sky-500/10 rounded-full blur-[80px] -translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>
        
        {{-- TOMBOL NAVIGASI --}}
        <div class="absolute top-6 left-6 z-20">
            @if(Auth::guard('student')->check())
                {{-- Jika Login sebagai Siswa: Kembali ke Portal (Tab Perpustakaan) --}}
                <a href="{{ route('portal.show', Auth::guard('student')->id()) }}?tab=perpustakaan" class="text-sky-400 hover:text-white flex items-center gap-2 text-sm font-bold transition-colors bg-slate-900/60 hover:bg-slate-900 px-4 py-2 rounded-full backdrop-blur-sm border border-white/10 shadow-sm">
                    <i class="ph-bold ph-arrow-left"></i> Kembali ke Portal
                </a>
            @else
                {{-- Jika Tamu: Kembali ke Beranda --}}
                <a href="{{ url('/') }}" class="text-sky-400 hover:text-white flex items-center gap-2 text-sm font-bold transition-colors bg-slate-900/60 hover:bg-slate-900 px-4 py-2 rounded-full backdrop-blur-sm border border-white/10 shadow-sm">
                    <i class="ph-bold ph-house"></i> Beranda
                </a>
            @endif
        </div>

        <div class="max-w-7xl mx-auto relative z-10 text-center mt-8">
            <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-sky-100 dark:bg-sky-500/20 border border-sky-200 dark:border-sky-500/30 text-sky-700 dark:text-sky-300 text-xs font-bold uppercase tracking-widest mb-6 backdrop-blur-md shadow-sm">
                <i class="ph-fill ph-student"></i> Perpustakaan Digital
            </div>
            <h1 class="text-4xl md:text-5xl font-black tracking-tight text-slate-900 dark:text-white mb-4 leading-tight drop-shadow-sm">
                Jelajahi Dunia Lewat <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-600 via-cyan-600 to-blue-700 dark:from-sky-400 dark:via-cyan-300 dark:to-blue-400">Buku</span>
            </h1>
            <p class="text-slate-600 dark:text-slate-300 text-lg font-medium max-w-2xl mx-auto">
                Cari buku favoritmu, cek ketersediaan stok, atau baca E-Book langsung dari perangkatmu.
            </p>

            {{-- SEARCH BAR --}}
            <div class="mt-10 max-w-3xl mx-auto">
                <form method="GET" class="relative group">
                    <div class="absolute -inset-1 bg-gradient-to-r from-sky-500 to-blue-600 rounded-2xl blur opacity-25 group-hover:opacity-40 transition duration-1000 group-hover:duration-200"></div>
                    <div class="relative flex bg-white dark:bg-slate-900/90 backdrop-blur-xl rounded-2xl shadow-2xl overflow-hidden p-1.5 border border-slate-200 dark:border-white/10">
                        <div class="flex-1 flex items-center px-4">
                            <i class="ph-bold ph-magnifying-glass text-slate-400 dark:text-slate-500 text-xl group-focus-within:text-sky-500 dark:group-focus-within:text-sky-400 transition-colors"></i>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul buku, penulis, atau topik..." 
                                class="w-full border-none focus:ring-0 text-slate-900 dark:text-white font-bold placeholder-slate-400 dark:placeholder-slate-500 h-12 bg-transparent outline-none">
                        </div>
                        <div class="w-px h-8 bg-slate-200 dark:bg-white/10 my-auto"></div>
                        <div class="w-1/3 max-w-[200px] hidden sm:block">
                            <select name="category_id" onchange="this.form.submit()" 
                                class="w-full border-none focus:ring-0 text-slate-700 dark:text-slate-300 font-bold text-sm bg-transparent h-12 cursor-pointer outline-none">
                                <option value="" class="bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-300">Semua Kategori</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }} class="bg-white dark:bg-slate-900 text-slate-900 dark:text-white">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="bg-[#0d52a1] hover:bg-sky-600 !text-white px-8 rounded-xl font-bold transition-colors shadow-lg shadow-sky-950/50 active:scale-95 border border-sky-400/30">
                            Cari
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- CONTENT GRID --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-16 relative z-20 pb-20">
        
        @if(request('search') || request('category_id'))
            <div class="mb-6 flex items-center justify-between bg-slate-900/80 backdrop-blur-md p-4 rounded-xl shadow-xl border border-white/10">
                <h3 class="font-bold text-slate-300 uppercase text-xs tracking-wider">
                    Hasil Pencarian: "{{ request('search') }}"
                </h3>
                <a href="{{ route('library.catalogue') }}" class="text-rose-400 text-xs font-bold hover:underline flex items-center gap-1">
                    <i class="ph-bold ph-x-circle"></i> Reset Filter
                </a>
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($books as $book)
                <div class="group bg-gradient-to-b from-[#031d3d]/90 via-[#021124]/95 to-[#020b18] rounded-[2rem] border border-white/10 hover:border-sky-500/50 hover:shadow-2xl hover:shadow-sky-500/10 transition-all duration-300 flex flex-col h-full overflow-hidden relative transform hover:-translate-y-1">
                    
                    {{-- Cover Image --}}
                    <div class="h-72 bg-slate-900 relative overflow-hidden">
                        @if($book->cover_path)
                            <img src="{{ asset('storage/' . $book->cover_path) }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" alt="{{ $book->title }}">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-slate-600 bg-slate-900">
                                <i class="ph-duotone ph-book-open text-5xl mb-2 opacity-50"></i>
                                <span class="text-[10px] font-black uppercase tracking-widest opacity-50">No Cover</span>
                            </div>
                        @endif
                        
                        <div class="absolute inset-0 bg-gradient-to-t from-[#020b18] via-transparent to-transparent opacity-80 group-hover:opacity-90 transition-opacity"></div>

                        {{-- Badge E-Book --}}
                        @if($book->ebook_path)
                            <div class="absolute top-4 left-4 z-10">
                                <span class="px-3 py-1.5 bg-rose-500 text-[10px] font-black text-white uppercase tracking-wider rounded-lg shadow-lg shadow-rose-500/30 flex items-center gap-1.5 animate-pulse">
                                    <i class="ph-fill ph-file-pdf"></i> E-Book
                                </span>
                            </div>
                        @endif

                        {{-- Badge Kategori --}}
                        <div class="absolute top-4 right-4 z-10">
                            <span class="px-3 py-1.5 backdrop-blur-md text-[10px] font-black uppercase tracking-wider rounded-lg !text-white border border-white/20 shadow-sm" style="background-color: rgba(15, 23, 42, 0.85) !important;">
                                {{ $book->category->name ?? 'Umum' }}
                            </span>
                        </div>

                        {{-- Info Stok --}}
                        <div class="absolute bottom-4 left-4 right-4 text-white z-10">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="px-2 py-1 rounded-md text-[10px] font-bold {{ $book->stock > 0 ? 'bg-emerald-500/90 !text-white' : 'bg-rose-500/90 !text-white' }} backdrop-blur-md">
                                    {{ $book->stock > 0 ? 'Stok: '.$book->stock : 'Habis' }}
                                </span>
                                <span class="px-2 py-1 rounded-md text-[10px] font-bold backdrop-blur-md border border-white/15 font-mono !text-slate-200" style="background-color: rgba(15, 23, 42, 0.85) !important;">
                                    {{ $book->book_code }}
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Content --}}
                    <div class="p-6 flex-1 flex flex-col">
                        <div class="mb-4">
                            <h3 class="font-black text-white text-lg leading-snug line-clamp-2 mb-1 group-hover:text-sky-400 transition-colors" title="{{ $book->title }}">
                                {{ $book->title }}
                            </h3>
                            <p class="text-xs text-slate-400 font-bold flex items-center gap-1">
                                <i class="ph-fill ph-pen-nib text-sky-400"></i> {{ $book->author ?? 'Tanpa Pengarang' }}
                            </p>
                        </div>
                        
                        <p class="text-xs text-slate-400 line-clamp-2 mb-4 leading-relaxed">
                            {{ $book->description ?? 'Tidak ada sinopsis tersedia.' }}
                        </p>

                        <div class="mt-auto pt-4 border-t border-white/10">
                            @if($book->ebook_path)
                                {{-- Link tanpa origin portal, karena ini di halaman umum --}}
                                <a href="{{ route('library.books.read', $book->id) }}" 
                                   class="w-full py-3.5 rounded-xl bg-[#0d52a1] hover:bg-sky-600 text-white text-xs font-bold shadow-lg shadow-sky-950/50 transition-all flex items-center justify-center gap-2 group/btn transform active:scale-95 border border-sky-400/30">
                                    <i class="ph-bold ph-book-open-text text-lg group-hover/btn:animate-pulse"></i>
                                    <span>Baca E-Book</span>
                                </a>
                            @else
                                <button disabled class="w-full py-3.5 rounded-xl bg-slate-900 text-slate-500 text-xs font-bold flex items-center justify-center gap-2 cursor-not-allowed border border-white/5">
                                    <i class="ph-bold ph-prohibit text-lg"></i>
                                    <span>Fisik Only</span>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-20 text-center bg-gradient-to-b from-[#031d3d]/90 to-[#020b18] rounded-[2.5rem] border border-white/10 shadow-2xl mt-8">
                    <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-slate-900 border border-white/10 mb-4 shadow-inner text-sky-400">
                        <i class="ph-duotone ph-magnifying-glass text-5xl"></i>
                    </div>
                    <h3 class="text-lg font-black text-white">Buku tidak ditemukan</h3>
                    <p class="text-slate-400 text-sm">Coba cari dengan kata kunci lain.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-10">
            {{ $books->links() }}
        </div>
    </div>

</body>
</html>