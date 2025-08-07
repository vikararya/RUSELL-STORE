@extends('layouts.admin')

@section('content')
<div class="row">
  <!-- Kartu 1: Pendapatan Hari Ini -->
  <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
    <div class="card card-stats bg-white shadow rounded">
      <div class="card-body">
        <div class="row">
          <div class="col-5 col-md-4">
            <div class="icon-big text-center text-success">
              <i class="nc-icon nc-money-coins"></i>
            </div>
          </div>
          <div class="col-7 col-md-8">
            <div class="numbers">
              <p class="card-category">Pendapatan Hari Ini</p>
              <p class="card-title">Rp {{ number_format($pendapatanHariIni, 0, ',', '.') }}</p>
            </div>
          </div>
        </div>
      </div>
      <div class="card-footer">
        <hr>
        <div class="stats">
          <i class="fa fa-calendar"></i> {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}
        </div>
      </div>
    </div>
  </div>

  <!-- Kartu 2: Jumlah Order Hari Ini -->
  <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
    <div class="card card-stats bg-white shadow rounded">
      <div class="card-body">
        <div class="row">
          <div class="col-5 col-md-4">
            <div class="icon-big text-center text-info">
              <i class="nc-icon nc-delivery-fast"></i>
            </div>
          </div>
          <div class="col-7 col-md-8">
            <div class="numbers">
              <p class="card-category">Order Hari Ini</p>
              <p class="card-title">{{ $jumlahOrderHariIni }}</p>
            </div>
          </div>
        </div>
      </div>
      <div class="card-footer">
        <hr>
        <div class="stats">
          <i class="fa fa-clock-o"></i> Diperbarui otomatis
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Grafik Order Mingguan -->
<div class="row">
  <div class="col-12 mb-4">
    <div class="card shadow rounded">
      <div class="card-body">
        <h5 class="card-title mb-4">Grafik Order 7 Hari Terakhir</h5>
        <div style="height: 350px;">
          <canvas id="orderChart"></canvas>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Chart.js Script -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('orderChart').getContext('2d');
const orderChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode($orderPerHari->pluck('tanggal')) !!},
        datasets: [{
            label: 'Jumlah Order',
            data: {!! json_encode($orderPerHari->pluck('jumlah')) !!},
            backgroundColor: 'rgba(54, 162, 235, 0.2)',
            borderColor: '#36A2EB',
            borderWidth: 2,
            tension: 0.3,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        scales: {
            y: {
                beginAtZero: true,
                precision: 0
            }
        }
    }
});
</script>
@endsection
