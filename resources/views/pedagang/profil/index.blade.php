@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-shop me-2"></i>Profil Usaha</h4>
</div>

<form action="{{ route('pedagang.profil.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row g-3">
        <div class="col-lg-4">
            <div class="dashboard-card">
                <div class="card-body text-center">
                    @if ($pedagang->foto_usaha)
                        <img src="{{ get_upload_url($pedagang->foto_usaha) }}" class="rounded-circle mb-3" style="width:120px;height:120px;object-fit:cover;" alt="Foto Usaha" id="foto_preview">
                    @else
                        <div class="rounded-circle bg-light mx-auto mb-3 d-flex align-items-center justify-content-center" style="width:120px;height:120px;" id="foto_placeholder">
                            <i class="bi bi-shop fs-1 text-muted"></i>
                        </div>
                    @endif
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Foto Usaha</label>
                        <input type="file" name="foto_usaha" id="foto_usaha" class="form-control" accept="image/*">
                        <small class="text-muted">JPG/PNG/WebP, maks 2MB</small>
                    </div>
                    @if ($slot)
                    <div class="mt-3 p-2 bg-light rounded">
                        <small class="text-muted d-block">Slot Anda:</small>
                        <strong>{{ $slot->kode_slot }}</strong>
                        <div>{!! status_badge($slot->status) !!}</div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="dashboard-card">
                <div class="card-header"><h6 class="mb-0"><i class="bi bi-info-circle me-2"></i>Informasi Usaha</h6></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nama Usaha <span class="text-danger">*</span></label>
                            <input type="text" name="nama_usaha" class="form-control @error('nama_usaha') is-invalid @enderror" value="{{ old('nama_usaha', $pedagang->nama_usaha) }}" required>
                            @error('nama_usaha') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">No. WhatsApp</label>
                            <input type="text" name="no_whatsapp" class="form-control" value="{{ old('no_whatsapp', $pedagang->no_whatsapp) }}" placeholder="08xx-xxxx-xxxx">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Deskripsi Usaha</label>
                            <textarea name="deskripsi_usaha" class="form-control" rows="3" placeholder="Ceritakan tentang usaha Anda...">{{ old('deskripsi_usaha', $pedagang->deskripsi_usaha) }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Alamat</label>
                            <textarea name="alamat" class="form-control" rows="2">{{ old('alamat', $pedagang->alamat) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Jam Buka</label>
                            <input type="text" name="jam_buka" class="form-control" value="{{ old('jam_buka', $pedagang->jam_buka) }}" placeholder="07:00 - 17:00">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Hari Operasi</label>
                            <input type="text" name="hari_operasi" class="form-control" value="{{ old('hari_operasi', $pedagang->hari_operasi) }}" placeholder="Senin - Jumat">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 text-end">
            <button type="submit" class="btn btn-primary btn-lg"><i class="bi bi-save me-1"></i>Simpan Perubahan</button>
        </div>
    </div>
</form>
@endsection

@section('scripts')
<script>
document.getElementById('foto_usaha').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = (ev) => {
            let preview = document.getElementById('foto_preview');
            if (!preview) {
                const placeholder = document.getElementById('foto_placeholder');
                if (placeholder) {
                    placeholder.outerHTML = '<img id="foto_preview" class="rounded-circle mb-3" style="width:120px;height:120px;object-fit:cover;" alt="Foto Usaha">';
                    preview = document.getElementById('foto_preview');
                }
            }
            if (preview) preview.src = ev.target.result;
        };
        reader.readAsDataURL(file);
    }
});
</script>
@endsection
