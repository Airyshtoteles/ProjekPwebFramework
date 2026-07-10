@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-file-earmark-person me-2"></i>Laporan Pedagang</h4>
</div>

<!-- Filter -->
<div class="dashboard-card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ $filter_status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ $filter_status == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    <option value="menunggu" {{ $filter_status == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small">Kategori</label>
                <select name="kategori" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategori_list as $k)
                    <option value="{{ $k->id }}" {{ $filter_kategori == $k->id ? 'selected' : '' }}>{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary me-1"><i class="bi bi-search me-1"></i>Filter</button>
                <a href="{{ route('admin.laporan.pedagang') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-3">
    <div class="col-md-3">
        <div class="stat-card-dashboard border-success">
            <div class="stat-icon-dashboard bg-success-light"><i class="bi bi-check-circle"></i></div>
            <div class="stat-info"><h3>{{ $pedagang_aktif }}</h3><p>Aktif</p></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-dashboard border-warning">
            <div class="stat-icon-dashboard bg-warning text-dark"><i class="bi bi-hourglass-split"></i></div>
            <div class="stat-info"><h3>{{ $pedagang_menunggu }}</h3><p>Menunggu</p></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-dashboard border-secondary">
            <div class="stat-icon-dashboard bg-secondary text-white"><i class="bi bi-x-circle"></i></div>
            <div class="stat-info"><h3>{{ $pedagang_nonaktif }}</h3><p>Nonaktif</p></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-dashboard border-primary">
            <div class="stat-icon-dashboard bg-primary text-white"><i class="bi bi-people"></i></div>
            <div class="stat-info"><h3>{{ $total_pedagang }}</h3><p>Total</p></div>
        </div>
    </div>
</div>

<!-- Table -->
<div class="dashboard-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Nama Usaha</th>
                        <th>Pemilik</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Bergabung</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pedagang_list as $i => $p)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td class="fw-semibold">{{ $p->nama_usaha }}</td>
                        <td><small>{{ $p->user->nama_lengkap ?? '-' }}</small></td>
                        <td><small>{{ $p->kategori->nama_kategori ?? '-' }}</small></td>
                        <td>{!! status_badge($p->status) !!}</td>
                        <td><small>{{ format_tanggal($p->tanggal_bergabung) }}</small></td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
