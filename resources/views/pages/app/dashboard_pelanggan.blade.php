@extends('layouts.app')
@section('title', 'Dasbor')
@section('content')
  <header class="container mt-4 d-flex justify-content-between align-items-center" id="breadcrumb">
    <h2 class="text-white fw-semibold">Dasbor</h2>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb text-white">
        <li class="breadcrumb-item"><a href="#" class="text-white text-decoration-none">Beranda</a></li>
        <li class="breadcrumb-item text-white active" aria-current="page">Dasbor</li>
      </ol>
    </nav>
  </header>
  <div class="container mt-4 responsive-content">
    <div class="row mb-1">
      <div class="col-md-4 mb-3">
        <div class="bg-glass text-center text-white py-4 position-relative">
          <h1 class="fw-bold" style="font-size: 60pt;">{{ number_format($totalPurchases) }}</h1>
          <h5>Total Pembelian</h5>
          <div class="position-absolute" style="bottom: 0; right: 0;">
            <iconify-icon icon="game-icons:coffee-beans" width="90px"
              style="color: rgba( 255, 255, 255, 0.2);"></iconify-icon>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-3">
        <div class="bg-glass text-center text-white py-4 position-relative">
          <h1 class="fw-bold" style="font-size: 60pt;">{{ number_format($totalCart) }}</h1>
          <h5>Total Keranjang</h5>
          <div class="position-absolute" style="bottom: 0; right: 0;">
            <iconify-icon icon="game-icons:coffee-beans" width="90px"
              style="color: rgba( 255, 255, 255, 0.2);"></iconify-icon>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-3">
        <div class="bg-glass text-center text-white py-4 position-relative">
          <h1 class="fw-bold" style="font-size: 60pt;">{{ number_format($totalSales) }}</h1>
          <h5>Total Penjualan</h5>
          <div class="position-absolute" style="bottom: 0; right: 0;">
            <iconify-icon icon="game-icons:coffee-beans" width="90px"
              style="color: rgba( 255, 255, 255, 0.2);"></iconify-icon>
          </div>
        </div>
      </div>
    </div>

    <div class="row mb-1">
      <div class="col-md-8 mb-3">
        <div class="bg-glass text-start text-white p-3" style="min-height:320px;">
          <h5>Statistik</h5>
          {{-- HANYA SATU container chart --}}
          <div>{!! $chart->container() !!}</div>
        </div>
      </div>

      <div class="col-md-4 mb-3">
        <div class="bg-glass text-start text-white p-3" style="height: 350px; overflow-y: auto;">
          <h5 class="mb-4">Produk Teratas</h5>

          @forelse ($topProducts as $row)
            @php
              $m = $row->menu;
              $img = $m?->image ?? null;
              if (is_array($img)) { $img = $img[0] ?? null; }
            @endphp
            <div class="d-flex align-items-center mb-3">
              <div class="d-flex justify-content-center align-items-center rounded-4"
                style="width: 80px; height: 80px;  background: rgba( 255, 255, 255, 0.2 );">
                @if ($m && $img)
                  <img src="{{ asset('storage/menu/'.$img) }}" alt="{{ $m->name }}" width="100%">
                @else
                  <img src="{{ asset('assets/img/placeholder.png') }}" alt="-" width="100%">
                @endif
              </div>
              <div class="ms-3">
                <div class="fw-semibold fs-6">{{ $m->name ?? 'Tidak diketahui' }}</div>
                <div>Rp. {{ number_format($m->price ?? 0, 0, ',', '.') }}</div>
                <small class="text-white-50">Terjual: {{ $row->total_qty }}</small>
              </div>
            </div>
          @empty
            <div class="text-white-50">Belum ada data.</div>
          @endforelse

        </div>
      </div>
    </div>
  </div>

  {{-- Chart.js CDN --}}
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  {{-- Global defaults agar cocok tema gelap --}}
  <script>
    if (window.Chart) {
      // Warna teks default (legend, title, ticks)
      Chart.defaults.color = '#ffffff';

      // Legend label: putih & lebih besar
      if (Chart.defaults.plugins && Chart.defaults.plugins.legend) {
        Chart.defaults.plugins.legend.labels.color = '#ffffff';
        Chart.defaults.plugins.legend.labels.font = { size: 16, weight: '600' };
      }

      // Grid & border lembut
      Chart.defaults.borderColor = 'rgba(255,255,255,0.12)';
      Chart.defaults.scale.grid = { color: 'rgba(255,255,255,0.12)' };

      // Ticks sumbu
      Chart.defaults.scales = Chart.defaults.scales || {};
    }
  </script>

  {{-- Render script chart dari ConsoleTVs/Charts --}}
  {!! $chart->script() !!}
@endsection
