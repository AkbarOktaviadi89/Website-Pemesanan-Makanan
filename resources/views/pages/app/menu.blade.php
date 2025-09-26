@extends('layouts.app')
@section('title', 'Dasbor')
@section('content')
  <header class="container mt-4 d-flex justify-content-between align-items-center" id="breadcrumb">
    <h2 class="text-white fw-semibold">Menu</h2>
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb text-white">
        <li class="breadcrumb-item"><a href="#" class="text-white text-decoration-none">Beranda</a></li>
        <li class="breadcrumb-item text-white active" aria-current="page">Menu</li>
      </ol>
    </nav>
  </header>
  <div class="container my-3 responsive-content">
    @role('kasir')
      <a href="{{ route('app.menu.create') }}" class="text-white text-decoration-none d-inline-block rounded-3"
        style="padding: 10px 20px; background-color: rgba( 255, 255, 255, 0.2 );  backdrop-filter: blur( 10px );">
        <span class="d-flex justify-content-center align-items-center ">
          <iconify-icon icon="icon-park-outline:plus" width="25px"></iconify-icon> &nbsp;&nbsp; Tambah Menu
        </span>
      </a>
    @endrole
  </div>
  <div class="container responsive-content" style="margin-top: 100px">
    <div class="row">
      @foreach ($data as $item)
        <div class="col-xl-3 col-lg-6 col-12 mb-5">
          <div class="bg-glass text-white p-3 rounded-4 menu-card h-100 position-relative">

            {{-- ACTION BUTTONS FOR KASIR --}}
            @role('kasir')
              <div class="position-absolute" style="top: 10px; right: 10px; z-index: 10;">
                <div class="dropdown">
                  <button class="btn btn-sm text-white border-0" type="button" data-bs-toggle="dropdown" 
                    style="background-color: rgba(255,255,255,0.3); backdrop-filter: blur(10px);">
                    <iconify-icon icon="tabler:dots-vertical" width="20px"></iconify-icon>
                  </button>
                  <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                      <a class="dropdown-item d-flex align-items-center" href="{{ route('app.menu.edit', $item->id) }}">
                        <iconify-icon icon="tabler:edit" width="18px" class="me-2 text-primary"></iconify-icon>
                        Edit
                      </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                      <form action="{{ route('app.menu.destroy', $item->id) }}" method="POST" class="d-inline" 
                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus menu ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="dropdown-item d-flex align-items-center text-danger border-0 bg-transparent w-100">
                          <iconify-icon icon="tabler:trash" width="18px" class="me-2"></iconify-icon>
                          Hapus
                        </button>
                      </form>
                    </li>
                  </ul>
                </div>
              </div>
            @endrole

            {{-- GAMBAR --}}
            <div class="menu-image-wrapper mb-3">
              <img
                src="{{ asset('storage/menu/' . $item->image) }}"
                alt="{{ $item->name }}"
                class="menu-image"
              >
            </div>

            {{-- ISI --}}
            <div class="text-white">
              <h4 class="mb-2 text-center">{{ $item->name }}</h4>
              <p class="fw-light text-center mb-4">{{ $item->description }}</p>

              <div class="w-100">
                <div class="d-flex justify-content-between align-items-center">
                  <span class="fs-5">Rp. {{ number_format($item->price, 0, ',', '.') }}</span>
                  <span>{{ $totalSold[$item->id] ?? 0 }} Terjual</span>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3">
                  @role('pelanggan')
                    <form action="{{ route('add_to_card', $item->id) }}" method="POST" class="d-inline">
                      @csrf
                      <input type="hidden" name="user_id" value="{{ Auth::user()->id }}">
                      <input type="hidden" name="menu_id" value="{{ $item->id }}">
                      <button type="submit" class="text-white border-0 d-inline-block rounded-3"
                        style="padding: 10px 10px; background-color: rgba(255,255,255,.2);">
                        <span class="d-flex justify-content-center align-items-center">
                          <iconify-icon icon="tdesign:cart" width="25px"></iconify-icon>&nbsp;&nbsp; Tambah ke Keranjang
                        </span>
                      </button>
                    </form>
                  @endrole

                  @role('kasir')
                    <div class="d-flex gap-2">
                      <a href="{{ route('app.menu.edit', $item->id) }}" class="text-white border-0 d-inline-block rounded-3 text-decoration-none"
                        style="padding: 8px 12px; background-color: rgba(255,255,255,.2);">
                        <iconify-icon icon="tabler:edit" width="20px"></iconify-icon>
                      </a>
                      <form action="{{ route('app.menu.destroy', $item->id) }}" method="POST" class="d-inline"
                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus menu ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-white border-0 d-inline-block rounded-3"
                          style="padding: 8px 12px; background-color: rgba(220, 53, 69, 0.8);">
                          <iconify-icon icon="tabler:trash" width="20px"></iconify-icon>
                        </button>
                      </form>
                    </div>
                  @endrole

                  <div>
                    @if (isset($averageRatings[$item->id]))
                      @php $roundedRating = round($averageRatings[$item->id]); @endphp
                      @for ($i = 1; $i <= 5; $i++)
                        <iconify-icon icon="{{ $i <= $roundedRating ? 'solar:star-bold' : 'solar:star-line-duotone' }}"
                          width="20px" class="text-warning"></iconify-icon>
                      @endfor
                    @else
                      @for ($i = 1; $i <= 5; $i++)
                        <iconify-icon icon="solar:star-line-duotone" width="20px" class="text-warning"></iconify-icon>
                      @endfor
                    @endif
                  </div>
                </div>
              </div>
            </div>

            <div class="position-absolute" style="bottom: 0; right: 0; z-index: 1;">
              <iconify-icon icon="game-icons:coffee-beans" width="90px" style="color: rgba(255,255,255,.2);"></iconify-icon>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
@endsection