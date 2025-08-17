@extends('layouts.app')
@section('title', 'Orders')
@section('content')
    <header class="container mt-4 d-flex justify-content-between align-items-center" id="breadcrumb">
        <h2 class="text-white fw-semibold">Pesanan</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb text-white">
                <li class="breadcrumb-item"><a href="#" class="text-white text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item text-white active" aria-current="page">Pesanan</li>
            </ol>
        </nav>
    </header>

    @role('pelanggan')
        <div class="container mt-4 responsive-content">
            <div class="row">
                <div class="col">
                    <div class="bg-glass text-center text-white p-4 overflow-auto" style="height: 550px">
                        <nav>
                            <div class="nav nav-tabs" id="nav-tab" role="tablist">
                                <button class="nav-link active" id="nav-orders-tab" data-bs-toggle="tab"
                                    data-bs-target="#nav-orders" type="button" role="tab" aria-controls="nav-orders"
                                    aria-selected="true">Pesanan</button>
                                <button class="nav-link" id="nav-done-tab" data-bs-toggle="tab" data-bs-target="#nav-done"
                                    type="button" role="tab" aria-controls="nav-done" aria-selected="false">Selesai</button>
                                <button class="nav-link" id="nav-canceled-tab" data-bs-toggle="tab"
                                    data-bs-target="#nav-canceled" type="button" role="tab" aria-controls="nav-canceled"
                                    aria-selected="false">Dibatalkan</button>
                            </div>
                        </nav>
                        <div class="tab-content" id="nav-tabContent">
                            <div class="tab-pane fade show active" id="nav-orders" role="tabpanel"
                                aria-labelledby="nav-home-tab" tabindex="0">
                                <div class="table-responsive">
                                    <table class="table  align-middle">
                                        <thead>
                                            <tr>
                                                <th scope="col">#</th>
                                                <th scope="col">Code</th>
                                                <th scope="col">Metode Pembayaran</th>
                                                <th scope="col">Tanggal</th>
                                                <th scope="col">Status</th>
                                                <th scope="col">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $no = 1;
                                            @endphp


                                            @foreach ($data as $item)
                                                @if ($item->user_id == Auth::user()->id)
                                                    @if ($item->status == 'Pending' || $item->status == 'Process')
                                                        <div class="d-none">
                                                        </div>
                                                        <tr>
                                                            <th scope="row">{{ $no++ }}</th>
                                                            <td>{{ $item->code }}</td>
                                                            <td>{{ $item->payment_method }}</td>
                                                            <td>{{ $item->created_at->diffForHumans() }}</td>
                                                            <td><span
                                                                    class="badge {{ $item->status == 'Pending' ? 'text-bg-warning' : '' }}{{ $item->status == 'Process' ? 'text-bg-primary' : '' }}">{{ $item->status }}</span>
                                                            </td>
                                                            <td>
                                                                <a href="{{ route('orders.show', ['code' => $item->code, 'id' => $item->id]) }}"
                                                                    class="text-white text-decoration-none d-inline-block rounded-3"
                                                                    style="padding: 6px 6px; background-color: rgba( 255, 255, 255, 0.2 );">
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
                                                                            style="padding: 6px 6px; background-color: rgba( 255, 255, 255, 0.2 );"><span
                                                                                class="d-flex justify-content-center align-items-center ">
                                                                                <iconify-icon icon="mingcute:check-line"
                                                                                    width="25px"></iconify-icon>
                                                                            </span></button>
                                                                    </form>
                                                                @endif
                                                                @if ($item->status != 'Process')
                                                                    <form action="{{ route('orders.canceled', $item->code) }}"
                                                                        method="POST" class="d-inline">
                                                                        @csrf
                                                                        @method('PUT')
                                                                        <button type="submit"
                                                                            class="text-white border-0 d-inline-block rounded-3"
                                                                            style="padding: 6px 6px; background-color: rgba( 255, 255, 255, 0.2 );"><span
                                                                                class="d-flex justify-content-center align-items-center ">
                                                                                <iconify-icon icon="uil:times"
                                                                                    width="25px"></iconify-icon>
                                                                            </span></button>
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
                                                <th scope="col">Code</th>
                                                <th scope="col">Tanggal</th>
                                                <th scope="col">Status</th>
                                                <th scope="col">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $no = 1;
                                            @endphp
                                            @foreach ($data as $item)
                                                @if ($item->user_id == Auth::user()->id)
                                                    @if ($item->status == 'Done')
                                                        <tr>
                                                            <th scope="row">{{ $no++ }}</th>
                                                            <td>{{ $item->code }}</td>
                                                            <td>{{ $item->created_at->format('d F Y, H:i:s') }}</td>
                                                            <td><span
                                                                    class="badge {{ $item->status == 'Done' ? 'text-bg-success' : '' }}">{{ $item->status }}</span>
                                                            </td>
                                                            <td>
                                                                <a href="{{ route('orders.show', ['code' => $item->code, 'id' => $item->id]) }}"
                                                                    class="text-white text-decoration-none d-inline-block rounded-3"
                                                                    style="padding: 6px 6px; background-color: rgba( 255, 255, 255, 0.2 );">
                                                                    <span
                                                                        class="d-flex justify-content-center align-items-center ">
                                                                        <iconify-icon icon="ph:eye"
                                                                            width="25px"></iconify-icon>
                                                                    </span>
                                                                </a>

                                                                @if (!$isRating->contains($item->code))
                                                                    <a href="{{ route('rating', ['code' => $item->code]) }}"
                                                                        class="text-white text-decoration-none d-inline-block rounded-3"
                                                                        style="padding: 6px 6px; background-color: rgba( 255, 255, 255, 0.2 );">
                                                                        <span
                                                                            class="d-flex justify-content-center align-items-center ">
                                                                            <iconify-icon icon="ph:star"
                                                                                width="25px"></iconify-icon>
                                                                        </span>
                                                                    </a>
                                                                @endif


                                                                <form action="{{ route('orders.destroy', $item->code) }}"
                                                                    method="POST" class="d-inline">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit"
                                                                        class="text-white border-0 d-inline-block rounded-3"
                                                                        style="padding: 6px 6px; background-color: rgba( 255, 255, 255, 0.2 );"><span
                                                                            class="d-flex justify-content-center align-items-center ">
                                                                            <iconify-icon icon="fluent:delete-12-regular"
                                                                                width="25px"></iconify-icon>
                                                                        </span></button>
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
                                    <table class="table  align-middle">
                                        <thead>
                                            <tr>
                                                <th scope="col">#</th>
                                                <th scope="col">Code</th>
                                                <th scope="col">Tanggal</th>
                                                <th scope="col">Status</th>
                                                <th scope="col">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $no = 1;
                                            @endphp
                                            @foreach ($data as $item)
                                                @if ($item->user_id == Auth::user()->id)
                                                    @if ($item->status == 'Rejected' || $item->status == 'Canceled')
                                                        <tr>
                                                            <th scope="row">{{ $no++ }}</th>
                                                            <td>{{ $item->code }}</td>
                                                            <td>{{ $item->created_at->diffForHumans() }}</td>
                                                            <td><span
                                                                    class="badge {{ $item->status == 'Rejected' ? 'text-bg-danger' : '' }}{{ $item->status == 'Canceled' ? 'text-bg-danger' : '' }}">{{ $item->status }}</span>
                                                            </td>
                                                            <td>
                                                                <a href="{{ route('orders.show', ['code' => $item->code, 'id' => $item->id]) }}"
                                                                    class="text-white text-decoration-none d-inline-block rounded-3"
                                                                    style="padding: 6px 6px; background-color: rgba( 255, 255, 255, 0.2 );">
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
                                                                        style="padding: 6px 6px; background-color: rgba( 255, 255, 255, 0.2 );"><span
                                                                            class="d-flex justify-content-center align-items-center ">
                                                                            <iconify-icon icon="fluent:delete-12-regular"
                                                                                width="25px"></iconify-icon>
                                                                        </span></button>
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
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endrole



    @role('kasir')
        <div class="container mt-4 responsive-content">
            <div class="row">
                <div class="col mb-5">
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
                                    data-bs-target="#nav-canceled" type="button" role="tab"
                                    aria-controls="nav-canceled" aria-selected="false">Dibatalkan</button>
                            </div>
                        </nav>
                        <div class="tab-content" id="nav-tabContent">
                            <div class="tab-pane fade show active" id="nav-orders" role="tabpanel"
                                aria-labelledby="nav-home-tab" tabindex="0">
                                <div class="table-responsive">
                                    <table class="table  align-middle">
                                        <thead>
                                            <tr>
                                                <th scope="col">#</th>
                                                <th scope="col">Nama</th>
                                                <th scope="col">Tanggal</th>
                                                <th scope="col">Status</th>
                                                <th scope="col">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $no = 1;
                                            @endphp
                                            @foreach ($data as $item)
                                                @if ($item->status == 'Pending' || $item->status == 'Process')
                                                    <tr>
                                                        <th scope="row">{{ $no++ }}</th>
                                                        <td>{{ $item->user->name }}</td>
                                                        <td>
                                                            {{ $item->created_at->diffForHumans() }}
                                                        </td>
                                                        <td><span
                                                                class="badge {{ $item->status == 'Pending' ? 'text-bg-warning' : '' }} {{ $item->status == 'Process' ? 'text-bg-primary' : '' }}">{{ $item->status }}</span>
                                                        </td>
                                                        <td>
                                                            <a href="{{ route('app.orders.show', ['code' => $item->code, 'id' => $item->id]) }}"
                                                                class="text-white text-decoration-none d-inline-block rounded-3"
                                                                style="padding: 6px 6px; background-color: rgba( 255, 255, 255, 0.2 );">
                                                                <span
                                                                    class="d-flex justify-content-center align-items-center ">
                                                                    <iconify-icon icon="ph:eye"
                                                                        width="25px"></iconify-icon>
                                                                </span>
                                                            </a>

                                                            <!-- Modified Confirmed Button with Modal Trigger -->
                                                            <button type="button"
                                                                class="text-white border-0 d-inline-block rounded-3"
                                                                style="padding: 6px 6px; background-color: rgba( 255, 255, 255, 0.2 );"
                                                                data-bs-toggle="modal" data-bs-target="#paymentModal"
                                                                data-order-code="{{ $item->code }}"
                                                                data-order-total="{{ \App\Models\Order::where('code', $item->code)->with('menu')->get()->sum(function ($order) {return $order->quantity * $order->menu->price;}) }}">
                                                                <span class="d-flex justify-content-center align-items-center">
                                                                    <iconify-icon icon="mingcute:check-line"
                                                                        width="25px"></iconify-icon>
                                                                </span>
                                                            </button>

                                                            <form action="{{ route('app.orders.rejected', $item->code) }}"
                                                                method="POST" class="d-inline">
                                                                @csrf
                                                                @method('PUT')
                                                                <button type="submit"
                                                                    class="text-white border-0 d-inline-block rounded-3"
                                                                    style="padding: 6px 6px; background-color: rgba( 255, 255, 255, 0.2 );"><span
                                                                        class="d-flex justify-content-center align-items-center ">
                                                                        <iconify-icon icon="uil:times"
                                                                            width="25px"></iconify-icon>
                                                                    </span></button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="nav-done" role="tabpanel" aria-labelledby="nav-profile-tab"
                                tabindex="0">
                                <div class="table-responsive">
                                    <table class="table  align-middle">
                                        <thead>
                                            <tr>
                                                <th scope="col">#</th>
                                                <th scope="col">Nama</th>
                                                <th scope="col">Tanggal</th>
                                                <th scope="col">Status</th>
                                                <th scope="col">Metode Pembayaran</th>
                                                <th scope="col">Total Bayar</th> {{-- Tambahan --}}
                                                <th scope="col">Kembalian</th> {{-- Tambahan --}}
                                                <th scope="col">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php $no = 1; @endphp
                                            @foreach ($data as $item)
                                                @if ($item->status == 'Pending' || $item->status == 'Process' || $item->status == 'Done')
                                                    <tr>
                                                        <th scope="row">{{ $no++ }}</th>
                                                        <td>{{ $item->user->name }}</td>
                                                        <td>{{ $item->created_at->diffForHumans() }}</td>
                                                        <td>
                                                            <span
                                                                class="badge
            {{ $item->status == 'Pending' ? 'text-bg-warning' : '' }}
            {{ $item->status == 'Process' ? 'text-bg-primary' : '' }}
            {{ $item->status == 'Done' ? 'text-bg-success' : '' }}">
                                                                {{ $item->status }}
                                                            </span>
                                                        </td>
                                                        <td>{{ $item->payment_method }}</td>

                                                        <td>
                                                            @if ($item->paid_amount !== null)
                                                                Rp {{ number_format($item->paid_amount, 0, ',', '.') }}
                                                            @else
                                                                -
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if ($item->change_amount !== null)
                                                                Rp {{ number_format($item->change_amount, 0, ',', '.') }}
                                                            @else
                                                                -
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <a href="{{ route('app.orders.show', ['code' => $item->code, 'id' => $item->id]) }}"
                                                                class="text-white text-decoration-none d-inline-block rounded-3"
                                                                style="padding: 6px 6px; background-color: rgba( 255, 255, 255, 0.2 );">
                                                                <span
                                                                    class="d-flex justify-content-center align-items-center ">
                                                                    <iconify-icon icon="ph:eye"
                                                                        width="25px"></iconify-icon>
                                                                </span>
                                                            </a>
                                                            <form action="{{ route('app.orders.destroy', $item->code) }}"
                                                                method="POST" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit"
                                                                    class="text-white border-0 d-inline-block rounded-3"
                                                                    style="padding: 6px 6px; background-color: rgba( 255, 255, 255, 0.2 );"><span
                                                                        class="d-flex justify-content-center align-items-center ">
                                                                        <iconify-icon icon="fluent:delete-12-regular"
                                                                            width="25px"></iconify-icon>
                                                                    </span></button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="tab-pane fade" id="nav-canceled" role="tabpanel" aria-labelledby="nav-contact-tab"
                                tabindex="0">
                                <div class="table-responsive">
                                    <table class="table  align-middle">
                                        <thead>
                                            <tr>
                                                <th scope="col">#</th>
                                                <th scope="col">Nama</th>
                                                <th scope="col">Tanggal</th>
                                                <th scope="col">Status</th>
                                                <th scope="col">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $no = 1;
                                            @endphp
                                            @foreach ($data as $item)
                                                @if ($item->status == 'Rejected' || $item->status == 'Canceled')
                                                    <tr>
                                                        <th scope="row">{{ $no++ }}</th>
                                                        <td>{{ $item->user->name }}</td>
                                                        <td>
                                                            {{ $item->created_at->diffForHumans() }}
                                                        </td>
                                                        <td><span
                                                                class="badge {{ $item->status == 'Rejected' ? 'text-bg-danger' : '' }} {{ $item->status == 'Canceled' ? 'text-bg-danger' : '' }}">{{ $item->status }}</span>
                                                        </td>
                                                        <td>
                                                            <a href="{{ route('app.orders.show', ['code' => $item->code, 'id' => $item->id]) }}"
                                                                class="text-white text-decoration-none d-inline-block rounded-3"
                                                                style="padding: 6px 6px; background-color: rgba( 255, 255, 255, 0.2 );">
                                                                <span
                                                                    class="d-flex justify-content-center align-items-center ">
                                                                    <iconify-icon icon="ph:eye"
                                                                        width="25px"></iconify-icon>
                                                                </span>
                                                            </a>
                                                            <form action="{{ route('app.orders.destroy', $item->code) }}"
                                                                method="POST" class="d-inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit"
                                                                    class="text-white border-0 d-inline-block rounded-3"
                                                                    style="padding: 6px 6px; background-color: rgba( 255, 255, 255, 0.2 );"><span
                                                                        class="d-flex justify-content-center align-items-center ">
                                                                        <iconify-icon icon="fluent:delete-12-regular"
                                                                            width="25px"></iconify-icon>
                                                                    </span></button>
                                                            </form>
                                                        </td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endrole

   <!-- Modal Pembayaran -->
