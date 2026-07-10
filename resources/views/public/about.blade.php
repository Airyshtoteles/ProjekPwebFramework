@extends('layouts.public')

@section('content')
<!-- Page Header -->
<section class="py-5" style="background: linear-gradient(135deg, #1a5632, #0f3d22); margin-top: 56px;">
    <div class="container text-center text-white">
        <h1 class="fw-bold mb-2"><i class="bi bi-info-circle me-2"></i>Tentang Kami</h1>
        <p class="text-white-50 mb-0">Mengenal lebih dekat pengelolaan lapak pedagang Desa Pangkalan.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-5">
            <!-- About Content -->
            <div class="col-lg-7">
                <h2 class="fw-bold mb-3" style="color: #1a5632;">
                    <i class="bi bi-people me-2"></i>Karang Taruna Desa Pangkalan
                </h2>

                @if ($about_text)
                <div class="mb-4">
                    <p class="text-muted lead">{!! nl2br(e($about_text)) !!}</p>
                </div>
                @else
                <div class="mb-4">
                    <p class="text-muted lead">
                        Sistem Informasi Pengelolaan dan Promosi Lapak Pedagang Desa Pangkalan adalah platform digital yang dirancang
                        untuk membantu Karang Taruna dalam mengelola lapak-lapak pedagang yang berada di depan masjid desa.
                    </p>
                    <p class="text-muted">
                        Platform ini bertujuan untuk mempermudah pengelolaan slot lapak, pencatatan pembayaran retribusi,
                        serta menjadi media promosi bagi para pedagang di lingkungan desa kami.
                    </p>
                </div>
                @endif

                <!-- Features -->
                <h4 class="fw-bold mb-3" style="color: #1a5632;">Fitur Utama</h4>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0"
                                 style="width: 44px; height: 44px; background: rgba(26,86,50,0.1);">
                                <i class="bi bi-shop" style="color: #1a5632;"></i>
                            </div>
                            <div>
                                <h6 class="fw-semibold mb-1">Manajemen Pedagang</h6>
                                <p class="small text-muted mb-0">Pendaftaran dan pengelolaan data pedagang secara digital.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0"
                                 style="width: 44px; height: 44px; background: rgba(201,168,76,0.15);">
                                <i class="bi bi-grid-3x3-gap" style="color: #c9a84c;"></i>
                            </div>
                            <div>
                                <h6 class="fw-semibold mb-1">Pengelolaan Slot Lapak</h6>
                                <p class="small text-muted mb-0">Pengaturan dan pemantauan slot lapak secara transparan.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0"
                                 style="width: 44px; height: 44px; background: rgba(26,86,50,0.1);">
                                <i class="bi bi-cash-coin" style="color: #1a5632;"></i>
                            </div>
                            <div>
                                <h6 class="fw-semibold mb-1">Pencatatan Retribusi</h6>
                                <p class="small text-muted mb-0">Pembayaran retribusi tercatat rapi dan dapat dilacak.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0"
                                 style="width: 44px; height: 44px; background: rgba(201,168,76,0.15);">
                                <i class="bi bi-megaphone" style="color: #c9a84c;"></i>
                            </div>
                            <div>
                                <h6 class="fw-semibold mb-1">Promosi Digital</h6>
                                <p class="small text-muted mb-0">Platform promosi untuk memperkenalkan usaha pedagang.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- How it works -->
                <h4 class="fw-bold mb-3" style="color: #1a5632;">Cara Bergabung</h4>
                <div class="position-relative mb-4">
                    <div class="d-flex align-items-start mb-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0"
                             style="width: 36px; height: 36px; background: #1a5632; color: #fff; font-weight: bold; font-size: 14px;">1</div>
                        <div>
                            <h6 class="fw-semibold mb-1">Daftar Akun</h6>
                            <p class="small text-muted mb-0">Buat akun pedagang melalui halaman pendaftaran dengan mengisi data usaha Anda.</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start mb-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0"
                             style="width: 36px; height: 36px; background: #1a5632; color: #fff; font-weight: bold; font-size: 14px;">2</div>
                        <div>
                            <h6 class="fw-semibold mb-1">Tunggu Persetujuan</h6>
                            <p class="small text-muted mb-0">Tim Karang Taruna akan meninjau dan menyetujui pendaftaran Anda.</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start mb-3">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0"
                             style="width: 36px; height: 36px; background: #1a5632; color: #fff; font-weight: bold; font-size: 14px;">3</div>
                        <div>
                            <h6 class="fw-semibold mb-1">Kelola Profil & Slot</h6>
                            <p class="small text-muted mb-0">Setelah disetujui, lengkapi profil usaha dan dapatkan slot lapak Anda.</p>
                        </div>
                    </div>
                    <div class="d-flex align-items-start">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3 flex-shrink-0"
                             style="width: 36px; height: 36px; background: #c9a84c; color: #fff; font-weight: bold; font-size: 14px;">4</div>
                        <div>
                            <h6 class="fw-semibold mb-1">Mulai Berjualan!</h6>
                            <p class="small text-muted mb-0">Usaha Anda akan tampil di katalog publik dan bisa dihubungi via WhatsApp.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-5">
                <!-- Stats -->
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px; overflow: hidden;">
                    <div class="card-body p-4" style="background: linear-gradient(135deg, #1a5632, #0f3d22); color: #fff;">
                        <h5 class="fw-bold mb-4" style="color: #c9a84c;">
                            <i class="bi bi-bar-chart me-2"></i>Statistik Platform
                        </h5>
                        <div class="row g-3 text-center">
                            <div class="col-4">
                                <div class="fw-bold fs-3">{{ $total_pedagang }}</div>
                                <div class="small text-white-50">Pedagang Aktif</div>
                            </div>
                            <div class="col-4">
                                <div class="fw-bold fs-3">{{ $total_slot }}</div>
                                <div class="small text-white-50">Total Slot</div>
                            </div>
                            <div class="col-4">
                                <div class="fw-bold fs-3">{{ $total_kategori }}</div>
                                <div class="small text-white-50">Kategori</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Card -->
                <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-3" style="color: #1a5632;">
                            <i class="bi bi-telephone me-2"></i>Informasi Kontak
                        </h5>

                        @if ($contact_addr)
                        <div class="d-flex align-items-start mb-3">
                            <i class="bi bi-geo-alt-fill me-3 mt-1" style="color: #1a5632;"></i>
                            <div>
                                <small class="text-muted d-block">Alamat</small>
                                <span>{{ $contact_addr }}</span>
                            </div>
                        </div>
                        @endif

                        @if ($contact_email)
                        <div class="d-flex align-items-start mb-3">
                            <i class="bi bi-envelope-fill me-3 mt-1" style="color: #1a5632;"></i>
                            <div>
                                <small class="text-muted d-block">Email</small>
                                <span>{{ $contact_email }}</span>
                            </div>
                        </div>
                        @endif

                        @if ($contact_wa)
                        <div class="d-flex align-items-start mb-3">
                            <i class="bi bi-whatsapp me-3 mt-1" style="color: #25D366;"></i>
                            <div>
                                <small class="text-muted d-block">WhatsApp</small>
                                <span>{{ $contact_wa }}</span>
                            </div>
                        </div>
                        <a href="{{ whatsapp_link($contact_wa, 'Halo, saya ingin mengetahui informasi tentang lapak pedagang desa.') }}"
                           target="_blank" class="btn btn-success w-100 mt-2">
                            <i class="bi bi-whatsapp me-2"></i>Hubungi via WhatsApp
                        </a>
                        @endif
                    </div>
                </div>

                <!-- CTA Card -->
                <div class="card border-0 shadow-sm" style="border-radius: 12px; border: 2px solid #c9a84c !important;">
                    <div class="card-body p-4 text-center">
                        <i class="bi bi-shop-window display-4 d-block mb-3" style="color: #c9a84c;"></i>
                        <h5 class="fw-bold mb-2">Ingin Bergabung?</h5>
                        <p class="text-muted small mb-3">Daftarkan usaha Anda sekarang dan mulai berjualan di pasar desa kami.</p>
                        <a href="{{ route('register') }}" class="btn btn-primary-theme w-100">
                            <i class="bi bi-person-plus me-2"></i>Daftar Pedagang Baru
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
