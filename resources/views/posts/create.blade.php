<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center max-w-4xl mx-auto w-full">
            <h2 class="font-bold text-xl text-gray-800 leading-tight tracking-tight">
                {{ __('Tulis Artikel Baru') }}
            </h2>
            <a href="{{ route('posts.index') }}" class="inline-flex items-center gap-1 bg-white border border-gray-200 text-gray-600 hover:text-gray-900 hover:bg-gray-50 text-xs font-semibold px-4 py-2 rounded-xl shadow-sm transition-all duration-200">
                &larr; Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-[#F8FAFC] min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <!-- CARD UTAMA ELEGAN -->
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 md:p-8">
                
                <div class="border-b border-gray-100 pb-5 mb-6">
                    <h3 class="text-base font-extrabold text-gray-900">Buat Konten Berkualitas</h3>
                    <p class="text-xs text-gray-400 mt-1">Isi formulir di bawah ini untuk menerbitkan artikel teknologi terbaru Anda ke sistem publikasi.</p>
                </div>

                <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <!-- 1. JUDUL ARTIKEL -->
                    <div>
                        <label for="title" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Judul Artikel</label>
                        <input type="text" name="title" id="title" value="{{ old('title') }}" required
                            placeholder="Masukkan judul artikel yang menarik..."
                            class="block w-full rounded-xl border-gray-200 bg-gray-50/50 p-3 text-sm text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:ring-blue-500 focus:bg-white transition-all duration-200">
                        @error('title')
                            <p class="text-rose-500 text-xs mt-1.5 font-medium flex items-center gap-1">⚠ {{ $message }}</p>
                        @enderror
                    </div>

                    <!-- GRID DUA KOLOM UNTUK KATEGORI & STATUS -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- 2. KATEGORI -->
                        <div>
                            <label for="category_id" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Kategori</label>
                            <select name="category_id" id="category_id" required
                                class="block w-full rounded-xl border-gray-200 bg-gray-50/50 p-3 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 focus:bg-white transition-all duration-200">
                                <option value="" disabled {{ old('category_id') ? '' : 'selected' }}>-- Pilih Kategori --</option>
                                @forelse ($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @empty
                                    <option value="" disabled>Belum ada kategori, buat dulu di menu Kategori</option>
                                @endforelse
                            </select>
                            @error('category_id')
                                <p class="text-rose-500 text-xs mt-1.5 font-medium flex items-center gap-1">⚠ {{ $message }}</p>
                            @enderror
                        </div>

                        <!-- 3. STATUS -->
                        <div>
                            <label for="status" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Status Publikasi</label>
                            <select name="status" id="status" required
                                class="block w-full rounded-xl border-gray-200 bg-gray-50/50 p-3 text-sm text-gray-900 focus:border-blue-500 focus:ring-blue-500 focus:bg-white transition-all duration-200">
                                <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>📁 Draft (Simpan Internal)</option>
                                <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>🚀 Published (Terbitkan Publik)</option>
                            </select>
                            @error('status')
                                <p class="text-rose-500 text-xs mt-1.5 font-medium flex items-center gap-1">⚠ {{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- 4. UPLOAD GAMBAR ESTETIK -->
                    <div>
                        <label for="image" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Gambar Sampul Premium</label>
                        <div class="relative border border-dashed border-gray-200 bg-gray-50/30 hover:bg-gray-50/70 rounded-2xl p-4 transition-all duration-200 flex items-center justify-between group">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center font-bold text-lg group-hover:scale-105 transition-transform duration-200">
                                    📷
                                </div>
                                <div>
                                    <input type="file" name="image" id="image" class="block w-full text-xs text-gray-500 file:hidden cursor-pointer">
                                    <p class="text-[10px] text-gray-400 mt-0.5">Format didukung: PNG, JPG, JPEG (Maks. 2MB)</p>
                                </div>
                            </div>
                        </div>
                        @error('image')
                            <p class="text-rose-500 text-xs mt-1.5 font-medium flex items-center gap-1">⚠ {{ $message }}</p>
                        @enderror
                    </div>

                    <!-- 5. KONTEN / ISI ARTIKEL -->
                    <div>
                        <label for="content" class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Isi Artikel Lengkap</label>
                        <textarea name="content" id="content" rows="8" required
                            placeholder="Tuliskan gagasan, tutorial, atau jurnal teknologi Anda secara detail di sini..."
                            class="block w-full rounded-xl border-gray-200 bg-gray-50/50 p-4 text-sm text-gray-900 placeholder-gray-400 focus:border-blue-500 focus:ring-blue-500 focus:bg-white transition-all duration-200 leading-relaxed">{{ old('content') }}</textarea>
                        @error('content')
                            <p class="text-rose-500 text-xs mt-1.5 font-medium flex items-center gap-1">⚠ {{ $message }}</p>
                        @enderror
                    </div>

                    <!-- TOMBOL AKSI MODERN -->
                    <div class="flex justify-end items-center gap-3 pt-4 border-t border-gray-50">
                        <a href="{{ route('posts.index') }}" class="bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 font-bold py-2.5 px-5 rounded-xl shadow-sm transition text-xs">
                            Batal
                        </a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-6 rounded-xl shadow-sm hover:shadow transition-all duration-200 text-xs">
                            Simpan & Terbitkan
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>