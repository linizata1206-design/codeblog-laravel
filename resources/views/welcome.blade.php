<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CodeBlog - Portal Teknologi & Mahasiswa</title>
    <!-- Menggunakan Tailwind CSS dari CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Inter untuk tampilan modern -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#F8FAFC] text-gray-900 antialiased">

    <!-- 1. HEADER & NAVBAR -->
    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <!-- Logo & Menu Kiri -->
                <div class="flex items-center gap-10">
                    <a href="{{ route('home') }}" class="flex items-center gap-2">
                        <div class="text-[#2563EB] font-extrabold text-2xl tracking-tight flex items-center gap-1">
                            <span>&lt;/&gt;</span> <span class="text-gray-900 text-xl font-bold">Code<span class="text-[#2563EB]">Blog</span></span>
                        </div>
                    </a>
                    <div class="hidden md:flex items-center gap-8 text-sm font-medium text-gray-600">
                        <a href="{{ route('home') }}" class="text-[#2563EB]">Beranda</a>
                        <a href="{{ url('/') }}#artikel-terbaru" class="hover:text-[#2563EB] transition">Artikel</a>
                        <a href="#kategori-populer" class="hover:text-[#2563EB] transition">Kategori</a>
                        <a href="#artikel-terbaru" class="hover:text-[#2563EB] transition">Tutorial</a>
                        <a href="#tentang-kami" class="hover:text-[#2563EB] transition">Tentang Kami</a>
                    </div>
                </div>
                <!-- Bagian Cari & Tombol Akses Kanan -->
                <div class="flex items-center gap-4">
                    <!-- Form Pencarian -->
                    <form action="{{ route('home') }}" method="GET" class="relative hidden lg:block">
                        <input type="text" id="search-input-top" name="search" value="{{ request('search') }}"
                               placeholder="Cari artikel, tutorial, dll..."
                               class="w-64 pl-10 pr-4 py-2 text-xs border border-gray-300 rounded-lg focus:outline-none focus:border-[#2563EB]">
                        <input type="hidden" name="category" value="{{ request('category') }}">
                        <button type="submit" class="absolute left-3 top-2.5">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 10.5A6.5 6.5 0 114 10.5a6.5 6.5 0 0113 0z"/>
                            </svg>
                        </button>
                    </form>

                    <!-- Tombol Login/Register -->
                    <div class="flex items-center gap-2">
                        @auth
                            <a href="{{ route('dashboard') }}" class="px-4 py-2 text-sm font-semibold text-white bg-[#2563EB] rounded-lg hover:bg-blue-700 transition">
                                Dashboard
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-semibold text-[#2563EB] border-2 border-[#2563EB] rounded-lg hover:bg-blue-50 transition">
                                Masuk
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-semibold text-white bg-[#2563EB] rounded-lg hover:bg-blue-700 transition">
                                    Daftar
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- 2. HERO SECTION -->
    <header class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-12">
        <div class="relative bg-[#0B132B] rounded-3xl overflow-hidden shadow-xl min-h-[440px] flex items-center">
            <!-- Gambar Background Programmer Gelap -->
            <div class="absolute inset-0 z-0 opacity-40 md:opacity-50">
                <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?q=80&w=1470&auto=format&fit=crop" alt="Programmer coding" class="w-full h-full object-cover">
            </div>
            <div class="absolute inset-0 bg-gradient-to-r from-[#0F172A] via-[#0F172A]/80 to-transparent z-10"></div>

            <div class="relative z-20 max-w-2xl pl-8 md:pl-16 pr-8 text-white py-12">
                <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight leading-tight">
                    Selamat Datang di <br><span class="text-[#3B82F6]">Portal Blog Teknologi</span>
                </h1>
                <p class="mt-4 text-sm md:text-base text-gray-300 leading-relaxed max-w-lg">
                    Tempat berbagi tutorial, tips pemrograman, teknologi terbaru, serta kehidupan seru mahasiswa komputer.
                </p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="#artikel-terbaru" class="bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-semibold px-6 py-3 rounded-lg shadow-lg transition">Baca Artikel</a>
                    <a href="#kategori-populer" class="bg-white hover:bg-gray-100 text-gray-900 text-xs font-semibold px-6 py-3 rounded-lg shadow-md transition">Lihat Tutorial</a>
                </div>
            </div>
        </div>
    </header>

    <!-- 3. FILTER PENCARIAN & KATEGORI PILIHAN (dinamis dari database) -->
    <section id="kategori-populer" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 scroll-mt-24">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 border-b border-gray-100 pb-8">
            <form action="{{ route('home') }}" method="GET" class="relative w-full md:w-96">
                <input type="text" id="search-input" name="search" value="{{ request('search') }}"
                    class="w-full pl-10 pr-4 py-3 text-xs border border-gray-300 rounded-lg focus:outline-none focus:border-[#2563EB]"
                    placeholder="Cari artikel atau tutorial...">
                <!-- Pertahankan filter kategori yang sedang aktif saat search -->
                <input type="hidden" name="category" value="{{ request('category') }}">
                <button type="submit" class="absolute left-3 top-3.5">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </button>
            </form>

            <div class="flex flex-wrap gap-2 text-xs font-medium">
                <a href="{{ route('home', ['search' => request('search')]) }}"
                   class="px-4 py-2 rounded-lg shadow-sm transition {{ !request('category') ? 'bg-[#2563EB] text-white' : 'bg-white border text-gray-600 hover:bg-gray-50' }}">
                    Semua
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('home', ['category' => $cat->id, 'search' => request('search')]) }}"
                       class="px-4 py-2 rounded-lg shadow-sm transition {{ request('category') == $cat->id ? 'bg-[#2563EB] text-white' : 'bg-white border text-gray-600 hover:bg-gray-50' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </div>

        <!-- Bagian Kategori Populer Berbentuk Kartu (dinamis dari database) -->
        @php
    $icons = [
    'pemrograman' => ['icon' => '&lt;/&gt;', 'bg' => 'bg-blue-50', 'text' => 'text-[#2563EB]'],
    'web dev' => ['icon' => '🌐', 'bg' => 'bg-emerald-50', 'text' => 'text-emerald-600'],
    'mobile dev' => ['icon' => '📱', 'bg' => 'bg-purple-50', 'text' => 'text-purple-600'],
    'database' => ['icon' => '🗄️', 'bg' => 'bg-amber-50', 'text' => 'text-amber-600'],
    'ui/ux design' => ['icon' => '🎨', 'bg' => 'bg-rose-50', 'text' => 'text-rose-600'],
];
@endphp
<div class="grid grid-cols-2 md:grid-cols-5 gap-6">
    @forelse($categories as $cat)
        @php
            $style = $icons[strtolower($cat->name)] ?? ['icon' => '&lt;/&gt;', 'bg' => 'bg-blue-50', 'text' => 'text-[#2563EB]'];
        @endphp
        <div class="bg-white rounded-2xl border border-gray-100 p-6 text-center hover:shadow-md transition flex flex-col items-center">
            <div class="w-12 h-12 {{ $style['bg'] }} {{ $style['text'] }} rounded-full flex items-center justify-center font-bold mb-4 text-lg">
                {!! $style['icon'] !!}
            </div>
            <h3 class="font-bold text-sm text-gray-900 mb-1">{{ $cat->name }}</h3>
            <p class="text-[11px] text-gray-400 leading-normal mb-4">{{ $cat->description ?? '-' }}</p>
            <a href="{{ route('home', ['category' => $cat->id]) }}#artikel-terbaru"
               class="text-xs font-semibold text-[#2563EB] inline-flex items-center gap-1 hover:underline mt-auto">
                Lihat Artikel &rarr;
            </a>
        </div>
    @empty
        <p class="text-sm text-gray-400 col-span-full text-center">Belum ada kategori.</p>
    @endforelse
