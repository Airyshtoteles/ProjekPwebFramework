@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-receipt me-2"></i>Riwayat Pembayaran</h4>
    <a href="{{ route('pedagang.pembayaran.bayar') }}" class="btn btn-success btn-sm">
        <i class="bi bi-qr-code me-1"></i>Bayar via QRIS
    </a>
</div>

<div class="dashboard-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode</th>
                        <th>Tanggal</th>
                        <th>Jumlah</th>
                        <th>Periode</th>
                        <th>Metode</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $p)
                    <tr>
                        <td class="fw-semibold small">{{ $p->kode_pembayaran }}</td>
                        <td><small>{{ format_tanggal($p->tanggal_bayar) }}</small></td>
                        <td><small class="fw-semibold">{{ format_rupiah($p->jumlah_bayar) }}</small></td>
                        <td><small>{{ format_tanggal($p->periode_mulai) }} - {{ format_tanggal($p->periode_selesai) }}</small></td>
                        <td><small>{{ ucfirst($p->metode_bayar ?? '-') }}</small></td>
                        <td>{!! status_badge($p->status) !!}</td>
                        <td>
                            <a href="{{ route('pedagang.pembayaran.show', $p->id) }}" class="btn btn-sm btn-outline-primary" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada riwayat pembayaran.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($payments->hasPages())
        <div class="p-3">{{ $payments->links() }}</div>
        @endif
    </div>
</div>
@endsection
