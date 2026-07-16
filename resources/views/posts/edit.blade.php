<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center w-full max-w-7xl mx-auto">
            <h2 class="font-bold text-xl text-gray-800 leading-tight tracking-tight">
                {{ __('Edit Artikel') }}
            </h2>
            <a href="{{ route('posts.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold px-4 py-2.5 rounded-xl shadow-sm transition shrink-0">
                ← Batal
            </a>
        </div>
    </x-slot>

    <div class="py-12 bg-[#F8FAFC] min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100 p-6 md:p-8">
                
                <form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Judul Artikel -->
                    <div>
                        <label for="title" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Judul Artikel</label>
                        <input type="text" name="title" id="title" value="{{ old('title', $post->title) }}" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm p-3 font-medium" required>
                    </div>

                    <!-- Kategori & Status (Grid) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="category_id" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Kategori</label>
                            <select name="category_id" id="category_id" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm p-3 font-medium bg-white">
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ $post->category_id == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="status" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Status Publikasi</label>
                            <select name="status" id="status" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm p-3 font-medium bg-white">
                                <option value="published" {{ $post->status == 'published' ? 'selected' : '' }}>🚀 Published</option>
                                <option value="draft" {{ $post->status == 'draft' ? 'selected' : '' }}>📁 Draft</option>
                            </select>
                        </div>
                    </div>

                    <!-- FITUR BARU: Input & Preview Gambar Estetik -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Gambar Sampul Artikel</label>
                        
                        <div class="flex flex-col md:flex-row gap-4 items-start md:items-center p-4 bg-gray-50 rounded-2xl border border-gray-100">
                            <!-- Tampilan Gambar Sekarang -->
                            <div class="w-32 h-20 rounded-xl overflow-hidden bg-gray-200 border border-gray-200 shadow-sm shrink-0">
                                @if($post->image)
                                    <img src="/uploads/{{ $post->image }}" alt="Current Image" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex flex-col items-center justify-center text-gray-400 bg-gray-100 text-[10px]">
                                        <span>📷</span><span>No Image</span>
                                    </div>
                                @endif
                            </div>

                            <!-- Input Pilih File Baru -->
                            <div class="w-full">
                                <input type="file" name="image" id="image" class="block w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition cursor-pointer">
                                <p class="text-[10px] text-gray-400 mt-2">Biarkan kosong jika tidak ingin mengubah gambar sampul. Format: JPG, PNG, JPEG (Max. 2MB)</p>
                            </div>
                        </div>
                    </div>

                    <!-- Isi Artikel -->
                    <div>
                        <label for="content" class="block text-xs font-bold uppercase tracking-wider text-gray-500 mb-2">Isi Artikel</label>
                        <textarea name="content" id="content" rows="8" class="w-full rounded-xl border-gray-200 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm p-4 font-medium leading-relaxed" required>{{ old('content', $post->content) }}</textarea>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="flex justify-end pt-4 border-t border-gray-100">
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold px-6 py-3 rounded-xl shadow-sm transition duration-150">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>