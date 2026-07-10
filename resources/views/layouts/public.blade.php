<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($page_title) ? $page_title . ' | ' . get_setting('site_name', 'Lapak Pedagang Desa Pangkalan') : get_setting('site_name', 'Lapak Pedagang Desa Pangkalan') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}?v={{ time() }}" rel="stylesheet">
    <link href="{{ asset('assets/css/landing.css') }}?v={{ time() }}" rel="stylesheet">
    <script type="module" src="https://cdn.jsdelivr.net/npm/@hotwired/turbo@8.0.4/+esm"></script>
</head>
<body data-bs-spy="scroll" data-bs-target="#mainNavbar">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNavbar" style="background: linear-gradient(135deg, #0f3d22, #1a5632);">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('landing') }}">
            <i class="bi bi-shop me-2" style="color: var(--color-accent);"></i>{{ get_setting('site_name', 'Lapak Pedagang Desa Pangkalan') }}
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
                <li class="nav-item"><a class="nav-link" href="{{ route('landing') }}#hero">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('landing') }}#tentang">Tentang</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('catalog') }}">Pedagang</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('slot_map') }}">Slot Lapak</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('landing') }}#kontak">Kontak</a></li>
                @auth
                    <li class="nav-item ms-lg-2 mt-3 mt-lg-0 d-grid d-lg-block">
                        <a class="btn btn-sm fw-semibold" href="{{ route(auth()->user()->role . '.dashboard') }}" data-turbo="false"
                           style="background: linear-gradient(135deg, #f7e5b4, #c9a84c); color: #1b3d2c; border: none; padding: 6px 18px; border-radius: 50px;">
                            <i class="bi bi-speedometer2 me-1"></i>Dashboard
                        </a>
                    </li>
                @else
                    <li class="nav-item ms-lg-2 mt-3 mt-lg-0 d-grid d-lg-block">
                        <a class="btn btn-sm fw-semibold" href="{{ route('login') }}" data-turbo="false"
                           style="background: linear-gradient(135deg, #f7e5b4, #c9a84c); color: #1b3d2c; border: none; padding: 6px 18px; border-radius: 50px;">
                            <i class="bi bi-box-arrow-in-right me-1"></i>Login
                        </a>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main>
    @yield('content')
</main>

<!-- Footer -->
<footer class="py-5" style="background: linear-gradient(135deg, #0f3d22 0%, #1b2a38 100%); color: #fff;" id="kontak">
    <div class="container">
        <div class="row g-4">
            <!-- Info -->
            <div class="col-lg-4">
                <h5 class="fw-bold mb-3" style="color: #c9a84c;"><i class="bi bi-shop me-2"></i>{{ get_setting('site_name', 'Lapak Pedagang Desa Pangkalan') }}</h5>
                <p class="text-white-50">{{ get_setting('site_tagline', '') }}</p>
                <p class="small text-white-50">{{ truncate(get_setting('about_text', ''), 150) }}</p>
            </div>
            <!-- Links -->
            <div class="col-lg-4">
                <h5 class="fw-bold mb-3" style="color: #c9a84c;">Tautan</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ route('landing') }}" class="text-white-50 text-decoration-none" style="transition: color 0.2s;" onmouseover="this.style.color='#c9a84c'" onmouseout="this.style.color=''"><i class="bi bi-chevron-right me-1"></i>Beranda</a></li>
                    <li class="mb-2"><a href="{{ route('catalog') }}" class="text-white-50 text-decoration-none" style="transition: color 0.2s;" onmouseover="this.style.color='#c9a84c'" onmouseout="this.style.color=''"><i class="bi bi-chevron-right me-1"></i>Daftar Pedagang</a></li>
                    <li class="mb-2"><a href="{{ route('slot_map') }}" class="text-white-50 text-decoration-none" style="transition: color 0.2s;" onmouseover="this.style.color='#c9a84c'" onmouseout="this.style.color=''"><i class="bi bi-chevron-right me-1"></i>Slot Lapak</a></li>
                    @guest
                        <li class="mb-2"><a href="{{ route('login') }}" class="text-white-50 text-decoration-none" style="transition: color 0.2s;" onmouseover="this.style.color='#c9a84c'" onmouseout="this.style.color=''"><i class="bi bi-chevron-right me-1"></i>Login</a></li>
                        <li class="mb-2"><a href="{{ route('register') }}" class="text-white-50 text-decoration-none" style="transition: color 0.2s;" onmouseover="this.style.color='#c9a84c'" onmouseout="this.style.color=''"><i class="bi bi-chevron-right me-1"></i>Daftar Pedagang Baru</a></li>
                    @endguest
                </ul>
            </div>
            <!-- Kontak -->
            <div class="col-lg-4">
                <h5 class="fw-bold mb-3" style="color: #c9a84c;">Kontak</h5>
                @if ($address = get_setting('contact_address'))
                    <p class="text-white-50 small"><i class="bi bi-geo-alt me-2" style="color: #c9a84c;"></i>{{ $address }}</p>
                @endif
                @if ($email = get_setting('contact_email'))
                    <p class="text-white-50 small"><i class="bi bi-envelope me-2" style="color: #c9a84c;"></i>{{ $email }}</p>
                @endif
                @if ($wa = get_setting('contact_whatsapp'))
                    <p class="text-white-50 small"><i class="bi bi-whatsapp me-2" style="color: #c9a84c;"></i>{{ $wa }}</p>
                @endif
            </div>
        </div>
        <hr class="my-4" style="border-color: rgba(201, 168, 76, 0.2);">
        <div class="text-center text-white-50 small">
            {{ get_setting('footer_text', '© ' . date('Y') . ' Lapak Pedagang Desa Pangkalan') }}
        </div>
    </div>
</footer>

<!-- WhatsApp Floating Button -->
@if ($wa_num = get_setting('contact_whatsapp'))
<a href="{{ whatsapp_link($wa_num, 'Halo, saya ingin bertanya tentang lapak pedagang.') }}"
   target="_blank" class="wa-float" title="Hubungi via WhatsApp">
    <i class="bi bi-whatsapp"></i>
</a>
@endif

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>
</body>
</html>
