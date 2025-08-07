<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Kategori;


class ProdukController extends Controller
{
    public function index()
    {
$produks = Produk::latest()->get(); // urut berdasarkan kolom `created_at` DESC
        return view('admin.produk.index', compact('produks'));
    }

  public function create()
{
    $kategoris = Kategori::all();
    return view('admin.produk.create', compact('kategoris'));
}
   public function store(Request $request)
{
 $request->validate([
    'nama' => 'required',
'size' => 'required|string',
    'harga' => 'required|integer',
    'minus' => 'nullable|string',
    'stok' => 'required|integer',
    'kategori_id' => 'required|exists:kategoris,id', // ← ini penting
    'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
]);

    $data = $request->all();

    if ($request->hasFile('gambar')) {
        $data['gambar'] = $request->file('gambar')->store('produk', 'public');
    }

    Produk::create($data);

    return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan.');
}


    public function show(Produk $produk)
    {
        return view('admin.produk.show', compact('produk'));
    }

   public function edit(Produk $produk)
{
    $kategoris = Kategori::all();
    return view('admin.produk.edit', compact('produk', 'kategoris'));
}


    public function update(Request $request, Produk $produk)
{
   $request->validate([
    'nama' => 'required',
'size' => 'required|string',
    'harga' => 'required|integer',
    'stok' => 'required|integer',
    'kategori_id' => 'required|exists:kategoris,id',
    'gambar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'minus' => 'nullable|string', // ✅ Tambah ini
    ]);

    $data = $request->all();

    if ($request->hasFile('gambar')) {
        $data['gambar'] = $request->file('gambar')->store('produk', 'public');
    }

    $produk->update($data);

    return redirect()->route('produk.index')->with('success', 'Produk berhasil diupdate.');
}

    public function destroy(Produk $produk)
    {
        $produk->delete();
        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus.');
    }
}
