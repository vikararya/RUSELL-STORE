<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produk;

class CartController extends Controller
{
    // Tampilkan isi keranjang
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('user.cart', compact('cart'));
    }

    // Tambahkan produk ke keranjang
  public function add(Request $request)
{
    $request->validate([
        'produk_id' => 'required|exists:produks,id',
        'quantity' => 'required|integer|min:1'
    ]);

    $produk = Produk::findOrFail($request->produk_id);
    $quantity = $request->quantity;

    $cart = session()->get('cart', []);

    if (isset($cart[$produk->id])) {
        // Tambahkan quantity, cek jangan sampai melebihi stok
        $cart[$produk->id]['quantity'] += $quantity;

        // Cek maksimal stok
        if ($cart[$produk->id]['quantity'] > $produk->stok) {
            $cart[$produk->id]['quantity'] = $produk->stok;
        }

    } else {
        $cart[$produk->id] = [
            'nama' => $produk->nama,
            'harga' => $produk->harga,
            'gambar' => $produk->gambar,
            'quantity' => min($quantity, $produk->stok), // batas maksimal stok
        ];
    }

    session()->put('cart', $cart);

    return back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');
}


    // Hapus produk dari keranjang
    public function remove(Request $request)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$request->produk_id])) {
            unset($cart[$request->produk_id]);
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
    
}
