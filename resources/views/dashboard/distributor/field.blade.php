<div class="card-body">
    <div class="row">

        <div class="form-group col-md-6 fv-row mb-3">
            <!--begin::Wrapper-->
            <!--begin::Label-->
            <label role="name" class="form-label fw-bolder text-dark fs-6">Nama (Pengguna)</label>
            <!--end::Label-->
            <!--begin::Input wrapper-->
            <div class="position-relative mb-3">
                <input type="name" name="name" class="form-control form-control-lg form-control-solid"
                    autocomplete="off" value="{{ isset($data) ? $data->name : '' }}" placeholder="Masukan Nama" />
                @error('name')
                    <p style="font-size: 12px;" class="mb-0 mt-2 text-danger font-italic font-weight-bold">
                        {{ $message }} !</p>
                @enderror
            </div>
            <!--end::Wrapper-->
        </div>

        <div class="form-group col-md-6 fv-row mb-3">
            <!--begin::Wrapper-->
            <!--begin::Label-->
            <label role="phone" class="form-label fw-bolder text-dark fs-6">No. Telepon (Pengguna)</label>
            <!--end::Label-->
            <!--begin::Input wrapper-->
            <div class="position-relative mb-3">
                <input type="number" name="phone" class="form-control form-control-lg form-control-solid"
                    autocomplete="off" value="{{ isset($data) ? $data->phone : '' }}"
                    placeholder="Masukan No. Telepon" />
                @error('phone')
                    <p style="font-size: 12px;" class="mb-0 mt-2 text-danger font-italic font-weight-bold">
                        {{ $message }} !</p>
                @enderror
            </div>
            <!--end::Wrapper-->
        </div>

        <div class="form-group col-md-6 fv-row mb-3">
            <!--begin::Wrapper-->
            <!--begin::Label-->
            <label role="email" class="form-label fw-bolder text-dark fs-6">Email (Pengguna)</label>
            <!--end::Label-->
            <!--begin::Input wrapper-->
            <div class="position-relative mb-3">
                <input type="email" name="email" class="form-control form-control-lg form-control-solid"
                    autocomplete="off" value="{{ isset($data) ? $data->email : '' }}" placeholder="Masukan Email" />
                @error('email')
                    <p style="font-size: 12px;" class="mb-0 mt-2 text-danger font-italic font-weight-bold">
                        {{ $message }} !</p>
                @enderror
            </div>
            <!--end::Wrapper-->
        </div>

        <div class="form-group col-md-6 fv-row" data-kt-password-meter="true">
            <!--begin::Wrapper-->

            <!--begin::Label-->
            <label role="password" class="form-label fw-bolder text-dark fs-6">Password (Pengguna)</label>
            <!--end::Label-->
            <!--begin::Input wrapper-->
            <div class="position-relative mb-3">
                <input type="password" name="password" class="form-control form-control-lg form-control-solid"
                    autocomplete="off" value="{{ isset($data) ? $data->old_password : '' }}"
                    placeholder="Masukan Password" />
                <span class="btn btn-sm btn-icon position-absolute translate-middle top-50 end-0 me-n2"
                    data-kt-password-meter-control="visibility">
                    <i class="bi bi-eye-slash fs-2"></i>
                    <i class="bi bi-eye fs-2 d-none"></i>
                </span>
                @error('password')
                    <p style="font-size: 12px;" class="mb-0 mt-2 text-danger font-italic font-weight-bold">
                        {{ $message }} !</p>
                @enderror
            </div>
            <!--end::Wrapper-->
        </div>

    </div>
</div>
<div class="card-footer d-flex justify-content-between">
    <a href="{{ route($route . 'index') }}" class="btn btn-secondary">Kembali</a>
    <button class="btn btn-primary mr-1" type="submit">Simpan</button>
</div>