<div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title text-white fw-bold" id="paymentModalLabel">Konfirmasi Pembayaran</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Tutup"></button>
            </div>
            <div class="modal-body text-white">
                <form id="paymentForm">
                    <div class="mb-3">
                        <label for="orderCode" class="form-label fw-semibold">Kode Pesanan:</label>
                        <input type="text" class="form-control bg-transparent text-white border-light"
                            id="orderCode" readonly>
                    </div>
                    <div class="mb-3">
                        <label for="totalAmount" class="form-label fw-semibold">Total Bayar:</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent text-white border-light">Rp</span>
                            <input type="text" class="form-control bg-transparent text-white border-light"
                                id="totalAmount" readonly>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="paidAmount" class="form-label fw-semibold">Jumlah Dibayar:</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent text-white border-light">Rp</span>
                            <input type="number" class="form-control bg-transparent text-white border-light"
                                id="paidAmount" placeholder="Masukkan jumlah pembayaran" min="0" required>
                        </div>
                    </div>
                    <div class="mb-3" id="changeSection" style="display: none;">
                        <label for="changeAmount" class="form-label fw-semibold">Kembalian:</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent text-success border-light">Rp</span>
                            <input type="text"
                                class="form-control bg-transparent text-success border-light fw-bold"
                                id="changeAmount" readonly>
                        </div>
                    </div>
                    <div id="errorMessage" class="alert alert-danger" style="display: none;"></div>
                </form>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-success" id="confirmPayment">Konfirmasi Pembayaran</button>
            </div>
        </div>
    </div>
