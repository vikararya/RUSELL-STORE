@extends('layouts.admin')

@section('content')
<div class="container mt-4">
  <div class="card shadow-lg border-0">
    <div class="card-header" style="background-color: #f5f5dc; color: #4a4a4a;">
      <h4 class="mb-0">Daftar Kategori</h4>
      <a href="{{ route('kategori.create') }}" class="btn btn-light btn-sm">
        <i class="fas fa-plus"></i> Tambah Kategori
      </a>
    </div>

    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover align-middle">
          <thead class="table-dark">
            <tr>
              <th style="width: 60%;">Nama</th>
              <th style="width: 40%;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse($kategoris as $kategori)
            <tr>
              <td class="fw-semibold">{{ $kategori->nama }}</td>
              <td>
                <a href="{{ route('kategori.edit', $kategori) }}" class="btn btn-warning btn-sm me-1">
                  <i class="fas fa-edit"></i> Edit
                </a>
                <form action="{{ route('kategori.destroy', $kategori) }}" method="POST" class="d-inline">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus kategori ini?')">
                    <i class="fas fa-trash-alt"></i> Hapus
                  </button>
                </form>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="2" class="text-center text-muted">Belum ada kategori.</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
