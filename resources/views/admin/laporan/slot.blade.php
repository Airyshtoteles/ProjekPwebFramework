@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-file-earmark-bar-graph me-2"></i>Laporan Slot</h4>
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-3">
    <div class="col-md-3">
        <div class="stat-card-dashboard border-success">
            <div class="stat-icon-dashboard bg-success-light"><i class="bi bi-check-circle"></i></div>
            <div class="stat-info"><h3>{{ $slot_tersedia }}</h3><p>Tersedia</p></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-dashboard border-danger">
            <div class="stat-icon-dashboard bg-danger text-white"><i class="bi bi-person-fill"></i></div>
            <div class="stat-info"><h3>{{ $slot_terisi }}</h3><p>Terisi</p></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-dashboard border-secondary">
            <div class="stat-icon-dashboard bg-secondary text-white"><i class="bi bi-tools"></i></div>
            <div class="stat-info"><h3>{{ $slot_perbaikan }}</h3><p>Perbaikan</p></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-dashboard border-primary">
            <div class="stat-icon-dashboard bg-primary text-white"><i class="bi bi-grid"></i></div>
            <div class="stat-info"><h3>{{ $total_slot }}</h3><p>Total Slot</p></div>
        </div>
    </div>
</div>

<div class="dashboard-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode Slot</th>
                        <th>Lokasi</th>
                        <th>Ukuran</th>
                        <th>Harga Harian</th>
                        <th>Pedagang</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $slot)
                    <tr>
                        <td class="fw-semibold">{{ $slot->kode_slot }}</td>
                        <td><small>{{ $slot->lokasi_deskripsi ?? '-' }}</small></td>
                        <td><small>{{ $slot->ukuran ?? '-' }}</small></td>
                        <td><small>{{ format_rupiah($slot->harga_harian) }}</small></td>
                        <td><small>{{ $slot->pedagang->nama_usaha ?? '-' }}</small></td>
                        <td>{!! status_badge($slot->status) !!}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada data slot.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
