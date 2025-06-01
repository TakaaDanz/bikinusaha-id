@extends('layouts.dashboard.app')
@section('title', 'Dashboard')
@section('subtitle', 'Analitik Dashboard')
@section('content')
    <div class="post d-flex flex-column-fluid" id="kt_post">
        <div id="kt_content_container" class="container-fluid">
            <div class="row mb-5">
                <div class="col-md-6">
                    <div class="card card-xl-stretch">
                        <div class="card-header border-0" style="background: #FFFFFF">
                            <h3 class="card-title fw-bolder text-white">Statistik Produk</h3>
                        </div>
                        <div class="card-body">
                            <div id='myDiv' class="w-100" style="height: 400px;"></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card card-xl-stretch">
                        <div class="card-header border-0" style="background: #FFFFFF">
                            <h3 class="card-title fw-bolder text-white">Statistik Pesan Form Pengunjung</h3>
                        </div>
                        <div class="card-body">
                            <div id='mySecondDiv' class="w-100" style="height: 400px;"></div>
                        </div>
                    </div>
                </div>
            </div>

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
