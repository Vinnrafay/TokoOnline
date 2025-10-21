<x-app-layout>
    <div class="min-h-screen bg-gradient-to-b from-gray-900 to-black p-6 md:p-10 text-gray-200">
        <div class="max-w-6xl mx-auto bg-gray-800 shadow-xl rounded-xl overflow-hidden border border-gray-700">

            <div class="px-6 py-4 border-b border-gray-700">
                <h1 class="text-2xl font-bold text-white flex items-center gap-2">
                    <i class="fa-solid fa-clock-rotate-left text-indigo-400"></i>
                    Riwayat Pesanan
                </h1>
            </div>

            @if(session('success'))
                <div class="bg-green-600 text-white px-4 py-2 rounded mb-3">{{ session('success') }}</div>
            @endif

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-300">
                    <thead class="bg-gray-700 text-gray-100 font-semibold uppercase text-xs">
                        <tr>
                            <th class="px-6 py-3">Produk</th>
                            <th class="px-6 py-3">Jumlah</th>
                            <th class="px-6 py-3">Total Harga</th>
                            <th class="px-6 py-3">Kurir</th>
                            <th class="px-6 py-3">Pembayaran</th>
                            <th class="px-6 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($orders as $order)
                            <tr class="border-t border-gray-700 hover:bg-gray-700/40 transition">
                                <td class="px-6 py-3">{{ $order->produk->nama ?? 'Produk dihapus' }}</td>
                                <td class="px-6 py-3">{{ $order->jumlah }}</td>
                                <td class="px-6 py-3 text-indigo-400">Rp {{ number_format($order->total_harga, 0, ',', '.') }}</td>
                                <td class="px-6 py-3">{{ $order->kurir }}</td>
                                <td class="px-6 py-3">{{ $order->metode_pembayaran }}</td>
                                <td class="px-6 py-3">
                                    @switch($order->status)
                                        @case('pending')
                                            <span class="bg-yellow-800 text-yellow-300 px-3 py-1 text-xs rounded-full">Menunggu konfirmasi</span>
                                            @break
                                        @case('dikirim')
                                            <span class="bg-blue-800 text-blue-300 px-3 py-1 text-xs rounded-full">Dikirim</span>
                                            @break
                                        @case('selesai')
                                            <span class="bg-green-800 text-green-300 px-3 py-1 text-xs rounded-full">Selesai</span>
                                            @break
                                        @case('ditolak')
                                            <span class="bg-red-800 text-red-300 px-3 py-1 text-xs rounded-full">Ditolak</span>
                                            @break
                                        @default
                                            <span class="bg-gray-700 text-gray-300 px-3 py-1 text-xs rounded-full">{{ ucfirst($order->status) }}</span>
                                    @endswitch
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center py-6 text-gray-500">Belum ada pesanan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
