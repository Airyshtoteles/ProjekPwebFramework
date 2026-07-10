@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-receipt me-2"></i>Detail Pembayaran</h4>
    <a href="{{ route('pedagang.pembayaran.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="dashboard-card">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-info-circle me-2"></i>Info Pembayaran</h6></div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr><td class="text-muted" style="width:150px;">Kode Bayar</td><td class="fw-semibold">{{ $payment->kode_pembayaran }}</td></tr>
                    <tr><td class="text-muted">Slot</td><td>{{ $payment->slot->kode_slot ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Jumlah</td><td class="fw-semibold text-success fs-5">{{ format_rupiah($payment->jumlah_bayar) }}</td></tr>
                    <tr><td class="text-muted">Metode</td><td>{{ ucfirst($payment->metode_bayar ?? '-') }}</td></tr>
                    <tr><td class="text-muted">Tanggal Bayar</td><td>{{ format_waktu($payment->tanggal_bayar) }}</td></tr>
                    <tr><td class="text-muted">Periode</td><td>{{ format_tanggal($payment->periode_mulai) }} - {{ format_tanggal($payment->periode_selesai) }}</td></tr>
                    <tr>
                        <td class="text-muted">Status</td>
                        <td>
                            {!! status_badge($payment->status) !!}
                            @if ($payment->status === 'pending')
                            <small class="text-muted d-block mt-1">Menunggu verifikasi petugas...</small>
                            @endif
                        </td>
                    </tr>
                    <tr><td class="text-muted">Keterangan</td><td>{{ $payment->keterangan ?: '-' }}</td></tr>
                    <tr><td class="text-muted">Diverifikasi Oleh</td><td>{{ $payment->recorder->nama_lengkap ?? '-' }}</td></tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        @if ($payment->bukti_bayar)
        <div class="dashboard-card">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-image me-2"></i>Bukti Pembayaran</h6></div>
            <div class="card-body text-center">
                <img src="{{ get_upload_url($payment->bukti_bayar) }}" class="img-fluid rounded" style="max-height:350px;" alt="Bukti Bayar">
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
@endsection
