<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center w-full max-w-7xl mx-auto">
            <h2 class="font-bold text-xl text-gray-800 leading-tight tracking-tight">
                {{ __('Manajemen Artikel') }}
            </h2>
            <a href="{{ route('posts.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-4 py-2.5 rounded-xl shadow-sm transition-all duration-200 shrink-0">
                + Tambah Artikel Baru
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-[#F8FAFC] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100 p-6 md:p-8">
                
                <div class="mb-6">
                    <h3 class="text-base font-extrabold text-gray-900">Daftar Artikel Anda</h3>
                    <p class="text-xs text-gray-400 mt-1">Kelola seluruh publikasi konten, jurnal teknologi, dan draft artikel blog Anda dengan mudah.</p>
                </div>

                <!-- Alert Sukses Modern -->
                @if (session('success'))
                    <div class="mb-6 p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 text-xs font-medium rounded-xl flex items-center gap-2 shadow-sm">
                        <span class="text-emerald-500 font-bold text-sm">✓</span> {{ session('success') }}
                    </div>
                @endif

                <!-- Tabel Konten -->
                <div class="overflow-x-auto rounded-xl border border-gray-100 shadow-sm">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/70 text-gray-400 uppercase text-[10px] font-bold tracking-wider border-b border-gray-100">
                                <th class="py-4 px-4 w-16 text-center">No</th>
                                <th class="py-4 px-4 w-36 text-center">Gambar</th>
                                <th class="py-4 px-4">Judul Artikel</th>
                                <th class="py-4 px-4 w-44">Kategori</th>
                                <th class="py-4 px-4 w-32 text-center">Status</th>
                                <th class="py-4 px-4 w-44 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-xs text-gray-700">
                            @forelse ($posts as $index => $post)
                                <tr class="hover:bg-gray-50/40 transition duration-150">
                                    <td class="py-4 px-4 text-center font-bold text-gray-400">{{ $index + 1 }}</td>
                                    
                                    <!-- JALUR GAMBAR LANGSUNG TANPA PROSES TERMINAL -->
                                    <td class="py-3 px-4 text-center">
                                        <div class="w-24 h-14 rounded-xl overflow-hidden mx-auto bg-gray-50 border border-gray-100 shadow-sm">
                                            @if($post->image)
                                                <img src="/uploads/{{ $post->image }}" alt="{{ $post->title }}" class="w-full h-full object-cover">                                            @else
                                                <div class="w-full h-full flex flex-col items-center justify-center text-gray-400 bg-gray-50/50">
                                                    <span class="text-sm">📷</span>
                                                    <span class="text-[9px] text-gray-300 font-medium mt-0.5">No Image</span>
                                                </div>
                                            @endif
                                        </div>
                                    </td>

                                    <td class="py-4 px-4">
                                        <span class="font-extrabold text-gray-900 block text-sm tracking-tight">{{ $post->title }}</span>
                                        <span class="text-[10px] text-gray-400 mt-1 block font-medium">📅 Dibuat: {{ $post->created_at->format('d M Y') }}</span>
                                    </td>
                                    
                                    <td class="py-4 px-4">
                                        <span class="inline-block text-[10px] font-bold uppercase tracking-wider text-blue-700 bg-blue-50/70 border border-blue-100 px-3 py-1 rounded-lg">
                                            {{ $post->category->name ?? 'Technology' }}
                                        </span>
                                    </td>
                                    
                                    <td class="py-4 px-4 text-center">
                                        @if($post->status == 'published')
                                            <span class="inline-block text-[10px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-100">🚀 Published</span>
                                        @else
                                            <span class="inline-block text-[10px] font-bold text-amber-700 bg-amber-50 px-2.5 py-0.5 rounded-full border border-amber-100">📁 Draft</span>
                                        @endif
                                    </td>
                                    
                                    <td class="py-4 px-4 text-center">
                                        <div class="flex items-center justify-center gap-2.5 font-bold">
                                            <a href="{{ route('posts.show', $post->id) }}" class="text-blue-600 hover:text-blue-800 transition">Lihat</a>
                                            <span class="text-gray-200 font-light">|</span>
                                            <a href="{{ route('posts.edit', $post->id) }}" class="text-amber-600 hover:text-amber-800 transition">Edit</a>
                                            <span class="text-gray-200 font-light">|</span>
                                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-rose-600 hover:text-rose-800 transition">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-12 text-center text-gray-400 font-semibold bg-gray-50/30">
                                        <span class="text-2xl block mb-2">📁</span>
                                        Belum ada artikel yang diterbitkan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>