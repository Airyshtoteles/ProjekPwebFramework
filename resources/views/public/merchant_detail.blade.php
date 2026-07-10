@extends('layouts.public')

@section('content')
<!-- Page Header -->
<section class="py-4" style="background: linear-gradient(135deg, #1a5632, #0f3d22); margin-top: 56px;">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('landing') }}" class="text-white-50 text-decoration-none">Beranda</a></li>
                <li class="breadcrumb-item"><a href="{{ route('catalog') }}" class="text-white-50 text-decoration-none">Pedagang</a></li>
                <li class="breadcrumb-item text-white active">{{ $pedagang->nama_usaha }}</li>
            </ol>
        </nav>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Left Column: Photo + Gallery -->
            <div class="col-lg-5">
                <!-- Main Photo -->
                <div class="card border-0 shadow-sm overflow-hidden mb-3" style="border-radius: var(--radius-lg, 12px);">
                    <img src="{{ $foto_utama }}" alt="{{ $pedagang->nama_usaha }}"
                         class="img-fluid" style="width: 100%; height: 350px; object-fit: cover;">
                </div>

                <!-- Gallery Grid -->
                @if ($gallery->isNotEmpty())
                <div class="row g-2">
                    @foreach ($gallery as $g)
                    <div class="col-4">
                        <a href="{{ get_upload_url($g->file_foto) }}" target="_blank">
                            <img src="{{ get_upload_url($g->file_foto) }}"
                                 alt="{{ $g->judul ?? 'Galeri' }}"
                                 class="img-fluid rounded shadow-sm"
                                 style="width: 100%; height: 100px; object-fit: cover; cursor: pointer;"
                                 loading="lazy">
                        </a>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>

            <!-- Right Column: Details -->
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm" style="border-radius: var(--radius-lg, 12px);">
                    <div class="card-body p-4">
                        <!-- Nama & Kategori -->
                        <div class="mb-3">
                            <span class="badge bg-accent text-dark mb-2">
                                <i class="bi bi-{{ $pedagang->kategori?->icon ?? 'tag' }} me-1"></i>
                                {{ $pedagang->kategori?->nama_kategori ?? 'Umum' }}
                            </span>
                            <h2 class="fw-bold mb-1">{{ $pedagang->nama_usaha }}</h2>
                            <p class="text-muted mb-0">
                                <i class="bi bi-person me-1"></i>{{ $pedagang->user?->nama_lengkap ?? '-' }}
                            </p>
                        </div>

                        <hr>

                        <!-- Deskripsi -->
                        @if ($pedagang->deskripsi_usaha)
                        <div class="mb-4">
                            <h5 class="fw-semibold"><i class="bi bi-card-text me-2"></i>Tentang Usaha</h5>
                            <p class="text-muted">{!! nl2br(e($pedagang->deskripsi_usaha)) !!}</p>
                        </div>
                        @endif

                        <!-- Info Grid -->
                        <div class="row g-3 mb-4">
                            @if ($pedagang->jam_buka)
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                                         style="width: 40px; height: 40px; background: rgba(26,86,50,0.1);">
                                        <i class="bi bi-clock" style="color: #1a5632;"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block">Jam Buka</small>
                                        <strong>{{ $pedagang->jam_buka }}</strong>
                                    </div>
                                </div>
                            </div>
                            @endif

                            @if ($pedagang->hari_operasi)
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                                         style="width: 40px; height: 40px; background: rgba(26,86,50,0.1);">
                                        <i class="bi bi-calendar3" style="color: #1a5632;"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block">Hari Operasi</small>
                                        <strong>{{ $pedagang->hari_operasi }}</strong>
                                    </div>
                                </div>
                            </div>
                            @endif

                            @if ($slot)
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                                         style="width: 40px; height: 40px; background: rgba(201,168,76,0.15);">
                                        <i class="bi bi-geo-alt" style="color: #c9a84c;"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block">Slot Lapak</small>
                                        <strong>{{ $slot->kode_slot }}</strong>
                                        @if ($slot->lokasi_deskripsi)
                                            <small class="text-muted d-block">{{ $slot->lokasi_deskripsi }}</small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endif

                            @if ($pedagang->tanggal_bergabung)
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3"
                                         style="width: 40px; height: 40px; background: rgba(26,86,50,0.1);">
                                        <i class="bi bi-calendar-check" style="color: #1a5632;"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block">Bergabung Sejak</small>
                                        <strong>{{ format_tanggal($pedagang->tanggal_bergabung, 'd M Y') }}</strong>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>

                        <!-- Alamat -->
                        @if ($pedagang->alamat)
                        <div class="mb-4">
                            <h6 class="fw-semibold"><i class="bi bi-pin-map me-2"></i>Alamat</h6>
                            <p class="text-muted mb-0">{{ $pedagang->alamat }}</p>
                        </div>
                        @endif

                        <!-- WhatsApp CTA -->
                        @if (!empty($pedagang->no_whatsapp))
                        <div class="d-grid gap-2 d-sm-flex">
                            <a href="{{ whatsapp_link($pedagang->no_whatsapp, 'Halo, saya tertarik dengan usaha ' . $pedagang->nama_usaha . '. Bisakah saya mendapat informasi lebih lanjut?') }}"
                               target="_blank" class="btn btn-success btn-lg">
                                <i class="bi bi-whatsapp me-2"></i>Hubungi via WhatsApp
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Back Button -->
        <div class="mt-4">
            <a href="{{ route('catalog') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Pedagang
            </a>
        </div>
    </div>
</section>
@endsection
