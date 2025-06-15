@extends('layouts.dashboard.app')
@section('title', 'Dashboard')
@section('subtitle', 'Analitik Dashboard')
@section('content')
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-fluid">
            <div class="row mb-5">
                <div class="col-md-4 mb-5">
                    <div class="card h-100 shadow-sm">
                        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                                <h3 class="card-title fw-bolder text-black">Total Produk Anda</h3>
                            <div>
                                <svg width="50" height="50" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M25.7875 3.33796C25.5485 3.19849 25.2767 3.125 25 3.125C24.7233 3.125 24.4515 3.19849 24.2125 3.33796L6.25 13.8171L25 24.7546L43.75 13.8171L25.7875 3.33796ZM45.3125 16.5213L26.5625 27.4588V46.2088L44.5375 35.7255C44.7734 35.5878 44.9691 35.3907 45.1051 35.1538C45.2411 34.917 45.3126 34.6486 45.3125 34.3755V16.5213ZM23.4375 46.2088V27.4588L4.6875 16.5213V34.3755C4.68742 34.6486 4.75894 34.917 4.89492 35.1538C5.0309 35.3907 5.2266 35.5878 5.4625 35.7255L23.4375 46.2088Z" fill="url(#paint0_linear_473_24951)"/>
                                    <defs>
                                    <linearGradient id="paint0_linear_473_24951" x1="25" y1="3.125" x2="25" y2="46.2109" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#FFD85C"/>
                                    <stop offset="1" stop-color="#E3AE02"/>
                                    </linearGradient>
                                    </defs>
                                </svg>
                            </div>
                        </div>
                        <div class="card-body text-center">
                            <h1 class="text-dark mb-0" id="counter-admin" style="font-weight: 800">
                                {{ isset($products) ? $products->count() : '0' }}
                            </h1>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-5">
                    <div class="card h-100 shadow-sm">
                        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                                <h3 class="card-title fw-bolder text-black">Total Pesanan</h3>
                            <div>
                                <svg width="50" height="50" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M15.6249 12.5V14.0625H11.4853C9.48533 14.0625 7.81033 15.5708 7.59992 17.5604L4.96867 42.5604C4.91144 43.1049 4.9693 43.6553 5.13849 44.176C5.30768 44.6966 5.58443 45.1759 5.95079 45.5827C6.31715 45.9896 6.76493 46.3148 7.26509 46.5375C7.76525 46.7601 8.30662 46.8751 8.85408 46.875H41.1458C41.6932 46.8751 42.2346 46.7601 42.7347 46.5375C43.2349 46.3148 43.6827 45.9896 44.049 45.5827C44.4154 45.1759 44.6922 44.6966 44.8613 44.176C45.0305 43.6553 45.0884 43.1049 45.0312 42.5604L42.3999 17.5604C42.299 16.6003 41.8461 15.7116 41.1286 15.0656C40.4112 14.4197 39.4799 14.0624 38.5145 14.0625H34.3749V12.5C34.3749 10.0136 33.3872 7.62903 31.629 5.87087C29.8709 4.11272 27.4863 3.125 24.9999 3.125C22.5135 3.125 20.1289 4.11272 18.3708 5.87087C16.6126 7.62903 15.6249 10.0136 15.6249 12.5ZM24.9999 6.25C23.3423 6.25 21.7526 6.90848 20.5805 8.08058C19.4084 9.25269 18.7499 10.8424 18.7499 12.5V14.0625H31.2499V12.5C31.2499 10.8424 30.5914 9.25269 29.4193 8.08058C28.2472 6.90848 26.6575 6.25 24.9999 6.25ZM18.7499 23.4375C18.7499 25.0951 19.4084 26.6848 20.5805 27.8569C21.7526 29.029 23.3423 29.6875 24.9999 29.6875C26.6575 29.6875 28.2472 29.029 29.4193 27.8569C30.5914 26.6848 31.2499 25.0951 31.2499 23.4375V21.875C31.2499 21.4606 31.4145 21.0632 31.7076 20.7701C32.0006 20.4771 32.398 20.3125 32.8124 20.3125C33.2268 20.3125 33.6242 20.4771 33.9173 20.7701C34.2103 21.0632 34.3749 21.4606 34.3749 21.875V23.4375C34.3749 25.9239 33.3872 28.3085 31.629 30.0666C29.8709 31.8248 27.4863 32.8125 24.9999 32.8125C22.5135 32.8125 20.1289 31.8248 18.3708 30.0666C16.6126 28.3085 15.6249 25.9239 15.6249 23.4375V21.875C15.6249 21.4606 15.7895 21.0632 16.0826 20.7701C16.3756 20.4771 16.773 20.3125 17.1874 20.3125C17.6018 20.3125 17.9992 20.4771 18.2923 20.7701C18.5853 21.0632 18.7499 21.4606 18.7499 21.875V23.4375Z" fill="url(#paint0_linear_473_24957)"/>
                                    <defs>
                                    <linearGradient id="paint0_linear_473_24957" x1="24.9999" y1="3.125" x2="24.9999" y2="46.875" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#FFD85C"/>
                                    <stop offset="1" stop-color="#E3AE02"/>
                                    </linearGradient>
                                    </defs>
                                </svg>
                            </div>
                        </div>
                        <div class="card-body text-center">
                            <h1 class="text-dark mb-0" id="counter-admin" style="font-weight: 800">
                                {{ isset($datas['umkm']) ? $datas['umkm']->count() : 0 }}
                                jumlah pesanan
                            </h1>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 mb-5">
                    <div class="card h-100 shadow-sm">
                        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                            <h3 class="card-title fw-bolder text-black">Total Pemasukan Anda</h3>
                            <div>
                                <svg width="50" height="50" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M25 15.625C23.7568 15.625 22.5645 16.1189 21.6854 16.9979C20.8064 17.877 20.3125 19.0693 20.3125 20.3125C20.3125 21.5557 20.8064 22.748 21.6854 23.6271C22.5645 24.5061 23.7568 25 25 25C26.2432 25 27.4355 24.5061 28.3146 23.6271C29.1936 22.748 29.6875 21.5557 29.6875 20.3125C29.6875 19.0693 29.1936 17.877 28.3146 16.9979C27.4355 16.1189 26.2432 15.625 25 15.625Z" fill="url(#paint0_linear_473_24963)"/>
                                    <path fill-rule="evenodd" clip-rule="evenodd" d="M3.125 10.1562C3.125 7.99792 4.875 6.25 7.03125 6.25H42.9688C45.125 6.25 46.875 8 46.875 10.1562V30.4688C46.875 32.6271 45.125 34.375 42.9688 34.375H7.03125C6.51827 34.375 6.01032 34.274 5.53639 34.0777C5.06246 33.8813 4.63184 33.5936 4.26911 33.2309C3.90639 32.8682 3.61865 32.4375 3.42235 31.9636C3.22604 31.4897 3.125 30.9817 3.125 30.4688V10.1562ZM17.1875 20.3125C17.1875 18.2405 18.0106 16.2534 19.4757 14.7882C20.9409 13.3231 22.928 12.5 25 12.5C27.072 12.5 29.0591 13.3231 30.5243 14.7882C31.9894 16.2534 32.8125 18.2405 32.8125 20.3125C32.8125 22.3845 31.9894 24.3716 30.5243 25.8368C29.0591 27.3019 27.072 28.125 25 28.125C22.928 28.125 20.9409 27.3019 19.4757 25.8368C18.0106 24.3716 17.1875 22.3845 17.1875 20.3125ZM39.0625 18.75C38.6481 18.75 38.2507 18.9146 37.9576 19.2076C37.6646 19.5007 37.5 19.8981 37.5 20.3125V20.3292C37.5 21.1917 38.2 21.8917 39.0625 21.8917H39.0792C39.4936 21.8917 39.891 21.727 40.184 21.434C40.477 21.141 40.6417 20.7436 40.6417 20.3292V20.3125C40.6417 19.8981 40.477 19.5007 40.184 19.2076C39.891 18.9146 39.4936 18.75 39.0792 18.75H39.0625ZM9.375 20.3125C9.375 19.8981 9.53962 19.5007 9.83265 19.2076C10.1257 18.9146 10.5231 18.75 10.9375 18.75H10.9542C11.3686 18.75 11.766 18.9146 12.059 19.2076C12.352 19.5007 12.5167 19.8981 12.5167 20.3125V20.3292C12.5167 20.7436 12.352 21.141 12.059 21.434C11.766 21.727 11.3686 21.8917 10.9542 21.8917H10.9375C10.5231 21.8917 10.1257 21.727 9.83265 21.434C9.53962 21.141 9.375 20.7436 9.375 20.3292V20.3125Z" fill="url(#paint1_linear_473_24963)"/>
                                    <path d="M4.6875 37.5C4.2731 37.5 3.87567 37.6646 3.58265 37.9576C3.28962 38.2507 3.125 38.6481 3.125 39.0625C3.125 39.4769 3.28962 39.8743 3.58265 40.1674C3.87567 40.4604 4.2731 40.625 4.6875 40.625C15.9375 40.625 26.8333 42.1292 37.1875 44.9479C39.6667 45.6229 42.1875 43.7854 42.1875 41.1562V39.0625C42.1875 38.6481 42.0229 38.2507 41.7299 37.9576C41.4368 37.6646 41.0394 37.5 40.625 37.5H4.6875Z" fill="url(#paint2_linear_473_24963)"/>
                                    <defs>
                                    <linearGradient id="paint0_linear_473_24963" x1="20.3125" y1="20.3125" x2="29.6875" y2="20.3125" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#FFD85C"/>
                                    <stop offset="1" stop-color="#E3AE02"/>
                                    </linearGradient>
                                    <linearGradient id="paint1_linear_473_24963" x1="3.125" y1="20.3125" x2="46.875" y2="20.3125" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#FFD85C"/>
                                    <stop offset="1" stop-color="#E3AE02"/>
                                    </linearGradient>
                                    <linearGradient id="paint2_linear_473_24963" x1="3.125" y1="41.2942" x2="42.1875" y2="41.2942" gradientUnits="userSpaceOnUse">
                                    <stop stop-color="#FFD85C"/>
                                    <stop offset="1" stop-color="#E3AE02"/>
                                    </linearGradient>
                                    </defs>
                                </svg>
                            </div>
                        </div>
                        <div class="card-body text-center">
                            <h1 class="text-dark mb-0" id="counter-admin" style="font-weight: 800">
                                {{-- {{ isset($products) ? $products->count() : '0' }} --}}
                                jumlah pesanan anda
                            </h1>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 card-title fw-bolder text-black">Admin Panel</h5>
                            <div>
                                <p>icon</p>
                            </div>
                        </div>
                        <div class="card-body text-center">
                            <h1 class="text-dark mb-0" id="counter-admin" style="font-weight: 800">
                                {{ isset($datas['admin_panel']) ? $datas['admin_panel']->count() : 0 }}
                            </h1>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 card-title fw-bolder text-black">Distributor</h5>
                            <div>
                                <p>icon</p>
                            </div>
                        </div>
                        <div class="card-body text-center">
                            <h1 class="text-dark mb-0" id="counter-admin" style="font-weight: 800">
                                {{ isset($datas['distributor']) ? $datas['distributor']->count() : 0 }}
                            </h1>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 card-title fw-bolder text-black">UMKM</h5>
                            <div>
                                <p>icon</p>
                            </div>
                        </div>
                        <div class="card-body text-center">
                            <h1 class="text-dark mb-0" id="counter-admin" style="font-weight: 800">
                                {{ isset($datas['umkm']) ? $datas['umkm']->count() : 0 }}
                            </h1>
                        </div>
                    </div>
                </div>

            </div>

            <div class="row mb-5">
                <div class="col-md-12">
                    <div class="">
                        <h1 class="text-black fw-bolder font-size-4xl">Produk terdaftar anda</h1>
                    </div>
                </div>
            </div>

            <div class="row mb-5">
                <div class="col-md-3">
                    <div class="card card-xl-stretch rounded-3">
                        <div class="card-header border-0 text-center justify-content-center">
                            <div class="p-2">
                                <img src="{{ asset('img/img-produk.png') }}" class="w-100 h-auto" alt="">
                            </div>
                        </div>
                        <div class="card-body">
                            <div id='myDiv' class="w-100 h-auto">
                                <h3 class="card-title text-black text-center mb-5"style="font-weight: 800">Beras Kepala Super 30kg</h3>
                                <div class="container-product-item">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="product-item mb-3">
                                            <p class="text-black fw-normal font-size-2xl mb-1">Harga  mulai:</p>
                                            <h3 class="text-black font-size-4xl" style="font-weight: 700">Rp 95.000</h3>
                                        </div>
                                        <div class="product-item">
                                            <button class="btn btn-product-item-dashboard w-100 mb-3">/12 Karung</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- <div class="row mb-5">
                <div class="col-md-6">
                    <div class="card card-xl-stretch">
                        <div class="card-header border-0" style="background: #FFFFFF">
                            <h3 class="card-title fw-bolder text-black">Statistik Produk</h3>
                        </div>
                        <div class="card-body">
                            <div id='myDiv' class="w-100" style="height: 400px;"></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card card-xl-stretch">
                        <div class="card-header border-0" style="background: #FFFFFF">
                            <h3 class="card-title fw-bolder text-black">Statistik Pesan Form Pengunjung</h3>
                        </div>
                        <div class="card-body">
                            <div id='mySecondDiv' class="w-100" style="height: 400px;"></div>
                        </div>
                    </div>
                </div>
            </div> --}}

            {{-- <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <h6 class="text-center">Tinjau Situs Web Konten</h6>
                            <iframe src="{{ url('/') }}" style="width: 100%; height: 600px; border: none"></iframe>
                        </div>
                    </div>
                </div>
            </div> --}}
        </div>
    </div>
@endsection

@section('script')
    <script src='https://cdn.plot.ly/plotly-3.0.0.min.js'></script>
    <script>
        
    </script>

@endsection
