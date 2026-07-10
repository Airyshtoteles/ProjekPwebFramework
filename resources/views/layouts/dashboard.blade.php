<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $page_title ?? 'Dashboard' }} | {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('assets/css/style.css') }}?v={{ time() }}" rel="stylesheet">
    <link href="{{ asset('assets/css/dashboard.css') }}?v={{ time() }}" rel="stylesheet">
    <script type="module" src="https://cdn.jsdelivr.net/npm/@hotwired/turbo@8.0.4/+esm"></script>
    @yield('styles')
</head>
<body>

@php
    $role = auth()->user()->role ?? '';
    $uri = request()->getRequestUri();
    
    if (!function_exists('nav_active')) {
        function nav_active(string $uri, string $path): string {
            return strpos($uri, $path) !== false ? 'active' : '';
        }
    }
@endphp

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon">
            <i class="bi bi-shop"></i>
        </div>
        <div class="logo-text">
            Lapak Pangkalan
            <span class="logo-sub">Platform Desa</span>
        </div>
    </div>

    <nav class="sidebar-nav">
        @if ($role === 'admin')
            <div class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ nav_active($uri, '/admin/dashboard') }}">
                    <i class="bi bi-speedometer2"></i><span>Dashboard</span>
                </a>
            </div>

            <div class="nav-section-label">Manajemen</div>
            <div class="nav-item">
                <a href="{{ route('admin.pedagang.index') }}" class="nav-link {{ nav_active($uri, '/admin/pedagang') }}">
                    <i class="bi bi-people"></i><span>Pedagang</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('admin.slot.index') }}" class="nav-link {{ nav_active($uri, '/admin/slot') }}">
                    <i class="bi bi-grid-3x3-gap"></i><span>Slot Lapak</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('admin.kategori.index') }}" class="nav-link {{ nav_active($uri, '/admin/kategori') }}">
                    <i class="bi bi-tags"></i><span>Kategori</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('admin.users.index') }}" class="nav-link {{ nav_active($uri, '/admin/users') }}">
                    <i class="bi bi-person-gear"></i><span>Pengguna</span>
                </a>
            </div>

            <div class="nav-section-label">Keuangan</div>
            <div class="nav-item">
                <a href="{{ route('admin.pembayaran.index') }}" class="nav-link {{ nav_active($uri, '/admin/pembayaran') }}">
                    <i class="bi bi-cash-stack"></i><span>Pembayaran</span>
                </a>
            </div>

            <div class="nav-section-label">Laporan</div>
            <div class="nav-item">
                <a href="{{ route('admin.laporan.pedagang') }}" class="nav-link {{ nav_active($uri, '/laporan/pedagang') }}">
                    <i class="bi bi-file-earmark-person"></i><span>Lap. Pedagang</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('admin.laporan.slot') }}" class="nav-link {{ nav_active($uri, '/laporan/slot') }}">
                    <i class="bi bi-file-earmark-bar-graph"></i><span>Lap. Slot</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('admin.laporan.pembayaran') }}" class="nav-link {{ nav_active($uri, '/laporan/pembayaran') }}">
                    <i class="bi bi-file-earmark-text"></i><span>Lap. Pembayaran</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('admin.laporan.pendapatan') }}" class="nav-link {{ nav_active($uri, '/laporan/pendapatan') }}">
                    <i class="bi bi-graph-up-arrow"></i><span>Lap. Pendapatan</span>
                </a>
            </div>

            <div class="nav-section-label">Konten</div>
            <div class="nav-item">
                <a href="{{ route('admin.pengumuman.index') }}" class="nav-link {{ nav_active($uri, '/admin/pengumuman') }}">
                    <i class="bi bi-megaphone"></i><span>Pengumuman</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('admin.pengaturan.index') }}" class="nav-link {{ nav_active($uri, '/admin/pengaturan') }}">
                    <i class="bi bi-gear"></i><span>Pengaturan</span>
                </a>
            </div>

            <div class="nav-section-label">Sistem</div>
            <div class="nav-item">
                <a href="{{ route('admin.log.index') }}" class="nav-link {{ nav_active($uri, '/admin/log') }}">
                    <i class="bi bi-list-check"></i><span>Log Aktivitas</span>
                </a>
            </div>

        @elseif ($role === 'petugas')
            <div class="nav-item">
                <a href="{{ route('petugas.dashboard') }}" class="nav-link {{ nav_active($uri, '/petugas/dashboard') }}">
                    <i class="bi bi-speedometer2"></i><span>Dashboard</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('petugas.pedagang.index') }}" class="nav-link {{ nav_active($uri, '/petugas/pedagang') }}">
                    <i class="bi bi-people"></i><span>Pedagang</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('petugas.slot.index') }}" class="nav-link {{ nav_active($uri, '/petugas/slot') }}">
                    <i class="bi bi-grid-3x3-gap"></i><span>Slot Lapak</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('petugas.pembayaran.index') }}" class="nav-link {{ nav_active($uri, '/petugas/pembayaran') }}">
                    <i class="bi bi-cash-stack"></i><span>Pembayaran</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('petugas.laporan.index') }}" class="nav-link {{ nav_active($uri, '/petugas/laporan') }}">
                    <i class="bi bi-file-earmark-text"></i><span>Laporan</span>
                </a>
            </div>

        @elseif ($role === 'pedagang')
            <div class="nav-item">
                <a href="{{ route('pedagang.dashboard') }}" class="nav-link {{ nav_active($uri, '/pedagang/dashboard') }}">
                    <i class="bi bi-speedometer2"></i><span>Dashboard</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('pedagang.profil.index') }}" class="nav-link {{ nav_active($uri, '/pedagang/profil') }}">
                    <i class="bi bi-shop"></i><span>Profil Usaha</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('pedagang.galeri.index') }}" class="nav-link {{ nav_active($uri, '/pedagang/galeri') }}">
                    <i class="bi bi-images"></i><span>Galeri Foto</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('pedagang.slot.index') }}" class="nav-link {{ nav_active($uri, '/pedagang/slot') }}">
                    <i class="bi bi-pin-map"></i><span>Slot Saya</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="{{ route('pedagang.pembayaran.index') }}" class="nav-link {{ nav_active($uri, '/pedagang/pembayaran') }}">
                    <i class="bi bi-receipt"></i><span>Riwayat Bayar</span>
                </a>
            </div>
        @endif
    </nav>
