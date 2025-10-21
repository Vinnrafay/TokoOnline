<x-app-layout>
    <div class="p-6 md:p-8 bg-gray-50 dark:bg-gray-900 min-h-screen">

        <!-- Breadcrumb -->
        <nav class="flex mb-6" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ route('order.riwayat') }}" 
                       class="inline-flex items-center text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400">
                        <i class="fa-solid fa-clock-rotate-left mr-1"></i> Riwayat Pesanan
                    </a>
                </li>
                <li aria-hidden="true">
                    <i class="fa-solid fa-chevron-right text-gray-400 mx-2"></i>
                </li>
                <li class="inline-flex items-center">
                    <span class="text-sm font-medium text-gray-500 dark:text-gray-400">
                        Detail Pesanan #{{ $order->id }}
                    </span>
                </li>
            </ol>
        </nav>

        <!-- Detail Order -->
        <div class="max-w-5xl mx-auto bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden">
            <div class="p-6 md:p-8 border-b border-gray-200 dark:border-gray-700 flex justify-between items-start">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-2 flex items-center gap-2">
                        <i class="fa-solid fa-box text-indigo-500"></i> {{ $order->produk->nama }}
                    </h1>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Dipesan pada {{ $order->created_at->format('d M Y, H:i') }}
                    </p>
                </div>

                <span class="px-3 py-1 rounded-full text-sm font-semibold
                    @if($order->status == 'pending') bg-yellow-100 text-yellow-700
                    @elseif($order->status == 'diproses') bg-blue-100 text-blue-700
                    @elseif($order->status == 'dikirim') bg-purple-100 text-purple-700
                    @elseif($order->status == 'selesai') bg-green-100 text-green-700
                    @else bg-red-100 text-red-700 @endif">
                    {{ ucfirst($order->status) }}
                </span>
            </div>

            <div class="grid md:grid-cols-2 gap-6 p-6 md:p-8">

                <!-- Gambar Produk -->
                <div class="rounded-xl overflow-hidden bg-gray-100 dark:bg-gray-700">
                    @if($order->produk->gambar)
                        <img src="{{ asset('storage/' . $order->produk->gambar) }}" 
                             alt="{{ $order->produk->nama }}"
                             class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-64 flex items-center justify-center">
                            <i class="fa-solid fa-image text-6xl text-gray-400"></i>
                        </div>
                    @endif
                </div>

                <!-- Info Pesanan -->
                <div class="space-y-4">

                    <!-- Harga & Jumlah -->
                    <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">
                            <i class="fa-solid fa-receipt text-indigo-500"></i> Detail Pembelian
                        </h3>
                        <ul class="text-sm text-gray-700 dark:text-gray-300 space-y-2">
                            <li class="flex justify-between"><span>Harga Satuan</span><span>Rp {{ number_format($order->produk->harga, 0, ',', '.') }}</span></li>
                            <li class="flex justify-between"><span>Jumlah</span><span>{{ $order->jumlah }}</span></li>
                            <li class="flex justify-between font-bold border-t border-gray-200 dark:border-gray-600 pt-2">
                                <span>Total Harga</span>
                                <span class="text-indigo-600 dark:text-indigo-400">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Info Pemesan -->
                    <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">
                            <i class="fa-solid fa-user text-indigo-500"></i> Info Pemesan
                        </h3>
                        <ul class="text-sm text-gray-700 dark:text-gray-300 space-y-2">
                            <li><strong>Nama:</strong> {{ $order->nama_pemesan }}</li>
                            <li><strong>Alamat:</strong> {{ $order->alamat }}</li>
                            <li><strong>Metode Pembayaran:</strong> {{ $order->metode_pembayaran }}</li>
                            <li><strong>Kurir:</strong> {{ $order->kurir }}</li>
                        </ul>
                    </div>

                    <!-- Catatan -->
                    @if($order->catatan)
                        <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">
                                <i class="fa-solid fa-sticky-note text-indigo-500"></i> Catatan
                            </h3>
                            <p class="text-sm text-gray-700 dark:text-gray-300">{{ $order->catatan }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="p-6 md:p-8 border-t border-gray-200 dark:border-gray-700 flex justify-end">
                <a href="{{ route('order.riwayat') }}"
                   class="px-4 py-2 rounded-lg bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-200 hover:bg-gray-300 dark:hover:bg-gray-600 transition-colors text-sm font-semibold flex items-center gap-2">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke Riwayat
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
