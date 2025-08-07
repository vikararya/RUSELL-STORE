@extends('layouts.admin')

@section('content')
<div class="container mt-4">
  <div class="card shadow-lg border-0">
    <div class="card-header" style="background-color: #f5f5dc; color: #4a4a4a;">
     <h4 class="mb-0">Daftar Produk Hoodie</h4>
        <a href="{{ route('produk.create') }}" class="btn btn-outline-dark btn-sm">
          <i class="fas fa-plus"></i> Tambah Produk
      </a>
    </div>

    <div class="card-body bg-white">
      <div style="overflow-x: auto;">
        <table class="table table-hover align-middle" style="min-width: 1000px;">
          <thead class="table-dark">
            <tr>
              <th>Nama</th>
              <th>Size</th>
              <th>Harga</th>
              <th>Deskripsi</th>
              <th>Stok</th>
              <th>Kategori</th>
              <th>Gambar</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($produks as $produk)
            <tr>
              <td>{{ $produk->nama }}</td>
              <td>{{ $produk->size }}</td>
              <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
              <td>{{ $produk->minus ?? '-' }}</td>
              <td>{{ $produk->stok }}</td>
              <td>{{ $produk->kategori->nama ?? '-' }}</td>
              <td>
                @if($produk->gambar)
                  <img src="{{ asset('storage/' . $produk->gambar) }}" alt="Gambar Produk" width="70" class="rounded shadow-sm">
                @else
                  <span class="text-muted">-</span>
                @endif
              </td>
              <td>
                <div class="d-flex flex-wrap gap-1">
                  <a href="{{ route('produk.edit', $produk->id) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit"></i> Edit
                  </a>
                  <form action="{{ route('produk.destroy', $produk->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Yakin hapus?')" class="btn btn-danger btn-sm">
                      <i class="fas fa-trash-alt"></i> Hapus
                    </button>
                  </form>
                </div>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="8" class="text-center text-muted">Belum ada produk tersedia.</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
