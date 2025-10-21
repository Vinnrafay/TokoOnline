<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view ('seller.produk.create');   
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(Request $request)
{
    $validatedData = $request->validate([
        'nama' => 'required|string|max:255',
        'harga' => 'required|integer',
        'stok' => 'required|integer',
        'status' => 'required|in:aktif,nonaktif',  // Fix typo: nonaktifkan → nonaktif
        'deskripsi' => 'nullable|string',
        'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',  // Tambah max size (2MB) buat security
    ]);

    if ($request->hasFile('gambar')) {
        $path = $request->file('gambar')->store('gambar', 'public');  // Simpan di storage/app/public/gambar/
        $validatedData['gambar'] = $path;  // Simpan path lengkap: 'gambar/filename.jpg'
    }

    Produk::create($validatedData);
    return redirect('seller')->with('success', 'Produk berhasil ditambahkan!');  // Tambah flash message biar user tau
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('seller.produk.show', [
            'produks' => Produk::findOrFail($id)
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('seller.produk.edit', [
            'produks' => Produk::findOrFail($id)
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric',
            'stok' => 'required|integer',
            'status' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('gambar', 'public');
        }

        $produk->update($data);

        // setelah edit, kembali ke halaman index seller
        return redirect()->route('seller.index')->with('success', 'Produk berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $produk = Produk::findOrFail($id);
        $produk->delete();
        return redirect()->route('seller.index')->with('success', 'Produk berhasil dihapus!');
    }
}
