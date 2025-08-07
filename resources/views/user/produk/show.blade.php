<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>{{ $produk->nama }} - Detail Produk</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Russo+One&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <style>.font-russo { font-family: 'Russo One', sans-serif; }</style>
</head>
<body class="bg-gray-100 font-sans">

<!-- Header -->
<header class="bg-gray-900 text-white px-6 py-4 flex justify-between items-center">
  <a href="{{ url('/dashboard') }}" class="text-2xl font-bold font-russo">RUSSEL</a>
  <a href="{{ url()->previous() }}" class="text-sm hover:text-yellow-400"><i class="fas fa-arrow-left"></i> Kembali</a>
</header>

<div class="max-w-4xl mx-auto mt-10 bg-white p-6 rounded-xl shadow-lg">
  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    
    <!-- Gambar -->
    <div>
<img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama }}" class="w-full h-80 object-contain rounded-lg bg-gray-100">
    </div>

<!-- Detail Produk -->
<div>
  <h2 class="text-2xl font-bold text-gray-800 mb-2">{{ $produk->nama }}</h2>
  <p class="text-gray-600 mb-1">Kategori: <span class="font-medium">{{ $produk->kategori->nama ?? '-' }}</span></p>
  <p class="text-gray-600 mb-1">Ukuran: {{ $produk->size }}</p>
    <p class="text-gray-600 mb-1">Deskripsi: {{ $produk->minus ?: '-' }}</p>

  <!-- ✅ Tambahan Tabel Size -->
  <div class="mt-1">
    <h4 class="text-md font-semibold text-gray-800 mb-2">Panduan Ukuran:</h4>
    <table class="w-full text-sm text-left text-gray-700 border border-gray-200 rounded-lg overflow-hidden">
      <thead class="bg-gray-100 text-gray-600 font-semibold">
        <tr>
          <th class="px-3 py-2">Ukuran</th>
          <th class="px-3 py-2">Panjang (cm)</th>
          <th class="px-3 py-2">Lebar (cm)</th>
        </tr>
      </thead>
      <tbody>
        <tr class="border-t">
          <td class="px-3 py-2">M</td>
          <td class="px-3 py-2">65</td>
          <td class="px-3 py-2">55</td>
        </tr>
        <tr class="border-t">
          <td class="px-3 py-2">L</td>
          <td class="px-3 py-2">67</td>
          <td class="px-3 py-2">55</td>
        </tr>
        <tr class="border-t">
          <td class="px-3 py-2">XL</td>
          <td class="px-3 py-2">70</td>
          <td class="px-3 py-2">55</td>
        </tr>
      </tbody>
    </table>
  </div>
</div>
</body>
</html>
