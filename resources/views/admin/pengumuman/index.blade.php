@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-megaphone me-2"></i>Pengumuman</h4>
    <a href="{{ route('admin.pengumuman.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle me-1"></i>Tambah Pengumuman</a>
</div>

<div class="dashboard-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Judul</th>
                        <th>Tipe</th>
                        <th>Tampil Di</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $p)
                    <tr>
                        <td class="fw-semibold">{{ $p->judul }}</td>
                        <td><span class="badge bg-info text-dark">{{ ucfirst($p->tipe ?? 'info') }}</span></td>
                        <td><small>{{ ucfirst($p->tampil_di ?? '-') }}</small></td>
                        <td><small>{{ format_tanggal($p->created_at) }}</small></td>
                        <td>{!! $p->is_active ? '<span class="badge bg-success">Aktif</span>' : '<span class="badge bg-secondary">Nonaktif</span>' !!}</td>
                        <td>
                            <a href="{{ route('admin.pengumuman.edit', $p->id) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.pengumuman.delete', $p->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus pengumuman ini?')" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada pengumuman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($rows->hasPages())
        <div class="p-3">{{ $rows->links() }}</div>
        @endif
    </div>
</div>
@endsection
