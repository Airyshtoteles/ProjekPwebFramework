@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-grid-3x3-gap me-2"></i>Slot Lapak</h4>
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
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($slots->isEmpty())
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data slot.</td></tr>
                    @else
                    @foreach ($slots as $s)
                    <tr>
                        <td class="fw-semibold">{{ $s->kode_slot }}</td>
                        <td><small>{{ $s->lokasi_deskripsi ?? '-' }}</small></td>
                        <td><small>{{ $s->ukuran ?? '-' }}</small></td>
                        <td><small>{{ format_rupiah($s->harga_harian) }}</small></td>
                        <td>
                            @if ($s->pedagang)
                                <small class="fw-semibold">{{ $s->pedagang->nama_usaha }}</small>
                            @else
                                <small class="text-muted">-</small>
                            @endif
                        </td>
                        <td>{!! status_badge($s->status) !!}</td>
                        <td>
                            <a href="{{ route('petugas.slot.assign.form', $s->id) }}" class="btn btn-sm btn-outline-primary" title="Assign/Unassign">
                                <i class="bi bi-arrow-left-right"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
