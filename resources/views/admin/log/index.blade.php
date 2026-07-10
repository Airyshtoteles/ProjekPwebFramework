@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-list-check me-2"></i>Log Aktivitas</h4>
</div>

<!-- Filter -->
<div class="dashboard-card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label small">Pengguna</label>
                <select name="user" class="form-select">
                    <option value="">Semua Pengguna</option>
                    @foreach ($users_list as $u)
                    <option value="{{ $u->id }}" {{ ($filter_user ?? 0) == $u->id ? 'selected' : '' }}>{{ $u->nama_lengkap }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Modul</label>
                <select name="modul" class="form-select">
                    <option value="">Semua</option>
                    @foreach ($modul_list as $m)
                    <option value="{{ $m }}" {{ ($filter_modul ?? '') == $m ? 'selected' : '' }}>{{ $m }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small">Dari</label>
                <input type="date" name="tanggal_mulai" class="form-control" value="{{ $filter_tanggal_mulai ?? '' }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small">Sampai</label>
                <input type="date" name="tanggal_selesai" class="form-control" value="{{ $filter_tanggal_selesai ?? '' }}">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary me-1"><i class="bi bi-search me-1"></i>Filter</button>
                <a href="{{ route('admin.log.index') }}" class="btn btn-outline-secondary">Reset</a>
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
                        <th>Waktu</th>
                        <th>Pengguna</th>
                        <th>Aksi</th>
                        <th>Modul</th>
                        <th>Detail</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logs as $log)
                    <tr>
                        <td><small>{{ format_waktu($log->created_at) }}</small></td>
                        <td><small class="fw-semibold">{{ $log->user->nama_lengkap ?? 'Sistem' }}</small></td>
                        <td>
                            @php
                                $aksi_color = match($log->aksi) {
                                    'Tambah' => 'success',
                                    'Ubah' => 'primary',
                                    'Hapus' => 'danger',
                                    'Login' => 'info',
                                    'Logout' => 'secondary',
                                    default => 'secondary',
                                };
                            @endphp
                            <span class="badge bg-{{ $aksi_color }}">{{ $log->aksi }}</span>
                        </td>
                        <td><small>{{ $log->modul }}</small></td>
                        <td><small class="text-muted">{{ $log->detail ?: '-' }}</small></td>
                        <td><small class="text-muted">{{ $log->ip_address }}</small></td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada log aktivitas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($logs->hasPages())
        <div class="p-3">{{ $logs->appends(request()->query())->links() }}</div>
        @endif
    </div>
</div>
@endsection
