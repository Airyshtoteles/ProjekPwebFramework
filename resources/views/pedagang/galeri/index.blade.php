@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-images me-2"></i>Galeri Foto</h4>
    <span class="badge bg-secondary">{{ $gallery->count() }} / {{ $max_photos }} foto</span>
</div>

<!-- Upload Form -->
@if ($gallery->count() < $max_photos)
<div class="dashboard-card mb-4">
    <div class="card-header"><h6 class="mb-0"><i class="bi bi-upload me-2"></i>Upload Foto Baru</h6></div>
    <div class="card-body">
        <form action="{{ route('pedagang.galeri.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-2 align-items-end">
                <div class="col-md-6">
                    <label class="form-label">Pilih Foto <span class="text-danger">*</span></label>
                    <input type="file" name="foto" id="foto_upload" class="form-control @error('foto') is-invalid @enderror" accept="image/*" required>
                    <small class="text-muted">JPG/PNG/WebP, maks 2MB</small>
                    @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label">Keterangan</label>
                    <input type="text" name="keterangan" class="form-control" value="{{ old('keterangan') }}" placeholder="Deskripsi foto (opsional)">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-upload me-1"></i>Upload</button>
                </div>
            </div>
        </form>
    </div>
</div>
@else
<div class="alert alert-info mb-4">
    <i class="bi bi-info-circle me-2"></i>Galeri sudah penuh ({{ $max_photos }} foto). Hapus foto lama untuk menambah yang baru.
</div>
@endif

<!-- Galeri Grid -->
<div class="dashboard-card">
    <div class="card-body">
        @if ($gallery->isEmpty())
        <div class="text-center text-muted py-5">
            <i class="bi bi-images fs-1 mb-2"></i>
            <p>Belum ada foto di galeri.</p>
        </div>
        @else
        <div class="row g-3">
            @foreach ($gallery as $foto)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card h-100">
                    <img src="{{ get_upload_url($foto->file_foto) }}" class="card-img-top" style="height:160px;object-fit:cover;" alt="Galeri">
                    <div class="card-body p-2">
                        @if ($foto->keterangan)
                        <p class="card-text small text-muted mb-2">{{ $foto->keterangan }}</p>
                        @endif
                        <form action="{{ route('pedagang.galeri.delete', $foto->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger w-100" onclick="return confirm('Hapus foto ini?')">
                                <i class="bi bi-trash me-1"></i>Hapus
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>
@endsection
