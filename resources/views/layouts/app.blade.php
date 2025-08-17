<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  @stack('script-head')


  <title>Ulu Coffee - @yield('title')</title>


  {{-- Metadata --}}
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="description"
    content="Ulu Coffee merupakan sebuah tempat pembelian kopi dan makanan secara online dan on-site">
  <meta name="keywords" content="Kopi, Beli Kopi, Cafe, Coffee, Coffee Shop, Ulu Coffee">
  <meta name="author" content="Irfan Yasin" />
  <meta property="og:type" content="article">

  <meta property="og:title" content="Belanja kopi pilihan asli | Ulu Coffee">
  <meta property="og:site_name" content="Ulu Coffee">
  <meta property="og:url" content="https://ulucoffee.com/">
  <meta property="og:description"
    content="Ulu Coffee merupakan sebuah tempat pembelian kopi dan makanan secara online dan on-site">

  <link rel="icon" href="/assets/img/ulu.png" type="image/x-icon">

  <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
  <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
  {{-- <link rel="stylesheet" href="{{ url('node_modules/react-toastify/dist/ReactToastify.min.css') }}"> --}}
  <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">

  <script></script>
  <style>
    /* Kartu menu */
.menu-card {
  position: relative;
  backdrop-filter: blur(10px);
}

/* Wrapper gambar: tinggi konsisten dan responsif */
.menu-image-wrapper {
  width: 100%;
  height: 260px;              /* boleh ubah ke 260/280 sesuai selera */
  overflow: hidden;
  border-radius: 16px;
}

/* Gambar memenuhi wrapper tanpa distorsi */
.menu-image {
  width: 100%;
  height: 100%;
  object-fit: cover;          /* ini kunci agar tidak gepeng dan tidak menutupi konten */
  display: block;
}

  </style>
</head>

<body>

  <main class="d-flex">
    @include('components.sidebar')

    <section id="content">
      @include('components.navbar')

      @yield('content')
    </section>
  </main>



  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
  @stack('script-body')

  {{-- Iconify --}}
  <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
  {{-- <script src="{{ url('node_modules/react-toastify/dist/react-toastify.js') }}"></script> --}}
</body>

</html>
