@extends('layouts.app')
@section('title', 'Detail Transaksi')
@section('content')
  <header class="container mt-4 d-flex justify-content-between align-items-center" id="breadcrumb">
    <h2 class="text-white fw-semibold">Transaksi</h2>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb text-white">
        <li class="breadcrumb-item"><a href="#" class="text-white text-decoration-none">Beranda</a></li>
        <li class="breadcrumb-item text-white active" aria-current="page">Detail Transaksi</li>
      </ol>
    </nav>
  </header>

  @role('kasir')
    <div class="container mt-4 responsive-content">
      <div class="row">
        <div class="col-md-8 mb-3">
          <div class="bg-glass text-center text-white p-4 overflow-auto" style="height: 550px">
            <div class="table-responsive">
              <table class="table align-middle">
                <thead>
                  <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nama</th>
                    <th scope="col">Kode</th>
                    <th scope="col">Tanggal</th>
                    <th scope="col">Status</th>
                    <th scope="col">Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  @php $no = 1; @endphp
                  @foreach ($data as $item)
                    @if (in_array($item->status, ['Done','Canceled','Rejected']))
                      <tr>
                        <th scope="row">{{ $no++ }}</th>
                        <td>{{ $item->user->name }}</td>
                        <td>{{ $item->code }}</td>
                        <td>{{ $item->created_at->format('d F Y, H:i:s') }}</td>
                        <td>
                          <span class="badge 
                            {{ $item->status == 'Done' ? 'text-bg-success' : '' }} 
                            {{ $item->status == 'Rejected' ? 'text-bg-danger' : '' }} 
                            {{ $item->status == 'Canceled' ? 'text-bg-danger' : '' }}">
                            @php
                              $statusMap = [
                                'Done' => 'Selesai',
                                'Canceled' => 'Dibatalkan',
                                'Rejected' => 'Ditolak',
                              ];
                            @endphp
                            {{ $statusMap[$item->status] ?? $item->status }}
                          </span>
                        </td>
                        <td>
                          <a href="{{ route('app.transactions.show', ['code' => $item->code, 'id' => $item->id]) }}"
                            class="text-white text-decoration-none d-inline-block rounded-3"
                            style="padding: 6px 6px; background-color: rgba(255,255,255,0.2);" title="Lihat Detail">
                            <span class="d-flex justify-content-center align-items-center">
                              <iconify-icon icon="ph:eye" width="25px"></iconify-icon>
                            </span>
                          </a>
                        </td>
                      </tr>
                    @endif
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <div class="col-md-4 mb-3">
          <div class="bg-glass text-white p-4 overflow-auto" style="height: 550px">
            <!-- Header Struk -->
            <div class="text-center mb-4">
              <h4 class="fw-bold">STRUK PEMBAYARAN</h4>
              <div class="border-bottom border-2 pb-2">
                <small>Kode: {{ $dataBuyer->code }}</small><br>
                <small>{{ $dataBuyer->created_at->format('d F Y, H:i:s') }}</small>
              </div>
            </div>

            <!-- Info Customer -->
            <div class="mb-3">
              <div class="row">
                <div class="col-4">
                  <div class="overflow-hidden rounded-pill mx-auto" style="width: 60px; height: 60px;">
                    <img src="{{ asset('assets/img/photo-profile.jpg') }}" alt="" width="100%">
                  </div>
                </div>
                <div class="col-8">
                  <div class="text-start">
                    <h6 class="mb-1">{{ $dataBuyer->user->name }}</h6>
                    <small>{{ $dataBuyer->user->email }}</small>
                  </div>
                </div>
              </div>
            </div>

            <!-- Info Pesanan -->
            <div class="mb-3">
              <div class="table-responsive">
                <table class="table table-sm text-start" id="table-custom">
                  <tr>
                    <td class="fw-semibold">Jenis Pesanan</td>
                    <td>:</td>
                    <td>{{ $dataBuyer->order_type }}</td>
                  </tr>
                  <tr>
                    <td class="fw-semibold">Pembayaran</td>
                    <td>:</td>
                    <td>{{ $dataBuyer->payment_method }}</td>
                  </tr>
                  @if($dataBuyer->table_id)
                  <tr>
                    <td class="fw-semibold">No. Meja</td>
                    <td>:</td>
                    <td>{{ $dataBuyer->table_id }}</td>
                  </tr>
                  @endif
                  @if($dataBuyer->address && $dataBuyer->order_type == 'Delivery')
                  <tr>
                    <td class="fw-semibold">Alamat</td>
                    <td>:</td>
                    <td>{{ $dataBuyer->address }}</td>
                  </tr>
                  @endif
                  @if($dataBuyer->phone_number)
                  <tr>
                    <td class="fw-semibold">No. Telepon</td>
                    <td>:</td>
                    <td>{{ $dataBuyer->phone_number }}</td>
                  </tr>
                  @endif
                </table>
              </div>
            </div>

            <hr class="border-2">

            <!-- List Item Pesanan -->
            <div class="mb-3">
              <h6 class="fw-semibold mb-3">ITEM PESANAN</h6>
              @php $totalPrice = 0; @endphp
              @foreach ($order as $data_order)
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <div class="flex-grow-1">
                    <div class="fw-semibold">{{ $data_order->menu->name }}</div>
                    <small>{{ $data_order->quantity }} x Rp {{ number_format($data_order->menu->price, 0, ',', '.') }}</small>
                  </div>
                  <div class="text-end">
                    @php
                      $subtotal = $data_order->menu->price * $data_order->quantity;
                      $totalPrice += $subtotal;
                    @endphp
                    <span class="fw-semibold">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                  </div>
                </div>
              @endforeach
            </div>

            <hr class="border-2">

            <!-- Ringkasan Pembayaran (Format Struk) -->
            <div class="mb-3">
              <div class="d-flex justify-content-between mb-2">
                <span class="fw-semibold">SUBTOTAL:</span>
                <span class="fw-semibold">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
              </div>
              
              @if($orderPayment && $orderPayment->paid_amount && $orderPayment->paid_amount > 0)
              <div class="d-flex justify-content-between mb-2">
                <span class="fw-semibold">BAYAR:</span>
                <span class="fw-semibold">Rp {{ number_format($orderPayment->paid_amount, 0, ',', '.') }}</span>
              </div>
              
              <div class="d-flex justify-content-between mb-2">
                <span class="fw-semibold">KEMBALIAN:</span>
                <span class="fw-semibold {{ $orderPayment->change_amount >= 0 ? 'text-success' : 'text-danger' }}">
                  Rp {{ number_format($orderPayment->change_amount ?? 0, 0, ',', '.') }}
                </span>
              </div>
              @else
              <div class="d-flex justify-content-between mb-2">
                <span class="fw-semibold">TOTAL BAYAR:</span>
                <span class="fw-semibold text-warning">Rp {{ number_format($totalPrice, 0, ',', '.') }}</span>
              </div>
              <div class="text-center">
                <small class="text-muted">Belum ada data pembayaran</small>
              </div>
              @endif
            </div>

            <hr class="border-2">

            <!-- Status -->
            <div class="text-center">
              <div class="mb-2">
                <span class="fw-semibold">Status Pembayaran:</span>
                @if ($dataBuyer->status == 'Process' || $dataBuyer->status == 'Done')
                  <span class="badge text-bg-success ms-1">LUNAS</span>
                @else
                  <span class="badge text-bg-warning ms-1">BELUM LUNAS</span>
                @endif
              </div>
              
              <div class="mb-3">
                <span class="fw-semibold">Status Pesanan:</span>
                @php
                  $statusMapBuyer = [
                    'Done' => 'SELESAI',
                    'Canceled' => 'DIBATALKAN',
                    'Rejected' => 'DITOLAK',
                    'Pending' => 'MENUNGGU',
                    'Process' => 'DIPROSES',
                  ];
                @endphp
                <span class="badge ms-1
                  {{ $dataBuyer->status == 'Done' ? 'text-bg-success' : '' }} 
                  {{ $dataBuyer->status == 'Rejected' ? 'text-bg-danger' : '' }} 
                  {{ $dataBuyer->status == 'Canceled' ? 'text-bg-danger' : '' }}
                  {{ $dataBuyer->status == 'Process' ? 'text-bg-info' : '' }}
                  {{ $dataBuyer->status == 'Pending' ? 'text-bg-warning' : '' }}">
                  {{ $statusMapBuyer[$dataBuyer->status] ?? $dataBuyer->status }}
                </span>
              </div>

              @if($orderPayment && $orderPayment->payment_confirmed_at)
              <small class="text-white">
                Pembayaran dikonfirmasi: {{ \Carbon\Carbon::parse($orderPayment->payment_confirmed_at)->format('d/m/Y H:i') }}
              </small>
              @endif
            </div>

            <hr class="border-2">
            
            <!-- Footer Struk -->
            <div class="text-center">
              <small class="text-white">
                Terima kasih atas pesanan Anda!<br>
                Semoga hari Anda menyenangkan
              </small>
            </div>
          </div>
        </div>
      </div>
    </div>
  @endrole

  <style>
    .table {
      --bs-table-bg: none;
      --bs-table-color: white;
    }
    .table td,
    .table th {
      white-space: nowrap;
    }
    #table-custom td,
    #table-custom th {
      white-space: normal;
      padding: 0.25rem 0.5rem;
      border: none;
    }
    #table-custom {
      font-size: 0.9rem;
    }
    .bg-glass {
      backdrop-filter: blur(10px);
      background: rgba(255, 255, 255, 0.1);
    }
    .struk-item {
      border-bottom: 1px dashed rgba(255,255,255,0.3);
      padding-bottom: 0.5rem;
      margin-bottom: 0.5rem;
    }
    .struk-item:last-child {
      border-bottom: none;
    }
  </style>
@endsection