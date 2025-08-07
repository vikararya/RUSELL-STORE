<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Payment;

class PaymentController extends Controller
{
    public function create(Order $order)
    {
        return view('admin.payment.create', compact('order'));
    }

   public function store(Request $request)
{
    $request->validate([
        'order_id' => 'required|exists:orders,id',
        'metode' => 'required|in:BCA,QRIS,Transfer,COD',
        'bukti' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        // HAPUS validasi status karena tidak diinput dari form
    ]);

    $buktiPath = null;
    if ($request->hasFile('bukti')) {
        $buktiPath = $request->file('bukti')->store('bukti_pembayaran', 'public');
    }

    Payment::create([
        'order_id' => $request->order_id,
        'metode' => $request->metode,
        'bukti' => $buktiPath,
    ]);

    return redirect()->route('order.index')->with('success', 'Pembayaran berhasil disimpan.');
}

}
