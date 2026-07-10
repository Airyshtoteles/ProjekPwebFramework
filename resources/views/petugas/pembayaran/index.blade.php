@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-cash-stack me-2"></i>Pembayaran</h4>
    <a href="{{ route('petugas.pembayaran.create') }}" class="btn btn-success btn-sm"><i class="bi bi-plus-circle me-1"></i>Catat Pembayaran</a>
</div>

<!-- Filter -->
<div class="dashboard-card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('petugas.pembayaran.index') }}" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small">Cari</label>
                <input type="text" name="search" class="form-control" placeholder="Nama usaha / kode..." value="{{ $search }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua</option>
                    <option value="lunas" {{ $status === 'lunas' ? 'selected' : '' }}>Lunas</option>
                    <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="gagal" {{ $status === 'gagal' ? 'selected' : '' }}>Gagal</option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Dari</label>
                <input type="date" name="date_from" class="form-control" value="{{ $date_from }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small">Sampai</label>
                <input type="date" name="date_to" class="form-control" value="{{ $date_to }}">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary me-1"><i class="bi bi-search me-1"></i>Filter</button>
                <a href="{{ route('petugas.pembayaran.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Table -->
<div class="dashboard-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Pedagang</th>
                        <th>Slot</th>
                        <th>Periode</th>
                        <th>Jumlah</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($payments->isEmpty())
                    <tr><td colspan="9" class="text-center text-muted py-4">Tidak ada data pembayaran.</td></tr>
                    @else
                    @foreach ($payments as $pay)
                    <tr>
                        <td><small class="fw-semibold">{{ $pay->kode_pembayaran }}</small></td>
                        <td><small>{{ $pay->pedagang->nama_usaha ?? '-' }}</small></td>
                        <td><small>{{ $pay->slot->kode_slot ?? '-' }}</small></td>
                        <td><small>{{ ucfirst($pay->periode_tipe) }}<br>{{ format_tanggal($pay->periode_mulai) }} - {{ format_tanggal($pay->periode_selesai) }}</small></td>
                        <td><small>{{ format_rupiah($pay->jumlah_bayar) }}</small></td>
                        <td><small>{{ ucfirst($pay->metode_bayar) }}</small></td>
                        <td>{!! status_badge($pay->status) !!}</td>
                        <td><small class="text-muted">{{ format_tanggal($pay->tanggal_bayar) }}</small></td>
                        <td>
                            <a href="{{ route('petugas.pembayaran.show', $pay->id) }}" class="btn btn-sm btn-outline-primary" title="Detail"><i class="bi bi-eye"></i></a>
                        </td>
                    </tr>
                    @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3">
    {!! $payments->links('pagination::bootstrap-5') !!}
</div>
@endsection
