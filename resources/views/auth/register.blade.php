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
<body class="auth-page" style="overflow-y: auto;">

    <a href="{{ route('landing') }}#hero" class="auth-back-home">
        <i class="bi bi-arrow-left"></i>
        <span>Kembali ke Beranda</span>
    </a>

    <div class="auth-card" style="width: min(540px, 94vw); max-height: 88vh; overflow-y: auto;">
        <!-- Brand -->
        <div class="auth-brand">
            <div class="text-center">
                <img src="{{ asset('assets/img/kuningan-logo.png') }}" alt="Logo Kuningan"
                     class="auth-logo-img" style="width: 52px;"
                     onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/6/64/Lambang_Kabupaten_Kuningan.png/410px-Lambang_Kabupaten_Kuningan.png'">
                <div class="auth-crest-label">Kab. Kuningan</div>
            </div>
            <div>
                <h1 class="auth-title" style="font-size: clamp(1.3rem, 2vw, 1.7rem);">Daftar Pedagang</h1>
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

        <form action="{{ route('register.process') }}" method="POST" class="needs-validation" novalidate>
            @csrf

            <!-- Data Akun Section -->
            <div class="auth-section-title">
                <span class="section-icon"><i class="bi bi-person-fill"></i></span>
                Data Akun
            </div>

            <div class="mb-3">
                <label for="nama_lengkap">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap"
                       placeholder="Masukkan nama lengkap" required
                       value="{{ old('nama_lengkap') }}">
                <div class="invalid-feedback">Nama lengkap wajib diisi.</div>
            </div>

            <div class="mb-3">
                <label for="username">Username <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="username" name="username"
                       placeholder="Pilih username (min. 4 karakter)" required minlength="4"
                       pattern="[a-zA-Z0-9_]+"
                       value="{{ old('username') }}">
                <div class="invalid-feedback">Username minimal 4 karakter (huruf, angka, _).</div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6 mb-3 mb-md-0">
                    <label for="password">Password <span class="text-danger">*</span></label>
                    <input type="password" class="form-control" id="password" name="password"
                           placeholder="Min. 6 karakter" required minlength="6">
                    <div class="invalid-feedback">Password min 6 karakter.</div>
                </div>
                <div class="col-md-6">
                    <label for="confirm_password">Konfirmasi <span class="text-danger">*</span></label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password"
                           placeholder="Ulangi password" required>
                    <div class="invalid-feedback">Password harus cocok.</div>
                </div>
            </div>

            <hr class="auth-divider-line my-4">

            <!-- Data Usaha Section -->
            <div class="auth-section-title">
                <span class="section-icon"><i class="bi bi-shop"></i></span>
                Data Usaha
            </div>

            <div class="mb-3">
                <label for="nama_usaha">Nama Usaha / Dagangan <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="nama_usaha" name="nama_usaha"
                       placeholder="Contoh: Warung Nasi Bu Ani" required
                       value="{{ old('nama_usaha') }}">
                <div class="invalid-feedback">Nama usaha wajib diisi.</div>
            </div>

            <div class="mb-3">
                <label for="kategori_id">Kategori Dagangan</label>
                <select class="form-select" id="kategori_id" name="kategori_id">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($kategori_list as $kat)
                        <option value="{{ $kat->id }}" {{ old('kategori_id') == $kat->id ? 'selected' : '' }}>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="no_whatsapp">Nomor WhatsApp <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="no_whatsapp" name="no_whatsapp"
                       placeholder="Contoh: 081234567890" required pattern="[0-9]{10,15}"
                       value="{{ old('no_whatsapp') }}">
                <div class="invalid-feedback">Masukkan nomor WhatsApp yang valid (10-15 digit).</div>
            </div>

            <div class="mb-4">
                <label for="deskripsi_usaha">Deskripsi Dagangan</label>
                <textarea class="form-control" id="deskripsi_usaha" name="deskripsi_usaha"
                          rows="2" placeholder="Jelaskan singkat tentang dagangan Anda..."></textarea>
            </div>

            <button type="submit" class="auth-login-btn">
                <i class="bi bi-person-plus me-2"></i>Daftar Sekarang
            </button>

            <p class="text-center mt-3 mb-0" style="font-size: 0.82rem; color: rgba(245,239,225,0.55);">
                Setelah mendaftar, akun Anda akan diverifikasi oleh admin.
            </p>
        </form>

        <div class="auth-footer">
            <hr class="auth-divider-line">
            <p>Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a></p>
            <a href="{{ route('landing') }}#hero" class="auth-back-link">
                <i class="bi bi-house-door me-1"></i>Kembali ke Beranda
            </a>
        </div>
    </div>

    <!-- Bottom Banner -->
    <div class="bottom-banner w-100 mt-auto flex-shrink-0">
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
        // Bootstrap validation + password match
        (function() {
            'use strict';
            document.querySelectorAll('.needs-validation').forEach(function(form) {
                form.addEventListener('submit', function(event) {
                    var pwd = document.getElementById('password');
                    var cpwd = document.getElementById('confirm_password');
                    if (pwd.value !== cpwd.value) {
                        cpwd.setCustomValidity('Password tidak cocok');
                    } else {
                        cpwd.setCustomValidity('');
                    }
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    }
                    form.classList.add('was-validated');
                }, false);
            });
        })();

        document.getElementById('confirm_password').addEventListener('input', function() {
            if (this.value === document.getElementById('password').value) {
                this.setCustomValidity('');
            } else {
                this.setCustomValidity('Password tidak cocok');
            }
        });
    </script>
</body>
</html>
