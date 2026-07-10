@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-pin-map me-2"></i>Slot Lapak Saya</h4>
</div>

@if ($slot)
<div class="row g-3">
    <div class="col-lg-5">
        <div class="dashboard-card">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-info-circle me-2"></i>Detail Slot</h6></div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <td class="text-muted" style="width:140px;">Kode Slot</td>
                        <td class="fw-semibold fs-5">{{ $slot->kode_slot }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Lokasi</td>
                        <td>{{ $slot->lokasi_deskripsi ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Ukuran</td>
                        <td>{{ $slot->ukuran ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Harga Harian</td>
                        <td class="fw-semibold text-success">{{ format_rupiah($slot->harga_harian) }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Status</td>
                        <td>{!! status_badge($slot->status) !!}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="dashboard-card">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-cash-coin me-2"></i>Status Pembayaran</h6></div>
            <div class="card-body">
                @if ($current_payment)
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle-fill me-2"></i>
                        Pembayaran periode <strong>{{ format_tanggal($current_payment->periode_mulai) }} - {{ format_tanggal($current_payment->periode_selesai) }}</strong> sudah lunas.
                    </div>
                @else
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        Belum ada pembayaran aktif untuk periode saat ini.
                    </div>
                    <a href="{{ route('pedagang.pembayaran.bayar') }}" class="btn btn-success">
                        <i class="bi bi-credit-card me-1"></i>Bayar Sekarang (QRIS)
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
@else
<div class="dashboard-card">
    <div class="card-body text-center py-5">
        <i class="bi bi-pin-map fs-1 text-muted mb-3"></i>
        <h5 class="text-muted">Belum Ada Slot Ditugaskan</h5>
        <p class="text-muted">Silakan hubungi petugas untuk mendapatkan slot lapak.</p>
    </div>
</div>
@endif
@endsection
