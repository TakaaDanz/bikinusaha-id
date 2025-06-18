@extends('layouts.dashboard.app')
@section('title', $title ?? 'Distributor')
@section('subtitle', 'Detail ' . ($title ?? 'Distributor'))
@section('head')
@endsection
@section('script')
    {{-- Uncomment if scripts are needed for functionality --}}
    {{-- <script src="{{ asset('template/base-admin/src/js/custom/apps/dashboard/product/table.js') }}"></script>
    <script src="{{ asset('template/base-admin/src/js/custom/apps/dashboard/product/export-users.js') }}"></script>
    <script src="{{ asset('template/base-admin/src/js/custom/apps/dashboard/product/add.js') }}"></script> --}}
@endsection
@section('content')
<div class="post d-flex flex-column-fluid" id="kt_post">
    <!--begin::Container-->
    <div id="kt_content_container" class="container-fluid">
        <!--begin::Card-->
        <div class="card">
            <!--begin::Card header-->
            <div class="card-header border-0 pt-6">
                <div class="card-title">
                    <h2>Detail {{ $title ?? 'Distributor' }}</h2>
                </div>
            </div>
            <!--end::Card header-->
            <!--begin::Card body-->
            <div class="card-body">
                <div class="row">
                    <!-- User Fields -->
                    <div class="form-group col-md-12 fv-row mb-5">
                        <h2 class="fs-2" style="font-weight: 800">Data Pengguna</h2>
                    </div>

                    <div class="form-group col-md-6 fv-row mb-3">
                        <label for="name" class="form-label fw-bolder text-dark fs-6">Nama (Pengguna)</label>
                        <div class="position-relative mb-3">
                            <input type="text" name="name" id="name" class="form-control form-control-lg form-control-solid"
                                autocomplete="off" value="{{ $data->name ?? '' }}" readonly />
                            @error('name')
                                <p style="font-size: 12px;" class="mb-0 mt-2 text-danger font-italic font-weight-bold">
                                    {{ $message }} !</p>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group col-md-6 fv-row mb-3">
                        <label for="phone" class="form-label fw-bolder text-dark fs-6">No. Telepon (Pengguna)</label>
                        <div class="position-relative mb-3">
                            <input type="number" name="phone" id="phone" class="form-control form-control-lg form-control-solid"
                                autocomplete="off" value="{{ $data->phone ?? '' }}" readonly />
                            @error('phone')
                                <p style="font-size: 12px;" class="mb-0 mt-2 text-danger font-italic font-weight-bold">
                                    {{ $message }} !</p>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group col-md-6 fv-row mb-3">
                        <label for="email" class="form-label fw-bolder text-dark fs-6">Email (Pengguna)</label>
                        <div class="position-relative mb-3">
                            <input type="email" name="email" id="email" class="form-control form-control-lg form-control-solid"
                                autocomplete="off" value="{{ $data->email ?? '' }}" readonly />
                            @error('email')
                                <p style="font-size: 12px;" class="mb-0 mt-2 text-danger font-italic font-weight-bold">
                                    {{ $message }} !</p>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group col-md-6 fv-row mb-3">
                        <label for="type" class="form-label fw-bolder text-dark fs-6">Tipe</label>
                        <div class="position-relative mb-3">
                            <input type="text" name="type" id="type" class="form-control form-control-lg form-control-solid"
                                value="{{ $data->role->name ?? 'distributor' }}" readonly />
                            @error('type')
                                <p style="font-size: 12px;" class="mb-0 mt-2 text-danger font-italic font-weight-bold">
                                    {{ $message }} !</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Merchant Fields -->
                    <div class="form-group col-md-12 fv-row mb-5">
                        <h2 class="fs-2" style="font-weight: 800">Data Merchant</h2>
                    </div>

                    <div class="form-group col-md-6 fv-row mb-3">
                        <label for="merchant_name" class="form-label fw-bolder text-dark fs-6">Nama Merchant</label>
                        <div class="position-relative mb-3">
                            <input type="text" name="merchant_name" id="merchant_name" class="form-control form-control-lg form-control-solid"
                                autocomplete="off" value="{{ $data->merchant->name ?? '' }}" readonly />
                            @error('merchant_name')
                                <p style="font-size: 12px;" class="mb-0 mt-2 text-danger font-italic font-weight-bold">
                                    {{ $message }} !</p>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group col-md-6 fv-row mb-3">
                        <label for="merchant_code" class="form-label fw-bolder text-dark fs-6">Kode Merchant</label>
                        <div class="position-relative mb-3">
                            <input type="text" name="merchant_code" id="merchant_code" class="form-control form-control-lg form-control-solid"
                                autocomplete="off" value="{{ $data->merchant->code ?? '' }}" readonly />
                            @error('merchant_code')
                                <p style="font-size: 12px;" class="mb-0 mt-2 text-danger font-italic font-weight-bold">
                                    {{ $message }} !</p>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group col-md-6 fv-row mb-3">
                        <label for="merchant_type" class="form-label fw-bolder text-dark fs-6">Tipe Merchant</label>
                        <div class="position-relative mb-3">
                            <input type="text" name="merchant_type" id="merchant_type" class="form-control form-control-lg form-control-solid"
                                autocomplete="off" value="{{ $data->merchant->type ?? '' }}" readonly />
                            @error('merchant_type')
                                <p style="font-size: 12px;" class="mb-0 mt-2 text-danger font-italic font-weight-bold">
                                    {{ $message }} !</p>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group col-md-6 fv-row mb-3">
                        <label for="business_type" class="form-label fw-bolder text-dark fs-6">Tipe Bisnis</label>
                        <div class="position-relative mb-3">
                            <input type="text" name="business_type" id="business_type" class="form-control form-control-lg form-control-solid"
                                autocomplete="off" value="{{ $data->merchant->business_type ?? '' }}" readonly />
                            @error('business_type')
                                <p style="font-size: 12px;" class="mb-0 mt-2 text-danger font-italic font-weight-bold">
                                    {{ $message }} !</p>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group col-md-6 fv-row mb-3">
                        <label for="business_sector" class="form-label fw-bolder text-dark fs-6">Sektor Bisnis</label>
                        <div class="position-relative mb-3">
                            <input type="text" name="business_sector" id="business_sector" class="form-control form-control-lg form-control-solid"
                                autocomplete="off" value="{{ $data->merchant->business_sector ?? '' }}" readonly />
                            @error('business_sector')
                                <p style="font-size: 12px;" class="mb-0 mt-2 text-danger font-italic font-weight-bold">
                                    {{ $message }} !</p>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group col-md-6 fv-row mb-3">
                        <label for="province" class="form-label fw-bolder text-dark fs-6">Provinsi</label>
                        <div class="position-relative mb-3">
                            <input type="text" name="province" id="province" class="form-control form-control-lg form-control-solid"
                                autocomplete="off" value="{{ $data->merchant->province ?? '' }}" readonly />
                            @error('province')
                                <p style="font-size: 12px;" class="mb-0 mt-2 text-danger font-italic font-weight-bold">
                                    {{ $message }} !</p>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group col-md-6 fv-row mb-3">
                        <label for="city" class="form-label fw-bolder text-dark fs-6">Kota</label>
                        <div class="position-relative mb-3">
                            <input type="text" name="city" id="city" class="form-control form-control-lg form-control-solid"
                                autocomplete="off" value="{{ $data->merchant->city ?? '' }}" readonly />
                            @error('city')
                                <p style="font-size: 12px;" class="mb-0 mt-2 text-danger font-italic font-weight-bold">
                                    {{ $message }} !</p>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group col-md-12 fv-row mb-3">
                        <div class="position-relative mb-3">
                            @if($data->merchant && $data->merchant->banner)
                                <div class="mt-3 text-center">
                                    <label class="form-label fw-bolder text-dark fs-6 w-100 mb-5">Banner Saat Ini</label>
                                    <img src="{{ $data->merchant->banner }}" alt="Banner" style="max-width: 200px; max-height: 100px;" />
                                </div>
                            @else
                                <div class="mt-3 text-center">
                                    <label class="form-label fw-bolder text-dark fs-6 w-100 mb-5">Banner Saat Ini</label>
                                    <p class="text-muted">Tidak ada banner tersedia</p>
                                </div>
                            @endif
                            @error('banner')
                                <p style="font-size: 12px;" class="mb-0 mt-2 text-danger font-italic font-weight-bold">
                                    {{ $message }} !</p>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group col-md-12 fv-row mb-3">
                        <div class="position-relative mb-3">
                            @if($data->merchant && $data->merchant->profile_picture)
                                <div class="mt-3 text-center">
                                    <label class="form-label fw-bolder text-dark fs-6 w-100 mb-5">Profile Picture Saat Ini</label>
                                    <img src="{{ $data->merchant->profile_picture }}" alt="Profile Picture" style="max-width: 200px; max-height: 100px;" />
                                </div>
                            @else
                                <div class="mt-3 text-center">
                                    <label class="form-label fw-bolder text-dark fs-6 w-100 mb-5">Profile Picture Saat Ini</label>
                                    <p class="text-muted">Tidak ada profile picture tersedia</p>
                                </div>
                            @endif
                            @error('profile_picture')
                                <p style="font-size: 12px;" class="mb-0 mt-2 text-danger font-italic font-weight-bold">
                                    {{ $message }} !</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-between">
                <a href="{{ route($route . 'index') }}" class="btn btn-secondary">Kembali</a>
            </div>
            <!--end::Card body-->
        </div>
        <!--end::Card-->
    </div>
    <!--end::Container-->
</div>
@endsection