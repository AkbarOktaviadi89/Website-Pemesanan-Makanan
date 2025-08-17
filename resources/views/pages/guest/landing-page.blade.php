<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Ulu Coffee</title>

    {{-- Metadata --}}
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="description"
        content="Ulu Coffee adalah tempat terbaik menikmati kopi pilihan dan hidangan pendamping, tersedia untuk pemesanan online maupun on-site. Rasakan hangatnya suasana dan aroma kopi yang memanjakan.">
    <meta name="keywords" content="Kopi, Beli Kopi, Kafe, Coffee, Coffee Shop, Ulu Coffee, Minuman Kopi, Cafe">
    <meta name="author" content="Irfan Yasin" />
    <meta property="og:type" content="website">

    <meta property="og:title" content="Ulu Coffee | Kopi Pilihan & Suasana Hangat">
    <meta property="og:site_name" content="Ulu Coffee">
    <meta property="og:description"
        content="Nikmati kopi berkualitas, diseduh dari biji pilihan. Pesan online atau kunjungi kami dan temukan momen terbaik bersama Ulu Coffee.">

    <link rel="icon" href="/assets/img/ulu.png" type="image/x-icon">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('assets/css/landing.css') }}">
</head>

<body>

    <main>
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand" href="#">
                    <img src="{{ asset('assets/img/ulu.png') }}" alt="Logo Ulu Coffee" width="100px">
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                    <div class="ms-auto"></div>
                    <div class="navbar-nav me-0">
                        <a class="nav-link me-4 active" href="#hero">Beranda</a>
                        <a class="nav-link me-4" href="#about">Tentang</a>
                        <a class="nav-link me-4" href="#product">Produk</a>
                        <a class="nav-link px-4 py-2 text-white rounded-pill" href="{{ route('login') }}"
                            style="background-color: #532D1B">Masuk</a>
                    </div>
                </div>
            </div>
        </nav>

        <section id="hero" style="height: 100vh">
            <div class="container">
                <div class="row d-flex justify-content-center align-items-center">
                    <div class="col-md-6">
                        <h1 class="fw-bold tagline">Saat <span style="color:#562b18;">Kopi</span> Menyapa<br>
                            Hari Jadi Lebih Bersahabat.</h1>
                        <p>Ulu Coffee meramu momen: dari bunyi giling pertama hingga tegukan terakhir.
                            Rasa yang lembut, aroma yang kaya—teman setia di setiap kesempatan.</p>

                        <div class="d-flex icon-menu-parent">
                            <div class="icon-menu p-2 rounded-3 me-3">
                                <img src="{{ asset('assets/img/img-coffee-1.png') }}" alt="Menu kopi 1" width="100%">
                            </div>
                            <div class="icon-menu p-2 rounded-3 me-3">
                                <img src="{{ asset('assets/img/img-coffee-2.png') }}" alt="Menu kopi 2" width="100%">
                            </div>
                            <div class="icon-menu p-2 rounded-3 me-3">
                                <img src="{{ asset('assets/img/img-coffee-3.png') }}" alt="Menu kopi 3" width="100%">
                            </div>
                            <div class="icon-menu p-2 rounded-3 me-3">
                                <img src="{{ asset('assets/img/img-coffee-4.png') }}" alt="Menu kopi 4" width="100%">
                            </div>
                        </div>
                        <div class="my-5 ">
                            <a href="{{ route('login') }}"
                                class="fw-semibold text-decoration-none px-5 d-inline-block py-3 rounded-pill btn-shop">
                                <div class="d-flex align-items-center">
                                    <iconify-icon icon="tdesign:cart" width="25px"></iconify-icon>&nbsp;&nbsp;
                                    <span>Belanja Sekarang</span>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-md-6 d-flex justify-content-center">
                        <img src="{{ asset('assets/img/asset-img-1.png') }}" alt="Ilustrasi kopi Ulu Coffee"
                            width="90%">
                    </div>
                </div>
            </div>
        </section>

        <section id="about">
            <div class="container">
                <div class="row d-flex align-items-center">
                    <div class="col-md-6 mb-3">
                        <div>
                            <img src="{{ asset('assets/img/img-about.png') }}" alt="Tentang Ulu Coffee" class="w-100">
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <header>
                            <h2 class="fw-bold">Tentang Kami</h2>
                            <h4>Mengapa memilih Ulu Coffee?</h4>
                        </header>
                        <p>Kami bukan sekadar tempat menikmati secangkir kopi berkualitas; Ulu Coffee adalah ruang
                            hangat untuk
                            berkumpul, berbagi cerita, dan menikmati aroma kopi yang memikat. Sejak hari pertama, kami
                            menjadi rumah
                            bagi para penikmat kopi sejati.</p>

                        <p>Di sini, setiap seduhan dibuat dengan biji yang dipilih teliti dan digiling segar setiap
                            pagi. Setiap
                            cangkir diracik penuh perhatian—menghadirkan rasa yang kaya dan pengalaman yang tak
                            terlupakan.</p>

                        <p>Mari bergabung di Ulu Coffee—tempat di mana kisah tentang kopi dan persahabatan tercipta.
                            Pilih
                            kopi favoritmu dan rasakan keajaiban di setiap tegukan.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="product" class="pb-5" style="margin-top: 150px;">
            <div class="container">
                <header style="margin-bottom: 150px;">
                    <h2 class="fw-bold">Produk Kami</h2>
                    <h4>Kami menyediakan produk kopi berkualitas</h4>
                </header>
                <div class="row">
                    <div class="col-lg-3 col-md-6 col-12">
                        <div class="bg-glass text-center text-white py-4 px-3 position-relative card-product">
                            <div class="position-absolute" id="position-img-menu">
                                <img src="{{ asset('assets/img/img-1.png') }}" alt="Cappuccino" class="mx-auto"
                                    width="65%">
                            </div>
                            <div class="text-white menu-title">
                                <h4 class="fw-semibold" style="color: #532D1B;">Cappuccino</h4>
                                <p class="fw-light" style="color: #532D1B;">Perpaduan espresso, susu, dan foam lembut
                                    untuk
                                    awal hari yang sempurna.</p>

                                <div class="position-absolute w-100 px-3" style="bottom: 15px; left: 0; right: 0;">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fs-5" style="color: #532D1B;">Rp 30.000</span>
                                        <span style="color: #532D1B;">245 Terjual</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <a href="{{ route('login') }}" type="submit"
                                            class="text-white text-decoration-none border-0 d-inline-block rounded-3"
                                            style="padding: 10px 10px; background-color: #532D1B;">
                                            <span class="d-flex justify-content-center align-items-center">
                                                <iconify-icon icon="tdesign:cart" width="25px"></iconify-icon>
                                                &nbsp;&nbsp; Tambah ke Keranjang
                                            </span>
                                        </a>
                                        <div>
                                            <iconify-icon icon="solar:star-bold" width="20px"
                                                class="rating"></iconify-icon>
                                            <iconify-icon icon="solar:star-bold" width="20px"
                                                class="rating"></iconify-icon>
                                            <iconify-icon icon="solar:star-bold" width="20px"
                                                class="rating"></iconify-icon>
                                            <iconify-icon icon="solar:star-line-duotone" width="20px"
                                                class="rating"></iconify-icon>
                                            <iconify-icon icon="solar:star-line-duotone" width="20px"
                                                class="rating"></iconify-icon>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="position-absolute" style="bottom: 0; right: 0;">
                                <iconify-icon icon="game-icons:coffee-beans" width="90px"
                                    style="color: rgba(255, 255, 255, 0.2);"></iconify-icon>
                            </div>
                        </div>
                    </div>

                    <!-- Kartu 2 -->
                    <div class="col-lg-3 col-md-6 col-12">
                        <div class="bg-glass text-center text-white py-4 px-3 position-relative">
                            <div class="position-absolute" id="position-img-menu">
                                <img src="{{ asset('assets/img/img-2.png') }}" alt="Latte" class="mx-auto"
                                    width="65%">
                            </div>
                            <div class="text-white menu-title">
                                <h4 class="fw-semibold" style="color: #532D1B;">Latte</h4>
                                <p class="fw-light" style="color: #532D1B;">Tekstur creamy dengan sentuhan latte art
                                    yang menawan.</p>

                                <div class="position-absolute w-100 px-3" style="bottom: 15px; left: 0; right: 0;">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fs-5" style="color: #532D1B;">Rp 30.000</span>
                                        <span style="color: #532D1B;">245 Terjual</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <a href="{{ route('login') }}" type="submit"
                                            class="text-white text-decoration-none border-0 d-inline-block rounded-3"
                                            style="padding: 10px 10px; background-color: #532D1B;">
                                            <span class="d-flex justify-content-center align-items-center">
                                                <iconify-icon icon="tdesign:cart" width="25px"></iconify-icon>
                                                &nbsp;&nbsp; Tambah ke Keranjang
                                            </span>
                                        </a>
                                        <div>
                                            <iconify-icon icon="solar:star-bold" width="20px"
                                                class="rating"></iconify-icon>
                                            <iconify-icon icon="solar:star-bold" width="20px"
                                                class="rating"></iconify-icon>
                                            <iconify-icon icon="solar:star-bold" width="20px"
                                                class="rating"></iconify-icon>
                                            <iconify-icon icon="solar:star-line-duotone" width="20px"
                                                class="rating"></iconify-icon>
                                            <iconify-icon icon="solar:star-line-duotone" width="20px"
                                                class="rating"></iconify-icon>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="position-absolute" style="bottom: 0; right: 0;">
                                <iconify-icon icon="game-icons:coffee-beans" width="90px"
                                    style="color: rgba(255, 255, 255, 0.2);"></iconify-icon>
                            </div>
                        </div>
                    </div>

                    <!-- Kartu 3 -->
                    <div class="col-lg-3 col-md-6 col-12">
                        <div class="bg-glass text-center text-white py-4 px-3 position-relative">
                            <div class="position-absolute" id="position-img-menu">
                                <img src="{{ asset('assets/img/img-3.png') }}" alt="Americano" class="mx-auto"
                                    width="65%">
                            </div>
                            <div class="text-white menu-title">
                                <h4 class="fw-semibold" style="color: #532D1B;">Americano</h4>
                                <p class="fw-light" style="color: #532D1B;">Espresso penuh karakter dengan air
                                    panas—ringan namun tetap kuat.</p>

                                <div class="position-absolute w-100 px-3" style="bottom: 15px; left: 0; right: 0;">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fs-5" style="color: #532D1B;">Rp 30.000</span>
                                        <span style="color: #532D1B;">245 Terjual</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <a href="{{ route('login') }}" type="submit"
                                            class="text-white text-decoration-none border-0 d-inline-block rounded-3"
                                            style="padding: 10px 10px; background-color: #532D1B;">
                                            <span class="d-flex justify-content-center align-items-center">
                                                <iconify-icon icon="tdesign:cart" width="25px"></iconify-icon>
                                                &nbsp;&nbsp; Tambah ke Keranjang
                                            </span>
                                        </a>
                                        <div>
                                            <iconify-icon icon="solar:star-bold" width="20px"
                                                class="rating"></iconify-icon>
                                            <iconify-icon icon="solar:star-bold" width="20px"
                                                class="rating"></iconify-icon>
                                            <iconify-icon icon="solar:star-bold" width="20px"
                                                class="rating"></iconify-icon>
                                            <iconify-icon icon="solar:star-line-duotone" width="20px"
                                                class="rating"></iconify-icon>
                                            <iconify-icon icon="solar:star-line-duotone" width="20px"
                                                class="rating"></iconify-icon>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="position-absolute" style="bottom: 0; right: 0;">
                                <iconify-icon icon="game-icons:coffee-beans" width="90px"
                                    style="color: rgba(255, 255, 255, 0.2);"></iconify-icon>
                            </div>
                        </div>
                    </div>

                    <!-- Kartu 4 -->
                    <div class="col-lg-3 col-md-6 col-12">
                        <div class="bg-glass text-center text-white py-4 px-3 position-relative">
                            <div class="position-absolute" id="position-img-menu">
                                <img src="{{ asset('assets/img/img-4.png') }}" alt="Mocha" class="mx-auto"
                                    width="65%">
                            </div>
                            <div class="text-white menu-title">
                                <h4 class="fw-semibold" style="color: #532D1B;">Mocha</h4>
                                <p class="fw-light" style="color: #532D1B;">Paduan espresso, cokelat, dan susu—manis,
                                    creamy, memanjakan.</p>

                                <div class="position-absolute w-100 px-3" style="bottom: 15px; left: 0; right: 0;">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="fs-5" style="color: #532D1B;">Rp 30.000</span>
                                        <span style="color: #532D1B;">245 Terjual</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <a href="{{ route('login') }}" type="submit"
                                            class="text-white text-decoration-none border-0 d-inline-block rounded-3"
                                            style="padding: 10px 10px; background-color: #532D1B;">
                                            <span class="d-flex justify-content-center align-items-center">
                                                <iconify-icon icon="tdesign:cart" width="25px"></iconify-icon>
                                                &nbsp;&nbsp; Tambah ke Keranjang
                                            </span>
                                        </a>
                                        <div>
                                            <iconify-icon icon="solar:star-bold" width="20px"
                                                class="rating"></iconify-icon>
                                            <iconify-icon icon="solar:star-bold" width="20px"
                                                class="rating"></iconify-icon>
                                            <iconify-icon icon="solar:star-bold" width="20px"
                                                class="rating"></iconify-icon>
                                            <iconify-icon icon="solar:star-line-duotone" width="20px"
                                                class="rating"></iconify-icon>
                                            <iconify-icon icon="solar:star-line-duotone" width="20px"
                                                class="rating"></iconify-icon>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="position-absolute" style="bottom: 0; right: 0;">
                                <iconify-icon icon="game-icons:coffee-beans" width="90px"
                                    style="color: rgba(255, 255, 255, 0.2);"></iconify-icon>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
            </div>
        </section>

        <footer>
            <div class="container">
                <div class="row">
                    <div class="col-lg-4">
                        <img src="{{ asset('assets/img/ulu2.png') }}" alt="Logo Ulu Coffee" width="150px">
                    </div>
                    <div class="col-md-2 mb-4 col-6">
                        <div class="fs-5 fw-semibold">Tautan Cepat</div>
                        <div>
                            <a href="#hero" class="fw-light d-block text-decoration-none text-white">Beranda</a>
                            <a href="#about" class="fw-light d-block text-decoration-none text-white">Tentang</a>
                            <a href="#product" class="fw-light d-block text-decoration-none text-white">Produk</a>
                            <a href="{{ route('login') }}"
                                class="fw-light d-block text-decoration-none text-white">Masuk</a>
                            <a href="{{ route('register') }}"
                                class="fw-light d-block text-decoration-none text-white">Daftar</a>
                        </div>
                    </div>
                    <div class="col-md-2 mb-4 col-6">
                        <div class="fs-5 fw-semibold">Fitur</div>
                        <div>
                            <div class="fw-light">Pilih Nomor Meja</div>
                            <div class="fw-light">Pembayaran Mudah</div>
                            <div class="fw-light">Pemesanan Sederhana</div>
                        </div>
                    </div>
                    <div class="col-md-2 mb-4 col-6">
                        <div class="fs-5 fw-semibold">Media Sosial</div>
                        <div>
                            <div class="fw-light d-flex align-items-center"><iconify-icon icon="iconoir:instagram"
                                    width="20px"></iconify-icon>&nbsp;&nbsp;Instagram</div>
                            <div class="fw-light d-flex align-items-center"><iconify-icon icon="iconoir:youtube"
                                    width="20px"></iconify-icon>&nbsp;&nbsp;YouTube</div>
                            <div class="fw-light d-flex align-items-center"><iconify-icon
                                    icon="ant-design:facebook-outlined"
                                    width="20px"></iconify-icon>&nbsp;&nbsp;Facebook</div>
                        </div>
                    </div>
                    <div class="col-md-2 mb-4 col-6">
                        <div class="fs-5 fw-semibold">Kontak</div>
                        <div>
                            <div class="fw-light d-flex align-items-center"><iconify-icon icon="ic:baseline-whatsapp"
                                    width="20px"></iconify-icon>&nbsp;&nbsp;+62 123 456 789</div>
                            <div class="fw-light d-flex align-items-center"><iconify-icon icon="carbon:email"
                                    width="20px"></iconify-icon>&nbsp;&nbsp;ulucoffee@gmail.com</div>
                            <div class="fw-light d-flex align-items-center"><iconify-icon icon="carbon:location"
                                    width="20px"></iconify-icon>&nbsp;&nbsp;Jl. Anonym Blok J No. 32</div>
                        </div>
                    </div>
                </div>

                <div class="row mt-5">
                    <div class="col text-center">
                        <span class="fw-bold">Ulu Coffee</span> &copy; Hak Cipta 2025
                    </div>
                </div>
            </div>
        </footer>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous">
    </script>
    {{-- Iconify --}}
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
</body>

</html>
