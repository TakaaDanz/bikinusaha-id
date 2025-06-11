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
                        <!-- Merchant -->
                        <div class="form-group col-md-6 fv-row mb-3">
                            <label for="user" class="form-label fw-bolder text-dark fs-6">User</label>
                            <div class="position-relative mb-3">
                                <input type="text" class="form-control form-control-lg form-control-solid" 
                                       value="{{ $data->user->name ?? '-' }}" readonly/>
                            </div>
                        </div>

                        <!-- Product Code -->
                        <div class="form-group col-md-6 fv-row mb-3">
                            <label for="code" class="form-label fw-bolder text-dark fs-6">Kode</label>
                            <div class="position-relative mb-3">
                                <input type="text" name="code" class="form-control form-control-lg form-control-solid" 
                                       value="{{ $data->code ?? '-' }}" readonly/>
                            </div>
                        </div>

                        <!-- Product Name -->
                        <div class="form-group col-md-6 fv-row mb-3">
                            <label for="name" class="form-label fw-bolder text-dark fs-6">Nama Merchant</label>
                            <div class="position-relative mb-3">
                                <input type="text" name="name" class="form-control form-control-lg form-control-solid" 
                                       value="{{ $data->name ?? '-' }}" readonly/>
                            </div>
                        </div>

                        <!-- Type -->
                        <div class="form-group col-md-6 fv-row mb-3">
                            <label for="type" class="form-label fw-bolder text-dark fs-6">Tipe</label>
                            <div class="position-relative mb-3">
                                <input type="text" class="form-control form-control-lg form-control-solid" 
                                    value="{{ $data->type ?? '-' }}" readonly/>
                            </div>
                        </div>

                        <!-- Business Type -->
                        <div class="form-group col-md-6 fv-row mb-3">
                            <label for="business_type" class="form-label fw-bolder text-dark fs-6">Tipe Usaha</label>
                            <div class="position-relative mb-3">
                                <input type="text" class="form-control form-control-lg form-control-solid" 
                                    value="{{ $data->business_type ?? '-' }}" readonly/>
                            </div>
                        </div>

                        <!-- Business Sector -->
                        <div class="form-group col-md-6 fv-row mb-3">
                            <label for="business_sector" class="form-label fw-bolder text-dark fs-6">Sektor Usaha</label>
                            <div class="position-relative mb-3">
                                <input type="text" class="form-control form-control-lg form-control-solid" 
                                    value="{{ $data->business_sector ?? '-' }}" readonly/>
                            </div>
                        </div>

                        <!-- Province -->
                        <div class="form-group col-md-6 fv-row mb-3">
                            <label for="province" class="form-label fw-bolder text-dark fs-6">Provinsi</label>
                            <div class="position-relative mb-3">
                                <input type="text" class="form-control form-control-lg form-control-solid" 
                                    value="{{ $data->province ?? '-' }}" readonly/>
                            </div>
                        </div>

                        <!-- City -->
                        <div class="form-group col-md-6 fv-row mb-3">
                            <label for="city" class="form-label fw-bolder text-dark fs-6">Kota</label>
                            <div class="position-relative mb-3">
                                <input type="text" class="form-control form-control-lg form-control-solid" 
                                    value="{{ $data->city ?? '-' }}" readonly/>
                            </div>
                        </div>

                        <!-- Balance -->
                        <div class="form-group col-md-6 fv-row mb-3">
                            <label for="balance" class="form-label fw-bolder text-dark fs-6">Saldo</label>
                            <div class="position-relative mb-3">
                                <input type="text" class="form-control form-control-lg form-control-solid" 
                                    value="Rp. {{ number_format($data->balance ?? 0, 0, ',', '.') }}" readonly/>
                            </div>
                        </div>

                        <!-- Created At -->
                        <div class="form-group col-md-6 fv-row mb-3">
                            <label for="created_at" class="form-label fw-bolder text-dark fs-6">Created At</label>
                            <div class="position-relative mb-3">
                                <input type="text" class="form-control form-control-lg form-control-solid" 
                                       value="{{ $data->created_at ? $data->created_at->format('d F Y H:i') : '-' }}" readonly/>
                            </div>
                        </div>

                        <!-- Updated At -->
                        <div class="form-group col-md-6 fv-row mb-3">
                            <label for="updated_at" class="form-label fw-bolder text-dark fs-6">Updated At</label>
                            <div class="position-relative mb-3">
                                <input type="text" class="form-control form-control-lg form-control-solid" 
                                       value="{{ $data->updated_at ? $data->updated_at->format('d F Y H:i') : '-' }}" readonly/>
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