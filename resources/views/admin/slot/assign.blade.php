@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-person-plus me-2"></i>Assign Pedagang ke Slot: {{ $slot->kode_slot }}</h4>
    <a href="{{ route('admin.slot.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>

<div class="row g-3">
    <div class="col-md-5">
        <div class="dashboard-card">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-pin-map me-2"></i>Info Slot</h6></div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr>
                        <td class="text-muted" style="width:130px;">Kode Slot</td>
                        <td class="fw-semibold">{{ $slot->kode_slot }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Lokasi</td>
                        <td>{{ $slot->lokasi_deskripsi ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Ukuran</td>
                        <td>{{ $slot->ukuran ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Harga Harian</td>
                        <td>{{ format_rupiah($slot->harga_harian) }}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Status</td>
                        <td>{!! status_badge($slot->status) !!}</td>
                    </tr>
                    <tr>
                        <td class="text-muted">Pedagang Saat Ini</td>
                        <td>{!! $slot->pedagang ? e($slot->pedagang->nama_usaha) : '<span class="text-muted">Tidak ada</span>' !!}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-7">
        <div class="dashboard-card">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-arrow-left-right me-2"></i>Assign / Unassign</h6></div>
            <div class="card-body">
                @if ($slot->pedagang)
                    <!-- Unassign Form -->
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-2"></i>Slot ini sudah ditempati oleh <strong>{{ $slot->pedagang->nama_usaha }}</strong>.
                    </div>
                    <form action="{{ route('admin.slot.assign.process', $slot->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="action" value="unassign">
                        <button type="submit" class="btn btn-warning" onclick="return confirm('Lepaskan pedagang dari slot ini?')">
                            <i class="bi bi-person-dash me-1"></i>Lepaskan Pedagang
                        </button>
                    </form>
                    <!-- Assign Form -->
                    <form action="{{ route('admin.slot.assign.process', $slot->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Pilih Pedagang Aktif</label>
                            <select name="pedagang_id" class="form-select">
                                <option value="">-- Lepas Pedagang (Kosongkan Slot) --</option>
                                @foreach ($pedagang_options as $p)
                                <option value="{{ $p->id }}" {{ ($slot->pedagang_id ?? 0) == $p->id ? 'selected' : '' }}>{{ $p->nama_usaha }} ({{ $p->user->nama_lengkap ?? '-' }})</option>
                                @endforeach
                            </select>
                            <small class="text-muted">Pilih pedagang untuk ditugaskan ke slot ini, atau kosongkan untuk melepas.</small>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-person-check me-1"></i>Simpan Penugasan
                        </button>
                        @if (count($pedagang_options) == 0)
                        <div class="alert alert-info mt-3 mb-0">Tidak ada pedagang aktif yang dapat ditugaskan.</div>
                        @endif
                    </form>
            </div>
        </div>
    </div>
</div>
@endsection
