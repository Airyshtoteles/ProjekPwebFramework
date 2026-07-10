@extends('layouts.dashboard')

@section('content')
<div class="content-header">
    <h2><i class="bi bi-pencil-square me-2"></i>Edit Pedagang</h2>
    <a href="{{ route('admin.pedagang.index') }}" class="btn btn-secondary">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('admin.pedagang.update', $pedagang->id) }}" method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
            @csrf

            <h5 class="mb-3 text-primary"><i class="bi bi-person me-1"></i>Data Akun</h5>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" value="{{ $pedagang->user->username }}" readonly disabled>
                    <div class="form-text">Username tidak dapat diubah.</div>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="password" class="form-label">Password Baru</label>
                    <input type="password" class="form-control" id="password" name="password" minlength="6">
                    <div class="form-text">Kosongkan jika tidak ingin mengubah password.</div>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="nama_lengkap" class="form-label">Nama Pemilik <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" required maxlength="100" value="{{ old('nama_lengkap', $pedagang->user->nama_lengkap) }}">
                    <div class="invalid-feedback">Nama pemilik wajib diisi.</div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" maxlength="100" value="{{ old('email', $pedagang->user->email) }}">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="no_hp" class="form-label">No. HP</label>
                    <input type="text" class="form-control" id="no_hp" name="no_hp" maxlength="20" value="{{ old('no_hp', $pedagang->user->no_hp) }}">
                </div>
            </div>

            <hr>
            <h5 class="mb-3 text-primary"><i class="bi bi-shop me-1"></i>Data Usaha</h5>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="nama_usaha" class="form-label">Nama Usaha <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="nama_usaha" name="nama_usaha" required maxlength="150" value="{{ old('nama_usaha', $pedagang->nama_usaha) }}">
                    <div class="invalid-feedback">Nama usaha wajib diisi.</div>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="kategori_id" class="form-label">Kategori</label>
                    <select class="form-select" id="kategori_id" name="kategori_id">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($kategoris as $kat)
                        <option value="{{ $kat->id }}" {{ old('kategori_id', $pedagang->kategori_id) == $kat->id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label for="deskripsi_usaha" class="form-label">Deskripsi Usaha</label>
                <textarea class="form-control" id="deskripsi_usaha" name="deskripsi_usaha" rows="3">{{ old('deskripsi_usaha', $pedagang->deskripsi_usaha) }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="alamat" class="form-label">Alamat</label>
                    <textarea class="form-control" id="alamat" name="alamat" rows="2">{{ old('alamat', $pedagang->alamat) }}</textarea>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="no_whatsapp" class="form-label">No. WhatsApp</label>
                    <input type="text" class="form-control" id="no_whatsapp" name="no_whatsapp" maxlength="20" value="{{ old('no_whatsapp', $pedagang->no_whatsapp) }}">
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="jam_buka" class="form-label">Jam Buka</label>
                    <input type="text" class="form-control" id="jam_buka" name="jam_buka" maxlength="50" value="{{ old('jam_buka', $pedagang->jam_buka) }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="hari_operasi" class="form-label">Hari Operasi</label>
                    <input type="text" class="form-control" id="hari_operasi" name="hari_operasi" maxlength="100" value="{{ old('hari_operasi', $pedagang->hari_operasi) }}">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="aktif" {{ old('status', $pedagang->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="menunggu" {{ old('status', $pedagang->status) === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="nonaktif" {{ old('status', $pedagang->status) === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label for="foto_usaha" class="form-label">Foto Usaha</label>
                @if (!empty($pedagang->foto_usaha))
                <div class="mb-2">
                    <img src="{{ get_upload_url($pedagang->foto_usaha) }}" alt="Foto saat ini" class="img-thumbnail" style="max-height:150px;" id="fotoPreview">
                </div>
                @else
                <img id="fotoPreview" src="#" alt="Preview" class="mb-2 img-thumbnail" style="max-height:150px;display:none;">
                @endif
                <input type="file" class="form-control image-preview" id="foto_usaha" name="foto_usaha" accept="image/*" data-preview="#fotoPreview">
                <div class="form-text">Kosongkan jika tidak ingin mengubah foto. Format: JPG, PNG, WebP. Maks 2MB.</div>
            </div>

            <div class="mb-3">
                <label for="catatan" class="form-label">Catatan Admin</label>
                <textarea class="form-control" id="catatan" name="catatan" rows="2">{{ old('catatan', $pedagang->catatan) }}</textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Perbarui</button>
                <a href="{{ route('admin.pedagang.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
