<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $post->title }} - CodeBlog</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#F8FAFC] text-gray-900 antialiased">

    <!-- NAVBAR PUBLIK -->
    <nav class="bg-white border-b border-gray-100 sticky top-0 z-10">
        <div class="max-w-5xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center gap-2 font-extrabold text-lg text-gray-900">
                <span class="text-[#2563EB]">&lt;/&gt;</span> CodeBlog
            </a>
            <div class="hidden sm:flex items-center gap-6 text-sm font-medium text-gray-600">
                <a href="{{ url('/') }}" class="hover:text-[#2563EB] transition">Beranda</a>
                <a href="{{ url('/') }}#artikel" class="hover:text-[#2563EB] transition">Artikel</a>
                <a href="{{ url('/') }}#kategori" class="hover:text-[#2563EB] transition">Kategori</a>
            </div>
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="bg-[#2563EB] text-white text-xs font-semibold px-4 py-2 rounded-xl shadow-sm hover:bg-blue-700 transition">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-[#2563EB] text-xs font-semibold px-3 py-2 transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="bg-[#2563EB] text-white text-xs font-semibold px-4 py-2 rounded-xl shadow-sm hover:bg-blue-700 transition">
                        Daftar
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="max-w-3xl mx-auto px-4 py-12">

        <!-- TOMBOL KEMBALI -->
        <div class="flex justify-between items-center mb-6">
            <span class="text-sm font-bold text-gray-400">CodeBlog</span>
            <a href="{{ url('/') }}" class="bg-white border border-gray-200 text-gray-700 hover:bg-gray-50 text-xs font-semibold px-4 py-2 rounded-xl shadow-sm transition">
                &larr; Kembali ke Beranda
            </a>
        </div>

        <!-- KARTU UTAMA -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 md:p-8">

            <!-- META INFO -->
            <div class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-wider text-[#2563EB] mb-3">
                <span class="bg-blue-50 px-2.5 py-1 rounded-md">{{ $post->category->name ?? 'Technology' }}</span>
                <span class="text-gray-300">•</span>
                <span class="text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-md">Status: {{ $post->status }}</span>
            </div>

            <!-- JUDUL ARTIKEL -->
            <h1 class="text-2xl md:text-3xl font-extrabold text-gray-900 leading-tight mb-6">
                {{ $post->title }}
            </h1>

            <!-- GAMBAR SAMPUL -->
            {{-- Kolom di database bernama 'image' (sesuai PostController), bukan 'thumbnail'.
                 Path-nya juga disamakan dengan yang dipakai di posts/index.blade.php: /uploads/... --}}
            <div class="w-full rounded-xl overflow-hidden shadow-sm mb-8" style="max-height: 280px; display: flex; justify-content: center; align-items: center; background-color: #0f172a;">
                @if($post->image)
                    <img src="/uploads/{{ $post->image }}" alt="{{ $post->title }}" style="width: 100%; height: 280px; object-fit: cover;">
                @elseif(($post->id) % 3 == 0)
                    <img src="https://images.unsplash.com/photo-1607799279861-4dd421887fb3?q=80&w=800&auto=format&fit=crop" alt="Coding" style="width: 100%; height: 280px; object-fit: cover;">
                @elseif(($post->id) % 3 == 1)
                    <img src="https://images.unsplash.com/photo-1586717791821-3f44a563fa4c?q=80&w=800&auto=format&fit=crop" alt="UI Design" style="width: 100%; height: 280px; object-fit: cover;">
                @else
                    <img src="https://images.unsplash.com/photo-1544383835-bda2bc66a55d?q=80&w=800&auto=format&fit=crop" alt="Database" style="width: 100%; height: 280px; object-fit: cover;">
                @endif
            </div>

            <!-- ISI KONTEN ARTIKEL -->
            <div class="text-gray-700 text-sm md:text-base leading-relaxed space-y-4 whitespace-pre-line border-b border-gray-100 pb-6">
                {{ $post->content }}
            </div>

            <!-- INFO PENULIS -->
            <div class="mt-4 flex items-center justify-between text-[11px] text-gray-400 font-medium">
                <span class="flex items-center gap-2 text-gray-600">
                    <span class="w-6 h-6 bg-gray-100 text-gray-500 rounded-full flex items-center justify-center text-[10px] font-bold">👤</span>
                    Oleh Penulis: <strong class="text-gray-900">{{ $post->user->name ?? 'Zatalini' }}</strong>
                </span>
                <span>📅 Dibuat pada: {{ $post->created_at->format('d M Y') }}</span>
            </div>

        </div>

        <!-- ====================== BAGIAN KOMENTAR ====================== -->
        <div id="komentar" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 md:p-8 mt-8">

            <h2 class="text-lg font-extrabold text-gray-900 mb-6">
                Komentar ({{ $post->comments->count() }})
            </h2>

            <!-- Notifikasi sukses setelah kirim komentar -->
            @if (session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 text-xs font-medium rounded-xl flex items-center gap-2 shadow-sm">
                    <span class="text-emerald-500 font-bold text-sm">✓</span> {{ session('success') }}
                </div>
            @endif

            <!-- FORM TAMBAH KOMENTAR — tanpa perlu login -->
            <form action="{{ route('comments.store', $post->id) }}" method="POST" class="mb-8 space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1.5">Nama</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                           class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-[#2563EB] focus:ring-1 focus:ring-[#2563EB] transition"
                           placeholder="Nama kamu">
                    @error('name')
                        <span class="text-[11px] text-rose-600 font-medium mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-600 mb-1.5">Komentar</label>
                    <textarea name="content" rows="3"
                              class="w-full px-4 py-2.5 text-sm border border-gray-200 rounded-xl focus:outline-none focus:border-[#2563EB] focus:ring-1 focus:ring-[#2563EB] transition resize-none"
                              placeholder="Tulis komentar kamu di sini...">{{ old('content') }}</textarea>
                    @error('content')
                        <span class="text-[11px] text-rose-600 font-medium mt-1 block">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit"
                        class="bg-[#2563EB] hover:bg-blue-700 text-white text-xs font-semibold px-5 py-2.5 rounded-xl shadow-sm transition">
                    Kirim Komentar
                </button>
            </form>

            <!-- DAFTAR KOMENTAR -->
            <div class="space-y-5 border-t border-gray-100 pt-6">
                @forelse ($post->comments->sortByDesc('created_at') as $comment)
                    <div class="flex gap-3">
                        <div class="w-8 h-8 shrink-0 bg-blue-50 text-[#2563EB] rounded-full flex items-center justify-center text-xs font-bold">
                            {{ strtoupper(substr($comment->name, 0, 1)) }}
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-bold text-gray-900">{{ $comment->name }}</span>
                                <span class="text-[11px] text-gray-400">{{ $comment->created_at->diffForHumans() }}</span>
                            </div>
                            <p class="text-sm text-gray-600 mt-1 leading-relaxed">{{ $comment->content }}</p>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-gray-400 text-center py-4">Belum ada komentar. Jadilah yang pertama berkomentar!</p>
                @endforelse
            </div>

        </div>

    </div>

</body>
</html>