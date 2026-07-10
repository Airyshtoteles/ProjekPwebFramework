@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-file-earmark-text me-2"></i>Laporan Pembayaran</h4>
</div>

<!-- Filter -->
<div class="dashboard-card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small">Dari</label>
                <input type="date" name="tanggal_mulai" class="form-control" value="{{ $tanggal_mulai }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small">Sampai</label>
                <input type="date" name="tanggal_selesai" class="form-control" value="{{ $tanggal_selesai }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua</option>
                    <option value="lunas" {{ $filter_status == 'lunas' ? 'selected' : '' }}>Lunas</option>
                    <option value="pending" {{ $filter_status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="gagal" {{ $filter_status == 'gagal' ? 'selected' : '' }}>Gagal</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary me-1"><i class="bi bi-search me-1"></i>Filter</button>
                <a href="{{ route('admin.laporan.pembayaran') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Summary -->
<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="stat-card-dashboard border-success">
            <div class="stat-icon-dashboard bg-success-light"><i class="bi bi-cash-coin"></i></div>
            <div class="stat-info"><h3>{{ format_rupiah($total_uang_masuk) }}</h3><p>Total Lunas ({{ $total_lunas }})</p></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card-dashboard border-warning">
            <div class="stat-icon-dashboard bg-warning text-dark"><i class="bi bi-hourglass-split"></i></div>
            <div class="stat-info"><h3>{{ $total_pending }}</h3><p>Transaksi Pending</p></div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card-dashboard border-primary">
            <div class="stat-icon-dashboard bg-primary text-white"><i class="bi bi-list-check"></i></div>
            <div class="stat-info"><h3>{{ $total_pembayaran }}</h3><p>Total Transaksi</p></div>
        </div>
    </div>
</div>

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
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pembayaran_list as $p)
                    <tr>
                        <td class="small fw-semibold">{{ $p->kode_pembayaran }}</td>
                        <td><small>{{ $p->pedagang->nama_usaha ?? '-' }}</small></td>
                        <td><small>{{ $p->slot->kode_slot ?? '-' }}</small></td>
                        <td><small class="fw-semibold">{{ format_rupiah($p->jumlah_bayar) }}</small></td>
                        <td><small>{{ ucfirst($p->metode_bayar ?? '-') }}</small></td>
                        <td><small>{{ format_tanggal($p->tanggal_bayar) }}</small></td>
                        <td>{!! status_badge($p->status) !!}</td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada data pembayaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
