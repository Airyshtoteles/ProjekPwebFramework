@extends('layouts.public')

@section('content')
<!-- ============================================================
     HERO SECTION
     ============================================================ -->
<section class="hero-section landing-hero" id="hero" style="{{ $hero_bg_style }}">
    <div class="hero-decoration"></div>
    <div class="hero-content">
        <h1>{{ $hero_title }}</h1>
        <p class="hero-subtitle">{{ $hero_subtitle }}</p>
        <div class="d-flex flex-wrap justify-content-center gap-2">
            <a href="{{ route('catalog') }}" class="btn btn-hero-primary">
                <i class="bi bi-shop-window me-2"></i>Lihat Pedagang
            </a>
            <a href="{{ route('slot_map') }}" class="btn btn-hero-secondary">
                <i class="bi bi-grid-3x3-gap me-2"></i>Lihat Slot Lapak
            </a>
        </div>
    </div>
</section>

<!-- ============================================================
     STATS SECTION
     ============================================================ -->
<section class="stats-section" id="statistik">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-md-4 col-sm-6">
                <div class="stat-card fade-in-up">
                    <div class="stat-icon">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div class="stat-number">{{ $total_pedagang }}</div>
                    <div class="stat-label">Pedagang Aktif</div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="stat-card fade-in-up delay-1">
                    <div class="stat-icon">
                        <i class="bi bi-grid-fill"></i>
                    </div>
                    <div class="stat-number">{{ $total_slot_tersedia }}</div>
                    <div class="stat-label">Slot Tersedia</div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="stat-card fade-in-up delay-2">
                    <div class="stat-icon">
                        <i class="bi bi-tags-fill"></i>
                    </div>
                    <div class="stat-number">{{ $total_kategori }}</div>
                    <div class="stat-label">Total Kategori</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     ANNOUNCEMENTS SECTION
     ============================================================ -->
@if ($pengumuman_list->isNotEmpty())
<section class="py-4">
    <div class="container">
        @php
        $tipe_colors = [
            'info'    => 'info',
            'penting' => 'danger',
            'umum'    => 'primary',
            'promo'   => 'success',
        ];
        @endphp
        @foreach ($pengumuman_list as $peng)
            @php
            $alert_class = $tipe_colors[$peng->tipe] ?? 'secondary';
            @endphp
            <div class="alert alert-{{ $alert_class }} d-flex align-items-start shadow-sm mb-3" role="alert">
                <i class="bi bi-megaphone-fill me-3 mt-1 fs-5"></i>
                <div>
                    <h6 class="alert-heading fw-bold mb-1">{{ $peng->judul }}</h6>
                    <p class="mb-0 small">{{ truncate($peng->isi, 200) }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>
@endif

<!-- ============================================================
     CATEGORIES SECTION
     ============================================================ -->
<section class="category-section" id="kategori">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title section-title-center">Kategori Dagangan</h2>
            <p class="section-subtitle section-subtitle-center">Temukan berbagai jenis dagangan yang tersedia di pasar desa kami.</p>
        </div>

        @if ($kategori_list->isEmpty())
            <div class="empty-state">
                <i class="bi bi-tags"></i>
                <h5>Belum Ada Kategori</h5>
                <p>Kategori dagangan belum tersedia saat ini.</p>
            </div>
        @else
        <div class="row g-4 justify-content-center">
            @foreach ($kategori_list as $idx => $kat)
            <div class="col-lg-3 col-md-4 col-sm-6">
                <a href="{{ route('catalog', ['kategori' => $kat->id]) }}" class="text-decoration-none">
                    <div class="category-card fade-in-up delay-{{ min($idx + 1, 5) }}">
                        <div class="category-icon">
                            <i class="bi bi-{{ $kat->icon ?: 'bag' }}"></i>
                        </div>
                        <div class="category-name">{{ $kat->nama_kategori }}</div>
                        <div class="category-count">{{ $kat->jumlah_pedagang }} Pedagang</div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</section>

<!-- ============================================================
     FEATURED MERCHANTS SECTION
     ============================================================ -->
<section class="merchant-section" id="pedagang">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title section-title-center">Pedagang Terbaru</h2>
            <p class="section-subtitle section-subtitle-center">Pedagang yang baru bergabung di platform kami.</p>
        </div>

        @if ($pedagang_unggulan->isEmpty())
            <div class="empty-state">
                <i class="bi bi-shop"></i>
                <h5>Belum Ada Pedagang</h5>
                <p>Belum ada pedagang yang terdaftar saat ini.</p>
            </div>
        @else
        <div class="row g-4">
            @foreach ($pedagang_unggulan as $idx => $pdg)
            <div class="col-lg-4 col-md-6">
                <div class="card merchant-card fade-in-up delay-{{ min($idx + 1, 5) }}">
                    <div class="merchant-img-wrapper">
                        @php
                        $foto_url = $pdg->foto_usaha
                            ? get_upload_url($pdg->foto_usaha)
                            : asset('assets/img/placeholder-shop.png');
                        @endphp
                        <img src="{{ $foto_url }}" alt="{{ $pdg->nama_usaha }}" loading="lazy">
                        <span class="merchant-badge bg-accent text-dark">
                            {{ $pdg->kategori?->nama_kategori ?? 'Umum' }}
                        </span>
                    </div>
                    <div class="merchant-body">
                        <h5 class="merchant-name">{{ $pdg->nama_usaha }}</h5>
                        <div class="merchant-category">
                            <i class="bi bi-tag me-1"></i>{{ $pdg->kategori?->nama_kategori ?? 'Umum' }}
                        </div>
                        <p class="merchant-description">{{ truncate($pdg->deskripsi_usaha ?? '', 100) }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('merchant_detail', ['id' => $pdg->id]) }}" class="btn btn-sm btn-outline-primary-theme">
                                <i class="bi bi-eye me-1"></i>Lihat Detail
                            </a>
                            @if (!empty($pdg->no_whatsapp))
                            <a href="{{ whatsapp_link($pdg->no_whatsapp, 'Halo, saya tertarik dengan usaha ' . $pdg->nama_usaha) }}"
                               target="_blank" class="btn btn-sm btn-success">
                                <i class="bi bi-whatsapp me-1"></i>WhatsApp
                            </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('catalog') }}" class="btn btn-primary-theme btn-lg">
                <i class="bi bi-grid me-2"></i>Lihat Semua Pedagang
            </a>
        </div>
        @endif
    </div>
