@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-people me-2"></i>Daftar Pedagang</h4>
</div>

<!-- Search & Filter -->
<div class="dashboard-card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('petugas.pedagang.index') }}" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small">Cari</label>
                <input type="text" name="search" class="form-control" placeholder="Nama usaha atau pemilik..." value="{{ $search }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ $status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ $status === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    <option value="menunggu" {{ $status === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary me-1"><i class="bi bi-search me-1"></i>Cari</button>
                <a href="{{ route('petugas.pedagang.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Table -->
<div class="dashboard-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:60px;">Foto</th>
                        <th>Nama Usaha</th>
                        <th>Pemilik</th>
                        <th>Kategori</th>
                        <th>Slot</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if ($pedagangs->isEmpty())
                    <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada data pedagang ditemukan.</td></tr>
                    @else
                    @foreach ($pedagangs as $p)
                    <tr>
                        <td>
                            @if ($p->foto_usaha)
                                <img src="{{ get_upload_url($p->foto_usaha) }}" class="rounded" style="width:45px;height:45px;object-fit:cover;" alt="Foto">
                            @else
                                <div class="rounded bg-light d-flex align-items-center justify-content-center" style="width:45px;height:45px;">
                                    <i class="bi bi-shop text-muted"></i>
                                </div>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $p->nama_usaha }}</td>
                        <td>{{ $p->user->nama_lengkap ?? '-' }}</td>
                        <td><small>{{ $p->kategori->nama_kategori ?? '-' }}</small></td>
                        <td><small>{{ $p->slot->kode_slot ?? 'Belum ada' }}</small></td>
                        <td>{!! status_badge($p->status) !!}</td>
                        <td>
                            <a href="{{ route('petugas.pedagang.show', $p->id) }}" class="btn btn-sm btn-outline-primary" title="Detail">
                                <i class="bi bi-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Pagination -->
<div class="mt-3">
    {!! $pedagangs->links('pagination::bootstrap-5') !!}
</div>
@endsection
