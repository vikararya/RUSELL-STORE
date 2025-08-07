<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;

class ProdukUserController extends Controller
{
    public function index(Request $request)
    {
        $kategoriId = $request->get('kategori');

        $kategoris = Kategori::all(); // Ambil semua kategori

        $produks = Produk::with('kategori')
            ->when($kategoriId, function ($query) use ($kategoriId) {
                return $query->where('kategori_id', $kategoriId);
            })
            ->get();

        return view('user.produk.index', compact('produks', 'kategoris', 'kategoriId'));
    }
    public function show($id)
{
    $produk = Produk::with('kategori')->findOrFail($id);
    return view('user.produk.show', compact('produk'));
}

}
