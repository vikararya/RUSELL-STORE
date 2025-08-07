<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Checkout - RUSSEL</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Inter', sans-serif; }
  </style>
</head>
<body class="bg-gray-100">

  <div class="min-h-screen flex items-center justify-center px-4">
    <div class="w-full max-w-2xl bg-white p-8 rounded-xl shadow-xl">
      <h2 class="text-3xl font-bold text-center text-gray-800 mb-8">Checkout Pesanan</h2>
      <form method="POST" action="{{ route('order.store') }}" enctype="multipart/form-data" class="space-y-6">
        @csrf
        <!-- Informasi Pelanggan -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
            <input type="text" name="nama" class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-yellow-400 focus:outline-none" required>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nomor HP</label>
            <input type="text" name="nomor_hp" class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-yellow-400 focus:outline-none" required>
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
          <textarea name="alamat" rows="3" class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-yellow-400 focus:outline-none" required></textarea>
        </div>

        <!-- Metode Pembayaran -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Metode Pembayaran</label>
          <select name="metode" class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-yellow-400 focus:outline-none" required>
            <option disabled selected>Pilih metode pembayaran</option>
            <option value="BCA">Transfer Bank BRI</option>
            <option value="QRIS">QRIS</option>
          </select>
          <!-- Info Rekening -->
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
  <!-- Rekening 1 -->
  <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 shadow-sm text-center">
    <img src="{{ asset('images/bri.jpg') }}" alt="Rekening BCA" class="mx-auto h-16 mb-2">
    <p class="font-semibold text-gray-800">BRI - 3476900</p>
    <p class="text-sm text-gray-600">a.n. RUSSEL STORE</p>
  </div>

  <!-- Rekening 2 -->
  <div class="bg-gray-50 p-4 rounded-lg border border-gray-200 shadow-sm text-center">
    <img src="{{ asset('images/BARCODE.jpg') }}" alt="QRIS" class="mx-auto h-16 mb-2">
    <p class="font-semibold text-gray-800">QRIS Pembayaran</p>
    <p class="text-sm text-gray-600">Scan kode QR untuk pembayaran</p>
  </div>
</div>

        </div>

        <!-- Bukti Pembayaran -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Upload Bukti Pembayaran (Opsional)</label>
          <input type="file" name="bukti" accept="image/*" class="w-full border border-gray-300 rounded-lg p-2 file:bg-yellow-500 file:text-white file:rounded file:px-4 file:py-1 file:border-0">
        </div>

        <!-- Ringkasan Pesanan -->
        <div>
          <h3 class="text-xl font-semibold text-gray-800 border-b pb-2 mb-4">Ringkasan Pesanan</h3>
          <ul class="divide-y divide-gray-200">
            @php $total = 0; @endphp
            @foreach($cart as $id => $item)
              @php $subtotal = $item['harga'] * $item['quantity']; $total += $subtotal; @endphp
              <li class="flex justify-between items-center py-2">
                <div>
                  <p class="font-medium text-gray-800">{{ $item['nama'] }}</p>
                  <p class="text-sm text-gray-500">x{{ $item['quantity'] }}</p>
                </div>
                <div class="text-right font-semibold text-gray-700">
                  Rp{{ number_format($subtotal, 0, ',', '.') }}
                </div>
                <input type="hidden" name="produk_id[]" value="{{ $id }}">
                <input type="hidden" name="jumlah[]" value="{{ $item['quantity'] }}">
              </li>
            @endforeach
            <li class="flex justify-between font-bold text-lg pt-4">
              <span>Total</span>
              <span class="text-yellow-600">Rp{{ number_format($total, 0, ',', '.') }}</span>
            </li>
          </ul>
        </div>

        <!-- Tombol Submit -->
        <div class="text-right">
          <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 transition text-white font-semibold px-6 py-2 rounded-lg">
            Kirim Pesanan
          </button>
        </div>
      </form>

    </div>
  </div>

</body>
</html>
