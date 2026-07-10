@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-cash-stack me-2"></i>Kelola Pembayaran</h4>
    <a href="{{ route('admin.pembayaran.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle me-1"></i>Catat Pembayaran</a>
</div>

<!-- Filter -->
<div class="dashboard-card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small">Cari</label>
                <input type="text" name="search" class="form-control" placeholder="Kode / nama usaha..." value="{{ $search ?? '' }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua</option>
                    <option value="lunas" {{ ($status ?? '') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                    <option value="pending" {{ ($status ?? '') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="gagal" {{ ($status ?? '') == 'gagal' ? 'selected' : '' }}>Gagal</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Dari</label>
                <input type="date" name="date_from" class="form-control" value="{{ $date_from ?? '' }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small">Sampai</label>
                <input type="date" name="date_to" class="form-control" value="{{ $date_to ?? '' }}">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary me-1"><i class="bi bi-search me-1"></i>Filter</button>
                <a href="{{ route('admin.pembayaran.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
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
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $p)
                    <tr>
                        <td class="fw-semibold small">{{ $p->kode_pembayaran }}</td>
                        <td><small>{{ $p->pedagang->nama_usaha ?? '-' }}</small></td>
                        <td><small>{{ $p->slot->kode_slot ?? '-' }}</small></td>
                        <td class="small">{{ format_rupiah($p->jumlah_bayar) }}</td>
                        <td><small>{{ $p->metode_bayar ?? '-' }}</small></td>
                        <td><small>{{ format_tanggal($p->tanggal_bayar) }}</small></td>
                        <td>{!! status_badge($p->status) !!}</td>
                        <td>
                            <a href="{{ route('admin.pembayaran.show', $p->id) }}" class="btn btn-sm btn-outline-primary" title="Detail"><i class="bi bi-eye"></i></a>
                            @if ($p->status === 'pending')
                            <form action="{{ route('admin.pembayaran.verify', $p->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-success" onclick="return confirm('Verifikasi pembayaran ini?')" title="Verifikasi"><i class="bi bi-check-lg"></i></button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada data pembayaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($payments->hasPages())
        <div class="p-3">{{ $payments->appends(request()->query())->links() }}</div>
        @endif
    </div>
</div>
@endsection
