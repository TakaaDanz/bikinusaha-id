  <!DOCTYPE html>
  <html lang="id">

  <head>
      <meta charset="UTF-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1.0" />
      <title>Bikin Usaha</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
      <link rel="preconnect" href="https://fonts.googleapis.com" />
      <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
     <link
    href="https://fonts.googleapis.com/css2?family=Montserrat+Alternates:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
    rel="stylesheet" />
      <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  </head>

  <body>
     
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg bg-white py-3 fixed-top">
    <div class="container">
      <!-- Logo dan Brand -->
      <div class="d-flex align-items-center">
        <img src="img/logo.png" alt="Logo" class="me-2" style="height: 50px">
        <div class="d-flex flex-column lh-1">
          <span class="fw-bold text-black" style="font-size: 18px">Bikin</span>
          <span class="text-muted" style="font-size: 14px">Usaha</span>
        </div>
      </div>

      <!-- Toggle Button untuk Mobile -->
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <!-- Menu Navigasi -->
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav mx-auto">
          <!-- mx-auto untuk posisi tengah -->
          <li class="nav-item">
            <a class="nav-link custom-link" href="#">Produk</a>
          </li>
          <li class="nav-item">
            <a class="nav-link custom-link" href="#">Tentang</a>
          </li>
          <li class="nav-item">
            <a class="nav-link custom-link" href="#">Artikel</a>
          </li>
          <li class="nav-item">
            <a class="nav-link custom-link" href="#">Hubungi</a>
          </li>
        </ul>

        <!-- Tombol Login - akan muncul di kanan pada desktop dan di bawah menu pada mobile -->
        <div class="d-lg-block d-flex justify-content-center mt-3 mt-lg-0">
          <a href="#" class="btn btn-login">Masuk / Daftar</a>
        </div>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero-section">
    <div class="bg-product z-0">
      <img src="img/bgProduck1.png" alt="" />
    </div>
    <div class="container z-0">
      <div class="row hero-row">
        <div class="col-12">
          <div class="hero-text">
            <h2 class="text">
              Ayo bangun usaha bersama kami dan tingkat skalabilitas
            </h2>
            <h5 class="text4">Beli semurahnya jual semahalnya</h5>
            <div class="business">
              <div class="button">
                <img src="img/logo.png" alt="" />
                <a href="#" class="text6">Bikin Usaha</a>
              </div>
              <div class="img-qty">
                <div class="quantity">

                  <svg class="market-svg" width="40" height="40" viewBox="0 0 40 40" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                      d="M5.758 14.242C6.38626 14.8706 7.14632 15.3518 7.98326 15.6508C8.8202 15.9498 9.71312 16.0592 10.5975 15.9709C11.4818 15.8827 12.3355 15.5991 13.0969 15.1407C13.8583 14.6822 14.5083 14.0603 15 13.32C15.5473 14.1449 16.2904 14.8213 17.1629 15.289C18.0354 15.7566 19.0101 16.0009 20 16C20.9899 16.0009 21.9646 15.7566 22.8371 15.289C23.7096 14.8213 24.4527 14.1449 25 13.32C25.4639 14.0175 26.0688 14.6102 26.7757 15.0598C27.4825 15.5094 28.2757 15.806 29.1041 15.9305C29.9326 16.055 30.7779 16.0046 31.5857 15.7827C32.3935 15.5607 33.1458 15.172 33.7943 14.6417C34.4428 14.1113 34.973 13.4511 35.3509 12.7034C35.7287 11.9557 35.9458 11.1372 35.9882 10.3005C36.0305 9.46387 35.8972 8.62762 35.5968 7.8456C35.2964 7.06358 34.8356 6.35313 34.244 5.76L33.658 5.174C33.2868 4.80218 32.846 4.50712 32.3608 4.30568C31.8755 4.10425 31.3554 4.00037 30.83 4H9.17C8.10922 4.00023 7.09197 4.4218 6.342 5.172L5.758 5.756C5.20074 6.31316 4.75869 6.97465 4.4571 7.70266C4.15551 8.43068 4.00028 9.21098 4.00028 9.999C4.00028 10.787 4.15551 11.5673 4.4571 12.2953C4.75869 13.0234 5.20074 13.6848 5.758 14.242ZM6 18.064C7.41895 18.7662 8.99783 19.0823 10.5778 18.9805C12.1577 18.8787 13.6829 18.3625 15 17.484C16.479 18.4748 18.2197 19.0026 20 19C21.7803 19.0026 23.521 18.4748 25 17.484C26.3171 18.3625 27.8423 18.8787 29.4222 18.9805C31.0022 19.0823 32.581 18.7662 34 18.064V33H34.5C34.8978 33 35.2794 33.158 35.5607 33.4393C35.842 33.7206 36 34.1022 36 34.5C36 34.8978 35.842 35.2794 35.5607 35.5607C35.2794 35.842 34.8978 36 34.5 36H25.5C25.1022 36 24.7206 35.842 24.4393 35.5607C24.158 35.2794 24 34.8978 24 34.5V27.5C24 27.1022 23.842 26.7206 23.5607 26.4393C23.2794 26.158 22.8978 26 22.5 26H17.5C17.1022 26 16.7206 26.158 16.4393 26.4393C16.158 26.7206 16 27.1022 16 27.5V34.5C16 34.8978 15.842 35.2794 15.5607 35.5607C15.2794 35.842 14.8978 36 14.5 36H5.5C5.10218 36 4.72064 35.842 4.43934 35.5607C4.15804 35.2794 4 34.8978 4 34.5C4 34.1022 4.15804 33.7206 4.43934 33.4393C4.72064 33.158 5.10218 33 5.5 33H6V18.064Z"
                      fill="currentColor" />
                  </svg>

                  <span>119</span>
                </div>

                <p>Distributor</p>
              </div>
            </div>
          </div>
        </div>


        <div class="col-12 hide-sm-screen">
          <div class="right-collection-product">
            <div class="swiper-container-full">
              <div class="full-width-swiper">
                <div class="swiper productSwiper">
                  <div class="swiper-wrapper">
                    <!-- Slide 1 -->
                    <a href="#" class="swiper-slide swiper-slide-product"
                      style="display: block; text-decoration: none; color: inherit">
                      <div class="parallax-bg" data-swiper-parallax="-30%"></div>
                      <div class="content">
                        <div class="img-product" data-swiper-parallax="-15%">
                          <img src="img/produckBanner.png" alt="Product 1" />
                        </div>
                        <div class="blur-container" data-swiper-parallax="-100">
                          <div class="logo-product">
                            <img src="img/logo.png" alt="Logo" />
                          </div>
                          <div class="data-product" data-swiper-parallax="-100">
                            <p class="text1">SUN SCREEN</p>
                            <div class="price">
                              <p class="text2">Rp<span>200.000</span></p>
                              <p class="text3">/ Karton</p>
                            </div>
                          </div>
                        </div>
                      </div>
                    </a>

                    <!-- Slide 2 -->
                    <a href="#" class="swiper-slide swiper-slide-product"
                      style="display: block; text-decoration: none; color: inherit;">
                      <div class="parallax-bg" data-swiper-parallax="-30%"></div>
                      <div class="content">
                        <div class="img-product" data-swiper-parallax="-15%">
                          <img src="img/produckBanner.png" alt="Product 2" />
                        </div>
                        <div class="blur-container" data-swiper-parallax="-100">
                          <div class="logo-product">
                            <img src="img/logo.png" alt="Logo" />
                          </div>
                          <div class="data-product" data-swiper-parallax="-100">
                            <p class="text1">SUN SCREEN</p>
                            <div class="price">
                              <p class="text2">Rp<span>200.000</span></p>
                              <p class="text3">/ Karton</p>
                            </div>
                          </div>
                        </div>
                      </div>
                    </a>

                    <!-- Slide 3 -->
                    <a href="#" class="swiper-slide swiper-slide-product"
                      style="display: block; text-decoration: none; color: inherit;">
                      <div class="parallax-bg" data-swiper-parallax="-30%"></div>
                      <div class="content">
                        <div class="img-product" data-swiper-parallax="-15%">
                          <img src="img/produckBanner.png" alt="Product 3" />
                        </div>
                        <div class="blur-container" data-swiper-parallax="-100">
                          <div class="logo-product">
                            <img src="img/logo.png" alt="Logo" />
                          </div>
                          <div class="data-product" data-swiper-parallax="-100">
                            <p class="text1">SUN SCREEN</p>
                            <div class="price">
                              <p class="text2">Rp<span>200.000</span></p>
                              <p class="text3">/ Karton</p>
                            </div>
                          </div>
                        </div>
                      </div>
                    </a>

                    <!-- Slide 4 -->
                    <a href="#" class="swiper-slide swiper-slide-product"
                      style="display: block; text-decoration: none; color: inherit;">
                      <div class="parallax-bg" data-swiper-parallax="-30%"></div>
                      <div class="content">
                        <div class="img-product" data-swiper-parallax="-15%">
                          <img src="img/produckBanner.png" alt="Product 4" />
                        </div>
                        <div class="blur-container" data-swiper-parallax="-100">
                          <div class="logo-product">
                            <img src="img/logo.png" alt="Logo" />
                          </div>
                          <div class="data-product" data-swiper-parallax="-100">
                            <p class="text1">SUN SCREEN</p>
                            <div class="price">
                              <p class="text2">Rp<span>200.000</span></p>
                              <p class="text3">/ Karton</p>
                            </div>
                          </div>
                        </div>
                      </div>
                    </a>
                  </div>
                  <div class="swiper-pagination product-pagination"></div>
                </div>

              </div>

            </div>

            <!-- Navigasi -->

          </div>
        </div>
      </div>

      <div class="col-12 hide-lg-screen">
        <div class="right-collection-product">
          <div class="swiper productSwiper">
            <div class="swiper-wrapper">
              <!-- Slide 1 -->
              <!-- Slide 1 -->
              <a href="#" class="swiper-slide swiper-slide-product"
                style="display: block; text-decoration: none; color: inherit;">
                <div class="parallax-bg" data-swiper-parallax="-30%"></div>
                <div class="content">
                  <div class="img-product" data-swiper-parallax="-15%">
                    <img src="img/produckBanner.png" alt="Product 1" />
                  </div>
                  <div class="blur-container" data-swiper-parallax="-100">
                    <div class="logo-product">
                      <img src="img/logo.png" alt="Logo" />
                    </div>
                    <div class="data-product">
                      <p class="text1">SUN SCREEN</p>
                      <div class="price">
                        <p class="text2">Rp<span>200.000</span></p>
                        <p class="text3">/ Karton</p>
                      </div>
                    </div>
                  </div>
                </div>
              </a>

              <!-- Slide 2 -->
              <a href="#" class="swiper-slide swiper-slide-product"
                style="display: block; text-decoration: none; color: inherit;">
                <div class="parallax-bg" data-swiper-parallax="-30%"></div>
                <div class="content">
                  <div class="img-product" data-swiper-parallax="-15%">
                    <img src="img/produckBanner.png" alt="Product 2" />
                  </div>
                  <div class="blur-container" data-swiper-parallax="-100">
                    <div class="logo-product">
                      <img src="img/logo.png" alt="Logo" />
                    </div>
                    <div class="data-product">
                      <p class="text1">SUN SCREEN</p>
                      <div class="price">
                        <p class="text2">Rp<span>200.000</span></p>
                        <p class="text3">/ Karton</p>
                      </div>
                    </div>
                  </div>
                </div>
              </a>

              <!-- Slide 3 -->
              <a href="#" class="swiper-slide swiper-slide-product"
                style="display: block; text-decoration: none; color: inherit;">
                <div class="parallax-bg" data-swiper-parallax="-30%"></div>
                <div class="content">
                  <div class="img-product" data-swiper-parallax="-15%">
                    <img src="img/produckBanner.png" alt="Product 3" />
                  </div>
                  <div class="blur-container" data-swiper-parallax="-100">
                    <div class="logo-product">
                      <img src="img/logo.png" alt="Logo" />
                    </div>
                    <div class="data-product">
                      <p class="text1">SUN SCREEN</p>
                      <div class="price">
                        <p class="text2">Rp<span>200.000</span></p>
                        <p class="text3">/ Karton</p>
                      </div>
                    </div>
                  </div>
                </div>
              </a>

              <!-- Slide 4 -->
              <a href="#" class="swiper-slide swiper-slide-product"
                style="display: block; text-decoration: none; color: inherit;">
                <div class="parallax-bg" data-swiper-parallax="-30%"></div>
                <div class="content">
                  <div class="img-product" data-swiper-parallax="-15%">
                    <img src="img/produckBanner.png" alt="Product 4" />
                  </div>
                  <div class="blur-container" data-swiper-parallax="-100">
                    <div class="logo-product">
                      <img src="img/logo.png" alt="Logo" />
                    </div>
                    <div class="data-product">
                      <p class="text1">SUN SCREEN</p>
                      <div class="price">
                        <p class="text2">Rp<span>200.000</span></p>
                        <p class="text3">/ Karton</p>
                      </div>
                    </div>
                  </div>
                </div>
              </a>

            </div>

            <div class="swiper-pagination product-pagination"></div>
          </div>

          <!-- Navigasi -->

        </div>
      </div>


    </div>
  </section>

  <!-- Mitra Kerja Sama -->
  <section class="mitra-kerja-sama">
    <h2 class="title">Mitra Kerja Sama</h2>
    <div class="province-container">
      <div class="swiper province-swiper">
        <div class="swiper-wrapper">
          <!-- Slide 1 -->
          <div class="swiper-slide">
            <img src="img/provinceJawabarat.png" alt="Mitra Kerja Sama 1" class="province-img" />
          </div>

          <!-- Slide 2 -->
          <div class="swiper-slide">
            <img src="img/provinceJawatengah.png" alt="Mitra Kerja Sama 2" class="province-img" />
          </div>

          <!-- Slide 3 -->
          <div class="swiper-slide">
            <img src="img/provinceJawatimur.png" alt="Mitra Kerja Sama 3" class="province-img" />
          </div>

          <!-- Slide 4 -->
          <div class="swiper-slide">
            <img src="img/dkiJakarta.png" alt="Mitra Kerja Sama 4" class="province-img" />
          </div>

          <!-- Slide 5 (repeat if needed) -->
          <div class="swiper-slide">
            <img src="img/provinceJawabarat.png" alt="Mitra Kerja Sama 1" class="province-img" />
          </div>

          <!-- Slide 6 -->
          <div class="swiper-slide">
            <img src="img/provinceJawatengah.png" alt="Mitra Kerja Sama 2" class="province-img" />
          </div>

          <!-- Slide 7 -->
          <div class="swiper-slide">
            <img src="img/provinceJawatimur.png" alt="Mitra Kerja Sama 3" class="province-img" />
          </div>

          <!-- Slide 8 -->
          <div class="swiper-slide">
            <img src="img/dkiJakarta.png" alt="Mitra Kerja Sama 4" class="province-img" />
          </div>

          <!-- Slide 9 -->
          <div class="swiper-slide">
            <img src="img/provinceJawabarat.png" alt="Mitra Kerja Sama 1" class="province-img" />
          </div>

          <!-- Slide 10 -->
          <div class="swiper-slide">
            <img src="img/provinceJawatengah.png" alt="Mitra Kerja Sama 2" class="province-img" />
          </div>
        </div>
      </div>
    </div>
  </section>


  <!-- Distributor Terfavourite -->
  <section>
    <h2 class="title1">Distributor Terfavourite</h2>
    <div class="hero-section1">
      <div class="bg-agent z-0">
        <img src="img/Subtract 1 (2).png" alt="" />
      </div>
      <div class="container z-0">
        <div class="row">
          <!-- First Column -->
          <div class="col-lg-6 col-md-12 join">
            <div class="hero-text1">
              <h4>Ayo bermitra bersama kami dan tingkatkan Penjualan anda</h4>
              <p>Jadilah distributor untuk setiap UMKM di Indonesia</p>
              <div class="business1">
                <div class="button1">
                  <img src="img/logo.png" alt="">
                  <a href="#" class="text5">Gabung Menjadi Distributor</a>
                </div>
              </div>
            </div>
          </div>

          <!-- Second Column with Cards -->
          <div class="col-lg-6 col-12 join">
            <div class="swiper cardSwiper">
              <div class="swiper-wrapper">
                <!-- Slide 1 -->
                <a href="#" class="swiper-slide" style="text-decoration: none; color: inherit;">
                  <div class="card">
                    <img src="img/imgAgen.png" alt="Agen Cibatok" class="card-img" />
                    <span class="badge"><img src="img/Star.png" alt="" /> Terfavourite</span>
                    <div class="content">
                      <div class="store">
                        <div class="store-icon">
                          <img src="img/market.png" alt="" />
                          <h3>Agen Cibatok</h3>
                        </div>
                        <p>Penjualan Bulanan</p>
                        <div class="price">Rp 50.000.000</div>
                      </div>
                    </div>
                  </div>
                </a>

                <!-- Slide 2 -->
                <a href="#" class="swiper-slide" style="text-decoration: none; color: inherit;">
                  <div class="card">
                    <img src="img/imgAgen.png" alt="Agen Cibatok" class="card-img" />
                    <span class="badge"><img src="img/Star.png" alt="" /> Terfavourite</span>
                    <div class="content">
                      <div class="store">
                        <div class="store-icon">
                          <img src="img/market.png" alt="" />
                          <h3>Agen Cibatok</h3>
                        </div>
                        <p>Penjualan Bulanan</p>
                        <div class="price">Rp 50.000.000</div>
                      </div>
                    </div>
                  </div>
                </a>

                <!-- Slide 2 -->
                <a href="#" class="swiper-slide" style="text-decoration: none; color: inherit;">
                  <div class="card">
                    <img src="img/imgAgen.png" alt="Agen Cibatok" class="card-img" />
                    <span class="badge"><img src="img/Star.png" alt="" /> Terfavourite</span>
                    <div class="content">
                      <div class="store">
                        <div class="store-icon">
                          <img src="img/market.png" alt="" />
                          <h3>Agen Cibatok</h3>
                        </div>
                        <p>Penjualan Bulanan</p>
                        <div class="price">Rp 50.000.000</div>
                      </div>
                    </div>
                  </div>
                </a>

                <!-- Slide 2 -->
                <a href="#" class="swiper-slide" style="text-decoration: none; color: inherit;">
                  <div class="card">
                    <img src="img/imgAgen.png" alt="Agen Cibatok" class="card-img" />
                    <span class="badge"><img src="img/Star.png" alt="" /> Terfavourite</span>
                    <div class="content">
                      <div class="store">
                        <div class="store-icon">
                          <img src="img/market.png" alt="" />
                          <h3>Agen Cibatok</h3>
                        </div>
                        <p>Penjualan Bulanan</p>
                        <div class="price">Rp 50.000.000</div>
                      </div>
                    </div>
                  </div>
                </a>

                <!-- Slide 2 -->
                <a href="#" class="swiper-slide" style="text-decoration: none; color: inherit;">
                  <div class="card">
                    <img src="img/imgAgen.png" alt="Agen Cibatok" class="card-img" />
                    <span class="badge"><img src="img/Star.png" alt="" /> Terfavourite</span>
                    <div class="content">
                      <div class="store">
                        <div class="store-icon">
                          <img src="img/market.png" alt="" />
                          <h3>Agen Cibatok</h3>
                        </div>
                        <p>Penjualan Bulanan</p>
                        <div class="price">Rp 50.000.000</div>
                      </div>
                    </div>
                  </div>
                </a>

                <!-- Add the same structure for other slides -->
              </div>
              <div class="swiper-pagination card-pagination"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Produk Termurah Laris -->
  <section class="my-5">
    <div class="container">
      <div class="row">
        <div class="col-12 mb-5">
          <div class="d-flex justify-content-between align-items-center">
            <h2 class="title2">Produk Termurah Laris</h2>
            <div class="search">
              <div class="data">
                <input type="text" id="basic-input" class="form-input" placeholder="Cari produk ..." />
                <img src="img/search.png" alt="Cari" id="search-button" style="cursor: pointer;" />
              </div>
              <button onclick="toggleFilter()" class="filter-btn">
                <img src="img/filter.png" alt="">
              </button>
            </div>
          </div>
        </div>
        
        <div class="col-12">
          <div class="row">
            <div class="col-md-12 col-md-6 col-lg-3 col-xl-3">
              @foreach ($products as $product)
                <a href="#" class="product-card" style="display: block; text-decoration: none; color: inherit;">
                  <button style="border: none; background: none; padding: 0; width: 100%; text-align: left; cursor: pointer;">
                    <div class="product-image mb-2">
                      <img src={{ asset($product->image) }} alt="Beras Kepala Super" />
                    </div>
                    <div class="product-body w-100 h-100">
                      <h5 class="text-black fs-5 text-center mb-2" style="font-weight: 800">{{ $product->name }}</h5>
                      <div class="d-flex justify-content-between align-items-center mx-auto px-3 mb-3" style="max-width: 500px;">
                        <div class="">
                          <p class="text-black fw-normal mb-0">Harga mulai:</p>
                          <h5 class="fw-bold text-black">Rp {{ number_format($product->price, 0, ',', '.') }}</h5>
                        </div>
                        <div class="label d-flex justify-content-center align-items-center text-center">
                          <p class="fw-bold text-black fs-6 mb-0">
                            /{{ $product->stock }} {{ $product->unit }}
                          </p>
                        </div>
                      </div>
                      <div class="w-100 d-flex justify-content-center align-items-center gap-2 rounded p-2" style="background: #f4f4f4;">
                        <img src="img/market.png" alt="Market Icon" style="width: 24px; height: 24px;" />
                        <span class="text-black fw-medium fs-6 mb-0">Agen Cibungbulang</span>
                      </div>
                    </div>
                  </button>
                </a>
              @endforeach
          </div>
        </div>
      </div>
    </div>
  </section>

  {{-- <section class="container my-5">
    <div class="subjudul">
      <h2 class="title2">Produk Termurah Laris</h2>

      <div class="search">
        <div class="data">
          <input type="text" id="basic-input" class="form-input" placeholder="Cari produk ..." />
          <img src="img/search.png" alt="Cari" id="search-button" style="cursor: pointer;" />
        </div>
        <button onclick="toggleFilter()" class="filter-btn">
          <img src="img/filter.png" alt="">
      </div>
      </button>
    </div>
    <div class="products-container">
      <a href="#" class="product-card" style="display: block; text-decoration: none; color: inherit;">
        <button style="border: none; background: none; padding: 0; width: 100%; text-align: left; cursor: pointer;">
          <div class="product-image">
            <img src="img/produckBeras.png" alt="Beras Kepala Super" />
          </div>
          <div class="product-body">
            <p class="product-desc">Beras Kepala Super 30kg</p>
            <div class="price-product">
              <div class="total">
                <p class="product-price-label">Harga mulai:</p>
                <p class="product-price">Rp 95.000</p>
              </div>
              <div class="label">
                <p class="stock">/12 Karung</p>
              </div>
            </div>
            <div class="product-seller">
              <img src="img/market.png" alt="" />
              <p>Agen Cibungbulang</p>
            </div>
          </div>
        </button>
      </a>

      <a href="#" class="product-card" style="display: block; text-decoration: none; color: inherit;">
        <button style="border: none; background: none; padding: 0; width: 100%; text-align: left; cursor: pointer;">
          <div class="product-image">
            <img src="img/produckSania.png" alt="Beras Kepala Super" />
          </div>
          <div class="product-body">
            <p class="product-desc">Beras Kepala Super 30kg</p>
            <div class="price-product">
              <div class="total">
                <p class="product-price-label">Harga mulai:</p>
                <p class="product-price">Rp 95.000</p>
              </div>
              <div class="label">
                <p class="stock">/12 Karung</p>
              </div>
            </div>
            <div class="product-seller">
              <img src="img/market.png" alt="" />
              <p>Agen Cibungbulang</p>
            </div>
          </div>
        </button>
      </a>

      <a href="#" class="product-card" style="display: block; text-decoration: none; color: inherit;">
        <button style="border: none; background: none; padding: 0; width: 100%; text-align: left; cursor: pointer;">
          <div class="product-image">
            <img src="img/produckBimoli.png" alt="Beras Kepala Super" />
          </div>
          <div class="product-body">
            <p class="product-desc">Beras Kepala Super 30kg</p>
            <div class="price-product">
              <div class="total">
                <p class="product-price-label">Harga mulai:</p>
                <p class="product-price">Rp 95.000</p>
              </div>
              <div class="label">
                <p class="stock">/12 Karung</p>
              </div>
            </div>
            <div class="product-seller">
              <img src="img/market.png" alt="" />
              <p>Agen Cibungbulang</p>
            </div>
          </div>
        </button>
      </a>

      <a href="#" class="product-card" style="display: block; text-decoration: none; color: inherit;">
        <button style="border: none; background: none; padding: 0; width: 100%; text-align: left; cursor: pointer;">
          <div class="product-image">
            <img src="img/produckSegitiga.png" alt="Beras Kepala Super" />
          </div>
          <div class="product-body">
            <p class="product-desc">Beras Kepala Super 30kg</p>
            <div class="price-product">
              <div class="total">
                <p class="product-price-label">Harga mulai:</p>
                <p class="product-price">Rp 95.000</p>
              </div>
              <div class="label">
                <p class="stock">/12 Karung</p>
              </div>
            </div>
            <div class="product-seller">
              <img src="img/market.png" alt="" />
              <p>Agen Cibungbulang</p>
            </div>
          </div>
        </button>
      </a>

      <a href="#" class="product-card" style="display: block; text-decoration: none; color: inherit;">
        <button style="border: none; background: none; padding: 0; width: 100%; text-align: left; cursor: pointer;">
          <div class="product-image">
            <img src="img/produckBeras.png" alt="Beras Kepala Super" />
          </div>
          <div class="product-body">
            <p class="product-desc">Beras Kepala Super 30kg</p>
            <div class="price-product">
              <div class="total">
                <p class="product-price-label">Harga mulai:</p>
                <p class="product-price">Rp 95.000</p>
              </div>
              <div class="label">
                <p class="stock">/12 Karung</p>
              </div>
            </div>
            <div class="product-seller">
              <img src="img/market.png" alt="" />
              <p>Agen Cibungbulang</p>
            </div>
          </div>
        </button>
      </a>

      <a href="#" class="product-card" style="display: block; text-decoration: none; color: inherit;">
        <button style="border: none; background: none; padding: 0; width: 100%; text-align: left; cursor: pointer;">
          <div class="product-image">
            <img src="img/produckSania.png" alt="Beras Kepala Super" />
          </div>
          <div class="product-body">
            <p class="product-desc">Beras Kepala Super 30kg</p>
            <div class="price-product">
              <div class="total">
                <p class="product-price-label">Harga mulai:</p>
                <p class="product-price">Rp 95.000</p>
              </div>
              <div class="label">
                <p class="stock">/12 Karung</p>
              </div>
            </div>
            <div class="product-seller">
              <img src="img/market.png" alt="" />
              <p>Agen Cibungbulang</p>
            </div>
          </div>
        </button>
      </a>

      <a href="#" class="product-card" style="display: block; text-decoration: none; color: inherit;">
        <button style="border: none; background: none; padding: 0; width: 100%; text-align: left; cursor: pointer;">
          <div class="product-image">
            <img src="img/produckBimoli.png" alt="Beras Kepala Super" />
          </div>
          <div class="product-body">
            <p class="product-desc">Beras Kepala Super 30kg</p>
            <div class="price-product">
              <div class="total">
                <p class="product-price-label">Harga mulai:</p>
                <p class="product-price">Rp 95.000</p>
              </div>
              <div class="label">
                <p class="stock">/12 Karung</p>
              </div>
            </div>
            <div class="product-seller">
              <img src="img/market.png" alt="" />
              <p>Agen Cibungbulang</p>
            </div>
          </div>
        </button>
      </a>

      <a href="#" class="product-card" style="display: block; text-decoration: none; color: inherit;">
        <button style="border: none; background: none; padding: 0; width: 100%; text-align: left; cursor: pointer;">
          <div class="product-image">
            <img src="img/produckSegitiga.png" alt="Beras Kepala Super" />
          </div>
          <div class="product-body">
            <p class="product-desc">Beras Kepala Super 30kg</p>
            <div class="price-product">
              <div class="total">
                <p class="product-price-label">Harga mulai:</p>
                <p class="product-price">Rp 95.000</p>
              </div>
              <div class="label">
                <p class="stock">/12 Karung</p>
              </div>
            </div>
            <div class="product-seller">
              <img src="img/market.png" alt="" />
              <p>Agen Cibungbulang</p>
            </div>
          </div>
        </button>
      </a>

      <a href="#" class="product-card" style="display: block; text-decoration: none; color: inherit;">
        <button style="border: none; background: none; padding: 0; width: 100%; text-align: left; cursor: pointer;">
          <div class="product-image">
            <img src="img/produckBeras.png" alt="Beras Kepala Super" />
          </div>
          <div class="product-body">
            <p class="product-desc">Beras Kepala Super 30kg</p>
            <div class="price-product">
              <div class="total">
                <p class="product-price-label">Harga mulai:</p>
                <p class="product-price">Rp 95.000</p>
              </div>
              <div class="label">
                <p class="stock">/12 Karung</p>
              </div>
            </div>
            <div class="product-seller">
              <img src="img/market.png" alt="" />
              <p>Agen Cibungbulang</p>
            </div>
          </div>
        </button>
      </a>
      
      <a href="#" class="product-card" style="display: block; text-decoration: none; color: inherit;">
        <button style="border: none; background: none; padding: 0; width: 100%; text-align: left; cursor: pointer;">
          <div class="product-image">
            <img src="img/produckSania.png" alt="Beras Kepala Super" />
          </div>
          <div class="product-body">
            <p class="product-desc">Beras Kepala Super 30kg</p>
            <div class="price-product">
              <div class="total">
                <p class="product-price-label">Harga mulai:</p>
                <p class="product-price">Rp 95.000</p>
              </div>
              <div class="label">
                <p class="stock">/12 Karung</p>
              </div>
            </div>
            <div class="product-seller">
              <img src="img/market.png" alt="" />
              <p>Agen Cibungbulang</p>
            </div>
          </div>
        </button>
      </a>

      <a href="#" class="product-card" style="display: block; text-decoration: none; color: inherit;">
        <button style="border: none; background: none; padding: 0; width: 100%; text-align: left; cursor: pointer;">
          <div class="product-image">
            <img src="img/produckBimoli.png" alt="Beras Kepala Super" />
          </div>
          <div class="product-body">
            <p class="product-desc">Beras Kepala Super 30kg</p>
            <div class="price-product">
              <div class="total">
                <p class="product-price-label">Harga mulai:</p>
                <p class="product-price">Rp 95.000</p>
              </div>
              <div class="label">
                <p class="stock">/12 Karung</p>
              </div>
            </div>
            <div class="product-seller">
              <img src="img/market.png" alt="" />
              <p>Agen Cibungbulang</p>
            </div>
          </div>
        </button>
      </a>

      <a href="#" class="product-card" style="display: block; text-decoration: none; color: inherit;">
        <button style="border: none; background: none; padding: 0; width: 100%; text-align: left; cursor: pointer;">
          <div class="product-image">
            <img src="img/produckSegitiga.png" alt="Beras Kepala Super" />
          </div>
          <div class="product-body">
            <p class="product-desc">Beras Kepala Super 30kg</p>
            <div class="price-product">
              <div class="total">
                <p class="product-price-label">Harga mulai:</p>
                <p class="product-price">Rp 95.000</p>
              </div>
              <div class="label">
                <p class="stock">/12 Karung</p>
              </div>
            </div>
            <div class="product-seller">
              <img src="img/market.png" alt="" />
              <p>Agen Cibungbulang</p>
            </div>
          </div>
        </button>
      </a>




    </div>
  </section> --}}

  <!-- Testimonial Dari Konsumen -->
  <section class="container my-5">
    <div class="testimonial">
      <h2 class="title2">Testimonial Dari Konsumen</h2>

      <div class="testimonial-frame">
        <div class="testimonial-card">
          <div class="video-container">
            <!-- Thumbnail image with overlay -->
            <img src="img/testimonial2.png" class="video-thumbnail" alt="Video thumbnail">

            <!-- Overlay with gradient and text -->
            <div class="thumbnail-overlay">
              <div class="thumbnail-logo">
                <img src="img/logo.png" alt="Logo">
              </div>
              <div class="thumbnail-text">
                <div class="thumbnail-name">Ibu ratna</div>
                <div class="thumbnail-role">Permilik usaha sabun</div>
              </div>
            </div>

            <!-- Play button -->
            <div class="play-button" id="playButton1"></div>

            <!-- YouTube iframe - initially hidden -->
            <iframe id="videoIframe1" class="video-iframe"
              src="https://www.youtube.com/embed/8LSt8_11wbQ?si=eOIa9zlAwi1Bl05M" title="YouTube video player"
              frameborder="0"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
              allowfullscreen style="display: none;"></iframe>
          </div>
        </div>



        <div class="testimonial-card">
          <div class="video-container">
            <!-- Thumbnail image with overlay -->
            <img src="img/testimonial1.jpg" class="video-thumbnail" alt="Video thumbnail">

            <!-- Overlay with gradient and text -->
            <div class="thumbnail-overlay">
              <div class="thumbnail-logo">
                <img src="img/logo.png" alt="Logo">
              </div>
              <div class="thumbnail-text">
                <div class="thumbnail-name">Bapak Sukandar</div>
                <div class="thumbnail-role">Permilik Bengkel</div>
              </div>
            </div>

            <!-- Play button -->
            <div class="play-button" id="playButton3"></div>

            <!-- YouTube iframe - initially hidden -->
            <iframe id="videoIframe3" class="video-iframe"
              src="https://www.youtube.com/embed/Jw7s42Op2ao?si=8tRjvVNvJjMRdEpo&enablejsapi=1"
              title="YouTube video player" frameborder="0"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
              allowfullscreen style="display: none;"></iframe>
          </div>
        </div>

        <div class="testimonial-card">
          <div class="video-container">
            <!-- Thumbnail image with overlay -->
            <img src="img/testimonial2.png" class="video-thumbnail" alt="Video thumbnail">

            <!-- Overlay with gradient and text -->
            <div class="thumbnail-overlay">
              <div class="thumbnail-logo">
                <img src="img/logo.png" alt="Logo">
              </div>
              <div class="thumbnail-text">
                <div class="thumbnail-name">Ibu ratna</div>
                <div class="thumbnail-role">Permilik usaha sabun</div>
              </div>
            </div>

            <!-- Play button -->
            <div class="play-button" id="playButton"></div>

            <!-- YouTube iframe - initially hidden -->
            <iframe id="videoIframe8" class="video-iframe"
              src="https://www.youtube.com/embed/8LSt8_11wbQ?si=eOIa9zlAwi1Bl05M" title="YouTube video player"
              frameborder="0"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
              allowfullscreen style="display: none;"></iframe>
          </div>
        </div>

        <div class="testimonial-card">
          <div class="video-container">
            <!-- Thumbnail image with overlay -->
            <img src="img/testimonial1.jpg" class="video-thumbnail" alt="Video thumbnail">

            <!-- Overlay with gradient and text -->
            <div class="thumbnail-overlay">
              <div class="thumbnail-logo">
                <img src="img/logo.png" alt="Logo">
              </div>
              <div class="thumbnail-text">
                <div class="thumbnail-name">Bapak Sukandar</div>
                <div class="thumbnail-role">Permilik Bengkel</div>
              </div>
            </div>

            <!-- Play button -->
            <div class="play-button" id="playButton3"></div>

            <!-- YouTube iframe - initially hidden -->
            <iframe id="videoIframe3" class="video-iframe"
              src="https://www.youtube.com/embed/Jw7s42Op2ao?si=8tRjvVNvJjMRdEpo&enablejsapi=1"
              title="YouTube video player" frameborder="0"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
              allowfullscreen style="display: none;"></iframe>
          </div>
        </div>
      </div>

    </div>

    <div class="look-all">
      <button class="look">
        <a href="#">Lihat semua</a>
      </button>
    </div>
  </section>


  <!-- Bikin Usahamu lebih Mudah  -->
  <section class="container my-5">
    <div class="register">
      <h2 class="title2">Bikin Usahamu lebih Mudah</h2>

      <div class="cta-regis">
        <div class="market-card">
          <!-- Background otomatis dari .cta-regis (Layer 1) -->

          <!-- Gambar (Layer 2) -->
          <div class="img-regis">
            <img src="img/bgProduck2.png" alt="">
          </div>

          <!-- CTA Content (Layer 3) -->
          <div class="cta">
            <h2>Daftar Sebagai Distributor</h2>
            <p>Jual stok barangmu hanya dengan sekali upload</p>

            <div class="market">
              <img src="img/marketDistributor.png" alt="">
            </div>
            <div class="button1">
              <img src="img/logo.png" alt="">
              <a href="#" class="text5">Gabung Menjadi Distributor</a>
            </div>
          </div>
        </div>

        <div class="market-card">
          <!-- Background otomatis dari .cta-regis (Layer 1) -->

          <!-- Gambar (Layer 2) -->
          <div class="img-regis">
            <img src="img/bgProduck2.png" alt="">
          </div>

          <!-- CTA Content (Layer 3) -->
          <div class="cta">
            <h2>Pelaku UMKM</h2>
            <p>Cari barang dengan semurah-murahnya di para distributor</p>

            <div class="market">
              <img src="img/marketUMKM.png" alt="">
            </div>
            <div class="button1">
              <img src="img/logo.png" alt="">
              <a href="#" class="text5">Gabung Menjadi UMKM</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>



  <!-- Footer -->
  <footer>
    <div class="container my-5">


      <div class="section-footer">
        <div class="Footer-menu">
          <div class="logo">
            <img src="img/logoFooter.png" alt="">
            <p class="teks6">
              Tujuan kami adalah untuk memakmurkan para Distributor lokal dan pelaku usaha kecil khususnya UMKM di
              indonesia
            </p>
          </div>

          <div class="Jalan-Pintas">
            <p>Jalan Pintas</p>
            <div class="menu">

              <a href="#">Distributor</a>
              <a href="#">Tentang</a>
              <a href="#">Artikel</a>
              <a href="#">Hubungi</a>
            </div>
          </div>

          <div class="Join-Now">
            <p>Bergabung</p>
            <div class="Join">

              <a href="#">Buka Usaha</a>
              <a href="#">Daftar Distributor</a>
            </div>
          </div>

          <div class="Contact">
            <p>Hubungi</p>
            <div class="call">

              <a href="#">+62 89533-1001-831</a>
              <a href="#">info@bikinusaha.com</a>
            </div>

          </div>
          <div class="img-partner">
            <img src="img/Partner.png" alt="">
          </div>
        </div>

      </div>
      
