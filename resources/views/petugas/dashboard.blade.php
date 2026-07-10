@extends('layouts.dashboard')

@section('content')
<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-xl-4 col-md-6">
        <div class="stat-card-dashboard border-primary">
            <div class="stat-icon-dashboard bg-primary-light">
                <i class="bi bi-people-fill"></i>
            </div>
            <div class="stat-info">
                <h3>{{ $pedagang_aktif }}</h3>
                <p>Pedagang Aktif</p>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6">
        <div class="stat-card-dashboard border-success">
            <div class="stat-icon-dashboard bg-success-light">
                <i class="bi bi-cash-coin"></i>
            </div>
            <div class="stat-info">
                <h3>{{ (int)$bayar_hari_ini->jml }} <small class="text-muted fs-6">({{ format_rupiah($bayar_hari_ini->total) }})</small></h3>
                <p>Pembayaran Hari Ini</p>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6">
        <div class="stat-card-dashboard border-warning">
            <div class="stat-icon-dashboard bg-warning text-dark">
                <i class="bi bi-hourglass-split"></i>
            </div>
            <div class="stat-info">
                <h3>{{ $pending_payment }}</h3>
                <p>Pembayaran Pending</p>
            </div>
        </div>
    </div>
</div>

<!-- CTA Button -->
<div class="row mb-4">
    <div class="col-12">
        <a href="{{ route('petugas.pembayaran.create') }}" class="btn btn-success btn-lg w-100 py-3 shadow-sm">
            <i class="bi bi-plus-circle-fill me-2"></i>Catat Pembayaran Baru
        </a>
    </div>
</div>

<div class="row g-3 mb-4">
    <!-- Recent Payments -->
    <div class="col-lg-8">
        <div class="dashboard-card">
            <div class="card-header">
                <h5><i class="bi bi-clock-history me-2"></i>Pembayaran Terbaru (oleh Anda)</h5>
                <a href="{{ route('petugas.pembayaran.index') }}" class="card-header-action">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Kode</th>
                                <th>Pedagang</th>
                                <th>Slot</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($recent_payments->isEmpty())
                            <tr><td colspan="6" class="text-center text-muted py-3">Belum ada pembayaran yang Anda catat.</td></tr>
                            @else
                            @foreach ($recent_payments as $pay)
                            <tr>
                                <td><a href="{{ route('petugas.pembayaran.show', $pay->id) }}" class="text-decoration-none"><small>{{ $pay->kode_pembayaran }}</small></a></td>
                                <td><small>{{ $pay->pedagang->nama_usaha ?? '-' }}</small></td>
                                <td><small>{{ $pay->slot->kode_slot ?? '-' }}</small></td>
                                <td><small>{{ format_rupiah($pay->jumlah_bayar) }}</small></td>
                                <td>{!! status_badge($pay->status) !!}</td>
                                <td><small class="text-muted">{{ format_tanggal($pay->tanggal_bayar) }}</small></td>
                            </tr>
                            @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Slot Overview -->
    <div class="col-lg-4">
        <div class="dashboard-card">
            <div class="card-header">
                <h5><i class="bi bi-grid-3x3-gap-fill me-2"></i>Ringkasan Slot</h5>
                <a href="{{ route('petugas.slot.index') }}" class="card-header-action">Kelola</a>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        Total Slot
                        <span class="badge bg-secondary rounded-pill">{{ $total_slot }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="text-success"><i class="bi bi-check-circle me-1"></i>Tersedia</span>
                        <span class="badge bg-success rounded-pill">{{ $slot_tersedia }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="text-danger"><i class="bi bi-x-circle me-1"></i>Terisi</span>
                        <span class="badge bg-danger rounded-pill">{{ $slot_terisi }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="text-warning"><i class="bi bi-bookmark me-1"></i>Dipesan</span>
                        <span class="badge bg-warning rounded-pill">{{ $slot_dipesan }}</span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="text-secondary"><i class="bi bi-tools me-1"></i>Perbaikan</span>
                        <span class="badge bg-secondary rounded-pill">{{ $slot_perbaikan }}</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
