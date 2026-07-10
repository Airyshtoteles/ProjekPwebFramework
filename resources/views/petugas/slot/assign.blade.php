@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-arrow-left-right me-2"></i>Assign Slot</h4>
    <a href="{{ route('petugas.slot.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>

<div class="row g-3">
    <!-- Slot Info -->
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

    <!-- Assign Form -->
    <div class="col-md-7">
        <div class="dashboard-card">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-person-check me-2"></i>Assign / Unassign Pedagang</h6></div>
            <div class="card-body">
                @if ($slot->pedagang_id)
                    <!-- Currently assigned: show unassign option -->
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-1"></i>
                        Slot ini saat ini ditempati oleh <strong>{{ $slot->pedagang->nama_usaha }}</strong>.
                    </div>
                    <form method="POST" action="{{ route('petugas.slot.assign', $slot->id) }}">
                        @csrf
                        <input type="hidden" name="action" value="unassign">
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin melepas pedagang dari slot ini?')">
                            <i class="bi bi-x-circle me-1"></i>Lepas Pedagang dari Slot
                        </button>
                    </form>

                    <hr>
                @endif

                @if ($slot->status === 'perbaikan')
                    <div class="alert alert-warning">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        Slot ini sedang dalam status <strong>perbaikan</strong>. Tidak dapat di-assign.
                    </div>
                @else
                    <form method="POST" action="{{ route('petugas.slot.assign', $slot->id) }}">
                        @csrf
                        <input type="hidden" name="action" value="assign">

                        <div class="mb-3">
                            <label for="pedagang_id" class="form-label">Pilih Pedagang <span class="text-danger">*</span></label>
                            @if ($unassigned_merchants->isEmpty())
                                <div class="alert alert-secondary">
                                    <i class="bi bi-info-circle me-1"></i>Tidak ada pedagang aktif yang belum memiliki slot.
                                </div>
                            @else
                                <select name="pedagang_id" id="pedagang_id" class="form-select" required>
                                    <option value="">-- Pilih Pedagang --</option>
                                    @foreach ($unassigned_merchants as $m)
                                        <option value="{{ $m->id }}">{{ $m->nama_usaha }} ({{ $m->user->nama_lengkap ?? '-' }})</option>
                                    @endforeach
                                </select>
                                <div class="mt-3">
                                    <button type="submit" class="btn btn-success">
                                        <i class="bi bi-check-circle me-1"></i>Assign Pedagang ke Slot
                                    </button>
                                </div>
                            @endif
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