<div class="hak-cipta">
  <p>©2024 PT Home Developer Indonesia  |   Seluruh Hak Cipta</p>
</div>



  </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.4/gsap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

  <script>
    document.addEventListener('DOMContentLoaded', function () {
      // Swiper: Product Swiper (Fade + GSAP)
      // Perbaikan Swiper productSwiper
      new Swiper(".productSwiper", {
        // Core settings
        effect: "fade",
        fadeEffect: {
          crossFade: true
        },
        parallax: true,
        speed: 1000,
        loop: true,
        loopAdditionalSlides: 1,
        loopedSlides: 4,

        // Performance optimization
        watchSlidesProgress: true,
        preloadImages: false,
        lazy: {
          loadPrevNext: true,
          loadPrevNextAmount: 2
        },

        // Autoplay configuration
        autoplay: {
          delay: 5000,
          disableOnInteraction: false,
          pauseOnMouseEnter: true,
          waitForTransition: true
        },

        // Navigation
        navigation: {
          nextEl: ".product-next",
          prevEl: ".product-prev",
          disabledClass: "swiper-button-disabled"
        },

        // Pagination
        pagination: {
          el: ".product-pagination",
          clickable: true,
          dynamicBullets: true,
          dynamicMainBullets: 3,
          renderBullet: function (index, className) {
            return `<span class="${className}" role="button" aria-label="Go to slide ${index + 1}"></span>`;
          }
        },

        // Accessibility
        a11y: {
          enabled: true,
          prevSlideMessage: "Previous slide",
          nextSlideMessage: "Next slide",
          firstSlideMessage: "This is the first slide",
          lastSlideMessage: "This is the last slide",
          paginationBulletMessage: "Go to slide {(index)}"
        },

        // Breakpoints for responsive behavior
        breakpoints: {
          320: {
            speed: 800,
            pagination: {
              dynamicMainBullets: 2
            }
          },
          768: {
            speed: 1000,
            pagination: {
              dynamicMainBullets: 3
            }
          }
        },

        // Event handlers
        on: {
          init(swiper) {
            try {
              // Initialize slides
              swiper.slides.forEach((slide, index) => {
                if (index < swiper.params.loopedSlides) {
                  const content = slide.querySelector(".content");
                  if (content) {
                    gsap.set(content, {
                      opacity: index === swiper.realIndex ? 1 : 0,
                      y: index === swiper.realIndex ? 0 : 20,
                      immediateRender: true
                    });
                  }
                }
              });

              // Preload first slide images
              const activeSlide = swiper.slides[swiper.realIndex];
              const images = activeSlide.querySelectorAll('img');
              images.forEach(img => img.loading = 'eager');
            } catch (error) {
              console.error('Swiper init error:', error);
            }
          },

          slideChangeTransitionStart(swiper) {
            try {
              // Animate out previous slide
              const prevSlide = swiper.slides[swiper.previousIndex];
              if (prevSlide) {
                const prevContent = prevSlide.querySelector(".content");
                if (prevContent) {
                  gsap.to(prevContent, {
                    opacity: 0,
                    y: 20,
                    duration: 0.5,
                    ease: "power2.out"
                  });
                }
              }
            } catch (error) {
              console.error('Swiper slideChangeTransitionStart error:', error);
            }
          },


          // Handle resize events
          resize(swiper) {
            swiper.update();
            swiper.lazy.load();
          },

          // Handle autoplay pause/resume
          touchStart(swiper) {
            if (swiper.autoplay.running) {
              swiper.autoplay.pause();
            }
          },

          touchEnd(swiper) {
            if (!swiper.autoplay.running && swiper.params.autoplay.enabled) {
              swiper.autoplay.start();
            }
          }
        }
      });


      var provinceSwiper = new Swiper(".province-swiper", {
        slidesPerView: 'auto',
        spaceBetween: 0,
        loop: true,
        speed: 7000,
        autoplay: {
          delay: 1,
          disableOnInteraction: false,
          reverseDirection: false,
          pauseOnMouseEnter: false,
          waitForTransition: true
        },
        freeMode: {
          enabled: true,
          momentum: false
        },
        simulateTouch: false,
        touchStartPreventDefault: false,
        breakpoints: {
          320: {
            spaceBetween: 15,
            slidesPerView: 3
          },
          640: {
            slidesPerView: 4
          },
          1024: {
            slidesPerView: 6
          }
        },

        on: {
          init: function () {
            const wrapper = this.wrapperEl;
            const slides = [...this.slides]; // salin semua slide awal

            const totalSlides = slides.length;
            const minNeededSlides = 30; // jumlah minimum agar loop bebas macet

            // Kloning slide hingga jumlah cukup banyak
            while (wrapper.children.length < minNeededSlides) {
              slides.forEach(slide => {
                const clone = slide.cloneNode(true);
                wrapper.appendChild(clone);
              });
            }

            this.update();

            // Aktifkan swipe hanya saat sentuh <img>
            const swiperEl = this.el;

            swiperEl.addEventListener('touchstart', (e) => {
              const isImg = e.target.tagName.toLowerCase() === 'img';
              this.allowTouchMove = isImg;
            });

            swiperEl.addEventListener('mousedown', (e) => {
              const isImg = e.target.tagName.toLowerCase() === 'img';
              this.allowTouchMove = isImg;
            });
          }
        }
      });

      // Inisialisasi Swiper
      var swiper = new Swiper(".cardSwiper", {
        slidesPerView: "auto",
        spaceBetween: 20,
        centeredSlides: false,
        loop: true,
        autoplay: {
          delay: 3000,
          disableOnInteraction: false,
        },
        navigation: {
          nextEl: ".swiper-button-next",
          prevEl: ".swiper-button-prev",
        },
        pagination: {
          el: ".swiper-pagination",
          clickable: true,
        },
        breakpoints: {
          395: {
            slidesPerView: 1,
            spaceBetween: 15
          },
          500: {
            slidesPerView: 1
          },
          740: {
            slidesPerView: 2
          },
          767: {
            slidesPerView: 2
          },
          993: {
            slidesPerView: 2
          },
          1199: {
            slidesPerView: 2
          }
        }
      });


      // Navbar scroll effect
      window.addEventListener("scroll", function () {
        const navbar = document.querySelector(".navbar");
        if (navbar) {
          navbar.classList.toggle("scrolled", window.scrollY > 50);
        }
      });

      // Video Thumbnail Play Logic
      document.querySelectorAll('.play-button').forEach(button => {
        button.addEventListener('click', () => {
          const container = button.closest('.video-container');
          const thumbnail = container.querySelector('.video-thumbnail');
          const overlay = container.querySelector('.thumbnail-overlay');
          const iframe = container.querySelector('.video-iframe');


          if (overlay) overlay.style.display = 'none';
          button.style.display = 'none';

          if (iframe) {
            iframe.style.display = 'block';
            if (!iframe.src.includes('autoplay=1')) {
              iframe.src += (iframe.src.includes('?') ? '&' : '?') + 'autoplay=1';
            }
          }
        });
      });
    });

    document.getElementById('search-button').addEventListener('click', function () {
      const query = document.getElementById('basic-input').value.trim();

      if (query !== '') {
        // Ganti ini dengan aksi yang kamu inginkan, misalnya redirect atau AJAX
        console.log('Searching for:', query);

        // Contoh redirect ke halaman pencarian
        window.location.href = `/search?query=${encodeURIComponent(query)}`;
      } else {
        alert('Masukkan kata kunci terlebih dahulu');
      }
    });
  </script>

  </body>

  </html>