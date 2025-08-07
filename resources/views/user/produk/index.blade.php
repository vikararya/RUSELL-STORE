<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Produk - RUSSEL</title>
  <script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <script src="https://kit.fontawesome.com/your-kit-code.js" crossorigin="anonymous"></script>
  <style>
    .font-russo {
      font-family: 'Russo One', sans-serif;
    }
  </style>
</head>

<body class="bg-gray-100 font-sans">
<!-- Header -->
<header class="bg-gray-800 text-white py-4 shadow">
  <div class="container mx-auto px-6 flex justify-between items-center">
    <!-- Logo -->
    <a href="{{ url('/dashboard') }}" class="text-2xl font-bold text-yellow-500 font-russo">RUSSEL</a>
    <!-- Navigation -->
    <nav class="hidden md:flex space-x-6 text-xl font-medium">
      <a href="{{ url('/dashboard') }}" class="hover:text-yellow-400">Home</a>
      <a href="{{ url('/service') }}" class="hover:text-yellow-400">Service</a>
      <a href="{{ url('/about') }}" class="hover:text-yellow-400">About</a>
            <a href="{{ url('/cek-resi') }}" class="hover:text-yellow-400">Cek Resi & Status</a>

    </nav>

   <!-- Icons -->
<div class="flex gap-4 items-center">
 @if(session('success'))
  <div id="alert-success" class="mb-4 p-1 bg-green-100 text-green-700 rounded transition-opacity duration-500">
    {{ session('success') }}
  </div>
@endif

@if(session('error'))
  <div id="alert-error" class="mb-4 p-1 bg-red-100 text-red-700 rounded transition-opacity duration-500">
    {{ session('error') }}
  </div>
@endif

<script>
  // Auto-hide success alert
  setTimeout(() => {
    const successAlert = document.getElementById('alert-success');
    if (successAlert) {
      successAlert.style.opacity = '0';
      setTimeout(() => successAlert.remove(), 500); // hapus dari DOM setelah fade out
    }
  }, 3000); // 3 detik

  // Auto-hide error alert
  setTimeout(() => {
    const errorAlert = document.getElementById('alert-error');
    if (errorAlert) {
      errorAlert.style.opacity = '0';
      setTimeout(() => errorAlert.remove(), 500);
    }
  }, 3000);
</script>

  <!-- Tombol Keranjang -->
  <button onclick="tampilkanKeranjang()" title="Keranjang" class="hover:text-yellow-400 relative">
    <i class="fas fa-shopping-cart text-lg"></i>
    @if(session('cart') && count(session('cart')) > 0)
    <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs px-1.5 py-0.5 rounded-full">
      {{ count(session('cart')) }}
    </span>
    @endif
  </button>

  <!-- Modal Keranjang -->
<div id="keranjangModal" class="fixed inset-0 z-50 bg-black bg-opacity-50 hidden items-center justify-center">
  <div class="bg-white w-full max-w-xl rounded-lg shadow-lg p-6 relative max-h-[80vh] overflow-y-auto">
    <!-- Tombol Close -->
    <button onclick="tutupKeranjang()" class="absolute top-2 right-2 text-gray-600 hover:text-red-500">
      <i class="fas fa-times text-xl"></i>
    </button>

    <h2 class="text-xl font-bold mb-4 text-center text-gray-700">Keranjang Belanja</h2>

    @php $cart = session('cart', []); $total = 0; @endphp

    @if(count($cart) > 0)
      <table class="w-full mb-4">
        <thead>
          <tr class="text-sm text-gray-600 border-b">
            <th class="text-left py-2">Produk</th>
            <th class="text-left py-2">Pcs</th>
            <th class="text-left py-2">Harga</th>
            <th class="text-left py-2">Aksi</th>
          </tr>
        </thead>
        <tbody>
          @foreach($cart as $id => $item)
          @php $subtotal = $item['harga'] * $item['quantity']; $total += $subtotal; @endphp
          <tr class="text-sm text-gray-700 border-b">
            <td class="py-2">{{ $item['nama'] }}</td>
            <td class="py-2">{{ $item['quantity'] }}</td>
            <td class="py-2">Rp{{ number_format($subtotal, 0, ',', '.') }}</td>
            <td class="py-2">
              <form method="POST" action="{{ route('cart.remove') }}">
                @csrf
                <input type="hidden" name="produk_id" value="{{ $id }}">
                <button type="submit" class="text-red-500 hover:underline text-xs">Hapus</button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>

      <div class="text-right font-semibold text-gray-800">
        Total: Rp{{ number_format($total, 0, ',', '.') }}
      </div>

      <div class="text-center mt-4">
        <a href="{{ route('order.create') }}"
           class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded inline-block">
          Checkout
        </a>
      </div>
    @else
      <p class="text-gray-500 text-center">Keranjang belanja Anda kosong.</p>
    @endif
  </div>
