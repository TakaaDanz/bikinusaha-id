@extends('layouts.dashboard.app')
@section('title', $title ?? 'Product')
@section('subtitle' , 'Detail ' . $title)
@section('head')
@endsection

@section('script')
{{-- Script tambahan jika diperlukan --}}
@endsection

@section('content')
<div class="post d-flex flex-column-fluid" id="kt_post">
    <!--begin::Container-->
    <div id="kt_content_container" class="container-fluid">
        <!--begin::Card-->
        <div class="card">
            <!--begin::Card body-->
            <form method="POST" action="#" class="needs-validation" enctype="multipart/form-data" id="xss-validation">
                <div class="card-body">
                    <div class="row justify-content-center">
                        <!-- Catalog Product -->
                        <div class="col-12">
                            <div class="row justify-content-center">
                                <div class="mb-5 p-1">
                                    <h1 class="text-black fw-bolder font-size-4xl">Produk terdaftar anda</h1>
                                </div>
                                @foreach ($datas as $data)
                                <div class="col-md-3">
                                    <div class="card card-xl-stretch rounded-3" style="background: #f5f5f5">
                                        <div class="card-header border-0 text-center justify-content-center">
                                            <div class="p-2">
                                                <img src="{{ asset(''.$data->image) }}" alt="" class="img-fluid w-100 h-auto">
                                            </div>
                                        </div>
                                        <div class="card-body">
                                            <div id='myDiv' class="w-100 h-auto">
                                                <h3 class="card-title text-black text-center mb-5"style="font-weight: 800">{{ $data->name }}</h3>
                                                <div class="container-product-item p-1">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div class="product-item mb-3">
                                                            <p class="text-black fw-normal font-size-2xl mb-1">Harga  mulai:</p>
                                                            <h3 class="text-black font-size-4xl" style="font-weight: 700">{{ 'Rp. ' . number_format($data->price, 0, ',', '.') }}</h3>
                                                        </div>
                                                        <div class="product-item">
                                                            <button class="btn btn-product-item-dashboard w-100 mb-3">/{{ $data->stock }} Karung</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer d-flex justify-content-between">
                    <a href="{{ route($route.'index') }}" class="btn btn-secondary">Back</a>
                </div>
            </form>
            <!--end::Card body-->
        </div>
        <!--end::Card-->
    </div>
    <!--end::Container-->
</div>
@endsection