<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Manajemen Kategori
            </h2>
            <a href="{{ route('categories.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2 rounded-lg">
                + Tambah Kategori Baru
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 bg-green-100 text-green-800 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 bg-red-100 text-red-800 px-4 py-3 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-1">Daftar Kategori Anda</h3>
                <p class="text-gray-500 text-sm mb-6">Kelola kategori yang digunakan untuk mengelompokkan artikel Anda.</p>

                <table class="w-full text-left">
                    <thead>
                        <tr class="text-xs text-gray-500 uppercase border-b">
                            <th class="py-3">No</th>
                            <th class="py-3">Nama Kategori</th>
                            <th class="py-3">Deskripsi</th>
                            <th class="py-3">Jumlah Artikel</th>
                            <th class="py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $index => $category)
                            <tr class="border-b">
                                <td class="py-3">{{ $index + 1 }}</td>
                                <td class="py-3 font-medium">{{ $category->name }}</td>
                                <td class="py-3 text-gray-600">{{ $category->description ?? '-' }}</td>
                                <td class="py-3">{{ $category->posts_count }}</td>
                                <td class="py-3 space-x-2">
                                    <a href="{{ route('categories.edit', $category) }}"
                                       class="text-blue-600 hover:underline">Edit</a>

                                    <form action="{{ route('categories.destroy', $category) }}"
                                          method="POST" class="inline"
                                          onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-gray-500">
                                    Belum ada kategori. Klik "Tambah Kategori Baru" untuk membuat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>