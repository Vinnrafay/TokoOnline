<x-app-layout>
    <div class="p-6 md:p-8 bg-gray-50 dark:bg-gray-900 min-h-screen">

        <!-- Breadcrumbs -->
        <nav class="flex mb-6" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400">
                        <i class="fa-solid fa-house mr-1"></i> Dashboard
                    </a>
                </li>
                <li aria-hidden="true">
                    <i class="fa-solid fa-chevron-right text-gray-400 mx-2"></i>
                </li>
                <li class="inline-flex items-center">
                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400 flex items-center">
                        <i class="fa-solid fa-tag mr-1"></i> {{ $produks->nama }}
                    </span>
                </li>
            </ol>
        </nav>

        <div class="grid md:grid-cols-2 gap-6 md:gap-8 max-w-7xl mx-auto">

            <!-- LEFT SIDE -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
                <!-- Gambar Produk -->
                <div class="aspect-video bg-gray-100 dark:bg-gray-700 relative group overflow-hidden">
                    @if($produks->gambar)
                        <img src="{{ asset('storage/' . $produks->gambar) }}" alt="{{ $produks->nama }}" 
                             class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                        <!-- Quick Actions -->
                        <div class="absolute top-4 left-4 space-y-2 opacity-0 group-hover:opacity-100 transition-all duration-300">
                            <button class="p-2 bg-white/90 dark:bg-gray-900/90 rounded-full shadow-md hover:bg-white dark:hover:bg-gray-800 transition-colors">
                                <i class="fa-solid fa-expand text-gray-600 text-sm"></i>
                            </button>
                            <button class="p-2 bg-white/90 dark:bg-gray-900/90 rounded-full shadow-md hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                <i class="fa-solid fa-heart text-red-500 text-sm"></i>
                            </button>
                        </div>
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <i class="fa-solid fa-image text-6xl text-gray-400"></i>
                        </div>
                    @endif
                </div>

                <!-- Deskripsi -->
                <div class="p-5 md:p-6">
                    <h2 class="text-lg md:text-xl font-semibold text-gray-900 dark:text-white mb-3 flex items-center gap-2">
                        <i class="fa-solid fa-align-left text-indigo-500"></i> Deskripsi Produk
                    </h2>
                    <div class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed space-y-2">
                        {!! nl2br(e($produks->deskripsi ?? 'Tidak ada deskripsi untuk produk ini.')) !!}
                    </div>
                </div>
            </div>

            <!-- RIGHT SIDE -->
            <div class="space-y-6">

                <!-- Info Produk -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-5 md:p-6 relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-full h-1 bg-indigo-500"></div>

                    <span class="absolute top-4 right-4 text-sm font-semibold text-green-600 dark:text-green-400 flex items-center gap-1">
                        <i class="fa-solid fa-box"></i> Stok {{ $produks->stok }}
                    </span>

                    <h1 class="text-xl md:text-2xl font-bold text-gray-900 dark:text-white mb-3 mt-2 flex items-center gap-2">
                        <i class="fa-solid fa-tag text-indigo-500"></i>
                        {{ $produks->nama }}
                    </h1>

                    <p class="text-3xl md:text-4xl font-extrabold text-indigo-600 dark:text-indigo-400 mb-5 flex items-center gap-2">
                        <i class="fa-solid fa-coins text-indigo-500"></i>
                        Rp {{ number_format($produks->harga, 0, ',', '.') }}
                    </p>

                    <div class="flex justify-between text-sm text-gray-600 dark:text-gray-400 mt-6 border-t border-gray-200 dark:border-gray-700 pt-4">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-credit-card text-indigo-500"></i>
                            <div>
                                <p class="font-medium text-gray-700 dark:text-gray-300">Metode Pembayaran</p>
                                <p class="font-semibold text-gray-900 dark:text-white">Transfer / E-Wallet / COD</p>
                            </div>
                        </div>
                        <div class="text-right flex items-center gap-2">
                            <i class="fa-solid fa-university text-indigo-500"></i>
                            <div>
                                <p class="font-medium text-gray-700 dark:text-gray-300">Rekening Transfer</p>
                                <p class="font-semibold text-gray-900 dark:text-white">12345678 a.n. Pembeli</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Pemesanan -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-5 md:p-6">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-shopping-cart text-indigo-500"></i> Form Pemesanan
                    </h2>
                    <form action="{{ route('order.store') }}" method="POST" class="space-y-4 md:space-y-5">
                        @csrf
                        <input type="hidden" name="produk_id" value="{{ $produks->id }}">
                        <input type="hidden" name="total_harga" id="total_harga" value="{{ $produks->harga }}">

                        <!-- Nama -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 flex items-center gap-2">
                                <i class="fa-solid fa-user text-indigo-500"></i> Nama Pemesan
                            </label>
                            <input type="text" name="nama_pemesan" value="{{ Auth::user()->name }}" readonly
                                   class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 
                                          bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white text-sm">
                        </div>

                        <!-- Alamat -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 flex items-center gap-2">
                                <i class="fa-solid fa-map-marker-alt text-indigo-500"></i> Alamat Lengkap
                            </label>
                            <textarea name="alamat" rows="3" required
                                      class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 
                                             bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm focus:ring-2 
                                             focus:ring-indigo-500 focus:border-transparent focus:outline-none resize-none"></textarea>
                        </div>

                        <!-- Jumlah dan Total -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 flex items-center gap-2">
                                    <i class="fa-solid fa-plus-minus text-indigo-500"></i> Jumlah
                                </label>
                                <input type="number" name="jumlah" id="jumlah" min="1" max="{{ $produks->stok }}" value="1" required
                                       class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 
                                              bg-white dark:bg-gray-700 text-gray-900 dark:text-white text-sm focus:ring-2 
                                              focus:ring-indigo-500 focus:border-transparent focus:outline-none"
                                       oninput="hitungTotal()">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 flex items-center gap-2">
                                    <i class="fa-solid fa-calculator text-indigo-500"></i> Total Harga
                                </label>
                                <input type="text" id="total" value="Rp {{ number_format($produks->harga, 0, ',', '.') }}" readonly
                                       class="w-full px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-600 
                                              bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white text-sm font-semibold">
                            </div>
                        </div>

                        <!-- Metode Pembayaran -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 flex items-center gap-2">
                                <i class="fa-solid fa-credit-card text-indigo-500"></i> Metode Pembayaran
                            </label>
                            <div class="space-y-3">
                                <label class="flex items-center gap-3 cursor-pointer p-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <input type="radio" name="metode_pembayaran" value="Transfer" class="text-indigo-600 rounded">
                                    <span class="text-sm text-gray-700 dark:text-gray-300 flex items-center gap-2">
                                        <i class="fa-solid fa-university text-blue-500"></i> Transfer Bank (12345678 a.n. Pembeli)
                                    </span>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer p-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <input type="radio" name="metode_pembayaran" value="E-Wallet" class="text-indigo-600 rounded" checked>
                                    <span class="text-sm text-gray-700 dark:text-gray-300 flex items-center gap-2">
                                        <i class="fa-solid fa-wallet text-purple-500"></i> E-Wallet (OVO / GoPay / Dana)
                                    </span>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer p-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <input type="radio" name="metode_pembayaran" value="COD" class="text-indigo-600 rounded">
                                    <span class="text-sm text-gray-700 dark:text-gray-300 flex items-center gap-2">
                                        <i class="fa-solid fa-cash-register text-green-500"></i> Bayar di Tempat (COD)
                                    </span>
                                </label>
                            </div>
                        </div>

                        <!-- Kurir -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2 flex items-center gap-2">
                                <i class="fa-solid fa-truck text-indigo-500"></i> Pilih Kurir
                            </label>
                            <div class="space-y-3">
                                <label class="flex items-center gap-3 cursor-pointer p-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <input type="radio" name="kurir" value="JNE" class="text-indigo-600 rounded" checked>
                                    <span class="text-sm text-gray-700 dark:text-gray-300 flex items-center gap-2">
                                        <i class="fa-solid fa-truck text-orange-500"></i> JNE
                                    </span>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer p-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <input type="radio" name="kurir" value="JNT" class="text-indigo-600 rounded">
                                    <span class="text-sm text-gray-700 dark:text-gray-300 flex items-center gap-2">
                                        <i class="fa-solid fa-truck text-blue-500"></i> JNT
                                    </span>
                                </label>
                                <label class="flex items-center gap-3 cursor-pointer p-2 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                                    <input type="radio" name="kurir" value="POS" class="text-indigo-600 rounded">
                                    <span class="text-sm text-gray-700 dark:text-gray-300 flex items-center gap-2">
                                        <i class="fa-solid fa-truck text-red-500"></i> POS Indonesia
                                    </span>
                                </label>
                            </div>
                        </div>

                        <!-- Tombol -->
                        <button type="submit"
                                class="w-full py-3 rounded-lg bg-indigo-600 hover:bg-indigo-700 
                                       text-white font-semibold shadow-sm hover:shadow-md 
                                       transition-all duration-200 text-sm flex items-center justify-center gap-2">
                            <i class="fa-solid fa-arrow-right"></i> Checkout Sekarang
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <script>
        function hitungTotal() {
            let jumlah = document.getElementById('jumlah').value || 1;
            let harga = {{ $produks->harga }};
            let total = harga * parseInt(jumlah);
            document.getElementById('total').value = "Rp " + total.toLocaleString('id-ID');
            document.getElementById('total_harga').value = total;
        }
    </script>
</x-app-layout>