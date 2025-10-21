<x-app-layout>
    <div class="p-6 max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-6">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-4 gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ $produks->nama }}</h1>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Detail lengkap produk Anda.</p>
                </div>
                <div class="flex space-x-3 flex-wrap">
                    <a href="{{ route('seller.index') }}"
                       class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 rounded-lg shadow-sm hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-200 border border-gray-200 dark:border-gray-600">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                        Kembali ke Daftar
                    </a>
                    <a href="{{ route('produk.edit', $produks->id) }}"
                       class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-yellow-500 rounded-lg shadow-sm hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2 transition-all duration-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                        </svg>
                        Edit Produk
                    </a>
                </div>
            </div>

            <!-- Alert sukses (kalau ada dari edit) -->
            @if(session('success'))
                <div class="mb-6 p-4 rounded-lg bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-700 text-green-800 dark:text-green-200">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 mr-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <div>
                            <p class="font-medium">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Detail Card -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
            <!-- Gambar Hero -->
            <div class="bg-gradient-to-r from-gray-50 to-gray-100 dark:from-gray-900 dark:to-gray-800 p-8">
                @if($produks->gambar)
                    <div class="flex justify-center">
                        <img src="{{ asset('storage/' . $produks->gambar) }}" alt="{{ $produks->nama }}" class="w-full max-w-2xl h-80 object-cover rounded-lg shadow-lg">
                    </div>
                @else
                    <div class="w-full max-w-md mx-auto h-80 rounded-lg bg-gray-200 dark:bg-gray-700 flex items-center justify-center border-2 border-dashed border-gray-300 dark:border-gray-600">
                        <svg class="w-20 h-20 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <p class="text-gray-500 dark:text-gray-400 text-sm mt-2">Tidak ada gambar</p>
                    </div>
                @endif
            </div>

            <!-- Info Grid -->
            <div class="p-8 divide-y divide-gray-200 dark:divide-gray-700">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 pb-8">
                    <div>
                        <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-3">Nama Produk</h3>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white leading-tight">{{ $produks->nama }}</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-3">Harga</h3>
                        <p class="text-3xl font-bold text-gray-900 dark:text-white">Rp {{ number_format($produks->harga, 0, ',', '.') }}</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Harga jual per unit</p>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-3">Stok Tersedia</h3>
                        <div class="flex items-center space-x-3">
                            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200">
                                {{ $produks->stok }} unit
                            </span>
                            @if($produks->stok > 0)
                                <span class="text-sm text-green-600 dark:text-green-400">Stok mencukupi</span>
                            @else
                                <span class="text-sm text-red-600 dark:text-red-400">Stok habis</span>
                            @endif
                        </div>
                    </div>
                    <div>
                        <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-3">Status</h3>
                        <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold
                            {{ $produks->status == 'aktif' ? 'bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200' : 'bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200' }}">
                            {{ ucfirst($produks->status) }}
                        </span>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">{{ $produks->status == 'aktif' ? 'Produk siap dijual' : 'Produk tidak aktif' }}</p>
                    </div>
                </div>

                <!-- Deskripsi -->
                @if($produks->deskripsi)
                    <div class="pt-8">
                        <h3 class="text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide mb-4">Deskripsi Produk</h3>
                        <div class="prose prose-sm dark:prose-invert max-w-none">
                            <p class="text-gray-700 dark:text-gray-300 leading-relaxed whitespace-pre-wrap">{{ $produks->deskripsi }}</p>
                        </div>
                    </div>
                @else
                    <div class="pt-8 text-center py-8">
                        <p class="text-gray-500 dark:text-gray-400 italic">Tidak ada deskripsi untuk produk ini.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Aksi Footer -->
        <div class="mt-8 flex justify-end space-x-3">
            <a href="{{ route('seller.index') }}"
               class="inline-flex items-center px-6 py-3 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 rounded-lg shadow-sm hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-200 border border-gray-200 dark:border-gray-600">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali
            </a>
            <form action="{{ route('produk.destroy', $produks->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus produk "{{ $produks->nama }}\"? Aksi ini tidak bisa dibatalkan.')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="inline-flex items-center px-6 py-3 text-sm font-medium text-white bg-red-500 rounded-lg shadow-sm hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-all duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    Hapus Produk
                </button>
            </form>
        </div>
    </div>
</x-app-layout>