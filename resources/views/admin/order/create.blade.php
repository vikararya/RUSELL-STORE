@extends('layouts.admin')

@section('content')
<style>
  .produk-card {
    border: 2px solid transparent;
    transition: 0.3s;
  }

  .produk-card.selected {
    border-color: #ffc107; /* kuning keemasan */
    background-color: #fffbea;
  }

  .form-check-input:checked {
    background-color: #ffc107;
    border-color: #ffc107;
  }
</style>

<div class="container mt-4">
  <div class="card shadow-lg border-0">
    <div class="card-header" style="background-color: #f5f5dc; color: #333;">
      <h4 class="mb-0 pt-1">Tambah Order</h4>
    </div>
    <div class="card-body">
      <form action="{{ route('order.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
          <label>Nama</label>
          <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
          <label>Alamat</label>
          <input type="text" name="alamat" class="form-control" required>
        </div>

        <div class="mb-3">
          <label>Nomor HP</label>
          <input type="text" name="nomor_hp" class="form-control">
        </div>

       <div class="mb-3">
  <label class="form-label">Pilih Produk dan Jumlah</label>
  <div class="row">
    @foreach($produks as $produk)
      <div class="col-md-6 col-lg-4 mb-3">
        <div class="card produk-card h-100 shadow-sm">
          <div class="card-body">
            <div class="form-check mb-2">
              <input class="form-check-input produk-checkbox" type="checkbox" name="produk_id[]" value="{{ $produk->id }}" id="produk_{{ $produk->id }}">
              <label class="form-check-label fw-bold" for="produk_{{ $produk->id }}">
                {{ $produk->nama }}
              </label>
              <div class="text-muted small">
                Size: {{ $produk->size }}<br>
                Harga: Rp{{ number_format($produk->harga) }}
              </div>
            </div>
            <div>
              <label class="form-label small">Jumlah</label>
              <input type="number" class="form-control" name="jumlah[{{ $produk->id }}]" placeholder="Jumlah" min="1" value="1">
            </div>
          </div>
        </div>
      </div>
    @endforeach
  </div>
</div>

        <div class="mb-3">
  <label>Total Harga</label>
  <input type="text" id="total-harga" class="form-control bg-light" readonly>
</div>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const checkboxes = document.querySelectorAll('input[name="produk_id[]"]');
    const jumlahInputs = document.querySelectorAll('input[name^="jumlah"]');
    const totalHargaEl = document.getElementById('total-harga');

    const produkHarga = {
      @foreach($produks as $produk)
        {{ $produk->id }}: {{ $produk->harga }},
      @endforeach
    };

    function hitungTotal() {
      let total = 0;

      checkboxes.forEach(cb => {
        const id = parseInt(cb.value);
        const jumlahInput = document.querySelector(`input[name="jumlah[${id}]"]`);
        const jumlah = parseInt(jumlahInput.value || 0);
        const card = cb.closest('.produk-card');

        if (cb.checked && !isNaN(produkHarga[id])) {
          total += produkHarga[id] * jumlah;
          card.classList.add('selected');
        } else {
          card.classList.remove('selected');
        }
      });

      totalHargaEl.value = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
    }

    checkboxes.forEach(cb => cb.addEventListener('change', hitungTotal));
    jumlahInputs.forEach(input => input.addEventListener('input', hitungTotal));

    hitungTotal();
  });
</script>

<script>
  document.querySelector('input[type="file"][name="bukti"]').addEventListener('change', function(e) {
    if (e.target.files.length) {
      e.target.classList.add('is-valid');
    }
  });
</script>

        <div class="mb-3">
          <label>Metode Pembayaran</label>
          <select name="metode" class="form-select" required>
            <option value="">-- Pilih Metode --</option>
            <option value="BCA">Transfer BCA</option>
            <option value="QRIS">QRIS</option>
            <option value="COD">Cash on Delivery</option>
          </select>
        </div>

        <div class="mb-3">
          <label>Bukti Pembayaran <small class="text-muted">(optional jika COD)</small></label>
          <input type="file" name="bukti" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
      </form>
    </div>
  </div>
</div>
@endsection
