<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Select Role</title>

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
                <div class="bg-image-wrapper position-absolute top-0 start-0 w-100 h-100 p-2">
                    <img src="{{ asset('template/auth/img/bg-form.png') }}" alt="bg-form.png"
                        class="w-100 h-100 object-fit-cover" style="object-fit: cover;" />
                </div>
                <div class="position-relative z-1 p-5 h-100 w-100">
                    <h2 class="title-bg-form pt-lg-3 ps-lg-4">Ayo bangun usaha <br>
                        bersama kami dan <br>
                        tingkat skalabilitas</h2>
                    <p class="description-bg-form ps-lg-4">Beli semurah nya jual semahalnya</p>
                    <img src="{{ asset('template/auth/img/logo-secondary.png') }}"
                        style="position: absolute; top: 50px; right: 50px" class="bg-logo-secondary" alt="logo-secondary.png">
                    <img src="{{ asset('template/auth/img/icon-form.png') }}"
                        class="position-absolute bottom-0 start-50 translate-middle-x icon-form-bottom" style="top: 375px; width: 725px !important;" alt="icon-form.png">
                </div>
            </div>

            <div class="col-md-5 d-flex align-items-center justify-content-center py-5 order-1 order-md-2">
                <form method="GET" action="{{ route('dashboard.authentications.register.with-role', ['role' => '__ROLE__']) }}" class="form-container" id="role-selection-form">
                    @csrf
                    <div class="text-center mb-5">
                        <img src="{{ asset('template/auth/img/logo-primary.png') }}" alt="logo-primary.png">
                    </div>

                    <h1 class="text-center mb-5 fw-extrabold"><strong>Pilih Role</strong></h1>

                    <!-- Role Selection -->
                    <div class="mb-4">
                        <label class="label-form-component fw-extrabold mb-2">Pilih Role Anda</label>
                        <div class="roles-container">
                            <div class="role-item mb-3">
                                <input type="radio" id="distributor" name="role" 
                                    value="{{ \App\Models\Role::where('name', 'distributor')->first()->uuid }}" 
                                    class="role-option" required>
                                <label for="distributor" class="role-label">
                                    <div>
                                        <h5 class="text-role-cs">Distributor</h5>
                                    </div>
                                </label>
                            </div>
                            <div class="role-item">
                                <input type="radio" id="user" name="role" 
                                    value="{{ \App\Models\Role::where('name', 'user')->first()->uuid }}" 
                                    class="role-option" required>
                                <label for="user" class="role-label">
                                    <div>
                                        <h5 class="text-role-cs">User</h5>
                                    </div>
                                </label>
                            </div>
                        </div>
                        @error('role')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Button -->
                    <button type="submit" class="btn button-form-component-black w-100 mb-3">Selanjutnya</button>

                    <div class="text-center my-5">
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

    <script>
    document.getElementById('role-selection-form').addEventListener('submit', function(e) {
        const selectedRole = document.querySelector('input[name="role"]:checked');
        if (!selectedRole) {
            e.preventDefault();
            alert('Silakan pilih role terlebih dahulu');
            return false;
        }
        
        // Update form action with selected role
        this.action = this.action.replace('__ROLE__', selectedRole.value);
        return true;
    });
    </script>
</body>

</html>