</div>
    </section>

    <!-- 4. DYNAMIC POSTS GRID (ARTIKEL TERBARU) -->
    <section id="artikel-terbaru" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 scroll-mt-24">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-900">Artikel Terbaru</h2>
            <a href="{{ url('/') }}#artikel-terbaru" class="text-xs font-semibold text-[#2563EB] hover:underline flex items-center gap-1 border border-gray-200 bg-white px-4 py-2 rounded-lg shadow-sm">
                Lihat semua &rarr;
            </a>
        </div>

        @if($posts->isEmpty())
            <div class="text-center py-16 bg-white rounded-2xl shadow-sm border border-gray-100">
                <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0a2 2 0 01-2 2H6a2 2 0 01-2-2m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                <p class="text-gray-500 text-sm font-medium">
                    @if(request('search') || request('category'))
                        Artikel yang kamu cari tidak ditemukan.
                    @else
                        Belum ada artikel yang diterbitkan saat ini.
                    @endif
                </p>
            </div>
        @else
            <!-- Grid 3 Kolom yang Mengambil Data Asli Database -->
            <div class="grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <article class="bg-white rounded-2xl border border-gray-100 overflow-hidden shadow-sm hover:shadow-xl transition duration-300 flex flex-col">

                        <div class="h-48 w-full bg-gray-900 overflow-hidden relative">
                            @if($post->image)
                                <img src="/uploads/{{ $post->image }}" alt="{{ $post->title }}" class="w-full h-48 object-cover">
                            @else
                                <img src="https://images.unsplash.com/photo-1607799279861-4dd421887fb3?q=80&w=500&auto=format&fit=crop" alt="Default Image" class="w-full h-48 object-cover">
                            @endif
                            <span class="absolute left-4 bottom-4 text-[10px] font-bold uppercase tracking-wider text-white bg-[#2563EB] px-2.5 py-1 rounded-md shadow-sm">
                                {{ $post->category->name ?? 'Teknologi' }}
                            </span>
                        </div>

                        <!-- Konten Kartu -->
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="text-base font-bold text-gray-900 mb-2 leading-snug group-hover:text-[#2563EB] transition">
                                    <a href="{{ route('posts.show', $post->id) }}">{{ $post->title }}</a>
                                </h3>
                                <p class="text-gray-500 text-xs line-clamp-3 mb-6 leading-relaxed">
                                    {{ Str::limit(strip_tags($post->content), 110) }}
                                </p>
                            </div>
                            <div class="border-t border-gray-50 pt-4 flex items-center justify-between text-[11px] text-gray-400 font-medium">
                                <span class="flex items-center gap-1.5 text-gray-600">
                                    <span class="w-5 h-5 bg-gray-100 text-gray-500 rounded-full flex items-center justify-center text-[9px] font-bold">👤</span>
                                    Oleh: <strong>{{ $post->user->name ?? 'Team' }}</strong>
                                </span>
                                <span class="flex items-center gap-1">
                                    📅 {{ $post->created_at->format('d M Y') }}
                                </span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <!-- 6. FOOTER UTAMA -->
    <footer id="tentang-kami" class="bg-[#0F172A] text-gray-400 text-xs mt-12 border-t border-gray-800 scroll-mt-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="space-y-4">
                <div class="text-white font-extrabold text-xl tracking-tight flex items-center gap-1">
                    <span>&lt;/&gt;</span> <span>Code<span class="text-[#2563EB]">Blog</span></span>
                </div>
                <p class="text-gray-400 leading-relaxed text-[11px]">Portal blog seputar teknologi, pemrograman, dan dunia mahasiswa komputer.</p>
                <div class="flex gap-3 text-sm">
                    <a href="#" class="hover:text-white">🌐</a>
                    <a href="#" class="hover:text-white">🐙</a>
                    <a href="#" class="hover:text-white">🐦</a>
                    <a href="#" class="hover:text-white">📷</a>
                </div>
            </div>
            <div>
                <h4 class="text-white font-bold mb-4 text-sm">Menu</h4>
                <ul class="space-y-2.5">
                    <li><a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a></li>
                    <li><a href="{{ url('/') }}#artikel-terbaru" class="hover:text-white transition">Artikel</a></li>
                    <li><a href="#kategori-populer" class="hover:text-white transition">Kategori</a></li>
                    <li><a href="#artikel-terbaru" class="hover:text-white transition">Tutorial</a></li>
                    <li><a href="#tentang-kami" class="hover:text-white transition">Tentang Kami</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-bold mb-4 text-sm">Kategori</h4>
                <ul class="space-y-2.5">
                    @foreach($categories->take(5) as $cat)
                        <li><a href="{{ route('home', ['category' => $cat->id]) }}" class="hover:text-white transition">{{ $cat->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div class="space-y-3">
                <h4 class="text-white font-bold mb-4 text-sm">Kontak</h4>
                <p class="text-[11px] leading-relaxed">✉️ hello@codeblog.id</p>
                <p class="text-[11px] leading-relaxed">📞 +62 812-3456-7890</p>
                <p class="text-[11px] leading-relaxed">📍 Lhokseumawe, Indonesia</p>
            </div>
        </div>
        <div class="bg-[#0B132B] py-6 text-center border-t border-gray-900 text-gray-500 text-[11px]">
            <p>&copy; 2026 CodeBlog. All rights reserved.</p>
        </div>
    </footer>

    <script>
    document.addEventListener("DOMContentLoaded", function () {
        // Reset pencarian otomatis kalau input dikosongkan manual
        function resetIfEmpty(input) {
            if (!input) return;
            input.addEventListener("keyup", function () {
                if (this.value.trim() === "") {
                    window.location.href = "{{ route('home') }}";
                }
            });
        }

        resetIfEmpty(document.getElementById("search-input-top"));
        resetIfEmpty(document.getElementById("search-input"));
    });
    </script>

</body>
</html>