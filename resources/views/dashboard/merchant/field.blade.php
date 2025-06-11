<div class="card-body">
    <div class="row">

        <!-- User Selection -->
        <div class="form-group col-md-6 fv-row mb-3">
            <label class="form-label fw-bolder text-dark fs-6">User</label>
            <div class="position-relative mb-3">
                <select name="user_id" class="form-control form-control-lg form-control-solid">
                    <option value="">Pilih User</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" 
                            {{ (old('user_id') ?? (isset($data) ? $data->user_id : '')) == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
                @error('user_id')
                    <p style="font-size: 12px;" class="mb-0 text-danger mt-1 font-italic font-weight-bold">{{ $message }} !</p>
                @enderror
            </div>
        </div>

        <div class="form-group col-md-6 fv-row mb-3">
            <label class="form-label fw-bolder text-dark fs-6">Kode Merchant</label>
            <div class="position-relative mb-3">
                <input type="text" name="code" class="form-control form-control-lg form-control-solid"
                    autocomplete="off" value="{{ isset($data) ? $data->code : '' }}" 
                    placeholder="Contoh: MCH-001" />
                @error('code')
                    <p style="font-size: 12px;" class="mb-0 mt-2 text-danger font-italic font-weight-bold">
                        {{ $message }} !</p>
                @enderror
            </div>
        </div>

        <div class="form-group col-md-6 fv-row mb-3">
            <label class="form-label fw-bolder text-dark fs-6">Nama Merchant</label>
            <div class="position-relative mb-3">
                <input type="text" name="name" class="form-control form-control-lg form-control-solid"
                    autocomplete="off" value="{{ isset($data) ? $data->name : '' }}"
                    placeholder="Masukan Nama Merchant" />
                @error('name')
                    <p style="font-size: 12px;" class="mb-0 mt-2 text-danger font-italic font-weight-bold">
                        {{ $message }} !</p>
                @enderror
            </div>
        </div>

        <div class="form-group col-md-6 fv-row mb-3">
            <label class="form-label fw-bolder text-dark fs-6">Tipe Merchant</label>
            <div class="position-relative mb-3">
                <select name="type" class="form-control form-control-lg form-control-solid">
                    <option value="">Pilih Tipe</option>
                    <option value="UMKM" {{ (old('type') ?? (isset($data) ? $data->type : '')) == 'UMKM' ? 'selected' : '' }}>UMKM</option>
                    <option value="Perusahaan" {{ (old('type') ?? (isset($data) ? $data->type : '')) == 'Perusahaan' ? 'selected' : '' }}>Perusahaan</option>
                    <option value="Perseorangan" {{ (old('type') ?? (isset($data) ? $data->type : '')) == 'Perseorangan' ? 'selected' : '' }}>Perseorangan</option>
                </select>
                @error('type')
                    <p style="font-size: 12px;" class="mb-0 mt-2 text-danger font-italic font-weight-bold">
                        {{ $message }} !</p>
                @enderror
            </div>
        </div>

        <div class="form-group col-md-6 fv-row mb-3">
            <label class="form-label fw-bolder text-dark fs-6">Tipe Bisnis</label>
            <div class="position-relative mb-3">
                <select name="business_type" class="form-control form-control-lg form-control-solid">
                    <option value="">Pilih Tipe Bisnis</option>
                    <option value="1" {{ (old('business_type') ?? (isset($data) ? $data->business_type : '')) == '1' ? 'selected' : '' }}>Retail</option>
                    <option value="2" {{ (old('business_type') ?? (isset($data) ? $data->business_type : '')) == '2' ? 'selected' : '' }}>Grosir</option>
                    <option value="3" {{ (old('business_type') ?? (isset($data) ? $data->business_type : '')) == '3' ? 'selected' : '' }}>Layanan</option>
                    <option value="4" {{ (old('business_type') ?? (isset($data) ? $data->business_type : '')) == '4' ? 'selected' : '' }}>Manufaktur</option>
                </select>
                @error('business_type')
                    <p style="font-size: 12px;" class="mb-0 mt-2 text-danger font-italic font-weight-bold">
                        {{ $message }} !</p>
                @enderror
            </div>
        </div>

        <div class="form-group col-md-6 fv-row mb-3">
            <label class="form-label fw-bolder text-dark fs-6">Sektor Bisnis</label>
            <div class="position-relative mb-3">
                <select name="business_sector" class="form-control form-control-lg form-control-solid">
                    <option value="">Pilih Sektor Bisnis</option>
                    <option value="1" {{ (old('business_sector') ?? (isset($data) ? $data->business_sector : '')) == '1' ? 'selected' : '' }}>Makanan & Minuman</option>
                    <option value="2" {{ (old('business_sector') ?? (isset($data) ? $data->business_sector : '')) == '2' ? 'selected' : '' }}>Fashion</option>
                    <option value="3" {{ (old('business_sector') ?? (isset($data) ? $data->business_sector : '')) == '3' ? 'selected' : '' }}>Elektronik</option>
                    <option value="4" {{ (old('business_sector') ?? (isset($data) ? $data->business_sector : '')) == '4' ? 'selected' : '' }}>Jasa</option>
                    <option value="5" {{ (old('business_sector') ?? (isset($data) ? $data->business_sector : '')) == '5' ? 'selected' : '' }}>Pertanian</option>
                </select>
                @error('business_sector')
                    <p style="font-size: 12px;" class="mb-0 mt-2 text-danger font-italic font-weight-bold">
                        {{ $message }} !</p>
                @enderror
            </div>
        </div>

        <div class="form-group col-md-6 fv-row mb-3">
            <label class="form-label fw-bolder text-dark fs-6">Provinsi</label>
            <div class="position-relative mb-3">
                <input type="text" name="province" class="form-control form-control-lg form-control-solid"
                    autocomplete="off" value="{{ isset($data) ? $data->province : '' }}" 
                    placeholder="Masukan Provinsi" />
                @error('province')
                    <p style="font-size: 12px;" class="mb-0 mt-2 text-danger font-italic font-weight-bold">
                        {{ $message }} !</p>
                @enderror
            </div>
        </div>

        <div class="form-group col-md-6 fv-row mb-3">
            <label class="form-label fw-bolder text-dark fs-6">Kota/Kabupaten</label>
            <div class="position-relative mb-3">
                <input type="text" name="city" class="form-control form-control-lg form-control-solid"
                    autocomplete="off" value="{{ isset($data) ? $data->city : '' }}"
                    placeholder="Masukan Kota/Kabupaten" />
                @error('city')
                    <p style="font-size: 12px;" class="mb-0 mt-2 text-danger font-italic font-weight-bold">
                        {{ $message }} !</p>
                @enderror
            </div>
        </div>

        <div class="form-group col-md-6 fv-row mb-3">
            <!--begin::Wrapper-->
            <!--begin::Label-->
            <label class="form-label fw-bolder text-dark fs-6">Saldo</label>
            <!--end::Label-->
            <!--begin::Input wrapper-->
            <div class="position-relative mb-3">
                <input type="number" name="balance" class="form-control form-control-lg form-control-solid"
                    autocomplete="off" value="{{ isset($data) ? $data->balance : '' }}"
                    placeholder="Masukan Saldo" />
                @error('balance')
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