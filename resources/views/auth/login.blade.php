<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Sistem Informasi Sertifikasi Guru</title>
    <link rel="icon" href="/assets/img/logo/logo.png">

    <!-- Styles -->
    <link href="/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="/assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="/assets/css/ruang-admin.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .login-logo img {
            height: 120px;
            width: 120px;
            object-fit: contain;
        }

        .form-control {
            border-radius: 0.5rem;
        }

        .btn-primary {
            border-radius: 0.5rem;
        }

        .text-small {
            font-size: 0.875rem;
        }

        .form-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #aaa;
        }

        .form-group {
            position: relative;
        }

        .form-control.pl-5 {
            padding-left: 2.5rem !important;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card p-4">
                    <div class="text-center mb-3">
                        <h4 class="text-dark mb-3">LOGIN</h4>
                        <div class="login-logo mb-3">
                            <img src="{{ asset('storage/kop-surat/logo_sekolah.png') }}" alt="Logo Sekolah">
                        </div>
                    </div>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="form-group mb-3">
                            <i class="fas fa-user form-icon"></i>
                            <input type="text" name="username" class="form-control pl-5 @error('username') is-invalid @enderror" placeholder="Masukkan Username" required autofocus>
                            @error('username')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <i class="fas fa-lock form-icon"></i>
                            <input type="password" name="password" class="form-control pl-5 @error('password') is-invalid @enderror" placeholder="Masukkan Password" required>
                            @error('password')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group form-check mb-3">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label" for="remember">Ingat Saya</label>
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-primary btn-block">Login</button>
                        </div>

                        @if (Route::has('password.request'))
                            <div class="text-center mb-3">
                                <a class="text-decoration-none text-small" href="{{ route('password.request') }}">
                                    Lupa Password?
                                </a>
                            </div>
                        @endif
                    </form>

                    <hr>

                    <div class="text-center text-small">
                        Sistem Pendataan Prestasi & Sertifikasi Guru<br>
                        <strong>SMK DHARMA PERTIWI</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="/assets/vendor/jquery/jquery.min.js"></script>
    <script src="/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="/assets/vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="/assets/js/ruang-admin.min.js"></script>
</body>
</html>