</div>
<script>
  function tampilkanKeranjang() {
    const modal = document.getElementById('keranjangModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
  }

  function tutupKeranjang() {
    const modal = document.getElementById('keranjangModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }
</script>

      <!-- Profil -->
      <a href="{{ url('/profile') }}" title="Profil" class="hover:text-yellow-400">
        <i class="fas fa-user text-lg"></i>
      </a>

      <!-- Logout -->
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" title="Logout" class="hover:text-red-400">
          <i class="fas fa-sign-out-alt text-lg"></i>
        </button>
      </form>
    </div>
  </div>
</header>
  <!-- Judul -->
   <!-- Info Ongkir Pop-up -->
<div id="info-popup" class="bg-yellow-300 text-gray-800 text-center text-sm py-3 px-4 shadow-md animate-slide-down">
  🚚 <strong>UNTUK ONGKIR DITANGGUNG PEMBELI YA (COD)</strong> – HARGA PASTI MURAH DIBAWAH 60K TERGANTUNG JARAK. TERIMA KASIH 
</div>

<style>
  @keyframes slide-down {
    0% { transform: translateY(-100%); opacity: 0; }
    100% { transform: translateY(0); opacity: 1; }
  }

  .animate-slide-down {
    animation: slide-down 0.5s ease-out;
  }
</style>

  <h2 class="text-3xl font-semibold text-center text-gray-800 mt-8 mb-4">Daftar Produk</h2>
  

  <!-- Main Content -->
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col lg:flex-row gap-6">

<!-- Sidebar Kategori -->
<aside class="w-full lg:w-1/4 h-full bg-white rounded-xl shadow p-5">
  <h3 class="text-lg font-semibold mb-4">Kategori</h3>
  <div class="space-y-2">
    <a href="{{ route('produk.user.index') }}"
       class="block px-4 py-2 rounded-md border text-sm
              {{ request()->get('kategori') ? 'text-gray-600 hover:border-gray-400' : 'bg-yellow-400 text-white font-semibold border-yellow-400' }}">
      Semua Produk
    </a>
    
    @foreach($kategoris as $kategori)
      <a href="{{ route('produk.user.index', ['kategori' => $kategori->id]) }}"
         class="block px-4 py-2 rounded-md border text-sm
               {{ (isset($kategoriId) && $kategoriId == $kategori->id) ? 'bg-yellow-400 text-white font-semibold border-yellow-400' : 'text-gray-600 hover:border-gray-400' }}">
        {{ $kategori->nama }}
      </a>
    @endforeach
  </div>
</aside>

<!-- Produk List -->
<main class="w-full lg:w-3/4 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
  @forelse($produks as $produk)
  <div class="bg-white rounded-xl shadow hover:shadow-lg transition p-4 hover:ring-2 hover:ring-yellow-300">
    <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama }}" class="w-full h-48 object-cover rounded-md mb-3">
    <div class="flex justify-between items-center mb-2">
      <h3 class="text-lg font-semibold">{{ $produk->nama }}</h3>
      <a href="{{ route('produk.user.show', $produk->id) }}"
         class="px-3 py-1 bg-yellow-400 text-white text-sm font-medium rounded-full hover:bg-yellow-500 transition">
        Detail
      </a>
    </div>
    <p class="text-sm text-gray-500 mb-1">Kategori: {{ $produk->kategori->nama ?? '-' }}</p>
    <p class="text-sm text-gray-500 mb-1">Size: {{ $produk->size }}</p>
    <p class="text-sm text-gray-500 mb-1">Stok: {{ $produk->stok }}</p>
    <p class="text-sm font-semibold text-gray-800 mb-3">Rp{{ number_format($produk->harga, 0, ',', '.') }}</p>

    <div class="flex gap-2 mt-2">
      @if($produk->stok > 0)
      <form method="POST" action="{{ route('cart.add') }}" class="flex items-center gap-2">
        @csrf
        <input type="hidden" name="produk_id" value="{{ $produk->id }}">
        <input type="number" name="quantity" value="1" min="1" max="{{ $produk->stok }}"
               class="w-16 px-2 py-1 border rounded text-sm focus:outline-none focus:ring focus:border-yellow-400">
        <button type="submit" class="px-2 py-1 bg-blue-500 text-white text-xs font-medium rounded hover:bg-blue-600 transition">
          + Keranjang
        </button>
      </form>
      @else
      <span class="text-red-500 text-sm font-semibold">Stok Habis</span>
      @endif
    </div>

  </div>
  @empty
    <p class="text-gray-500 col-span-3">Tidak ada produk ditemukan.</p>
  @endforelse
</main>
