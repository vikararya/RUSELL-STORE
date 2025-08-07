<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Produk;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;


class OrderController extends Controller
{
    public function index()
    {
$orders = Order::with('produk')->latest()->get();
        return view('admin.order.index', compact('orders'));
    }

    public function create()
    {
        $produks = Produk::all();
        return view('admin.order.create', compact('produks'));
    }

  public function store(Request $request)
{
    $request->validate([
        'nama' => 'required',
        'alamat' => 'required',
        'produk_id' => 'required|array',
        'produk_id.*' => 'exists:produks,id',
        'jumlah' => 'required|array',
        'jumlah.*' => 'integer|min:1',
        'metode' => 'required',
        'bukti' => 'nullable|image|max:2048'
    ]);

    // Buat order awal tanpa harga (nanti dihitung setelah detail)
    $order = Order::create([
        'nama' => $request->nama,
        'alamat' => $request->alamat,
        'nomor_hp' => $request->nomor_hp,
        'status' => 'pending',
        'harga' => 0, // default awal
    ]);

    // Simpan bukti pembayaran jika ada
    $buktiPath = $request->hasFile('bukti')
        ? $request->file('bukti')->store('bukti', 'public')
        : null;

    // Simpan data pembayaran
    $order->payment()->create([
        'metode' => $request->metode,
        'bukti' => $buktiPath,
    ]);

    // Hitung total harga dari semua detail produk
    $totalHarga = 0;

    foreach ($request->produk_id as $produkId) {
        $produk = Produk::findOrFail($produkId);
        $jumlah = $request->jumlah[$produkId] ?? 1;

        $order->details()->create([
            'produk_id' => $produkId,
            'jumlah' => $jumlah,
            'harga' => $produk->harga,
        ]);

        $totalHarga += $produk->harga * $jumlah;
    }

    // Simpan total harga ke tabel orders
    $order->update(['harga' => $totalHarga]);

    return redirect()->route('order.index')->with('success', 'Order berhasil ditambahkan.');
}


    public function edit(Order $order)
    {
        $produks = Produk::all();
        return view('admin.order.edit', compact('order', 'produks'));
    }

 public function update(Request $request, Order $order)
{
    // Cek apakah ini hanya update no_resi
    if ($request->has('no_resi') && $request->only(['no_resi'])) {
        $order->update([
            'no_resi' => $request->no_resi,
        ]);

        return redirect()->route('order.index')->with('success', 'No Resi berhasil diperbarui.');
    }

    // Jika update full order
    $request->validate([
        'nama' => 'required',
        'alamat' => 'required',
        'produk_id' => 'required|exists:produks,id',
        'status' => 'required|in:pending,approved,rejected',
        'no_resi' => 'nullable|string',
        'nomor_hp' => 'nullable|string',
    ]);

    $produk = Produk::findOrFail($request->produk_id);

    $order->update([
        'nama' => $request->nama,
        'alamat' => $request->alamat,
        'status' => $request->status,
        'no_resi' => $request->no_resi,
        'nomor_hp' => $request->nomor_hp,
    ]);

    return redirect()->route('order.index')->with('success', 'Order berhasil diupdate.');
}


    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('order.index')->with('success', 'Order berhasil dihapus.');
    }

    public function approve($id)
{
    $order = Order::findOrFail($id);
    $order->status = 'approved';
    $order->save();

    return redirect()->route('order.index')->with('success', 'Order disetujui.');
}

public function reject(Request $request, $id)
{
    $request->validate([
        'alasan_reject' => 'required|string|max:1000',
    ]);

    $order = Order::findOrFail($id);
    $order->status = 'rejected';
    $order->alasan_reject = $request->alasan_reject;
    $order->save();

    return redirect()->route('order.index')->with('success', 'Order ditolak dengan alasan.');
}


public function riwayat(Request $request)
{
    $bulan = $request->get('bulan'); // Format: 2025-07 (Y-m)

    // Ambil data order yang telah di-approve dan filter berdasarkan bulan jika ada
$orders = Order::with('details.produk') // ✅ relasi nested
        ->where('status', 'approved')
        ->when($bulan, function ($query, $bulan) {
            return $query->whereMonth('created_at', substr($bulan, 5, 2))
                         ->whereYear('created_at', substr($bulan, 0, 4));
        })
        ->orderBy('created_at', 'desc')
        ->get();

    // Hitung total pendapatan
    $totalPendapatan = $orders->sum('harga');

    // Ambil daftar bulan yang tersedia dari data order
    $bulanTersedia = Order::where('status', 'approved')
        ->select(
            DB::raw("DATE_FORMAT(created_at, '%Y-%m') as bulan"),
            DB::raw("DATE_FORMAT(created_at, '%M %Y') as bulan_label")
        )
        ->distinct()
        ->orderBy('bulan', 'desc')
        ->get();

    return view('admin.order.riwayat', compact('orders', 'totalPendapatan', 'bulanTersedia', 'bulan'));
}

public function dashboard()
{
    $pendapatanHariIni = Order::whereDate('created_at', now()->toDateString())
        ->where('status', 'approved')
        ->sum('harga');

    $jumlahOrderHariIni = Order::whereDate('created_at', now()->toDateString())
        ->count();

    // Ambil data 7 hari terakhir
    $orderPerHari = collect();
    for ($i = 6; $i >= 0; $i--) {
        $tanggal = Carbon::today()->subDays($i)->toDateString();
        $jumlah = Order::whereDate('created_at', $tanggal)
            ->where('status', 'approved')
            ->count();
        $orderPerHari->push([
            'tanggal' => Carbon::parse($tanggal)->translatedFormat('D, d M'),
            'jumlah' => $jumlah
        ]);
    }

    return view('admin.dashboard', compact('pendapatanHariIni', 'jumlahOrderHariIni', 'orderPerHari'));
}


}
