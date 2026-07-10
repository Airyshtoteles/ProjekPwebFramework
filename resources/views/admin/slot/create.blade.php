@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-plus-circle me-2"></i>Tambah Slot Lapak</h4>
    <a href="{{ route('admin.slot.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>

<div class="dashboard-card">
    <div class="card-body">
        <form action="{{ route('admin.slot.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Kode Slot <span class="text-danger">*</span></label>
                    <input type="text" name="kode_slot" class="form-control @error('kode_slot') is-invalid @enderror" value="{{ old('kode_slot') }}" required placeholder="A-01">
                    @error('kode_slot') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="tersedia" {{ old('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="perbaikan" {{ old('status') == 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                        <option value="dipesan" {{ old('status') == 'dipesan' ? 'selected' : '' }}>Dipesan</option>
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Harga Harian (Rp)</label>
                    <input type="number" name="harga_harian" class="form-control @error('harga_harian') is-invalid @enderror" value="{{ old('harga_harian', 0) }}" min="0">
                    @error('harga_harian') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Ukuran</label>
                    <input type="text" name="ukuran" class="form-control" value="{{ old('ukuran') }}" placeholder="3x4m">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Koordinat X</label>
                    <input type="number" name="koordinat_x" class="form-control" value="{{ old('koordinat_x') }}" step="0.000001">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Koordinat Y</label>
                    <input type="number" name="koordinat_y" class="form-control" value="{{ old('koordinat_y') }}" step="0.000001">
                </div>
                <div class="col-12">
                    <label class="form-label">Deskripsi Lokasi</label>
                    <textarea name="lokasi_deskripsi" class="form-control" rows="2" placeholder="Dekat pintu masuk utama...">{{ old('lokasi_deskripsi') }}</textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
                    <a href="{{ route('admin.slot.index') }}" class="btn btn-outline-secondary ms-2">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
