@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-person-badge me-2"></i>Detail Pedagang</h4>
    <div>
        @if ($pedagang->status === 'menunggu')
        <form action="{{ route('petugas.pedagang.approve', $pedagang->id) }}" method="POST" class="d-inline">
            @csrf
            <input type="hidden" name="new_status" value="aktif">
            <button type="submit" class="btn btn-success btn-sm me-1" onclick="return confirm('Yakin menyetujui pedagang ini?')">
                <i class="bi bi-check-lg me-1"></i>Setujui
            </button>
        </form>
        <form action="{{ route('petugas.pedagang.approve', $pedagang->id) }}" method="POST" class="d-inline">
            @csrf
            <input type="hidden" name="new_status" value="nonaktif">
            <button type="submit" class="btn btn-danger btn-sm me-1" onclick="return confirm('Yakin menolak pedagang ini?')">
                <i class="bi bi-x-lg me-1"></i>Tolak
            </button>
        </form>
        @endif
        <a href="{{ route('petugas.pedagang.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="dashboard-card">
            <div class="card-body text-center">
                @if ($pedagang->foto_usaha)
                    <img src="{{ get_upload_url($pedagang->foto_usaha) }}" class="rounded-circle mb-3" style="width:120px;height:120px;object-fit:cover;" alt="Foto Usaha">
                @else
                    <div class="rounded-circle bg-light mx-auto mb-3 d-flex align-items-center justify-content-center" style="width:120px;height:120px;">
                        <i class="bi bi-shop fs-1 text-muted"></i>
                    </div>
                @endif
                <h5 class="mb-1">{{ $pedagang->nama_usaha }}</h5>
                <p class="text-muted small mb-2">{{ $pedagang->user->nama_lengkap ?? '-' }}</p>
                {!! status_badge($pedagang->status) !!}
                @if ($pedagang->kategori)
                    <div class="mt-2"><span class="badge bg-info text-dark">{{ $pedagang->kategori->nama_kategori }}</span></div>
                @endif
            </div>
            <div class="card-footer bg-transparent">
                <table class="table table-sm table-borderless mb-0 small">
                    <tr><td class="text-muted">No. HP</td><td>{{ $pedagang->user->no_hp ?? '-' }}</td></tr>
                    <tr><td class="text-muted">WhatsApp</td>
                        <td>
                            @if ($pedagang->no_whatsapp)
                                <a href="{{ whatsapp_link($pedagang->no_whatsapp) }}" target="_blank">{{ $pedagang->no_whatsapp }}</a>
                            @else - @endif
                        </td>
                    </tr>
                    <tr><td class="text-muted">Slot</td>
                        <td>
                            @if ($slot)
                                <span class="badge bg-primary">{{ $slot->kode_slot }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    <tr><td class="text-muted">Bergabung</td><td>{{ format_tanggal($pedagang->tanggal_bergabung) }}</td></tr>
                    <tr><td class="text-muted">Jam Buka</td><td>{{ $pedagang->jam_buka ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Hari Operasi</td><td>{{ $pedagang->hari_operasi ?? '-' }}</td></tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <!-- Galeri -->
        @if ($gallery->count() > 0)
        <div class="dashboard-card mb-3">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-images me-2"></i>Galeri ({{ $gallery->count() }} foto)</h6></div>
            <div class="card-body">
                <div class="row g-2">
                    @foreach ($gallery as $foto)
                    <div class="col-4 col-md-3">
                        <img src="{{ get_upload_url($foto->file_foto) }}" class="img-fluid rounded" style="height:90px;width:100%;object-fit:cover;">
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- Riwayat Pembayaran -->
        <div class="dashboard-card">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-receipt me-2"></i>Riwayat Pembayaran</h6></div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="table-light">
                            <tr><th>Kode</th><th>Tanggal</th><th>Jumlah</th><th>Periode</th><th>Status</th><th>Aksi</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($payments as $p)
                            <tr>
                                <td class="small">{{ $p->kode_pembayaran }}</td>
                                <td class="small">{{ format_tanggal($p->tanggal_bayar) }}</td>
                                <td class="small">{{ format_rupiah($p->jumlah_bayar) }}</td>
                                <td class="small">{{ format_tanggal($p->periode_mulai) }} - {{ format_tanggal($p->periode_selesai) }}</td>
                                <td>{!! status_badge($p->status) !!}</td>
                                <td>
                                    <a href="{{ route('petugas.pembayaran.show', $p->id) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                                    @if ($p->status === 'pending')
                                    <form action="{{ route('petugas.pembayaran.verify', $p->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-success" onclick="return confirm('Verifikasi pembayaran ini?')"><i class="bi bi-check-lg"></i></button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center text-muted py-3">Belum ada riwayat pembayaran.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
