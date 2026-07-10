@extends('layouts.dashboard')

@section('content')
<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card-dashboard border-primary">
            <div class="stat-icon-dashboard bg-primary-light">
                <i class="bi bi-people-fill"></i>
            </div>
            <div class="stat-info">
                <h3>{{ $pedagang_aktif }}</h3>
                <p>Pedagang Aktif</p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card-dashboard border-info">
            <div class="stat-icon-dashboard bg-info-light">
                <i class="bi bi-grid-3x3-gap-fill"></i>
            </div>
            <div class="stat-info">
                <h3>{{ $total_slot }}</h3>
                <p>Total Slot</p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card-dashboard border-success">
            <div class="stat-icon-dashboard bg-success-light">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <div class="stat-info">
                <h3>{{ $slot_terisi }} <small class="text-muted fs-6">({{ $persen_terisi }}%)</small></h3>
                <p>Slot Terisi</p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card-dashboard border-accent">
            <div class="stat-icon-dashboard bg-accent-light">
                <i class="bi bi-cash-coin"></i>
            </div>
            <div class="stat-info">
                <h3>{{ format_rupiah($pendapatan_bulan) }}</h3>
                <p>Pendapatan Bulan Ini</p>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="dashboard-card">
            <div class="card-header">
                <h5><i class="bi bi-bar-chart-fill me-2"></i>Pendapatan Bulanan</h5>
            </div>
            <div class="card-body">
                <canvas id="incomeChart" height="300"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="dashboard-card">
            <div class="card-header">
                <h5><i class="bi bi-pie-chart-fill me-2"></i>Okupansi Slot</h5>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="slotChart" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Alerts Row -->
@if ($pending_pedagang > 0 || $pending_payment > 0)
<div class="row g-3 mb-4">
    <div class="col-12">
        <div class="dashboard-card">
            <div class="card-header">
                <h5><i class="bi bi-exclamation-triangle-fill me-2"></i>Perlu Perhatian</h5>
            </div>
            <div class="card-body">
                @if ($pending_pedagang > 0)
                <div class="alert-card alert-card-warning">
                    <div class="alert-card-icon bg-warning text-dark">
                        <i class="bi bi-person-exclamation"></i>
                    </div>
                    <div class="alert-card-content">
                        <h6>{{ $pending_pedagang }} Pedagang Menunggu Persetujuan</h6>
                        <p>Ada pedagang baru yang mendaftar dan menunggu verifikasi dari admin.</p>
                        <a href="{{ route('admin.pedagang.index', ['status' => 'menunggu']) }}" class="btn btn-sm btn-warning mt-1">Lihat Daftar</a>
                    </div>
                </div>
                @endif
                @if ($pending_payment > 0)
                <div class="alert-card alert-card-info">
                    <div class="alert-card-icon bg-info text-white">
                        <i class="bi bi-receipt-cutoff"></i>
                    </div>
                    <div class="alert-card-content">
                        <h6>{{ $pending_payment }} Pembayaran Menunggu Verifikasi</h6>
                        <p>Ada pembayaran yang perlu diverifikasi oleh admin.</p>
                        <a href="{{ route('admin.pembayaran.index', ['status' => 'pending']) }}" class="btn btn-sm btn-info mt-1">Lihat Daftar</a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endif

<!-- Recent Activity & Recent Payments -->
<div class="row g-3 mb-4">
    <div class="col-lg-7">
        <div class="dashboard-card">
            <div class="card-header">
                <h5><i class="bi bi-clock-history me-2"></i>Aktivitas Terkini</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Pengguna</th>
                                <th>Aksi</th>
                                <th>Modul</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($recent_logs->isEmpty())
                            <tr><td colspan="4" class="text-center text-muted py-3">Belum ada aktivitas.</td></tr>
                            @else
                            @foreach ($recent_logs as $log)
                            <tr>
                                <td><small>{{ $log->user->nama_lengkap ?? 'Sistem' }}</small></td>
                                <td><small>{{ $log->aksi }}</small></td>
                                <td><small><span class="badge bg-secondary">{{ $log->modul }}</span></small></td>
                                <td><small class="text-muted">{{ format_waktu($log->created_at) }}</small></td>
                            </tr>
                            @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="dashboard-card">
            <div class="card-header">
                <h5><i class="bi bi-cash-stack me-2"></i>Pembayaran Terbaru</h5>
                <a href="{{ route('admin.pembayaran.index') }}" class="card-header-action">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Pedagang</th>
                                <th>Jumlah</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($recent_payments->isEmpty())
                            <tr><td colspan="3" class="text-center text-muted py-3">Belum ada pembayaran.</td></tr>
                            @else
                            @foreach ($recent_payments as $pay)
                            <tr>
                                <td>
                                    <small class="fw-semibold">{{ $pay->pedagang->nama_usaha ?? '-' }}</small><br>
                                    <small class="text-muted">{{ $pay->slot->kode_slot ?? '-' }}</small>
                                </td>
                                <td><small>{{ format_rupiah($pay->jumlah_bayar) }}</small></td>
                                <td>{!! status_badge($pay->status) !!}</td>
                            </tr>
                            @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
(function() {
    function init() {
        // Monthly Income Bar Chart
        var incomeData = @json($chart_data);
        var incomeCtx = document.getElementById('incomeChart');
        if (incomeCtx) {
            var existingIncomeChart = Chart.getChart(incomeCtx);
            if (existingIncomeChart) {
                existingIncomeChart.destroy();
            }
            new Chart(incomeCtx, {
                type: 'bar',
                data: {
                    labels: incomeData.map(function(d) { return d.label; }),
                    datasets: [{
                        label: 'Pendapatan (Rp)',
                        data: incomeData.map(function(d) { return d.value; }),
                        backgroundColor: 'rgba(26, 86, 50, 0.7)',
                        borderColor: '#1a5632',
                        borderWidth: 1,
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function(ctx) { return 'Rp ' + ctx.parsed.y.toLocaleString('id-ID'); }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(val) { return 'Rp ' + val.toLocaleString('id-ID'); }
                            }
                        }
                    }
                }
            });
        }

        // Slot Occupancy Doughnut Chart
        var slotCtx = document.getElementById('slotChart');
        if (slotCtx) {
            var existingSlotChart = Chart.getChart(slotCtx);
            if (existingSlotChart) {
                existingSlotChart.destroy();
            }
            new Chart(slotCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Terisi', 'Tersedia', 'Perbaikan', 'Dipesan'],
                    datasets: [{
                        data: [{{ $slot_terisi }}, {{ $slot_tersedia }}, {{ $slot_perbaikan }}, {{ $slot_dipesan }}],
                        backgroundColor: ['#dc3545', '#28a745', '#6c757d', '#ffc107'],
                        borderWidth: 2,
                        borderColor: '#fff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'bottom', labels: { padding: 15 } }
                    },
                    cutout: '65%'
                }
            });
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
</script>
@endsection
