@extends('layouts.admin')

@section('content')
<div class="container mt-4">
  <div class="card shadow-lg border-0">
    <div class="card-header" style="background-color: #f5f5dc; color: #333;">
      <h4 class="mb-0 pt-1">Edit Kategori</h4>
    </div>
    <div class="card-body">
      <form action="{{ route('kategori.update', $kategori) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
          <label for="nama" class="form-label">Nama Kategori</label>
          <input type="text" name="nama" id="nama" value="{{ $kategori->nama }}" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
      </form>
    </div>
  </div>
</div>
@endsection
