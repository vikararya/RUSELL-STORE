<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Hasil Cek Resi - RUSSEL</title>
  <link href="https://fonts.googleapis.com/css2?family=Russo+One&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      background: linear-gradient(to right, #2c3e50, #34495e);
      color: white;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    header {
      background: linear-gradient(to right, #2c3e50, #34495e);
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    nav a {
      color: white;
      margin-left: 15px;
      text-decoration: none;
      font-weight: 600;
      font-size: 18px;
    }
    nav a:hover {
      color: #f9a825;
    }
    .logo {
      font-family: 'Russo One', sans-serif;
      font-size: 24px;
    }
    main {
      flex-grow: 1;
      padding: 40px 20px;
      background: #f9f9f9;
      color: #333;
      border-radius: 10px;
      margin: 40px auto;
      max-width: 800px;
      width: 100%;
      box-shadow: 0 4px 16px rgba(0,0,0,0.2);
    }
    h3 {
      font-family: 'Russo One', sans-serif;
      color: #2c3e50;
      text-transform: uppercase;
      margin-bottom: 20px;
    }
    .card {
      background: #fff;
      border-radius: 8px;
      margin-bottom: 20px;
      padding: 20px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    .badge {
      padding: 6px 12px;
      border-radius: 20px;
      font-size: 14px;
    }
    .bg-secondary { background-color: #6c757d; color: white; }
    .bg-success { background-color: #28a745; color: white; }
    .bg-danger { background-color: #dc3545; color: white; }
    .alert {
      padding: 12px;
      background-color: #f8d7da;
      color: #721c24;
      border-radius: 6px;
      margin-top: 10px;
    }
    .btn {
      display: inline-block;
      padding: 10px 16px;
      background-color: #2c3e50;
      color: white;
      text-decoration: none;
      border-radius: 6px;
      transition: background-color 0.3s ease;
    }
    .btn:hover {
      background-color: #1a252f;
    }
    footer {
      background-color: #333;
      color: white;
      text-align: center;
      padding: 10px 0;
      margin-top: auto;
    }
  </style>
</head>
<body>
  <header>
    <div class="logo">
      <a href="{{ url('/') }}" style="color: white; text-decoration: none;">RUSSEL</a>
    </div>
    <nav>
      <a href="{{ url('/dashboard') }}">Home</a>
      <a href="{{ url('/service') }}">Service</a>
      <a href="{{ url('/about') }}">About</a>
      <a href="{{ url('/cek-resi') }}">Cek Resi</a>
    </nav>
  </header>

  <main>
    <h3>Hasil Cek Resi</h3>

    @if ($orders->isEmpty())
      <div class="alert">
        <strong>Ups!</strong> Tidak ada pesanan ditemukan untuk pencarian: <em>{{ $query }}</em>
      </div>
    @else
      @foreach ($orders as $order)
        <div class="card">
          <h5>Pesanan atas nama: <strong>{{ $order->nama }}</strong></h5>
          <p><strong>Alamat:</strong> {{ $order->alamat }}</p>
          <p><strong>Status:</strong>
            @if($order->status === 'pending')
              <span class="badge bg-secondary"><i class="fas fa-clock"></i> Pending</span>
            @elseif($order->status === 'approved')
              <span class="badge bg-success"><i class="fas fa-check-circle"></i> Disetujui</span>
            @elseif($order->status === 'rejected')
              <span class="badge bg-danger"><i class="fas fa-times-circle"></i> Ditolak</span>
            @endif
          </p>

          @if ($order->status === 'approved' && $order->no_resi)
            <p><strong>No Resi:</strong> {{ $order->no_resi }}</p>
          @endif

          @if ($order->status === 'rejected' && $order->alasan_reject)
            <div class="alert">
              <strong>Alasan Penolakan:</strong> {{ $order->alasan_reject }}
            </div>
          @endif

          <p><strong>Daftar Produk:</strong></p>
          <ul>
            @forelse ($order->details as $detail)
              <li>{{ $detail->produk->nama ?? 'Produk dihapus' }} x {{ $detail->jumlah }} pcs</li>
            @empty
              <li><em>Tidak ada detail produk.</em></li>
            @endforelse
          </ul>

          <p><strong>Total:</strong> Rp {{ number_format($order->harga, 0, ',', '.') }}</p>
        </div>
      @endforeach
    @endif

<a href="{{ route('cek-resi.form') }}" class="btn" style="margin-top: 30px; margin-bottom: 40px;">
  <i class="fas fa-arrow-left"></i> Cek Resi Lain
</a>  </main>

  <footer>
    &copy; {{ date('Y') }} RUSSEL. All rights reserved.
  </footer>
</body>
</html>
