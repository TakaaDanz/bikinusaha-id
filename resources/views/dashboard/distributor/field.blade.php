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
                    autocomplete="off" value="{{ old('name', isset($data) ? $data->name : '') }}" placeholder="Masukan Nama" required />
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
                    autocomplete="off" value="{{ old('phone', isset($data) ? $data->phone : '') }}"
                    placeholder="Masukan No. Telepon" required />
                @error('phone')
                    <p style="font-size: 12px;" class="mb-0 mt-2 text-danger font-italic font-weight-bold">
                        {{ $message }} !</p>
                @enderror
            </div>
        </div>

        <div class="form-group col-md-6 fv-row mb-3">
            <label for="type" class="form-label fw-bolder text-dark fs-6">Type</label>
            <div class="position-relative mb-3">
                <input type="text" name="type" id="type" class="form-control form-control-lg form-control-solid"
                    value="{{ old('type', isset($data) && $data->role ? $data->role->name : 'distributor') }}"
                    disabled />
                @error('type')
                    <p style="font-size: 12px;" class="mb-0 mt-2 text-danger font-italic font-weight-bold">
                        {{ $message }} !</p>
                @enderror
            </div>
        </div>

        <div class="form-group col-md-6 fv-row mb-3">
            <label for="email" class="form-label fw-bolder text-dark fs-6">Email (Pengguna)</label>
            <div class="position-relative mb-3">
                <input type="email" name="email" id="email" class="form-control form-control-lg form-control-solid"
                    autocomplete="off" value="{{ old('email', isset($data) ? $data->email : '') }}" placeholder="Masukan Email" required />
                @error('email')
                    <p style="font-size: 12px;" class="mb-0 mt-2 text-danger font-italic font-weight-bold">
                        {{ $message }} !</p>
                @enderror
            </div>
        </div>

        <div class="form-group col-md-6 fv-row mb-3" data-kt-password-meter="true">
            <label for="password" class="form-label fw-bolder text-dark fs-6">Password (Pengguna)</label>
            <div class="position-relative mb-3">
                <input type="password" name="password" id="password" class="form-control form-control-lg form-control-solid"
                    autocomplete="off" placeholder="Masukan Password{{ isset($data) ? ' (kosongkan jika tidak diubah)' : '' }}"
                    {{ isset($data) ? '' : 'required' }} />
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
        </div>

        <!-- Merchant Fields -->
        <div class="form-group col-md-12 fv-row mb-5 mt-5">
            <h2 class="fs-2" style="font-weight: 800">Data Merchant</h2>
        </div>

        <div class="form-group col-md-6 fv-row mb-3">
            <label for="merchant_name" class="form-label fw-bolder text-dark fs-6">Nama Merchant</label>
            <div class="position-relative mb-3">
                <input type="text" name="merchant_name" id="merchant_name" class="form-control form-control-lg form-control-solid"
                    autocomplete="off" value="{{ old('merchant_name', isset($data) && $data->merchant ? $data->merchant->name : '') }}"
                    placeholder="Masukan Nama Merchant" required />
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
                    autocomplete="off" value="{{ old('merchant_code', isset($data) && $data->merchant ? $data->merchant->code : '') }}"
                    placeholder="Masukan Kode Merchant" required />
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
                    autocomplete="off" value="{{ old('merchant_type', isset($data) && $data->merchant ? $data->merchant->type : '') }}"
                    placeholder="Masukan Tipe Merchant" />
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
                    autocomplete="off" value="{{ old('business_type', isset($data) && $data->merchant ? $data->merchant->business_type : '') }}"
                    placeholder="Masukan Tipe Bisnis" />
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
                    autocomplete="off" value="{{ old('business_sector', isset($data) && $data->merchant ? $data->merchant->business_sector : '') }}"
                    placeholder="Masukan Sektor Bisnis" />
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
                    autocomplete="off" value="{{ old('province', isset($data) && $data->merchant ? $data->merchant->province : '') }}"
                    placeholder="Masukan Provinsi" />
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
                    autocomplete="off" value="{{ old('city', isset($data) && $data->merchant ? $data->merchant->city : '') }}"
                    placeholder="Masukan Kota" />
                @error('city')
                    <p style="font-size: 12px;" class="mb-0 mt-2 text-danger font-italic font-weight-bold">
                        {{ $message }} !</p>
                @enderror
            </div>
        </div>

        <div class="form-group col-md-6 fv-row mb-3">
            <label for="banner" class="form-label fw-bolder text-dark fs-6">Banner</label>
            <div class="position-relative mb-3">
                <input type="file" name="banner" id="banner" class="form-control form-control-lg form-control-solid"
                    accept="image/*" {{ isset($data) ? '' : 'required' }} />
                @if(isset($data) && $data->merchant && $data->merchant->banner)
                    <div class="mt-3">
                        <label class="form-label fw-bolder text-dark fs-6 w-100 mb-5">Banner Saat Ini</label>
                        <img src="{{ $data->merchant->banner }}" alt="Banner" style="max-width: 200px; max-height: 100px;" />
                    </div>
                @endif
                @error('banner')
                    <p style="font-size: 12px;" class="mb-0 mt-2 text-danger font-italic font-weight-bold">
                        {{ $message }} !</p>
                @enderror
            </div>
        </div>

        <div class="form-group col-md-6 fv-row mb-3">
            <label for="profile_picture" class="form-label fw-bolder text-dark fs-6">Profile Picture</label>
            <div class="position-relative mb-3">
                <input type="file" name="profile_picture" id="profile_picture" class="form-control form-control-lg form-control-solid"
                    accept="image/*" {{ isset($data) ? '' : 'required' }} />
                @if(isset($data) && $data->merchant && $data->merchant->profile_picture)
                    <div class="mt-3">
                        <label class="form-label fw-bolder text-dark fs-6 w-100 mb-5">Profile Picture Saat Ini</label>
                        <img src="{{ $data->merchant->profile_picture }}" alt="Profile Picture" style="max-width: 200px; max-height: 100px;" />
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
    <button class="btn btn-primary mr-1" type="submit">Simpan</button>
</div>