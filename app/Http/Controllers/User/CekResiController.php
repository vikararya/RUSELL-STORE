<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class CekResiController extends Controller
{
    public function form()
    {
        return view('user.cek-resi-form');
    }

    public function cek(Request $request)
{
    $request->validate([
        'query' => 'required|string',
    ]);

    // ✅ AMBIL NILAI YANG BENAR DARI FORM
    $query = $request->input('query');

    $orders = Order::with(['details.produk', 'payment'])
        ->where('nama', 'like', "%$query%")
        ->orWhere('nomor_hp', 'like', "%$query%")
        ->latest()
        ->get();

return view('user.cek-resi-hasil', compact('orders', 'query'));
}

}

