<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $page_title }} | {{ config('app.name', 'Lapak Desa Pangkalan') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/css/auth.css') }}" rel="stylesheet">
</head>
<body class="auth-page">

    <a href="{{ route('landing') }}#hero" class="auth-back-home">
        <i class="bi bi-arrow-left"></i>
        <span>Kembali ke Beranda</span>
    </a>

    <div class="auth-card">
        <!-- Brand -->
        <div class="auth-brand">
            <div class="text-center">
                <img src="{{ asset('assets/img/kuningan-logo.png') }}" alt="Logo Kuningan"
                     class="auth-logo-img"
                     onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/6/64/Lambang_Kabupaten_Kuningan.png/410px-Lambang_Kabupaten_Kuningan.png'">
                <div class="auth-crest-label">Kab. Kuningan</div>
            </div>
            <div>
                <h1 class="auth-title">Lapak Desa Pangkalan</h1>
                <p class="auth-subtitle">Desa Pangkalan, Kec. Ciawigebang, Kab. Kuningan</p>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {!! session('success') !!}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {!! session('error') !!}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if (session('warning'))
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                {!! session('warning') !!}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if (session('info'))
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                {!! session('info') !!}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST" class="needs-validation" novalidate>
            @csrf

            <div class="mb-3">
                <label for="username">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                    <input type="text" class="form-control" id="username" name="username"
                           placeholder="Masukkan username" required autofocus
                           value="{{ old('username', request('username')) }}">
                </div>
                <div class="invalid-feedback">Username wajib diisi.</div>
            </div>

            <div class="mb-3">
                <label for="password">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" class="form-control" id="password" name="password"
                           placeholder="Masukkan password" required>
                    <button class="btn" type="button" id="togglePassword">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                <div class="invalid-feedback">Password wajib diisi.</div>
            </div>

            <div class="auth-options mb-4">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="rememberMe" name="remember">
                    <label class="form-check-label" for="rememberMe">Ingat saya</label>
                </div>
                <a href="#">Lupa password?</a>
            </div>

            <button type="submit" class="auth-login-btn">
                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Sistem
            </button>
        </form>

        <div class="auth-footer">
            <hr class="auth-divider-line">
            <p>Belum punya lapak? <a href="{{ route('register') }}">Daftar Sekarang</a></p>
            <a href="{{ route('landing') }}#hero" class="auth-back-link">
                <i class="bi bi-house-door me-1"></i>Kembali ke Beranda
            </a>
        </div>
    </div>

    <!-- Bottom Banner -->
    <div class="bottom-banner w-100 mt-auto">
        <div class="banner-content d-flex justify-content-between align-items-center px-4 px-md-5 py-3">
            <div class="d-none d-md-flex gap-4">
                <div class="d-flex align-items-center gap-2">
                    <div class="icon-circle rounded-circle d-flex align-items-center justify-content-center"><i class="bi bi-people-fill"></i></div>
                    <div>
                        <div class="feature-label">Transparansi</div>
                        <div class="feature-desc">Informasi terbuka<br>dan akuntabel</div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <div class="icon-circle rounded-circle d-flex align-items-center justify-content-center"><i class="bi bi-bar-chart-fill"></i></div>
                    <div>
                        <div class="feature-label">Inovasi</div>
                        <div class="feature-desc">Teknologi untuk<br>kemajuan desa</div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <div class="icon-circle rounded-circle d-flex align-items-center justify-content-center"><i class="bi bi-house-fill"></i></div>
                    <div>
                        <div class="feature-label">Kemandirian</div>
                        <div class="feature-desc">Desa mandiri,<br>masyarakat sejahtera</div>
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2 ms-auto">
                <i class="bi bi-bank" style="font-size: 1.4rem; color: rgba(245,239,225,0.4);"></i>
                <div class="copyright-text">
                    <strong>&copy; 2025 Pemerintah Desa Pangkalan</strong><br>
                    Kec. Ciawigebang, Kab. Kuningan
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function() {
            const pwd = document.getElementById('password');
            const icon = this.querySelector('i');
            if (pwd.type === 'password') {
                pwd.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                pwd.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        });

        // Bootstrap form validation
        (function() {
            'use strict';
            document.querySelectorAll('.needs-validation').forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        })();
    </script>
</body>
</html>
