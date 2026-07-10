@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-pencil me-2"></i>Edit Slot: {{ $slot->kode_slot }}</h4>
    <a href="{{ route('admin.slot.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>

<div class="dashboard-card">
    <div class="card-body">
        <form action="{{ route('admin.slot.update', $slot->id) }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Kode Slot <span class="text-danger">*</span></label>
                    <input type="text" name="kode_slot" class="form-control @error('kode_slot') is-invalid @enderror" value="{{ old('kode_slot', $slot->kode_slot) }}" required>
                    @error('kode_slot') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Status <span class="text-danger">*</span></label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                        @foreach (['tersedia', 'terisi', 'perbaikan', 'dipesan'] as $s)
                        <option value="{{ $s }}" {{ old('status', $slot->status) == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Harga Harian (Rp)</label>
                    <input type="number" name="harga_harian" class="form-control" value="{{ old('harga_harian', $slot->harga_harian) }}" min="0">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Ukuran</label>
                    <input type="text" name="ukuran" class="form-control" value="{{ old('ukuran', $slot->ukuran) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Koordinat X</label>
                    <input type="number" name="koordinat_x" class="form-control" value="{{ old('koordinat_x', $slot->koordinat_x) }}" step="0.000001">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Koordinat Y</label>
                    <input type="number" name="koordinat_y" class="form-control" value="{{ old('koordinat_y', $slot->koordinat_y) }}" step="0.000001">
                </div>
                <div class="col-12">
                    <label class="form-label">Deskripsi Lokasi</label>
                    <textarea name="lokasi_deskripsi" class="form-control" rows="2">{{ old('lokasi_deskripsi', $slot->lokasi_deskripsi) }}</textarea>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Perubahan</button>
                    <a href="{{ route('admin.slot.index') }}" class="btn btn-outline-secondary ms-2">Batal</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
