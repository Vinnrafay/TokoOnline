<x-app-layout>
    <div class="p-6 md:p-10 bg-gray-50 dark:bg-gray-900 min-h-screen">

        <!-- Header -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-8 gap-4">
            <div class="flex items-center gap-3">
                <i class="fa-solid fa-store text-indigo-600 dark:text-indigo-400 text-2xl"></i>
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white flex items-center gap-2">
                        <i class="fa-solid fa-wave-square text-indigo-500 text-xl"></i>
                        Halo, {{ Auth::user()->name }}
                    </h1>
                    <p class="text-sm text-gray-500 dark:text-gray-400 flex items-center gap-2">
                        <i class="fa-solid fa-briefcase text-gray-400 text-sm"></i>
                        Selamat datang di pasar digital kamu
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-3 w-full sm:w-auto">
                <div class="relative flex-1 sm:flex-none">
                    <input type="text" placeholder="Cari produk..."
                        class="w-full pl-10 pr-4 py-2.5 text-sm border border-gray-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-800 
                               text-gray-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 text-sm"></i>
                </div>
                <button
                    class="p-2.5 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-300 hover:text-indigo-600 hover:border-indigo-500 transition-colors duration-200 flex items-center gap-1">
                    <i class="fa-solid fa-filter text-lg"></i>
                    <span class="text-xs hidden sm:inline">Filter</span>
                </button>
            </div>
        </div>

        <!-- Daftar Produk -->
        <div class="grid xl:grid-cols-5 lg:grid-cols-4 md:grid-cols-3 sm:grid-cols-2 grid-cols-2 gap-5">
            @forelse ($produks as $item)
                <div class="group relative bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm overflow-hidden 
                           hover:shadow-lg transition-all duration-300 hover:border-indigo-200 dark:hover:border-indigo-800">
                    
                    <!-- Badge -->
                    @if($item->stok > 10)
                        <span class="absolute top-3 left-3 bg-green-100 text-green-800 text-xs font-semibold px-3 py-1.5 rounded-full z-10 shadow-sm">
                            <i class="fa-solid fa-crown mr-1"></i> Terlaris
                        </span>
                    @elseif($item->stok <= 3)
                        <span class="absolute top-3 left-3 bg-red-100 text-red-800 text-xs font-semibold px-3 py-1.5 rounded-full z-10 shadow-sm">
                            <i class="fa-solid fa-clock mr-1"></i> Hampir Habis
                        </span>
                    @else
                        <span class="absolute top-3 left-3 bg-indigo-100 text-indigo-800 text-xs font-semibold px-3 py-1.5 rounded-full z-10 shadow-sm">
                            <i class="fa-solid fa-sparkles mr-1"></i> Baru
                        </span>
                    @endif

                    <!-- Gambar Produk -->
                    <div class="aspect-square overflow-hidden bg-gray-100 dark:bg-gray-700 relative">
                        @if($item->gambar)
                            <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama }}"
                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                            <!-- Quick Wishlist Button -->
                            <button class="absolute top-3 right-3 p-2 bg-white/95 dark:bg-gray-900/95 backdrop-blur-sm rounded-full shadow-lg opacity-0 group-hover:opacity-100 transition-all duration-300 hover:bg-red-50 dark:hover:bg-red-900/20">
                                <i class="fa-solid fa-heart text-red-500 text-sm hover:scale-110 transition-transform"></i>
                            </button>
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-gray-200 to-gray-300 dark:from-gray-700 dark:to-gray-600">
                                <i class="fa-solid fa-image text-4xl text-gray-400"></i>
                            </div>
                        @endif
                    </div>

                    <!-- Info Produk -->
                    <div class="p-4">
                        <h2 class="font-semibold text-sm text-gray-900 dark:text-white mb-3 line-clamp-2 leading-tight hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors flex items-center gap-2">
                            <i class="fa-solid fa-tag text-indigo-500 text-xs"></i>
                            {{ $item->nama }}
                        </h2>

                        <!-- Rating -->
                        <div class="flex items-center mb-3">
                            <div class="flex text-yellow-400 text-xs -space-x-0.5 mr-2">
                                @for ($i = 0; $i < 4; $i++)
                                    <i class="fa-solid fa-star"></i>
                                @endfor
                                <i class="fa-regular fa-star"></i>
                            </div>
                            <span class="text-xs text-gray-500 dark:text-gray-400">4.0</span>
                            <span class="text-xs text-gray-400 ml-1">({{ rand(10,300) }})</span>
                        </div>

                        <!-- Harga dan Diskon -->
                        <div class="flex items-center justify-between mb-4">
                            <p class="text-indigo-600 dark:text-indigo-400 font-bold text-lg flex items-center gap-1">
                                <i class="fa-solid fa-coins text-indigo-500"></i>
                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                            </p>
                            @if(rand(0,1))
                                <span class="px-2.5 py-1 bg-indigo-100 dark:bg-indigo-900 text-indigo-700 dark:text-indigo-300 text-xs font-semibold rounded-full shadow-sm flex items-center gap-1">
                                    <i class="fa-solid fa-percent text-indigo-600 text-xs"></i>
                                    -{{ rand(5,20) }}%
                                </span>
                            @endif
                        </div>

                        <!-- Stok -->
                        <p class="text-xs text-gray-500 dark:text-gray-400 mb-4 flex items-center gap-1">
                            <i class="fa-solid fa-box text-gray-400"></i> Stok: {{ $item->stok }}
                        </p>

                        <!-- Tombol -->
                        <div class="flex flex-col gap-3">
                            <a href="{{ route('order.create', $item->id) }}" 
                               class="flex items-center justify-center gap-2 w-full bg-indigo-600 hover:bg-indigo-700 
                                      text-white py-3 rounded-xl text-sm font-semibold shadow-sm hover:shadow-md 
                                      transition-all duration-200 transform hover:scale-[1.02]">
                                <i class="fa-solid fa-cart-shopping"></i> Beli Sekarang
                            </a>
                            <a href="{{ route('order.create', $item->id) }}" 
                               class="text-xs text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 text-center font-medium transition-colors duration-200 flex items-center justify-center gap-1 pt-1">
                                <i class="fa-solid fa-eye"></i> Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-20">
                    <i class="fa-solid fa-box-open text-6xl text-gray-300 dark:text-gray-600 mb-6"></i>
                    <h3 class="text-gray-500 dark:text-gray-400 text-xl font-semibold mb-2 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-frown text-gray-400"></i>
                        Belum ada produk tersedia
                    </h3>
                    <p class="text-sm text-gray-400 flex items-center justify-center gap-2">
                        <i class="fa-solid fa-search text-gray-400"></i>
                        Coba cek lagi nanti atau jelajahi kategori lain untuk temuan menarik.
                    </p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>