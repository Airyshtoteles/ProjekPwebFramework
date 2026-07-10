@extends('layouts.public')

@section('content')
<!-- Page Header -->
<section class="py-5" style="background: linear-gradient(135deg, #1a5632, #0f3d22); margin-top: 56px;">
    <div class="container text-center text-white">
        <h1 class="fw-bold mb-2"><i class="bi bi-grid-3x3-gap me-2"></i>Peta Slot Lapak</h1>
        <p class="text-white-50 mb-0">Lihat ketersediaan dan informasi slot lapak di pasar desa kami.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">

        <!-- Summary Cards -->
        <div class="row g-3 mb-4">
            @php
            $slot_info = [
                'tersedia'  => ['icon' => 'bi-check-circle-fill', 'color' => '#28a745', 'bg' => 'rgba(40,167,69,0.1)',   'label' => 'Tersedia'],
                'terisi'    => ['icon' => 'bi-x-circle-fill',     'color' => '#dc3545', 'bg' => 'rgba(220,53,69,0.1)',   'label' => 'Terisi'],
                'dipesan'   => ['icon' => 'bi-clock-fill',        'color' => '#ffc107', 'bg' => 'rgba(255,193,7,0.15)',  'label' => 'Dipesan'],
                'perbaikan' => ['icon' => 'bi-wrench-adjustable', 'color' => '#6c757d', 'bg' => 'rgba(108,117,125,0.1)', 'label' => 'Perbaikan'],
            ];
            @endphp
            @foreach ($slot_info as $status_key => $info)
                @php
                $count = $summary[$status_key] ?? 0;
                @endphp
                <div class="col-lg-3 col-md-3 col-sm-6">
                    <div class="rounded-3 p-3 text-center shadow-sm" style="background-color: {{ $info['bg'] }}; border: 2px solid {{ $info['color'] }};">
                        <i class="bi {{ $info['icon'] }} fs-3" style="color: {{ $info['color'] }};"></i>
                        <div class="fw-bold fs-4 mt-1" style="color: {{ $info['color'] }};">{{ $count }}</div>
                        <div class="small text-muted fw-semibold">{{ $info['label'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>

        <p class="text-center text-muted mb-4">
            <i class="bi bi-info-circle me-1"></i>
            <strong>{{ $summary['tersedia'] }}</strong> slot tersedia dari <strong>{{ $total_slot }}</strong> total slot.
        </p>

        <!-- Slot Grid -->
        @if ($slots->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-grid display-4 text-muted"></i>
            <h5 class="mt-3 text-muted">Belum Ada Slot</h5>
            <p class="text-muted">Data slot lapak belum tersedia saat ini.</p>
        </div>
        @else
        <div class="row g-3">
            @php
            $status_colors = [
                'tersedia'  => ['border' => '#28a745', 'bg' => 'rgba(40,167,69,0.08)',   'text' => '#28a745'],
                'terisi'    => ['border' => '#dc3545', 'bg' => 'rgba(220,53,69,0.08)',   'text' => '#dc3545'],
                'dipesan'   => ['border' => '#ffc107', 'bg' => 'rgba(255,193,7,0.1)',    'text' => '#856404'],
                'perbaikan' => ['border' => '#6c757d', 'bg' => 'rgba(108,117,125,0.08)', 'text' => '#6c757d'],
            ];
            @endphp
            @foreach ($slots as $s)
                @php
                $sc = $status_colors[$s->status] ?? $status_colors['perbaikan'];
                @endphp
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="card h-100 border-0 shadow-sm" style="border-left: 4px solid {{ $sc['border'] }} !important; border-radius: 8px;">
                        <div class="card-body p-3">
                            <!-- Slot Header -->
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="fw-bold mb-0" style="color: {{ $sc['text'] }};">{{ $s->kode_slot }}</h5>
                                {!! status_badge($s->status) !!}
                            </div>

                            <!-- Slot Details -->
                            @if ($s->lokasi_deskripsi)
                            <p class="small text-muted mb-1">
                                <i class="bi bi-pin-map me-1"></i>{{ $s->lokasi_deskripsi }}
                            </p>
                            @endif

                            @if ($s->ukuran)
                            <p class="small text-muted mb-1">
                                <i class="bi bi-rulers me-1"></i>{{ $s->ukuran }}
                            </p>
                            @endif

                            <p class="small fw-semibold mb-2" style="color: #1a5632;">
                                <i class="bi bi-cash me-1"></i>{{ format_rupiah($s->harga_harian) }}/hari
                            </p>

                            @if ($s->fasilitas)
                            <p class="small text-muted mb-2">
                                <i class="bi bi-gear me-1"></i>{{ truncate($s->fasilitas, 50) }}
                            </p>
                            @endif

                            <!-- Pedagang Info (if occupied) -->
                            @if ($s->status === 'terisi' && $s->pedagang)
                            <hr class="my-2">
                            <div class="d-flex align-items-center">
                                @if ($s->pedagang->foto_usaha)
                                <img src="{{ get_upload_url($s->pedagang->foto_usaha) }}" class="rounded-circle me-2"
                                     style="width: 32px; height: 32px; object-fit: cover;" alt="">
                                @else
                                <div class="rounded-circle me-2 d-flex align-items-center justify-content-center"
                                     style="width: 32px; height: 32px; background: rgba(26,86,50,0.1);">
                                    <i class="bi bi-shop" style="color: #1a5632; font-size: 14px;"></i>
                                </div>
                                @endif
                                <div class="flex-grow-1">
                                    <div class="small fw-semibold">{{ $s->pedagang->nama_usaha }}</div>
                                    @if ($s->pedagang->kategori)
                                    <div class="small text-muted">{{ $s->pedagang->kategori->nama_kategori }}</div>
                                    @endif
                                </div>
                            </div>
                            <div class="mt-2 d-flex gap-1">
                                <a href="{{ route('merchant_detail', ['id' => $s->pedagang_id]) }}"
                                   class="btn btn-sm btn-outline-primary flex-fill">
                                    <i class="bi bi-eye me-1"></i>Detail
                                </a>
                                @if ($s->pedagang->no_whatsapp)
                                <a href="{{ whatsapp_link($s->pedagang->no_whatsapp, 'Halo, saya tertarik dengan usaha ' . $s->pedagang->nama_usaha) }}"
                                   target="_blank" class="btn btn-sm btn-success">
                                    <i class="bi bi-whatsapp"></i>
                                </a>
                                @endif
                            </div>
                            @elseif ($s->status === 'tersedia')
                            <hr class="my-2">
                            <p class="small text-success mb-0 text-center">
                                <i class="bi bi-check-circle me-1"></i>Slot ini tersedia
                            </p>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        @endif

        <!-- CTA -->
        <div class="text-center mt-5">
            <div class="card border-0 shadow d-inline-block" style="background: linear-gradient(135deg, #1a5632, #0f3d22); max-width: 500px; border-radius: 12px;">
                <div class="card-body p-4 text-white text-center">
                    <h5 class="fw-bold mb-2" style="color: #c9a84c;">
                        <i class="bi bi-shop me-2"></i>Tertarik Berjualan?
                    </h5>
                    <p class="text-white-50 mb-3 small">Daftarkan diri Anda dan ajukan slot lapak sekarang.</p>
                    <a href="{{ route('register') }}" class="btn btn-accent">
                        <i class="bi bi-person-plus me-2"></i>Daftar Sekarang
                    </a>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
