<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Register Page</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous" />
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

    <link rel="stylesheet" href="{{ asset('template/auth/css/style.css') }}">

</head>

<body>
    <div class="container-fluid login-container">
        <div class="row w-100 rounded overflow-hidden flex-column flex-md-row">
            <div class="col-md-7 position-relative p-0 overflow-hidden rounded-4 order-2 order-md-1">
                <div class="bg-image-wrapper position-absolute top-0 start-0 w-100 h-100 p-4">
                    <img src="{{ asset('template/auth/img/bg-form.png') }}" alt="bg-form.png"
                        class="w-100 h-auto object-fit-cover" style="object-fit: cover;" />
                </div>
                <div class="position-relative z-1 p-5 h-100 w-100">
                    <h2 class="title-bg-form pt-lg-4 py-lg-4">Ayo bangun usaha <br>
                        bersama kami dan <br>
                        tingkat skalabilitas</h2>
                    <p class="description-bg-form ps-lg-4">Beli semurah nya jual semahalnya</p>
                    <img src="{{ asset('template/auth/img/logo-secondary.png') }}"
                        style="position: absolute; top: 50px; right: 70px" class="bg-logo-secondary" alt="logo-secondary.png">
                    <img src="{{ asset('template/auth/img/icon-form.png') }}"
                        class="position-absolute bottom-0 start-50 translate-middle-x icon-form-bottom" style="top: 555px;" alt="icon-form.png">
                </div>
            </div>

            <div class="col-md-5 d-flex align-items-center justify-content-center py-5 order-1 order-md-2">
                <form method="POST" action="{{ route('dashboard.authentications.register-store') }}" class="form-container" enctype="multipart/form-data" id="xss-validation">
                    @csrf
                    <div class="text-center mb-5">
                        <img src="{{ asset('template/auth/img/logo-primary.png') }}" alt="logo-primary.png">
                    </div>

                    <h1 class="text-center mb-5 fw-extrabold"><strong>Ayo cari produk termurah sekarang!</strong></h1>

                    <!-- Hidden Role Input -->
                    <input type="hidden" name="role_id" value="{{ request()->input('role') ?? request()->route('role') }}">

                    <!-- Display Selected Role -->
                    <div class="alert alert-info mb-4 text-center">
                        Anda mendaftar sebagai: 
                        <strong>
                            @php
                                $role = \App\Models\Role::where('uuid', request()->input('role') ?? request()->route('role'))->first();
                            @endphp
                            {{ $role ? $role->name : 'Role tidak valid' }}
                        </strong>
                    </div>

                    <!-- Name -->
                    <div class="mb-4">
                        <label for="name" class="label-form-component mb-2">Nama Lengkap</label>
                        <div class="input-wrapper">
                            <input type="text" class="input-form-component form-control pe-5" id="name" name="name" 
                                placeholder="Masukan nama lengkap anda ..." required />
                            <i class="bi bi-person input-icon-right icon-form-component"></i>
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="mb-4">
                        <label for="phone" class="label-form-component mb-2">Nomor Telepon / Whatsapp</label>
                        <div class="input-wrapper">
                            <input type="tel" class="input-form-component form-control pe-5" id="phone" name="phone" 
                                placeholder="Masukan No. Telepon / Whatsapp ..." required />
                            <i class="bi bi-phone input-icon-right icon-form-component"></i>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="mb-4">
                        <label for="email" class="label-form-component mb-2">Email</label>
                        <div class="input-wrapper">
                            <input type="email" class="input-form-component form-control pe-5" id="email" name="email" 
                                placeholder="Masukkan email anda ..." required />
                            <i class="bi bi-envelope input-icon-right icon-form-component"></i>
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="mb-4">
                        <label for="password" class="label-form-component mb-2">Kata sandi</label>
                        <div class="input-wrapper">
                            <input type="password" class="input-form-component form-control pe-5" id="password" name="password"
                                placeholder="Masukkan kata sandi anda ..." required />
                            <i class="bi bi-lock input-icon-right icon-form-component"></i>
                        </div>
                    </div>

                    <!-- Button -->
                    <button type="submit" class="btn button-form-component-black w-100 mb-3">Daftar Sekarang</button>

                    <div class="text-center my-3">
                        <p class="app-text-dark">Sudah memiliki akun? 
                            <a class="text-decoration-none app-text-primary" href="{{ route('dashboard.authentications.login') }}"><strong>Login Sekarang</strong></a>
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous">
    </script>
</body>

</html>
