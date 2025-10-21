<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellerController extends Controller
{
    public function index()
    {
        Auth::user(); // pastikan user terautentikasi

        $produks = Produk::all();
        return view('seller.index', compact('produks'));
    }

    public function riwayat()
    {
        $orders = Order::all();

        return view('seller.riwayat', compact('orders'));
    }

public function acceptOrder($id)
{
    $order = Order::with('produk')->findOrFail($id);

    // Ubah status langsung jadi selesai (atau dikirim dulu kalau mau step-by-step)
    $order->status = 'selesai';
    $order->save();

    return redirect()->back()->with('success', 'Pesanan berhasil diterima dan diselesaikan.');
}

public function declineOrder($id)
{
    $order = Order::with('produk')->findOrFail($id);

    $order->status = 'ditolak';
    $order->save();

    return redirect()->back()->with('error', 'Pesanan telah ditolak.');
}

}
