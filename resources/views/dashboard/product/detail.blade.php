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
                    <div class="row">
                    <div class="col-lg-4">
                        <div class="card border-0 shadow">
                            <div class="card-body">
                                @if($data->image)
                                <img src="{{ $data->image }}" class="img-fluid" alt="" id="image-review">
                                @else
                                <img src="{{ asset('asset_admin/assets/image/example/example.jpg') }}" id="image-review" class="img-fluid" alt="">
                                @endif
                            </div>
                      </div>
                    </div>

                    <div class="col-md-8">
                        <div class="row">
                            <!-- Merchant -->
                            <div class="form-group col-md-12 fv-row mb-3">
                                <label for="merchant" class="form-label fw-bolder text-dark fs-6">Merchant</label>
                                <div class="position-relative mb-3">
                                    <input type="text" class="form-control form-control-lg form-control-solid" 
                                           value="{{ $data->merchant->name ?? '-' }}" readonly/>
                                </div>
                            </div>
    
                            <!-- Product Code -->
                            <div class="form-group col-md-12 fv-row mb-3">
                                <label for="code" class="form-label fw-bolder text-dark fs-6">Kode Produk</label>
                                <div class="position-relative mb-3">
                                    <input type="text" name="code" class="form-control form-control-lg form-control-solid" 
                                           value="{{ $data->code ?? '-' }}" readonly/>
                                </div>
                            </div>
    
                            <!-- Product Name -->
                            <div class="form-group col-md-12 fv-row mb-3">
                                <label for="name" class="form-label fw-bolder text-dark fs-6">Nama Produk</label>
                                <div class="position-relative mb-3">
                                    <input type="text" name="name" class="form-control form-control-lg form-control-solid" 
                                           value="{{ $data->name ?? '-' }}" readonly/>
                                </div>
                            </div>
    
                            <!-- Price -->
                            <div class="form-group col-md-12 fv-row mb-3">
                                <label for="price" class="form-label fw-bolder text-dark fs-6">Harga</label>
                                <div class="position-relative mb-3">
                                    <input 
                                        type="text" 
                                        name="price" 
                                        class="form-control form-control-lg form-control-solid" 
                                        value="{{ isset($data->price) ? 'Rp ' . number_format($data->price, 0, ',', '.') : '-' }}" 
                                        readonly />
                                </div>
                            </div>
    
                            <!-- Stock -->
                            <div class="form-group col-md-12 fv-row mb-3">
                                <label for="stock" class="form-label fw-bolder text-dark fs-6">Stok</label>
                                <div class="position-relative mb-3">
                                    <input type="text" name="stock" class="form-control form-control-lg form-control-solid" 
                                           value="{{ $data->stock ?? '-' }}" readonly/>
                                </div>
                            </div>
    
                            <!-- Unit -->
                            <div class="form-group col-md-12 fv-row mb-3">
                                <label for="unit" class="form-label fw-bolder text-dark fs-6">Satuan</label>
                                <div class="position-relative mb-3">
                                    <input type="text" name="unit" class="form-control form-control-lg form-control-solid" 
                                           value="{{ $data->unit ?? '-' }}" readonly/>
                                </div>
                            </div>
    
                            <!-- Description -->
                            <div class="form-group col-md-12 fv-row mb-3">
                                <label for="description" class="form-label fw-bolder text-dark fs-6">Deskripsi</label>
                                <div class="position-relative mb-3">
                                    <textarea name="description" class="form-control form-control-lg form-control-solid" 
                                              rows="3" readonly>{{ $data->description ?? '-' }}</textarea>
                                </div>
                            </div>
    
                            <!-- Created At -->
                            <div class="form-group col-md-12 fv-row mb-3">
                                <label for="created_at" class="form-label fw-bolder text-dark fs-6">Created At</label>
                                <div class="position-relative mb-3">
                                    <input type="text" class="form-control form-control-lg form-control-solid" 
                                           value="{{ $data->created_at ? $data->created_at->format('d F Y H:i') : '-' }}" readonly/>
                                </div>
                            </div>
    
                            <!-- Updated At -->
                            <div class="form-group col-md-12 fv-row mb-3">
                                <label for="updated_at" class="form-label fw-bolder text-dark fs-6">Updated At</label>
                                <div class="position-relative mb-3">
                                    <input type="text" class="form-control form-control-lg form-control-solid" 
                                           value="{{ $data->updated_at ? $data->updated_at->format('d F Y H:i') : '-' }}" readonly/>
                                </div>
                            </div>
                        </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <a href="{{ route($route.'index') }}" class="btn btn-secondary">Back</a>
                    </div>
                </div>
            </form>
            <!--end::Card body-->
        </div>
        <!--end::Card-->
    </div>
    <!--end::Container-->
</div>
@endsection