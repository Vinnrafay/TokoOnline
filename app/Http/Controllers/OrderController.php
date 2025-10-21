<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use DB;

class OrderController extends Controller
{

public function show(Order $order)
{
    // Pastikan hanya pemilik pesanan yang bisa melihat
    if ($order->user_id !== Auth::id()) {
        abort(403);
    }

    return view('order.show', compact('order'));
}

public function create($id)
{
    $produks = Produk::findOrFail($id);
    return view('order.create', compact('produks'));
}


public function store(Request $request)
{
        // dd($request->all());
    $data = $request->validate([
        'produk_id' => 'required|exists:produks,id',
        'nama_pemesan' => 'required|string',
        'alamat' => 'required|string',
        'jumlah' => 'required|integer|min:1',
        'kurir' => 'required|in:JNE,JNT,POS',
        'metode_pembayaran' => 'required|in:Transfer,E-Wallet,COD',
    ]);

    $produk = Produk::findOrFail($request->produk_id);

    if ($request->jumlah > $produk->stok) {
        return back()->with('error', 'Jumlah melebihi stok tersedia');
    }

    // 💡 Hitung total harga otomatis
    $total_harga = $produk->harga * $request->jumlah;

    Order::create([
        'user_id' => Auth::id(),
        'produk_id' => $request->produk_id,
        'nama_pemesan' => $request->nama_pemesan,
        'alamat' => $request->alamat,
        'jumlah' => $request->jumlah,
        'kurir' => $request->kurir,
        'metode_pembayaran' => $request->metode_pembayaran,
        'status' => 'pending',
        'total_harga' => $total_harga, // Dihitung dari backend
    ]);

    $produk->decrement('stok', $request->jumlah);

    return redirect()->route('order.riwayat')->with('success', 'Pesanan berhasil dibuat! woi');
}


public function riwayat()
{
    $orders = Order::where('user_id', Auth::id())
        ->latest()
        ->get();

    return view('order.riwayat', compact('orders'));
}


}
