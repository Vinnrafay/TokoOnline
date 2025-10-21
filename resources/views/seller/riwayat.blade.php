<x-app-layout>
    <div class="min-h-screen bg-gray-900 p-6 text-gray-200">
        <div class="max-w-5xl mx-auto bg-gray-800 rounded-xl overflow-hidden border border-gray-700">
            <div class="p-5 border-b border-gray-700">
                <h1 class="text-2xl font-bold text-white">
                    <i class="fa-solid fa-clock-rotate-left text-indigo-400"></i>
                    Riwayat Penjualan
                </h1>
            </div>

            @if(session('success'))
                <div class="bg-green-600 text-white px-4 py-2 rounded mb-3">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="bg-red-600 text-white px-4 py-2 rounded mb-3">{{ session('error') }}</div>
            @endif

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-300">
                    <thead class="bg-gray-700 text-gray-100 uppercase text-xs">
                        <tr>
                            <th class="px-6 py-3">Pembeli</th>
                            <th class="px-6 py-3">Produk</th>
                            <th class="px-6 py-3">Jumlah</th>
                            <th class="px-6 py-3">Total Harga</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $o)
                            <tr class="border-t border-gray-700 hover:bg-gray-700/40">
                                <td class="px-6 py-3">{{ $o->user->name ?? 'User dihapus' }}</td>
                                <td class="px-6 py-3">{{ $o->produk->nama ?? 'Produk dihapus' }}</td>
                                <td class="px-6 py-3">{{ $o->jumlah }}</td>
                                <td class="px-6 py-3 text-indigo-400">Rp {{ number_format($o->total_harga, 0, ',', '.') }}</td>
                                <td class="px-6 py-3">
                                    <span class="bg-gray-700 text-gray-300 text-xs px-3 py-1 rounded-full">{{ ucfirst($o->status) }}</span>
                                </td>
                                <td class="px-6 py-3 text-center">
                                    @if($o->status === 'pending')
                                        <div class="flex justify-center gap-2">
                                            <form action="{{ route('seller.order.accept', $o->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="bg-green-600 hover:bg-green-700 px-3 py-1 rounded text-xs text-white font-medium">
                                                    Accept
                                                </button>
                                            </form>
                                            <form action="{{ route('seller.order.decline', $o->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="bg-red-600 hover:bg-red-700 px-3 py-1 rounded text-xs text-white font-medium">
                                                    Decline
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-gray-400 text-xs italic">{{ ucfirst($o->status) }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center py-6 text-gray-500">Belum ada penjualan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
