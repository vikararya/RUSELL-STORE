@extends('layouts.admin')

@section('content')
<!-- Tambahkan di <head> -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Tambahkan sebelum </body> -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<div class="container mt-4">
  <div class="card shadow-lg border-0">
    <div class="card-header" style="background-color: #f5f5dc; color: #333;">
      <div class="d-flex justify-content-between align-items-center">
<h4 class="mb-0" style="margin-top: 10px;">Daftar Order</h4>
      </div>
    </div>

    <div class="card-body bg-white">
      <!-- Tambahkan style untuk memastikan scroll horizontal -->
      <div style="overflow-x: auto; white-space: nowrap;">
        <table class="table table-bordered table-hover align-middle" style="min-width: 1200px;">
          <thead class="table-dark">
            <tr>
              <th>Nama</th>
              <th>Alamat</th>
              <th>No HP</th>
              <th>Produk</th>
              <th>Harga</th>
              <th>No Resi</th>
              <th>Status</th>
              <th>Pembayaran</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($orders as $order)
            <tr>
              <td>{{ $order->nama }}</td>
              <td>{{ $order->alamat }}</td>
              <td>{{ $order->nomor_hp }}</td>
<td>
<ul class="no-bullet mb-0 ps-3">
    @foreach ($order->details as $index => $detail)
      <li>
        {{ $index + 1 }}.
        {{ $detail->produk->nama ?? 'Produk telah dihapus' }}
        @if(isset($detail->produk->size))
          (Size {{ $detail->produk->size }})
        @endif
        x {{ $detail->jumlah }} pcs
      </li>
    @endforeach
  </ul>
</td>
<style>
  ul.no-bullet {
    list-style-type: none;
    padding-left: 0;
  }
</style>

@php
  $totalHarga = $order->details->sum(function($detail) {
    return $detail->jumlah * $detail->harga;
  });
@endphp
<td>Rp {{ number_format($totalHarga, 0, ',', '.') }}</td>
              <td>{{ $order->no_resi ?? '-' }}</td>
              <td>
                @if ($order->status === 'pending')
                  <div class="d-flex flex-wrap gap-1">
                 <div class="d-flex flex-wrap gap-1">
  <form action="{{ route('order.approve', $order->id) }}" method="POST">
    @csrf
    @method('PATCH')
    <button type="submit" class="btn btn-success btn-sm">Approve</button>
  </form>

  <!-- Tombol yang membuka modal reject -->
  <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $order->id }}">
    Reject
  </button>
</div>
<!-- Modal Alasan Reject -->
<div class="modal fade" id="rejectModal{{ $order->id }}" tabindex="-1" aria-labelledby="rejectModalLabel{{ $order->id }}" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" action="{{ route('order.reject', $order->id) }}">
      @csrf
      @method('PATCH')
      <div class="modal-content">
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title" id="rejectModalLabel{{ $order->id }}">Alasan Penolakan</h5>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label for="alasan_reject">Tulis alasan penolakan:</label>
            <textarea name="alasan_reject" class="form-control" rows="3" required></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-danger">Kirim Penolakan</button>
        </div>
      </div>
    </form>
  </div>
</div>

                @else
@php
  $badgeClass = match($order->status) {
    'approved' => 'bg-success text-white',
    'rejected' => 'bg-danger text-white',
    default => 'bg-info text-dark'
  };
@endphp
<span class="badge {{ $badgeClass }} text-capitalize">
  {{ $order->status }}
</span>
                @endif
              </td>
              <td>
                @if ($order->payment)
                  <span class="fw-semibold">{{ $order->payment->metode }}</span><br>
                  @if ($order->payment->bukti)
                    <a href="{{ asset('storage/' . $order->payment->bukti) }}" target="_blank" class="btn btn-outline-primary btn-sm mt-1">Lihat Bukti</a>
                  @endif
                @else
                @endif
              </td>
              <td>
                <div class="d-flex flex-wrap gap-2">
                 @if ($order->status === 'approved')
  <a href="{{ route('order.edit', $order->id) }}" class="btn btn-warning btn-sm">
    <i class="fas fa-edit "></i> Isi No Resi
  </a>
@elseif ($order->status === 'rejected')
  <button class="btn btn-secondary btn-sm" disabled>
    <i class="fas fa-ban"></i> Ditolak
  </button>
@endif
                  <form action="{{ route('order.destroy', $order->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-sm ml-2">
                      <i class="fas fa-trash-alt"></i> Hapus
                    </button>
                  </form>
                </div>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="10" class="text-center text-muted">Belum ada data order.</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
