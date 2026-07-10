@extends('layouts.dashboard')

@section('content')
<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card-dashboard border-primary">
            <div class="stat-icon-dashboard bg-primary text-white"><i class="bi bi-pin-map"></i></div>
            <div class="stat-info">
                <h3>{{ $slot ? $slot->kode_slot : '-' }}</h3>
                <p>Slot Lapak</p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card-dashboard {{ $current_payment ? 'border-success' : 'border-warning' }}">
            <div class="stat-icon-dashboard {{ $current_payment ? 'bg-success-light' : 'bg-warning text-dark' }}"><i class="bi bi-receipt"></i></div>
            <div class="stat-info">
                <h3>{{ $current_payment ? 'Lunas' : 'Belum Bayar' }}</h3>
                <p>Status Pembayaran</p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card-dashboard border-info">
            <div class="stat-icon-dashboard bg-info text-white"><i class="bi bi-images"></i></div>
            <div class="stat-info">
                <h3>{{ $gallery_count }}</h3>
                <p>Foto Galeri</p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card-dashboard border-success">
            <div class="stat-icon-dashboard bg-success-light"><i class="bi bi-cash-coin"></i></div>
            <div class="stat-info">
                <h3>{{ format_rupiah($total_paid_year) }}</h3>
                <p>Total Bayar ({{ date('Y') }})</p>
            </div>
        </div>
    </div>
</div>

<!-- Kelengkapan Profil -->
<div class="row g-3 mb-4">
    <div class="col-lg-4">
        <div class="dashboard-card h-100">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-shop me-2"></i>Profil Usaha</h6></div>
            <div class="card-body text-center">
                @if ($pedagang->foto_usaha)
                    <img src="{{ get_upload_url($pedagang->foto_usaha) }}" class="rounded-circle mb-3" style="width:100px;height:100px;object-fit:cover;" alt="Foto Usaha">
                @else
                    <div class="rounded-circle bg-light mx-auto mb-3 d-flex align-items-center justify-content-center" style="width:100px;height:100px;">
                        <i class="bi bi-shop fs-1 text-muted"></i>
                    </div>
                @endif
                <h6 class="mb-1">{{ $pedagang->nama_usaha }}</h6>
                <small class="text-muted">{{ $pedagang->kategori->nama_kategori ?? 'Tanpa Kategori' }}</small>
                <div class="mt-3">
                    <div class="d-flex justify-content-between mb-1">
                        <small>Kelengkapan Profil</small>
                        <small class="fw-semibold">{{ $completeness_pct }}%</small>
                    </div>
                    <div class="progress" style="height:8px;">
                        <div class="progress-bar bg-{{ $completeness_pct >= 80 ? 'success' : ($completeness_pct >= 50 ? 'warning' : 'danger') }}" style="width:{{ $completeness_pct }}%;"></div>
                    </div>
                </div>
                <a href="{{ route('pedagang.profil.index') }}" class="btn btn-outline-primary btn-sm mt-3 w-100"><i class="bi bi-pencil me-1"></i>Edit Profil</a>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <!-- Info Slot -->
        <div class="dashboard-card mb-3">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-pin-map me-2"></i>Info Slot Lapak</h6></div>
            <div class="card-body">
                @if ($slot)
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-1 small"><span class="text-muted">Kode Slot:</span> <strong>{{ $slot->kode_slot }}</strong></p>
                        <p class="mb-1 small"><span class="text-muted">Lokasi:</span> {{ $slot->lokasi_deskripsi ?? '-' }}</p>
                        <p class="mb-0 small"><span class="text-muted">Ukuran:</span> {{ $slot->ukuran ?? '-' }}</p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1 small"><span class="text-muted">Harga Harian:</span> <strong>{{ format_rupiah($slot->harga_harian) }}</strong></p>
                        <p class="mb-0 small"><span class="text-muted">Status:</span> {!! status_badge($slot->status) !!}</p>
                    </div>
                </div>
                @else
                <div class="text-center text-muted py-3">
                    <i class="bi bi-exclamation-circle me-2"></i>Belum ada slot yang ditugaskan. Hubungi petugas.
                </div>
                @endif
            </div>
        </div>

        <!-- Riwayat Pembayaran -->
        <div class="dashboard-card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="bi bi-receipt me-2"></i>Riwayat Pembayaran</h6>
                <a href="{{ route('pedagang.pembayaran.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="table-light">
                            <tr><th>Kode</th><th>Tanggal</th><th>Jumlah</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($recent_payments as $p)
                            <tr>
                                <td class="small">{{ $p->kode_pembayaran }}</td>
                                <td class="small">{{ format_tanggal($p->tanggal_bayar) }}</td>
                                <td class="small">{{ format_rupiah($p->jumlah_bayar) }}</td>
                                <td>{!! status_badge($p->status) !!}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center text-muted py-3 small">Belum ada riwayat pembayaran.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Galeri Preview -->
@if ($gallery->count() > 0)
<div class="dashboard-card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h6 class="mb-0"><i class="bi bi-images me-2"></i>Galeri Foto</h6>
        <a href="{{ route('pedagang.galeri.index') }}" class="btn btn-sm btn-outline-primary">Kelola Galeri</a>
    </div>
    <div class="card-body">
        <div class="row g-2">
            @foreach ($gallery as $foto)
            <div class="col-4 col-md-2">
                <img src="{{ get_upload_url($foto->file_foto) }}" class="img-fluid rounded" style="height:80px;width:100%;object-fit:cover;" alt="Galeri">
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif
@endsection