</section>

<!-- ============================================================
     SLOT STATUS SECTION
     ============================================================ -->
<section class="slot-section" id="slot">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title section-title-center">Status Slot Lapak</h2>
            <p class="section-subtitle section-subtitle-center">Informasi ketersediaan slot lapak di pasar desa.</p>
        </div>

        <!-- Legend -->
        <div class="slot-legend justify-content-center mb-4">
            <div class="slot-legend-item">
                <div class="slot-legend-dot" style="background-color: var(--slot-available);"></div>
                <span>Tersedia</span>
            </div>
            <div class="slot-legend-item">
                <div class="slot-legend-dot" style="background-color: var(--slot-occupied);"></div>
                <span>Terisi</span>
            </div>
            <div class="slot-legend-item">
                <div class="slot-legend-dot" style="background-color: var(--slot-reserved);"></div>
                <span>Dipesan</span>
            </div>
            <div class="slot-legend-item">
                <div class="slot-legend-dot" style="background-color: var(--slot-maintenance);"></div>
                <span>Perbaikan</span>
            </div>
        </div>

        <!-- Summary Cards -->
        <div class="row g-3 justify-content-center mb-4">
            @php
            $slot_info = [
                'tersedia'  => ['icon' => 'bi-check-circle-fill', 'color' => '#28a745', 'bg' => 'rgba(40,167,69,0.1)', 'label' => 'Tersedia'],
                'terisi'    => ['icon' => 'bi-x-circle-fill',     'color' => '#dc3545', 'bg' => 'rgba(220,53,69,0.1)', 'label' => 'Terisi'],
                'dipesan'   => ['icon' => 'bi-clock-fill',        'color' => '#ffc107', 'bg' => 'rgba(255,193,7,0.15)', 'label' => 'Dipesan'],
                'perbaikan' => ['icon' => 'bi-wrench-adjustable', 'color' => '#6c757d', 'bg' => 'rgba(108,117,125,0.1)', 'label' => 'Perbaikan'],
            ];
            @endphp
            @foreach ($slot_info as $status_key => $info)
                @php
                $count = $slot_summary[$status_key] ?? 0;
                @endphp
                <div class="col-lg-3 col-md-3 col-sm-6">
                    <div class="rounded-3 p-3 text-center" style="background-color: {{ $info['bg'] }}; border: 2px solid {{ $info['color'] }};">
                        <i class="bi {{ $info['icon'] }} fs-3" style="color: {{ $info['color'] }};"></i>
                        <div class="fw-bold fs-4 mt-1" style="color: {{ $info['color'] }};">{{ $count }}</div>
                        <div class="small text-muted fw-semibold">{{ $info['label'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>

        <p class="text-center text-muted">
            <i class="bi bi-info-circle me-1"></i>
            <strong>{{ $slot_summary['tersedia'] ?? 0 }}</strong> slot tersedia dari <strong>{{ $total_slot }}</strong> total slot.
        </p>

        <div class="text-center mt-3">
            <a href="{{ route('slot_map') }}" class="btn btn-outline-primary-theme">
                <i class="bi bi-grid-3x3-gap me-2"></i>Lihat Peta Slot Lengkap
            </a>
        </div>
    </div>
</section>

<!-- ============================================================
     ABOUT SECTION
     ============================================================ -->
@if ($about_text)
<section class="about-section" id="tentang">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6 fade-in-left">
                <h2 class="section-title">Tentang Kami</h2>
                <p class="section-subtitle">Mengenal lebih dekat platform lapak pedagang desa.</p>
                <div class="about-text">
                    <p>{!! nl2br(e($about_text)) !!}</p>
                </div>
                <ul class="about-features">
                    <li>
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Pendaftaran pedagang mudah dan cepat</span>
                    </li>
                    <li>
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Manajemen slot lapak yang transparan</span>
                    </li>
                    <li>
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Pembayaran retribusi tercatat rapi</span>
                    </li>
                    <li>
                        <i class="bi bi-check-circle-fill"></i>
                        <span>Promosi usaha melalui platform digital</span>
                    </li>
                </ul>
            </div>
            <div class="col-lg-6 fade-in-right">
                <div class="card border-0 shadow-lg overflow-hidden" style="border-radius: var(--radius-xl);">
                    <div class="card-body p-4" style="background: linear-gradient(135deg, #1a5632 0%, #0f3d22 100%); color: #fff;">
                        <h4 class="fw-bold mb-3" style="color: #c9a84c;">
                            <i class="bi bi-info-circle me-2"></i>Informasi Kontak
                        </h4>
                        @if ($contact_addr)
                        <div class="d-flex align-items-start mb-3">
                            <i class="bi bi-geo-alt-fill me-3 mt-1" style="color: #c9a84c;"></i>
                            <div>
                                <div class="fw-semibold small text-white-50">Alamat</div>
                                <div>{{ $contact_addr }}</div>
                            </div>
                        </div>
                        @endif
                        @if ($contact_email)
                        <div class="d-flex align-items-start mb-3">
                            <i class="bi bi-envelope-fill me-3 mt-1" style="color: #c9a84c;"></i>
                            <div>
                                <div class="fw-semibold small text-white-50">Email</div>
                                <div>{{ $contact_email }}</div>
                            </div>
                        </div>
                        @endif
                        @if ($contact_wa)
                        <div class="d-flex align-items-start mb-3">
                            <i class="bi bi-whatsapp me-3 mt-1" style="color: #c9a84c;"></i>
                            <div>
                                <div class="fw-semibold small text-white-50">WhatsApp</div>
                                <div>{{ $contact_wa }}</div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<!-- ============================================================
     CONTACT SECTION
     ============================================================ -->
<section class="contact-section" id="kontak-info">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title section-title-center">Hubungi Kami</h2>
            <p class="section-subtitle section-subtitle-center">Tertarik bergabung atau punya pertanyaan? Hubungi kami melalui kontak berikut.</p>
        </div>

        <div class="row g-4 justify-content-center">
            @if ($contact_wa)
            <div class="col-lg-4 col-md-6">
                <div class="contact-card fade-in-up">
                    <div class="contact-icon">
                        <i class="bi bi-whatsapp"></i>
                    </div>
                    <h5>WhatsApp</h5>
                    <p>{{ $contact_wa }}</p>
                    <a href="{{ whatsapp_link($contact_wa, 'Halo, saya ingin bertanya tentang lapak pedagang desa.') }}"
                       target="_blank" class="btn btn-success btn-sm mt-2">
                        <i class="bi bi-whatsapp me-1"></i>Chat Sekarang
                    </a>
                </div>
            </div>
            @endif

            @if ($contact_email)
            <div class="col-lg-4 col-md-6">
                <div class="contact-card fade-in-up delay-1">
                    <div class="contact-icon">
                        <i class="bi bi-envelope"></i>
                    </div>
                    <h5>Email</h5>
                    <p><a href="mailto:{{ $contact_email }}">{{ $contact_email }}</a></p>
                </div>
            </div>
            @endif

            @if ($contact_addr)
            <div class="col-lg-4 col-md-6">
                <div class="contact-card fade-in-up delay-2">
                    <div class="contact-icon">
                        <i class="bi bi-geo-alt"></i>
                    </div>
                    <h5>Alamat</h5>
                    <p>{{ $contact_addr }}</p>
                </div>
            </div>
            @endif
        </div>

        <!-- CTA for new merchants -->
        <div class="text-center mt-5 fade-in-up">
            <div class="card border-0 shadow-lg d-inline-block" style="background: linear-gradient(135deg, #1a5632, #0f3d22); max-width: 600px; border-radius: var(--radius-xl);">
                <div class="card-body p-4 text-white text-center">
                    <h4 class="fw-bold mb-2" style="color: #c9a84c;">
                        <i class="bi bi-shop me-2"></i>Ingin Bergabung?
                    </h4>
                    <p class="text-white-50 mb-3">Daftarkan usaha Anda dan mulai berjualan di pasar desa kami.</p>
                    <a href="{{ route('register') }}" class="btn btn-accent btn-lg">
                        <i class="bi bi-person-plus me-2"></i>Daftar Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
