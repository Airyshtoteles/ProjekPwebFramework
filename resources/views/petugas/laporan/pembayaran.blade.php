@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-file-earmark-text me-2"></i>Laporan Pembayaran</h4>
    <form action="{{ route('petugas.laporan.export') }}" method="POST" class="d-inline">
        @csrf
        <input type="hidden" name="date_from" value="{{ $date_from }}">
        <input type="hidden" name="date_to" value="{{ $date_to }}">
        <button type="submit" class="btn btn-success btn-sm"><i class="bi bi-download me-1"></i>Export CSV</button>
    </form>
</div>

<!-- Filter -->
<div class="dashboard-card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small">Dari</label>
                <input type="date" name="date_from" class="form-control" value="{{ $date_from }}">
            </div>
            <div class="col-md-4">
                <label class="form-label small">Sampai</label>
                <input type="date" name="date_to" class="form-control" value="{{ $date_to }}">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary me-1"><i class="bi bi-search me-1"></i>Filter</button>
                <a href="{{ route('petugas.laporan.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Summary -->
<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="stat-card-dashboard border-success">
            <div class="stat-icon-dashboard bg-success-light"><i class="bi bi-cash-coin"></i></div>
            <div class="stat-info"><h3>{{ format_rupiah($summary['total_lunas']) }}</h3><p>Total Lunas ({{ $summary['count_lunas'] }})</p></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card-dashboard border-warning">
            <div class="stat-icon-dashboard bg-warning text-dark"><i class="bi bi-hourglass-split"></i></div>
            <div class="stat-info"><h3>{{ $summary['count_pending'] }}</h3><p>Menunggu Verifikasi</p></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card-dashboard border-primary">
            <div class="stat-icon-dashboard bg-primary text-white"><i class="bi bi-list-check"></i></div>
            <div class="stat-info"><h3>{{ $summary['total_count'] }}</h3><p>Total Transaksi</p></div>
        </div>
    </div>
</div>

<!-- Detail Table -->
<div class="dashboard-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Pedagang</th>
                        <th>Slot</th>
                        <th>Jumlah</th>
                        <th>Metode</th>
                        <th>Tanggal</th>
                        <th>Dicatat Oleh</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $p)
                    <tr>
                        <td class="small fw-semibold">{{ $p->kode_pembayaran }}</td>
                        <td><small>{{ $p->pedagang->nama_usaha ?? '-' }}</small></td>
                        <td><small>{{ $p->slot->kode_slot ?? '-' }}</small></td>
                        <td><small class="fw-semibold">{{ format_rupiah($p->jumlah_bayar) }}</small></td>
                        <td><small>{{ ucfirst($p->metode_bayar ?? '-') }}</small></td>
                        <td><small>{{ format_tanggal($p->tanggal_bayar) }}</small></td>
                        <td><small>{{ $p->recorder->nama_lengkap ?? 'Pedagang (QRIS)' }}</small></td>
                        <td>{!! status_badge($p->status) !!}</td>
                        <td>
                            <a href="{{ route('petugas.pembayaran.show', $p->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="9" class="text-center text-muted py-4">Tidak ada data pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