</div>

<div class="dashboard-content" id="dashboardContent">
    <!-- Top Navbar -->
    <nav class="navbar navbar-expand navbar-light bg-white shadow-sm sticky-top px-3">
        <button class="btn btn-link text-dark me-2" id="sidebarToggle" type="button">
            <i class="bi bi-list fs-5"></i>
        </button>

        <div class="ms-auto d-flex align-items-center">
            <!-- Home / Beranda -->
            <a href="{{ route('landing') }}" class="text-dark me-3" data-bs-toggle="tooltip" title="Kembali ke Beranda" data-turbo="false">
                <i class="bi bi-house fs-5"></i>
            </a>

            <!-- Notifications -->
            <div class="dropdown me-3">
                <a href="#" class="text-dark position-relative" data-bs-toggle="dropdown" data-bs-auto-close="outside">
                    <i class="bi bi-bell fs-5"></i>
                    @php $notif_count = get_unread_notif_count(); @endphp
                    @if ($notif_count > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:0.6rem;">
                            {{ $notif_count > 9 ? '9+' : $notif_count }}
                        </span>
                    @endif
                </a>
                <div class="dropdown-menu dropdown-menu-end shadow" style="min-width: 320px;">
                    <h6 class="dropdown-header">Notifikasi</h6>
                    @php $notifications = get_recent_notifications(5); @endphp
                    @if (empty($notifications))
                        <div class="px-3 py-2 text-muted small">Tidak ada notifikasi.</div>
                    @else
                        @foreach ($notifications as $notif)
                            <a class="dropdown-item small py-2 {{ $notif['is_read'] ? '' : 'bg-light' }}"
                               href="{{ $notif['link'] ? htmlspecialchars($notif['link']) : '#' }}">
                                <div class="fw-semibold">{{ $notif['judul'] }}</div>
                                <div class="text-muted">{{ truncate($notif['pesan'], 60) }}</div>
                                <div class="text-muted" style="font-size:0.7rem;">{{ format_waktu($notif['created_at']) }}</div>
                            </a>
                        @endforeach
                    @endif
                </div>
            </div>

            <!-- User Dropdown -->
            <div class="dropdown">
                <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle text-dark" data-bs-toggle="dropdown">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-2" style="width:34px;height:34px;font-size:0.8rem;background:linear-gradient(135deg,#2a7a4a,#c9a84c);color:#fff;font-weight:600;">
                        {{ strtoupper(substr(current_user_name(), 0, 1)) }}
                    </div>
                    <span class="d-none d-md-inline small">{{ current_user_name() }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow">
                    <li><span class="dropdown-item-text small text-muted">{{ ucfirst(current_user_role()) }}</span></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="{{ route('change_password') }}"><i class="bi bi-key me-2"></i>Ubah Password</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item text-danger" href="{{ route('logout') }}" data-turbo="false"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Breadcrumb -->
    @if (isset($breadcrumb) && !empty($breadcrumb))
    <nav class="px-4 pt-3">
        <ol class="breadcrumb mb-0 small">
            @foreach ($breadcrumb as $i => $crumb)
                @if ($i === count($breadcrumb) - 1)
                    <li class="breadcrumb-item active">{{ $crumb['label'] }}</li>
                @else
                    <li class="breadcrumb-item"><a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a></li>
                @endif
            @endforeach
        </ol>
    </nav>
    @endif

    <!-- Content -->
    <div class="content-area">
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

        @yield('content')
    </div><!-- /.content-area -->

    <!-- Footer -->
    <footer class="text-center text-muted small py-3 mt-4 border-top">
        {{ get_setting('site_name', 'Lapak Pedagang Desa Pangkalan') }} &copy; {{ date('Y') }}
    </footer>
</div><!-- /.dashboard-content -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>
<script src="{{ asset('assets/js/chart-init.js') }}"></script>
<script src="{{ asset('assets/js/form-validation.js') }}"></script>
<script src="{{ asset('assets/js/image-preview.js') }}"></script>
@yield('scripts')
</body>
</html>
