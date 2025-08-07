@extends('layouts.admin')

@section('content')
<div class="container mt-4">
  <div class="card shadow-lg border-0">
    <div class="card-header" style="background-color: #f5f5dc; color: #333;">
      <h4 class="mb-0 pt-1">Edit Produk</h4>
    </div>

    <div class="card-body">
      <form action="{{ route('produk.update', $produk) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
          <label for="nama" class="form-label">Nama Produk</label>
          <input type="text" name="nama" value="{{ $produk->nama }}" class="form-control" required>
        </div>

           <style>
  .size-options {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-top: 8px;
  }

  .size-option {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    background-color: #f0f0f0;
    border: 2px solid #ccc;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-weight: bold;
    transition: all 0.3s ease;
  }

  .size-option:hover {
    border-color: #000;
    background-color: #e0e0e0;
  }

  input[type="radio"] {
    display: none;
  }

  input[type="radio"]:checked + label.size-option {
    background-color: #000;
    color: white;
    border-color: #000;
  }
</style>

<div class="mb-3">
  <label class="form-label">Size</label>
  <div class="size-options">
    @foreach (['M', 'L', 'XL', 'XXL'] as $size)
      <div>
        <input type="radio" name="size" id="size_{{ $size }}" value="{{ $size }}" required>
        <label for="size_{{ $size }}" class="size-option">{{ $size }}</label>
      </div>
    @endforeach
  </div>
</div>

        <div class="mb-3">
          <label for="harga" class="form-label">Harga</label>
          <input type="number" name="harga" value="{{ $produk->harga }}" class="form-control" required>
        </div>

        <div class="mb-3">
          <label for="stok" class="form-label">Stok</label>
          <input type="number" name="stok" value="{{ $produk->stok }}" class="form-control" required>
        </div>

        <div class="mb-3">
          <label for="kategori_id" class="form-label">Kategori</label>
          <select name="kategori_id" class="form-select" required>
            @foreach($kategoris as $kategori)
              <option value="{{ $kategori->id }}" {{ $produk->kategori_id == $kategori->id ? 'selected' : '' }}>
                {{ $kategori->nama }}
              </option>
            @endforeach
          </select>
        </div>
         <div class="mb-3">
  <label for="minus" class="form-label">Deskripsi</label>
  <textarea name="minus" id="minus" class="form-control" rows="3" placeholder="Contoh: Ada sedikit noda, sablon retak, dll."></textarea>
</div>

        <div class="mb-3">
          <label for="gambar" class="form-label">Gambar (Opsional)</label>
          <input type="file" name="gambar" id="gambar" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
      </form>
    </div>
  </div>
</div>
@endsection
