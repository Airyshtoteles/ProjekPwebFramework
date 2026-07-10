@extends('layouts.public')

@section('content')
<!-- Page Header -->
<section class="py-5" style="background: linear-gradient(135deg, #1a5632, #0f3d22); margin-top: 56px;">
    <div class="container text-center text-white">
        <h1 class="fw-bold mb-2"><i class="bi bi-shop-window me-2"></i>Daftar Pedagang</h1>
        <p class="text-white-50 mb-0">Temukan pedagang dan usaha yang tersedia di pasar desa kami.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">

        <!-- Flash Message -->
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <div>{!! session('error') !!}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <div>{!! session('success') !!}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Search & Filter Form -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: var(--radius-lg);">
            <div class="card-body p-4">
                <form method="GET" action="{{ route('catalog') }}" class="row g-3 align-items-end">
                    <div class="col-lg-5 col-md-5">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-search me-1"></i>Cari Pedagang
                        </label>
                        <input type="text" name="search" class="form-control" placeholder="Ketik nama usaha..."
                               value="{{ $search }}">
                    </div>

                    <div class="col-lg-4 col-md-4">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-funnel me-1"></i>Kategori
                        </label>
                        <select name="kategori" class="form-select">
                            <option value="0">Semua Kategori</option>
                            @foreach ($kategori_list as $kat)
                                <option value="{{ $kat->id }}" {{ $kategori === (int)$kat->id ? 'selected' : '' }}>
                                    {{ $kat->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-3">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary-theme flex-fill">
                                <i class="bi bi-search me-1"></i>Cari
                            </button>
                            <a href="{{ route('catalog') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Results Info -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <p class="text-muted mb-0">
                Menampilkan <strong>{{ $pedagang_list->count() }}</strong> dari <strong>{{ $total_records }}</strong> pedagang
                @if ($search !== '')
                    untuk pencarian "<strong>{{ $search }}</strong>"
                @endif
            </p>
        </div>

        <!-- Merchant Grid -->
        @if ($pedagang_list->isEmpty())
            <div class="empty-state py-5">
                <i class="bi bi-search display-4"></i>
                <h5 class="mt-3">Pedagang Tidak Ditemukan</h5>
                <p>Tidak ada pedagang yang sesuai dengan pencarian Anda. Coba ubah kata kunci atau filter.</p>
                <a href="{{ route('catalog') }}" class="btn btn-primary-theme mt-2">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Reset Pencarian
                </a>
            </div>
        @else
        <div class="row g-4">
            @foreach ($pedagang_list as $pdg)
            <div class="col-lg-4 col-md-6 col-sm-12">
                <div class="card merchant-card h-100">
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
                    <div class="merchant-body d-flex flex-column">
                        <h5 class="merchant-name">{{ $pdg->nama_usaha }}</h5>
                        <div class="merchant-category">
                            <i class="bi bi-tag me-1"></i>{{ $pdg->kategori?->nama_kategori ?? 'Umum' }}
                        </div>
                        <p class="merchant-description flex-grow-1">
                            {{ truncate($pdg->deskripsi_usaha ?? '', 120) }}
                        </p>
                        <div class="merchant-meta mb-3">
                            @if (!empty($pdg->jam_buka))
                                <span><i class="bi bi-clock"></i>{{ $pdg->jam_buka }}</span>
                            @endif
                            @if (!empty($pdg->hari_operasi))
                                <span><i class="bi bi-calendar3"></i>{{ truncate($pdg->hari_operasi, 20) }}</span>
                            @endif
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <a href="{{ route('merchant_detail', ['id' => $pdg->id]) }}"
                               class="btn btn-sm btn-outline-primary-theme">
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

        <!-- Pagination -->
        <div class="mt-5">
            @if ($pagination['total_pages'] > 1)
            <nav>
                <ul class="pagination justify-content-center">
                    <li class="page-item {{ !$pagination['has_prev'] ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ route('catalog', array_merge($queryParams, ['hal' => $pagination['current_page'] - 1])) }}">&laquo;</a>
                    </li>
                    @php
                    $start = max(1, $pagination['current_page'] - 2);
                    $end   = min($pagination['total_pages'], $pagination['current_page'] + 2);
                    @endphp

                    @if ($start > 1)
                        <li class="page-item"><a class="page-link" href="{{ route('catalog', array_merge($queryParams, ['hal' => 1])) }}">1</a></li>
                        @if ($start > 2)
                            <li class="page-item disabled"><span class="page-link">...</span></li>
                        @endif
                    @endif

                    @for ($i = $start; $i <= $end; $i++)
                        <li class="page-item {{ $i === $pagination['current_page'] ? 'active' : '' }}">
                            <a class="page-link" href="{{ route('catalog', array_merge($queryParams, ['hal' => $i])) }}">{{ $i }}</a>
                        </li>
                    @endfor

                    @if ($end < $pagination['total_pages'])
                        @if ($end < $pagination['total_pages'] - 1)
                            <li class="page-item disabled"><span class="page-link">...</span></li>
                        @endif
                        <li class="page-item"><a class="page-link" href="{{ route('catalog', array_merge($queryParams, ['hal' => $pagination['total_pages']])) }}">{{ $pagination['total_pages'] }}</a></li>
                    @endif

                    <li class="page-item {{ !$pagination['has_next'] ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ route('catalog', array_merge($queryParams, ['hal' => $pagination['current_page'] + 1])) }}">&raquo;</a>
                    </li>
                </ul>
            </nav>
            @endif
        </div>
        @endif

    </div>
</section>
@endsection
