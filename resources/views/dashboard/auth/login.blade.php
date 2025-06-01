<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Merchant Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .promo-section {
            color: white;
            padding: 40px;
            /* border-radius: 50px; */
            height: 100%; /* Changed to 100vh for full viewport height */
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background-image: url('{{ asset('img/image-login.png')}}');
            background-size: cover;
            position: relative;
        }
        .promo-section h1 {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .promo-section p {
            font-size: 1.2rem;
            margin-bottom: 20px;
        }
        .promo-section .logo {
            max-width: 100px;
            margin-bottom: 20px;
        }
        .login-section {
            padding: 200px;
            display: flex;
            flex-direction: column;
            /* justify-content: center; */
            height: 100vh;
        }
        .login-section h2 {
            font-weight: bold;
            margin-bottom: 30px;
            text-align: center;
        }
        .form-control {
            border-radius: 10px;
            border: 1px solid #ccc;
            padding: 10px;
        }
        .btn-login {
            background-color: #000;
            color: white;
            border-radius: 10px;
            padding: 10px 20px;
            width: 100%;
            font-weight: bold;
        }
        .forgot-password, .register-link {
            font-size: 0.9rem;
            color: #6c757d;
            text-align: center;
            margin-top: 10px;
        }
        .register-link a {
            color: #6c757d;
            text-decoration: none;
        }
        .register-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-6 p-5">
                <div class="promo-section">
                    <img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAACklEQVR4nGMAAQAABQABDQottAAAAABJRU5ErkJggg==" alt="Logo" class="logo">
                    <h1>Ayo bangun usaha bersama kami dan tingkat skalaibilitas</h1>
                    <p>Beli semurah nyo jual semahalnyo</p>
                </div>
            </div>
            <div class="col-md-6 login-section">
                <div style="width: 100%; text-align: center; margin-bottom:20px;">
                    <img src="{{ asset('img/logo-login.png')}}" style="width: 100px;" alt="">
                </div>
                <h2>Masuk sebagai Merchant</h2>
                <form class="form w-100" novalidate="novalidate" id="kt_sign_in_form" action="{{ route($route. 'store') }}" method="POST">
                @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" value="admin@bikinusaha.id" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Kata sandi</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-login mb-3">Masuk dan Mulai</button>
                    {{-- <p class="forgot-password">Lupa kata sandi?</p>
                    <p class="register-link">Apakah anda belum memiliki akun? <a href="#">Daftar Sekarang</a></p>
                    <p class="register-link">Dengan login atau mendaftar, saya setuju</p>
                    <p class="register-link">Persyaratan penggunaan dan kebijakan privasi</p> --}}
                </form>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>