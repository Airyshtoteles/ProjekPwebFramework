@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Catat Pembayaran</h4>
    <a href="{{ route('admin.pembayaran.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>

<div class="dashboard-card">
    <div class="card-body">
        <form action="{{ route('admin.pembayaran.store') }}" method="POST" enctype="multipart/form-data" id="formPembayaran">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Pedagang <span class="text-danger">*</span></label>
                    <select name="pedagang_id" id="pedagang_id" class="form-select @error('pedagang_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Pedagang --</option>
                        @foreach ($pedagang_list as $p)
                        <option value="{{ $p->id }}" {{ old('pedagang_id') == $p->id ? 'selected' : '' }}>{{ $p->nama_usaha }} (Slot: {{ $p->slot->kode_slot ?? '-' }})</option>
                        @endforeach
                    </select>
                    @error('pedagang_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Slot</label>
                    <input type="text" id="slot_display" class="form-control" readonly placeholder="Otomatis dari pilihan pedagang">
                    <input type="hidden" name="slot_id" id="slot_id" value="{{ old('slot_id') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Periode <span class="text-danger">*</span></label>
                    <select name="periode_tipe" id="periode_tipe" class="form-select @error('periode_tipe') is-invalid @enderror" required>
                        <option value="harian" {{ old('periode_tipe') == 'harian' ? 'selected' : '' }}>Harian</option>
                        <option value="mingguan" {{ old('periode_tipe') == 'mingguan' ? 'selected' : '' }}>Mingguan</option>
                        <option value="bulanan" {{ old('periode_tipe', 'bulanan') == 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                    </select>
                    @error('periode_tipe') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Periode Mulai <span class="text-danger">*</span></label>
                    <input type="date" name="periode_mulai" id="periode_mulai" class="form-control @error('periode_mulai') is-invalid @enderror" value="{{ old('periode_mulai', date('Y-m-01')) }}" required>
                    @error('periode_mulai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Periode Selesai <span class="text-danger">*</span></label>
                    <input type="date" name="periode_selesai" id="periode_selesai" class="form-control @error('periode_selesai') is-invalid @enderror" value="{{ old('periode_selesai', date('Y-m-t')) }}" required>
                    @error('periode_selesai') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tanggal Bayar <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_bayar" class="form-control @error('tanggal_bayar') is-invalid @enderror" value="{{ old('tanggal_bayar', date('Y-m-d')) }}" required>
                    @error('tanggal_bayar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Jumlah Bayar (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="jumlah_bayar" id="jumlah_bayar" class="form-control @error('jumlah_bayar') is-invalid @enderror" value="{{ old('jumlah_bayar') }}" required min="1">
                    @error('jumlah_bayar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Metode Bayar <span class="text-danger">*</span></label>
                    <select name="metode_bayar" class="form-select @error('metode_bayar') is-invalid @enderror" required>
                        <option value="tunai" {{ old('metode_bayar', 'tunai') == 'tunai' ? 'selected' : '' }}>Tunai</option>
                        <option value="transfer" {{ old('metode_bayar') == 'transfer' ? 'selected' : '' }}>Transfer</option>
                    </select>
                    @error('metode_bayar') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Bukti Pembayaran</label>
                    <input type="file" name="bukti_bayar" class="form-control" accept="image/*">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Keterangan</label>
                    <input type="text" name="keterangan" class="form-control" value="{{ old('keterangan') }}" placeholder="Catatan opsional...">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Pembayaran</button>
                    <a href="{{ route('admin.pembayaran.index') }}" class="btn btn-outline-secondary ms-2">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
const pedagangData = @json($pedagang_json);
document.getElementById('pedagang_id').addEventListener('change', function() {
    const val = this.value;
    if (val && pedagangData[val]) {
        const d = pedagangData[val];
        document.getElementById('slot_id').value = d.slot_id;
        document.getElementById('slot_display').value = d.kode_slot;
        const tipe = document.getElementById('periode_tipe').value;
        const harga = tipe === 'harian' ? d.harga_harian : (tipe === 'mingguan' ? d.harga_mingguan : d.harga_bulanan);
        document.getElementById('jumlah_bayar').value = harga;
    } else {
        document.getElementById('slot_id').value = '';
        document.getElementById('slot_display').value = '';
    }
});
document.getElementById('periode_tipe').addEventListener('change', function() {
    const pedagang_id = document.getElementById('pedagang_id').value;
    if (pedagang_id && pedagangData[pedagang_id]) {
        const d = pedagangData[pedagang_id];
        const tipe = this.value;
        const harga = tipe === 'harian' ? d.harga_harian : (tipe === 'mingguan' ? d.harga_mingguan : d.harga_bulanan);
        document.getElementById('jumlah_bayar').value = harga;
    }
});
</script>
@endsection
