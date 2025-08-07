<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Produk;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderUserController extends Controller
{
  public function store(Request $request)
{
    $request->validate([
        'nama' => 'required|string',
        'alamat' => 'required|string',
        'nomor_hp' => 'required|string',
        'produk_id' => 'required|array',
        'produk_id.*' => 'exists:produks,id',
        'jumlah' => 'required|array',
        'jumlah.*' => 'integer|min:1',
        'metode' => 'required|string',
        'bukti' => 'nullable|image|max:2048',
    ]);

    \DB::beginTransaction();

    try {
        // Buat Order
        $order = Order::create([
            'nama' => $request->nama,
            'alamat' => $request->alamat,
            'nomor_hp' => $request->nomor_hp,
            'status' => 'pending',
            'harga' => 0,
        ]);

        // Upload bukti jika ada
        $buktiPath = $request->hasFile('bukti')
            ? $request->file('bukti')->store('bukti', 'public')
            : null;

        // Simpan pembayaran
        $order->payment()->create([
            'metode' => $request->metode,
            'bukti' => $buktiPath,
        ]);

        // Hitung total harga dan kurangi stok
        $totalHarga = 0;
        foreach ($request->produk_id as $index => $produkId) {
            $produk = Produk::findOrFail($produkId);
            $jumlah = $request->jumlah[$index] ?? 1;

            if ($produk->stok < $jumlah) {
                throw new \Exception("Stok produk {$produk->nama} tidak mencukupi.");
            }

            // Kurangi stok
            $produk->stok -= $jumlah;
            $produk->save();

            // Simpan detail order
            $order->details()->create([
                'produk_id' => $produkId,
                'jumlah' => $jumlah,
                'harga' => $produk->harga,
            ]);

            $totalHarga += $produk->harga * $jumlah;
        }

        // Update total harga
        $order->update(['harga' => $totalHarga]);

        // Kosongkan keranjang
        session()->forget('cart');

        \DB::commit();

        return redirect()->route('produk.user.index')->with('success', 'Pesanan berhasil dikirim!');
    } catch (\Exception $e) {
        \DB::rollBack();
        return redirect()->back()->with('error', 'Gagal melakukan pemesanan: ' . $e->getMessage());
    }
}


public function add(Request $request)
{
    $produkId = $request->input('produk_id');
    $quantity = $request->input('quantity', 1);

    $produk = Produk::findOrFail($produkId);

    $cart = session()->get('cart', []);

    if (isset($cart[$produkId])) {
        $cart[$produkId]['quantity'] += $quantity;
    } else {
        $cart[$produkId] = [
            'nama' => $produk->nama,
            'harga' => $produk->harga,
            'quantity' => $quantity
        ];
    }

    session()->put('cart', $cart);

    return back()->with('success', 'Produk ditambahkan ke keranjang!');
}

public function create()
{
    $cart = session()->get('cart', []);
    
    if (empty($cart)) {
        return redirect()->back()->with('error', 'Keranjang kosong.');
    }

    return view('user.checkout', compact('cart'));
}
}