</div>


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

        .modal-content {
            background: rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            backdrop-filter: blur(15.5px);
            -webkit-backdrop-filter: blur(15.5px);
            border-radius: 15px;
            border: 2px solid rgba(255, 255, 255, 0.50);
        }

        .form-control:focus {
            background-color: rgba(255, 255, 255, 0.1);
            border-color: #fff;
            color: white;
            box-shadow: 0 0 0 0.2rem rgba(255, 255, 255, 0.25);
        }

        .input-group-text {
            background-color: rgba(255, 255, 255, 0.1);
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const paymentModal = document.getElementById('paymentModal');
            const orderCodeInput = document.getElementById('orderCode');
            const totalAmountInput = document.getElementById('totalAmount');
            const paidAmountInput = document.getElementById('paidAmount');
            const changeAmountInput = document.getElementById('changeAmount');
            const changeSection = document.getElementById('changeSection');
            const errorMessage = document.getElementById('errorMessage');
            const confirmPaymentBtn = document.getElementById('confirmPayment');

            let currentOrderCode = '';
            let currentTotal = 0;

            // When modal is triggered
            paymentModal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget;
                currentOrderCode = button.getAttribute('data-order-code');
                currentTotal = parseFloat(button.getAttribute('data-order-total'));

                orderCodeInput.value = currentOrderCode;
                totalAmountInput.value = new Intl.NumberFormat('id-ID').format(currentTotal);

                // Reset form
                paidAmountInput.value = '';
                changeAmountInput.value = '';
                changeSection.style.display = 'none';
                errorMessage.style.display = 'none';
                confirmPaymentBtn.disabled = false;
            });

            // Calculate change when amount is entered
            paidAmountInput.addEventListener('input', function() {
                const paidAmount = parseFloat(this.value) || 0;

                if (paidAmount > 0) {
                    if (paidAmount >= currentTotal) {
                        const change = paidAmount - currentTotal;
                        changeAmountInput.value = new Intl.NumberFormat('id-ID').format(change);
                        changeSection.style.display = 'block';
                        errorMessage.style.display = 'none';
                        confirmPaymentBtn.disabled = false;
                    } else {
                        errorMessage.textContent = 'Amount paid is less than total amount!';
                        errorMessage.style.display = 'block';
                        changeSection.style.display = 'none';
                        confirmPaymentBtn.disabled = true;
                    }
                } else {
                    changeSection.style.display = 'none';
                    errorMessage.style.display = 'none';
                    confirmPaymentBtn.disabled = false;
                }
            });

            // Confirm payment
            confirmPaymentBtn.addEventListener('click', function() {
                const paidAmount = parseFloat(paidAmountInput.value) || 0;

                if (paidAmount < currentTotal) {
                    errorMessage.textContent = 'Please enter a valid amount!';
                    errorMessage.style.display = 'block';
                    return;
                }

                // Create a form to submit the confirmation
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/app/orders/${currentOrderCode}/confirmed`;


                // Add CSRF token
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                form.appendChild(csrfToken);

                // Add method
                const method = document.createElement('input');
                method.type = 'hidden';
                method.name = '_method';
                method.value = 'PUT';
                form.appendChild(method);

                // Add paid amount
                const paidAmountField = document.createElement('input');
                paidAmountField.type = 'hidden';
                paidAmountField.name = 'paid_amount';
                paidAmountField.value = paidAmount;
                form.appendChild(paidAmountField);

                // Add change amount
                const changeAmountField = document.createElement('input');
                changeAmountField.type = 'hidden';
                changeAmountField.name = 'change_amount';
                changeAmountField.value = paidAmount - currentTotal;
                form.appendChild(changeAmountField);

                document.body.appendChild(form);
                form.submit();
            });
        });
    </script>
@endsection

@push('script-head')
@endpush
