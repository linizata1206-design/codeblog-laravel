<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- KARTU STATISTIK BLOG -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                
                <!-- Total Artikel -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100 p-6 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total Artikel Anda</p>
                        <h3 class="text-3xl font-bold text-gray-900 mt-1">{{ $totalPosts }}</h3>
                    </div>
                    <div class="p-3 bg-blue-50 text-blue-600 rounded-full">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6m-6 4h5"></path></svg>
                    </div>
                </div>

                <!-- Artikel Published -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100 p-6 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Artikel Diterbitkan</p>
                        <h3 class="text-3xl font-bold text-green-600 mt-1">{{ $publishedPosts }}</h3>
                    </div>
                    <div class="p-3 bg-green-50 text-green-600 rounded-full">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>

                <!-- Artikel Draft -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100 p-6 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Artikel Draft</p>
                        <h3 class="text-3xl font-bold text-yellow-600 mt-1">{{ $draftPosts }}</h3>
                    </div>
                    <div class="p-3 bg-yellow-50 text-yellow-600 rounded-full">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                    </div>
                </div>

            </div>

            <!-- KARTU SELAMAT DATANG DENGAN TOMBOL BERANDA -->
<div class="bg-white overflow-hidden shadow-sm sm:rounded-2xl border border-gray-100 p-6 md:p-8 mt-6">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h4 class="text-base font-extrabold text-gray-900 flex items-center gap-1.5">
                Selamat Datang Kembali, Zatalini! 👋
            </h4>
            <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                Melalui panel dashboard ini, Anda dapat memantau perkembangan performa artikel blog Anda dengan cepat. Gunakan tab menu <span class="text-blue-600 font-semibold">Artikel</span> di atas untuk mengelola postingan secara penuh.
            </p>
        </div>
        <!-- TOMBOL KEMBALI KE BERANDA PUBLIK -->
        <a href="/" class="inline-flex items-center gap-1.5 bg-gray-900 hover:bg-gray-800 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-sm transition-all duration-200 shrink-0">
            🌐 Lihat Beranda
        </a>
    </div>
</div>

        </div>
    </div>
</x-app-layout>