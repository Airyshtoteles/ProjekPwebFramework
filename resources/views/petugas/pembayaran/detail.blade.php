@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-receipt me-2"></i>Detail Pembayaran</h4>
    <div>
        @if ($payment->status === 'pending')
        <form action="{{ route('petugas.pembayaran.verify', $payment->id) }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-success btn-sm me-1" onclick="return confirm('Verifikasi dan terima pembayaran ini?')">
                <i class="bi bi-check-lg me-1"></i>Verifikasi
            </button>
        </form>
        <button type="button" class="btn btn-danger btn-sm me-1" data-bs-toggle="modal" data-bs-target="#rejectModal">
            <i class="bi bi-x-lg me-1"></i>Tolak
        </button>
        @endif
        <a href="{{ route('petugas.pembayaran.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="dashboard-card">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-info-circle me-2"></i>Info Pembayaran</h6></div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr><td class="text-muted" style="width:150px;">Kode</td><td class="fw-semibold">{{ $payment->kode_pembayaran }}</td></tr>
                    <tr><td class="text-muted">Pedagang</td><td>{{ $payment->pedagang->nama_usaha ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Pemilik</td><td>{{ $payment->pedagang->user->nama_lengkap ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Slot</td><td>{{ $payment->slot->kode_slot ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Jumlah</td><td class="fw-semibold text-success fs-5">{{ format_rupiah($payment->jumlah_bayar) }}</td></tr>
                    <tr><td class="text-muted">Metode</td><td>{{ ucfirst($payment->metode_bayar ?? '-') }}</td></tr>
                    <tr><td class="text-muted">Tanggal Bayar</td><td>{{ format_waktu($payment->tanggal_bayar) }}</td></tr>
                    <tr><td class="text-muted">Periode</td><td>{{ format_tanggal($payment->periode_mulai) }} s/d {{ format_tanggal($payment->periode_selesai) }}</td></tr>
                    <tr><td class="text-muted">Status</td><td>{!! status_badge($payment->status) !!}</td></tr>
                    <tr><td class="text-muted">Dicatat Oleh</td><td>{{ $payment->recorder->nama_lengkap ?? 'Pedagang (QRIS)' }}</td></tr>
                    <tr><td class="text-muted">Keterangan</td><td>{{ $payment->keterangan ?: '-' }}</td></tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        @if ($payment->bukti_bayar)
        <div class="dashboard-card">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-image me-2"></i>Bukti Pembayaran</h6></div>
            <div class="card-body text-center">
                <img src="{{ get_upload_url($payment->bukti_bayar) }}" class="img-fluid rounded" style="max-height:400px;" alt="Bukti Bayar">
            </div>
        </div>
        @else
        <div class="dashboard-card">
            <div class="card-body text-center text-muted py-5">
                <i class="bi bi-image fs-1 mb-2"></i>
                <p>Tidak ada bukti pembayaran.</p>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('petugas.pembayaran.reject', $payment->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tolak Pembayaran</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <label class="form-label fw-semibold">Alasan Penolakan <span class="text-danger">*</span></label>
                    <textarea name="keterangan" class="form-control" rows="3" placeholder="Jelaskan alasan penolakan..." required></textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak Pembayaran</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
