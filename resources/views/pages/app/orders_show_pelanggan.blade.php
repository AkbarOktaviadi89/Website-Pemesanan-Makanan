@extends('layouts.app')
@section('title', 'Daftar Pesanan')
@section('content')
    <header class="container mt-4 d-flex justify-content-between align-items-center" id="breadcrumb">
        <h2 class="text-white fw-semibold">Pesanan</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb text-white">
                <li class="breadcrumb-item"><a href="#" class="text-white text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item text-white active" aria-current="page">Daftar Pesanan</li>
            </ol>
        </nav>
    </header>

    @php
        // Pemetaan label status agar tampil bahasa Indonesia (logic tetap pakai nilai asli)
        $statusLabel = [
            'Pending' => 'Menunggu',
            'Process' => 'Diproses',
            'Done' => 'Selesai',
            'Rejected' => 'Ditolak',
            'Canceled' => 'Dibatalkan',
        ];
        $payLabel = [
            'PAID' => 'Lunas',
            'EXPIRED' => 'Kedaluwarsa',
            'PENDING' => 'Menunggu',
        ];
    @endphp

    @role('pelanggan')
        <div class="container mt-4 responsive-content">
            <div class="row">
                <div class="col-md-8 mb-3">
                    <div class="bg-glass text-center text-white p-4 overflow-auto" style="height: 550px">
                        <nav>
                            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                <button class="nav-link active" id="nav-orders-tab" data-bs-toggle="tab"
                                    data-bs-target="#nav-orders" type="button" role="tab" aria-controls="nav-orders"
                                    aria-selected="true">Pesanan</button>
                                <button class="nav-link" id="nav-done-tab" data-bs-toggle="tab" data-bs-target="#nav-done"
                                    type="button" role="tab" aria-controls="nav-done"
                                    aria-selected="false">Selesai</button>
                                <button class="nav-link" id="nav-canceled-tab" data-bs-toggle="tab"
                                    data-bs-target="#nav-canceled" type="button" role="tab" aria-controls="nav-canceled"
                                    aria-selected="false">Dibatalkan</button>
                            </div>
                        </nav>
                        <div class="tab-content" id="nav-tabContent">
                            <div class="tab-pane fade show active" id="nav-orders" role="tabpanel"
                                aria-labelledby="nav-home-tab" tabindex="0">
                                <div class="table-responsive">
                                    <table class="table align-middle">
                                        <thead>
                                            <tr>
                                                <th scope="col">#</th>
                                                <th scope="col">Kode</th>
                                                <th scope="col">Tanggal</th>
                                                <th scope="col">Status</th>
                                                <th scope="col">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php $no = 1; @endphp
                                            @foreach ($data as $item)
                                                @if ($item->user_id == Auth::user()->id)
                                                    @if ($item->status == 'Pending' || $item->status == 'Process')
                                                        <tr>
                                                            <th scope="row">{{ $no++ }}</th>
                                                            <td>{{ $item->code }}</td>
                                                            <td>{{ $item->created_at->format('d F Y, H:i:s') }}</td>
                                                            <td>
                                                                <span
                                                                    class="badge {{ $item->status == 'Pending' ? 'text-bg-warning' : '' }} {{ $item->status == 'Process' ? 'text-bg-primary' : '' }}">
                                                                    {{ $statusLabel[$item->status] ?? $item->status }}
                                                                </span>
                                                            </td>
                                                            <td>
                                                                <a href="{{ route('orders.show', ['code' => $item->code, 'id' => $item->id]) }}"
                                                                    class="text-white text-decoration-none d-inline-block rounded-3"
                                                                    style="padding: 6px 6px; background-color: rgba( 255, 255, 255, 0.2 );"
                                                                    title="Lihat Detail">
                                                                    <span
                                                                        class="d-flex justify-content-center align-items-center ">
                                                                        <iconify-icon icon="ph:eye"
                                                                            width="25px"></iconify-icon>
                                                                    </span>
                                                                </a>
                                                                @if ($item->status != 'Pending')
                                                                    <form action="{{ route('orders.confirmed', $item->code) }}"
                                                                        method="POST" class="d-inline">
                                                                        @csrf
                                                                        @method('PUT')
                                                                        <button type="submit"
                                                                            class="text-white border-0 d-inline-block rounded-3"
                                                                            style="padding: 6px 6px; background-color: rgba( 255, 255, 255, 0.2 );"
                                                                            title="Konfirmasi Selesai">
                                                                            <span
                                                                                class="d-flex justify-content-center align-items-center ">
                                                                                <iconify-icon icon="mingcute:check-line"
                                                                                    width="25px"></iconify-icon>
                                                                            </span>
                                                                        </button>
                                                                    </form>
                                                                @endif
                                                                @if ($item->status != 'Process')
                                                                    <form action="{{ route('orders.canceled', $item->code) }}"
                                                                        method="POST" class="d-inline">
                                                                        @csrf
                                                                        @method('PUT')
                                                                        <button type="submit"
                                                                            class="text-white border-0 d-inline-block rounded-3"
                                                                            style="padding: 6px 6px; background-color: rgba( 255, 255, 255, 0.2 );"
                                                                            title="Batalkan">
                                                                            <span
                                                                                class="d-flex justify-content-center align-items-center ">
                                                                                <iconify-icon icon="uil:times"
                                                                                    width="25px"></iconify-icon>
                                                                            </span>
                                                                        </button>
                                                                    </form>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @endif
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="nav-done" role="tabpanel" aria-labelledby="nav-profile-tab"
                                tabindex="0">
                                <div class="table-responsive">
                                    <table class="table align-middle">
                                        <thead>
                                            <tr>
                                                <th scope="col">#</th>
                                                <th scope="col">Kode</th>
                                                <th scope="col">Tanggal</th>
                                                <th scope="col">Status</th>
                                                <th scope="col">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php $no = 1; @endphp
                                            @foreach ($data as $item)
                                                @if ($item->user_id == Auth::user()->id)
                                                    @if ($item->status == 'Done')
                                                        <tr>
                                                            <th scope="row">{{ $no++ }}</th>
                                                            <td>{{ $item->code }}</td>
                                                            <td>{{ $item->created_at->format('d F Y, H:i:s') }}</td>
                                                            <td>
                                                                <span
                                                                    class="badge {{ $item->status == 'Done' ? 'text-bg-success' : '' }}">
                                                                    {{ $statusLabel[$item->status] ?? $item->status }}
                                                                </span>
                                                            </td>
                                                            <td>
                                                                <a href="{{ route('orders.show', ['code' => $item->code, 'id' => $item->id]) }}"
                                                                    class="text-white text-decoration-none d-inline-block rounded-3"
                                                                    style="padding: 6px 6px; background-color: rgba( 255, 255, 255, 0.2 );"
                                                                    title="Lihat Detail">
                                                                    <span
                                                                        class="d-flex justify-content-center align-items-center ">
                                                                        <iconify-icon icon="ph:eye"
                                                                            width="25px"></iconify-icon>
                                                                    </span>
                                                                </a>
                                                                <a href="{{ route('rating', ['code' => $item->code]) }}"
                                                                    class="text-white text-decoration-none d-inline-block rounded-3"
                                                                    style="padding: 6px 6px; background-color: rgba( 255, 255, 255, 0.2 );"
                                                                    title="Beri Rating">
                                                                    <span
                                                                        class="d-flex justify-content-center align-items-center ">
                                                                        <iconify-icon icon="ph:star"
                                                                            width="25px"></iconify-icon>
                                                                    </span>
                                                                </a>
                                                                <form action="{{ route('orders.destroy', $item->code) }}"
                                                                    method="POST" class="d-inline">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit"
                                                                        class="text-white border-0 d-inline-block rounded-3"
                                                                        style="padding: 6px 6px; background-color: rgba( 255, 255, 255, 0.2 );"
                                                                        title="Hapus">
                                                                        <span
                                                                            class="d-flex justify-content-center align-items-center ">
                                                                            <iconify-icon icon="fluent:delete-12-regular"
                                                                                width="25px"></iconify-icon>
                                                                        </span>
                                                                    </button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @endif
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="nav-canceled" role="tabpanel" aria-labelledby="nav-contact-tab"
                                tabindex="0">
                                <div class="table-responsive">
                                    <table class="table align-middle">
                                        <thead>
                                            <tr>
                                                <th scope="col">#</th>
                                                <th scope="col">Kode</th>
                                                <th scope="col">Tanggal</th>
                                                <th scope="col">Status</th>
                                                <th scope="col">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php $no = 1; @endphp
                                            @foreach ($data as $item)
                                                @if ($item->user_id == Auth::user()->id)
                                                    @if ($item->status == 'Rejected' || $item->status == 'Canceled')
                                                        <tr>
                                                            <th scope="row">{{ $no++ }}</th>
                                                            <td>{{ $item->code }}</td>
                                                            <td>{{ $item->created_at->format('d F Y, H:i:s') }}</td>
                                                            <td>
                                                                <span
                                                                    class="badge {{ $item->status == 'Rejected' ? 'text-bg-danger' : '' }} {{ $item->status == 'Canceled' ? 'text-bg-danger' : '' }}">
                                                                    {{ $statusLabel[$item->status] ?? $item->status }}
                                                                </span>
                                                            </td>
                                                            <td>
                                                                <a href="{{ route('orders.show', ['code' => $item->code, 'id' => $item->id]) }}"
                                                                    class="text-white text-decoration-none d-inline-block rounded-3"
                                                                    style="padding: 6px 6px; background-color: rgba( 255, 255, 255, 0.2 );"
                                                                    title="Lihat Detail">
                                                                    <span
                                                                        class="d-flex justify-content-center align-items-center ">
                                                                        <iconify-icon icon="ph:eye"
                                                                            width="25px"></iconify-icon>
                                                                    </span>
                                                                </a>
                                                                <form action="{{ route('orders.destroy', $item->code) }}"
                                                                    method="POST" class="d-inline">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit"
                                                                        class="text-white border-0 d-inline-block rounded-3"
                                                                        style="padding: 6px 6px; background-color: rgba( 255, 255, 255, 0.2 );"
                                                                        title="Hapus">
                                                                        <span
                                                                            class="d-flex justify-content-center align-items-center ">
                                                                            <iconify-icon icon="fluent:delete-12-regular"
                                                                                width="25px"></iconify-icon>
                                                                        </span>
                                                                    </button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                    @endif
                                                @endif
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div> <!-- /.tab-content -->
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="bg-glass text-white p-4 overflow-auto" style="height: 550px">
                        <header>
                            <h5>Detail</h5>
                        </header>
                        <div class="mt-3">
                            <div class="overflow-hidden rounded-pill mx-auto mb-3" style="width: 100px; height: 100px;">
                                <img src="{{ asset('assets/img/photo-profile.jpg') }}" alt="foto-profil" width="100%">
                            </div>
                            <div class="text-center">
                                <h5>{{ $dataBuyer->user->name }}</h5>
                                <div>{{ $dataBuyer->user->email }}</div>
                                <div class="table-responsive mt-4">
                                    <table class="table text-start" id="table-custom">
                                        <tr>
                                            <td>Jenis Pesanan</td>
                                            <td>:</td>
                                            <td>{{ $dataBuyer->order_type }}</td>
                                        </tr>
                                        <tr>
                                            <td>Metode Pembayaran</td>
                                            <td>:</td>
                                            <td>{{ $dataBuyer->payment_method }}</td>
                                        </tr>
                                        <tr>
                                            <td>Nomor Telepon</td>
                                            <td>:</td>
                                            <td>{{ $dataBuyer->phone_number }}</td>
                                        </tr>
                                        <tr>
                                            <td>Alamat</td>
                                            <td>:</td>
                                            <td>{{ $dataBuyer->address }}</td>
                                        </tr>
                                        <tr>
                                            <td>Nomor Meja</td>
                                            <td>:</td>
                                            <td>{{ $dataBuyer->table_id }}</td>
                                        </tr>
                                        <tr>
                                            <td>Status Pembayaran</td>
                                            <td>:</td>
                                            <td><span
                                                    class="badge {{ $dataBuyer->status == 'Pending' ? 'text-bg-warning' : '' }} {{ $dataBuyer->status == 'Process' ? 'text-bg-primary' : '' }}{{ $dataBuyer->status == 'Rejected' ? 'text-bg-danger' : '' }}{{ $dataBuyer->status == 'Canceled' ? 'text-bg-primary' : '' }} {{ $dataBuyer->status == 'Done' ? 'text-bg-success' : '' }}">
                                                    {{ $dataBuyer->status == 'Pending' ? 'Menunggu' : '' }}
                                                    {{ $dataBuyer->status == 'Process' ? 'Diproses' : '' }}
                                                    {{ $dataBuyer->status == 'Rejected' ? 'Ditolak' : '' }}
                                                    {{ $dataBuyer->status == 'Canceled' ? 'Dibatalkan' : '' }}
                                                    {{ $dataBuyer->status == 'Done' ? 'Selesai' : '' }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>Status</td>
                                            <td>:</td>
                                            <td>
                                                <span
                                                    class="badge
                                                    {{ $dataBuyer->status == 'Pending' ? 'text-bg-warning' : '' }}
                                                    {{ $dataBuyer->status == 'Process' ? 'text-bg-primary' : '' }}
                                                    {{ $dataBuyer->status == 'Rejected' ? 'text-bg-danger' : '' }}
                                                    {{ $dataBuyer->status == 'Canceled' ? 'text-bg-primary' : '' }}
                                                    {{ $dataBuyer->status == 'Done' ? 'text-bg-success' : '' }}">
                                                    {{ $statusLabel[$dataBuyer->status] ?? $dataBuyer->status }}
                                                </span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <div>
                                @php $totalPrice = 0; @endphp
                                @foreach ($order as $data_order)
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="d-flex justify-content-center align-items-center rounded-4 p-2"
                                            style="width: 80px; height: 80px;  background: rgba( 255, 255, 255, 0.2 );">
                                            <img src="{{ asset('storage/menu/' . $data_order->menu->image) }}"
                                                alt="{{ $data_order->menu->name }}" width="100%">
                                        </div>
                                        <div class="ms-3">
                                            <div class="fw-semibold fs-6">{{ $data_order->menu->name }}</div>
                                            <div>Rp. {{ number_format($data_order->menu->price, 0, ',', '.') }}</div>
                                            <div>Jumlah : {{ $data_order->quantity }}</div>
                                        </div>
                                    </div>

                                    @php
                                        $subtotal = $data_order->menu->price * $data_order->quantity;
                                        $totalPrice += $subtotal;
                                    @endphp
                                @endforeach
                            </div>

                            <hr class="border-2">
                            <div class="d-flex justify-content-between">
                                <div>Total :</div>
                                <h5>Rp. {{ number_format($totalPrice, 0, ',', '.') }}</h5>
                            </div>
                            <hr class="border-2">

                            @if (
                                $dataBuyer->payment_method === 'Transfer' &&
                                    ($dataBuyer->payment_status === 'PENDING' || empty($dataBuyer->payment_status)) &&
                                    !empty($dataBuyer->xendit_invoice_url))
                                <a class="btn btn-primary w-100 d-block" href="{{ $dataBuyer->xendit_invoice_url }}"
                                    target="_blank" rel="noopener">
                                    <span class="d-flex justify-content-center align-items-center ">
                                        <iconify-icon icon="tdesign:money" width="22px"></iconify-icon>&nbsp;&nbsp;Bayar
                                        Sekarang
                                    </span>
                                </a>
                            @endif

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

        .nav-tabs .nav-item.show .nav-link,
        .nav-tabs .nav-link.active {
            color: #471804;
        }

        .nav-tabs .nav-link {
            color: white;
        }

        .table td,
        .table th {
            white-space: nowrap;
        }

        #table-custom td,
        #table-custom th {
            white-space: normal;
        }

        .modal-content {
            background: rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            backdrop-filter: blur(15.5px);
            -webkit-backdrop-filter: blur(15.5px);
            border-radius: 15px;
            border: 2px solid rgba(255, 255, 255, 0.50);
        }
    </style>
@endsection

@push('script-body')
    <script type="text/javascript">
        $(document).ready(function() {
            var csrfToken = $('meta[name="csrf-token"]').attr('content');
            var payButton = document.getElementById('pay-button');

            if (payButton) {
                payButton.addEventListener('click', function() {
                    window.snap.pay('{{ $dataBuyer->snapToken }}', {
                        onSuccess: function(result) {
                            updateStatus();
                        },
                        onPending: function(result) {
                            console.log("Menunggu pembayaran...", result);
                        },
                        onError: function(result) {
                            console.log("Pembayaran gagal!", result);
                        },
                        onClose: function() {
                            console.log('Popup ditutup tanpa menyelesaikan pembayaran');
                        }
                    });
                });
            }

            function updateStatus() {
                $.ajax({
                    type: 'POST',
                    url: "{{ url('orders/update/status/' . $dataBuyer->code) }}",
                    data: {
                        status: 'Process',
                        _token: csrfToken
                    },
                    success: function() {
                        window.location.href = '/orders';
                    },
                    error: function(error) {
                        console.log('Error:', error);
                    }
                });
            }
        })
    </script>
@endpush
