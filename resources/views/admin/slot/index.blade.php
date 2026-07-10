@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-grid-3x3-gap me-2"></i>Slot Lapak</h4>
    <a href="{{ route('admin.slot.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Tambah Slot
    </a>
</div>

<!-- Filter -->
<div class="dashboard-card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('admin.slot.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small">Cari</label>
                <input type="text" name="search" class="form-control" placeholder="Kode slot / lokasi..." value="{{ $search ?? '' }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="tersedia" {{ ($status ?? '') === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="terisi" {{ ($status ?? '') === 'terisi' ? 'selected' : '' }}>Terisi</option>
                    <option value="perbaikan" {{ ($status ?? '') === 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                    <option value="dipesan" {{ ($status ?? '') === 'dipesan' ? 'selected' : '' }}>Dipesan</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary me-1"><i class="bi bi-search me-1"></i>Cari</button>
                <a href="{{ route('admin.slot.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Tabel -->
<div class="dashboard-card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode Slot</th>
                        <th>Lokasi</th>
                        <th>Ukuran</th>
                        <th>Harga Harian</th>
                        <th>Pedagang</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($slots as $slot)
                    <tr>
                        <td class="fw-semibold">{{ $slot->kode_slot }}</td>
                        <td><small>{{ $slot->lokasi_deskripsi ?? '-' }}</small></td>
                        <td><small>{{ $slot->ukuran ?? '-' }}</small></td>
                        <td><small>{{ format_rupiah($slot->harga_harian) }}</small></td>
                        <td>
                            @if ($slot->pedagang)
                                <a href="{{ route('admin.pedagang.show', $slot->pedagang->id) }}" class="small">{{ $slot->pedagang->nama_usaha }}</a>
                            @else
                                <small class="text-muted">Kosong</small>
                            @endif
                        </td>
                        <td>{!! status_badge($slot->status) !!}</td>
                        <td>
                            <a href="{{ route('admin.slot.edit', $slot->id) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                            <a href="{{ route('admin.slot.assign', $slot->id) }}" class="btn btn-sm btn-outline-info" title="Assign Pedagang"><i class="bi bi-person-plus"></i></a>
                            <form action="{{ route('admin.slot.delete', $slot->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus slot {{ $slot->kode_slot }}?')" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data slot.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($slots->hasPages())
        <div class="p-3">{{ $slots->appends(request()->query())->links() }}</div>
        @endif
    </div>
</div>
@endsection
