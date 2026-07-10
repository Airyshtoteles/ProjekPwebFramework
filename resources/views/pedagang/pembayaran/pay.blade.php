@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-qr-code me-2"></i>Bayar Lapak via QRIS</h4>
    <a href="{{ route('pedagang.pembayaran.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>

<div class="row g-3">
    <!-- Info Slot dan Pembayaran -->
    <div class="col-lg-4">
        <div class="dashboard-card mb-3">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-pin-map me-2"></i>Info Slot</h6></div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr><td class="text-muted">Kode Slot</td><td class="fw-semibold">{{ $slot->kode_slot }}</td></tr>
                    <tr><td class="text-muted">Harga Harian</td><td>{{ format_rupiah($slot->harga_harian) }}</td></tr>
                    <tr><td class="text-muted">Lokasi</td><td>{{ $slot->lokasi_deskripsi ?? '-' }}</td></tr>
                </table>
            </div>
        </div>

        <!-- QRIS Code -->
        <div class="dashboard-card">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-qr-code me-2"></i>QRIS Pembayaran</h6></div>
            <div class="card-body text-center">
                <!-- Simulated QRIS code using QR API -->
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=BCA-LAPAKPANGKALAN-{{ $kode_pembayaran }}" class="img-fluid rounded mb-2" alt="QRIS Code">
                <p class="small text-muted">Scan kode QR ini dengan aplikasi e-wallet/mobile banking Anda</p>
                <div class="fw-semibold text-primary">{{ $kode_pembayaran }}</div>
            </div>
        </div>
    </div>

    <!-- Form Upload Bukti -->
    <div class="col-lg-8">
        <div class="dashboard-card">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-upload me-2"></i>Upload Bukti Pembayaran</h6></div>
            <div class="card-body">
                <div class="alert alert-info mb-3">
                    <i class="bi bi-info-circle me-2"></i>
                    Setelah scan QR dan transfer, upload screenshot/foto bukti pembayaran di bawah ini untuk diverifikasi oleh petugas.
                </div>

                <form action="{{ route('pedagang.pembayaran.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Periode Pembayaran <span class="text-danger">*</span></label>
                            <select name="periode_tipe" id="periode_tipe" class="form-select @error('periode_tipe') is-invalid @enderror" required>
                                <option value="harian" {{ old('periode_tipe') == 'harian' ? 'selected' : '' }}>Harian</option>
                                <option value="mingguan" {{ old('periode_tipe') == 'mingguan' ? 'selected' : '' }}>Mingguan</option>
                                <option value="bulanan" {{ old('periode_tipe', 'bulanan') == 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                            </select>
                            @error('periode_tipe') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jumlah Bayar (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="jumlah_bayar" id="jumlah_bayar" class="form-control @error('jumlah_bayar') is-invalid @enderror" value="{{ old('jumlah_bayar', $slot->harga_harian) }}" required min="0">
                            @error('jumlah_bayar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Periode Mulai <span class="text-danger">*</span></label>
                            <input type="date" name="periode_mulai" id="periode_mulai" class="form-control @error('periode_mulai') is-invalid @enderror" value="{{ old('periode_mulai', $next_start_date) }}" required>
                            @error('periode_mulai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Periode Selesai <span class="text-danger">*</span></label>
                            <input type="date" name="periode_selesai" id="periode_selesai" class="form-control @error('periode_selesai') is-invalid @enderror" value="{{ old('periode_selesai', date('Y-m-t', strtotime($next_start_date))) }}" required>
                            @error('periode_selesai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Bukti Pembayaran <span class="text-danger">*</span></label>
                            <input type="file" name="bukti_bayar" class="form-control @error('bukti_bayar') is-invalid @enderror" accept="image/*" required>
                            <small class="text-muted">Upload screenshot transfer, maks 2MB</small>
                            @error('bukti_bayar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label">Keterangan</label>
                            <input type="text" name="keterangan" class="form-control" value="{{ old('keterangan') }}" placeholder="Catatan tambahan (opsional)">
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-success btn-lg w-100">
                                <i class="bi bi-send me-1"></i>Kirim Bukti Pembayaran
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
const hargaHarian = {{ $slot->harga_harian ?? 0 }};
document.getElementById('periode_tipe').addEventListener('change', function() {
    const mulai = new Date(document.getElementById('periode_mulai').value);
    let selesai = new Date(mulai);
    let jumlah = hargaHarian;

    if (this.value === 'mingguan') {
        selesai.setDate(selesai.getDate() + 6);
        jumlah = hargaHarian * 7;
    } else if (this.value === 'bulanan') {
        selesai = new Date(mulai.getFullYear(), mulai.getMonth() + 1, 0);
        jumlah = hargaHarian * 30;
    }

    document.getElementById('periode_selesai').value = selesai.toISOString().slice(0, 10);
    document.getElementById('jumlah_bayar').value = jumlah;
});
</script>
@endsection
