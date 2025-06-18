<div class="card-body">
    <div class="row">
        {{-- <div class="col-lg-4">
            <div class="card border-0 shadow">
                <div class="card-body">
                    @if($data->image)
                    <img src="{{ $data->image }}" class="img-fluid" alt="" id="image-review">
                    @else
                    <img src="{{ asset('asset_admin/assets/image/example/example.jpg') }}" id="image-review" class="img-fluid" alt="">
                    @endif
                </div>
            </div>
        </div> --}}

        <div class="col-md-12">
            <div class="row">
                <!-- Merchant Selection -->
                <div class="form-group col-md-6 fv-row mb-3">
                    <label role="merchant" class="form-label fw-bolder text-dark fs-6">Merchant</label>
                    <div class="position-relative mb-3">
                        <select name="merchant_id" class="form-control form-control-lg form-control-solid">
                            @foreach ($merchants as $merchant)
                                <option value="{{ $merchant->id }}" {{ old('merchant_id') == $merchant->id ? 'selected' : '' }}>{{ $merchant->name }}</option>
                            @endforeach
                        </select>
                        @error('merchant_id')
                            <p style="font-size: 12px;" class="mb-0 text-danger mt-1 font-italic font-weight-bold">{{ $message }} !</p>
                        @enderror
                    </div>
                </div>
        
                <div class="form-group col-md-6 fv-row mb-3">
                    <!--begin::Wrapper-->
                    <!--begin::Label-->
                    <label role="code" class="form-label fw-bolder text-dark fs-6">Kode Produk</label>
                    <!--end::Label-->
                    <!--begin::Input wrapper-->
                    <div class="position-relative mb-3">
                        <input type="text" name="code" class="form-control form-control-lg form-control-solid"
                            autocomplete="off" value="{{ isset($data) ? $data->code : '' }}" placeholder="Masukan Code" />
                        @error('code')
                            <p style="font-size: 12px;" class="mb-0 mt-2 text-danger font-italic font-weight-bold">
                                {{ $message }} !</p>
                        @enderror
                    </div>
                    <!--end::Wrapper-->
                </div>
        
                <div class="form-group col-md-6 fv-row mb-3">
                    <!--begin::Wrapper-->
                    <!--begin::Label-->
                    <label role="name" class="form-label fw-bolder text-dark fs-6">Nama Produk</label>
                    <!--end::Label-->
                    <!--begin::Input wrapper-->
                    <div class="position-relative mb-3">
                        <input type="text" name="name" class="form-control form-control-lg form-control-solid"
                            autocomplete="off" value="{{ isset($data) ? $data->name : '' }}" placeholder="Masukan Nama Produk" />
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
                    <label role="price" class="form-label fw-bolder text-dark fs-6">Harga</label>
                    <!--end::Label-->
                    <!--begin::Input wrapper-->
                    <div class="position-relative mb-3">
                        <input type="number" name="price" class="form-control form-control-lg form-control-solid"
                            autocomplete="off" value="{{ isset($data) ? $data->price : '' }}"
                            placeholder="Masukan Harga Produk" />
                        @error('price')
                            <p style="font-size: 12px;" class="mb-0 mt-2 text-danger font-italic font-weight-bold">
                                {{ $message }} !</p>
                        @enderror
                    </div>
                    <!--end::Wrapper-->
                </div>
        
                <div class="form-group col-md-6 fv-row mb-3">
                    <!--begin::Wrapper-->
                    <!--begin::Label-->
                    <label role="stock" class="form-label fw-bolder text-dark fs-6">Stok</label>
                    <!--end::Label-->
                    <!--begin::Input wrapper-->
                    <div class="position-relative mb-3">
                        <input type="number" name="stock" class="form-control form-control-lg form-control-solid"
                            autocomplete="off" value="{{ isset($data) ? $data->stock : '' }}" placeholder="Masukan Stok" />
                        @error('stock')
                            <p style="font-size: 12px;" class="mb-0 mt-2 text-danger font-italic font-weight-bold">
                                {{ $message }} !</p>
                        @enderror
                    </div>
                    <!--end::Wrapper-->
                </div>
        
                <div class="form-group col-md-6 fv-row mb-3">
                    <!--begin::Wrapper-->
                    <!--begin::Label-->
                    <label role="unit" class="form-label fw-bolder text-dark fs-6">Satuan</label>
                    <!--end::Label-->
                    <!--begin::Input wrapper-->
                    <div class="position-relative mb-3">
                        <input type="text" name="unit" class="form-control form-control-lg form-control-solid"
                            autocomplete="off" value="{{ isset($data) ? $data->unit : '' }}" placeholder="Masukan Unit" />
                        @error('unit')
                            <p style="font-size: 12px;" class="mb-0 mt-2 text-danger font-italic font-weight-bold">
                                {{ $message }} !</p>
                        @enderror
                    </div>
                    <!--end::Wrapper-->
                </div>
        
                <div class="form-group col-md-6 fv-row mb-3">
                    <!--begin::Wrapper-->
                    <!--begin::Label-->
                    <label role="image" class="form-label fw-bolder text-dark fs-6">Gambar Produk</label>
                    <!--end::Label-->
                    <!--begin::Input wrapper-->
                    <div class="position-relative mb-3">
                        <input type="file" name="image" class="form-control form-control-lg form-control-solid"
                            autocomplete="off" value="{{ isset($data) ? $data->image : '' }}" placeholder="Masukan Stok" />
                        @error('image')
                            <p style="font-size: 12px;" class="mb-0 mt-2 text-danger font-italic font-weight-bold">
                                {{ $message }} !</p>
                        @enderror
                    </div>
                    <!--end::Wrapper-->
                </div>
        
                <!-- Deskripsi -->
                <div class="form-group-cs col-lg-12 col-md-12 col-sm-12 mb-3">
                    <label for="description" class="form-label"><strong>Deskripsi</strong></label>
                    <textarea name="description" class="form-control ckeditor-custom-height" id="description" rows="5">{{ isset($data) ? $data->description : '' }}</textarea>
                    @error('description')
                        <p class="text-danger font-italic font-weight-bold mt-1" style="font-size: 12px;">{{$message}}!</p>
                    @enderror
                </div>
            </div>
        </div>
    </div>
</div>
<div class="card-footer d-flex justify-content-between">
    <a href="{{ route($route . 'index') }}" class="btn btn-secondary">Kembali</a>
    <button class="btn mr-1" type="submit" style="background: #FFD85C">Simpan</button>
</div>
