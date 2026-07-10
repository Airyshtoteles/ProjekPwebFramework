@extends('layouts.dashboard')

@section('content')
<div class="content-header">
    <h2><i class="bi bi-people me-2"></i>Kelola Pedagang</h2>
    <a href="{{ route('admin.pedagang.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i>Tambah Pedagang
    </a>
</div>

<!-- Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.pedagang.index') }}" class="row g-3 align-items-end">
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua</option>
                    <option value="aktif" {{ $filter_status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ $filter_status === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    <option value="menunggu" {{ $filter_status === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Kategori</label>
                <select name="kategori" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach ($kategoris as $kat)
                    <option value="{{ $kat->id }}" {{ $filter_kategori == $kat->id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Cari</label>
                <input type="text" name="search" class="form-control" placeholder="Cari nama usaha atau pemilik..." value="{{ $search }}">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary"><i class="bi bi-search me-1"></i>Filter</button>
                <a href="{{ route('admin.pedagang.index') }}" class="btn btn-secondary"><i class="bi bi-x-circle me-1"></i>Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="table-responsive-themed">
    <table class="table table-themed mb-0">
        <thead>
            <tr>
                <th>#</th>
                <th>Foto</th>
                <th>Nama Usaha</th>
                <th>Pemilik</th>
                <th>Kategori</th>
                <th>Slot</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @if ($pedagang_list->isEmpty())
            <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada data pedagang.</td></tr>
            @else
            @foreach ($pedagang_list as $i => $pd)
            <tr>
                <td>{{ $pedagang_list->firstItem() + $i }}</td>
                <td>
                    @if (!empty($pd->foto_usaha))
                    <img src="{{ get_upload_url($pd->foto_usaha) }}" alt="Foto" class="avatar-sm">
                    @else
                    <div class="avatar-sm bg-secondary text-white d-flex align-items-center justify-content-center" style="font-size:0.7rem;">
                        <i class="bi bi-shop"></i>
                    </div>
                    @endif
                </td>
                <td class="fw-semibold">{{ $pd->nama_usaha }}</td>
                <td>{{ $pd->user->nama_lengkap ?? '-' }}</td>
                <td>{{ $pd->kategori->nama_kategori ?? '-' }}</td>
                <td>{{ $pd->slot->kode_slot ?? '-' }}</td>
                <td>{!! status_badge($pd->status) !!}</td>
                <td>
                    <a href="{{ route('admin.pedagang.show', $pd->id) }}" class="btn btn-sm btn-info" title="Detail">
                        <i class="bi bi-eye"></i>
                    </a>
                    <a href="{{ route('admin.pedagang.edit', $pd->id) }}" class="btn btn-sm btn-warning" title="Edit">
                        <i class="bi bi-pencil-square"></i>
                    </a>
                    @if ($pd->status === 'menunggu')
                    <form action="{{ route('admin.pedagang.approve', $pd->id) }}" method="POST" class="d-inline">
                        @csrf
                        <input type="hidden" name="new_status" value="aktif">
                        <button type="submit" class="btn btn-sm btn-success" title="Setujui"><i class="bi bi-check-lg"></i></button>
                    </form>
                    @endif
                    <form action="{{ route('admin.pedagang.delete', $pd->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger btn-delete" data-name="pedagang {{ $pd->nama_usaha }}">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
            @endif
        </tbody>
    </table>
</div>

<div class="mt-3">
    {{ $pedagang_list->appends(request()->query())->links() }}
</div>
@endsection
