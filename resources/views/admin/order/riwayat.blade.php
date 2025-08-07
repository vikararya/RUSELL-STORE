@extends('layouts.admin')

@section('content')
<div class="container">
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h4 class="card-title mb-0">Riwayat Order (Approved)</h4>
      <form method="GET" action="{{ route('order.riwayat') }}" class="form-inline">
        <label for="bulan" class="mr-2">Filter Bulan:</label>
        <select name="bulan" id="bulan" class="form-control form-control-sm" onchange="this.form.submit()">
          <option value="">-- Semua Bulan --</option>
          @foreach ($bulanTersedia as $item)
            <option value="{{ $item->bulan }}" {{ $bulan == $item->bulan ? 'selected' : '' }}>
              {{ $item->bulan_label }}
            </option>
          @endforeach
        </select>
      </form>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered table-striped">
          <thead class="thead-light">
            <tr>
              <th>Nama</th>
              <th>Alamat</th>
              <th>Produk</th>
              <th>Harga</th>
              <th>Tanggal Order</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($orders as $order)
            <tr>
              <td>{{ $order->nama }}</td>
              <td>{{ $order->alamat }}</td>
              <td>{{ $order->produk->nama ?? '-' }}</td>
              <td>Rp {{ number_format($order->harga, 0, ',', '.') }}</td>
              <td>{{ \Carbon\Carbon::parse($order->created_at)->format('d M Y') }}</td>
            </tr>
            @empty
            <tr>
              <td colspan="5" class="text-center">Tidak ada order bulan ini.</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="mt-3">
        <h5><strong>Total Pendapatan Bulan Ini:</strong> Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h5>
      </div>
    </div>
  </div>
</div>
@endsection
