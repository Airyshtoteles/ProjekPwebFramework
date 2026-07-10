@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-person-gear me-2"></i>Manajemen Pengguna</h4>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle me-1"></i>Tambah Pengguna</a>
</div>

<!-- Filter -->
<div class="dashboard-card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small">Cari</label>
                <input type="text" name="search" class="form-control" placeholder="Nama / username / email..." value="{{ $search ?? '' }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small">Role</label>
                <select name="role" class="form-select">
                    <option value="">Semua Role</option>
                    <option value="admin" {{ ($role ?? '') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="petugas" {{ ($role ?? '') == 'petugas' ? 'selected' : '' }}>Petugas</option>
                    <option value="pedagang" {{ ($role ?? '') == 'pedagang' ? 'selected' : '' }}>Pedagang</option>
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary me-1"><i class="bi bi-search me-1"></i>Cari</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="dashboard-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama Lengkap</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $u)
                    <tr>
                        <td class="fw-semibold">{{ $u->nama_lengkap }}</td>
                        <td><small>{{ $u->username }}</small></td>
                        <td><small>{{ $u->email ?? '-' }}</small></td>
                        <td><span class="badge bg-{{ $u->role == 'admin' ? 'danger' : ($u->role == 'petugas' ? 'info' : 'success') }}">{{ ucfirst($u->role) }}</span></td>
                        <td>{!! $u->is_active ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-secondary">Nonaktif</span>' !!}</td>
                        <td>
                            <a href="{{ route('admin.users.edit', $u->id) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                            @if ($u->id !== auth()->id())
                            <form action="{{ route('admin.users.delete', $u->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus pengguna {{ $u->nama_lengkap }}?')" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada data pengguna.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
        <div class="p-3">{{ $users->appends(request()->query())->links() }}</div>
        @endif
    </div>
</div>
@endsection
