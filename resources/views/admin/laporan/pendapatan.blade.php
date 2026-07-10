@extends('layouts.dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0"><i class="bi bi-graph-up-arrow me-2"></i>Laporan Pendapatan</h4>
</div>

<!-- Filter -->
<div class="dashboard-card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small">Tahun</label>
                <select name="tahun" class="form-select">
                    @foreach ($years as $y)
                    <option value="{{ $y }}" {{ $selected_year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-search me-1"></i>Tampilkan</button>
            </div>
        </form>
    </div>
</div>

<!-- Summary -->
<div class="row g-3 mb-3">
    <div class="col-md-3">
        <div class="stat-card-dashboard border-success">
            <div class="stat-icon-dashboard bg-success-light"><i class="bi bi-cash-coin"></i></div>
            <div class="stat-info"><h3>{{ format_rupiah($total_income) }}</h3><p>Total Pendapatan {{ $selected_year }}</p></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-dashboard border-info">
            <div class="stat-icon-dashboard bg-info text-white"><i class="bi bi-calculator"></i></div>
            <div class="stat-info"><h3>{{ format_rupiah($avg_monthly) }}</h3><p>Rata-rata/Bulan</p></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-dashboard border-warning">
            <div class="stat-icon-dashboard bg-warning text-dark"><i class="bi bi-star"></i></div>
            <div class="stat-info"><h3>{{ $highest_month ?: '-' }}</h3><p>Bulan Tertinggi</p></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card-dashboard border-{{ $growth !== null ? ($growth >= 0 ? 'success' : 'danger') : 'secondary' }}">
            <div class="stat-icon-dashboard bg-{{ $growth !== null ? ($growth >= 0 ? 'success-light' : 'danger') : 'secondary' }} text-{{ $growth >= 0 ? 'success' : 'white' }}"><i class="bi bi-arrow-{{ $growth !== null && $growth >= 0 ? 'up' : 'down' }}-circle"></i></div>
            <div class="stat-info">
                <h3>{{ $growth !== null ? ($growth >= 0 ? '+' : '') . $growth . '%' : '-' }}</h3>
                <p>Pertumbuhan vs {{ $prev_year }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Chart -->
<div class="dashboard-card mb-3">
    <div class="card-header"><h6 class="mb-0">Grafik Pendapatan per Bulan ({{ $selected_year }})</h6></div>
    <div class="card-body">
        <canvas id="incomeChart" style="max-height:300px;"></canvas>
    </div>
</div>

<!-- Monthly Table -->
<div class="dashboard-card">
    <div class="card-header"><h6 class="mb-0">Rincian per Bulan</h6></div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Bulan</th>
                        <th>Jumlah Transaksi</th>
                        <th>Total Pendapatan</th>
                        @if ($has_prev_year)<th>{{ $prev_year }}</th>@endif
                    </tr>
                </thead>
                <tbody>
                    @foreach ($monthly_data as $m => $data)
                    <tr>
                        <td class="fw-semibold">{{ $data['bulan'] }}</td>
                        <td>{{ $data['jumlah_transaksi'] }}</td>
                        <td>{{ format_rupiah($data['total_pendapatan']) }}</td>
                        @if ($has_prev_year)<td class="text-muted">{{ format_rupiah($prev_year_data[$m] ?? 0) }}</td>@endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
const incomeCtx = document.getElementById('incomeChart');
if (incomeCtx) {
    const labels = @json($chart_labels);
    const current = @json($chart_current);
    const datasets = [
        {
            label: 'Pendapatan {{ $selected_year }}',
            data: current,
            backgroundColor: 'rgba(42, 122, 74, 0.7)',
            borderColor: '#2a7a4a',
            borderWidth: 1
        }
    ];
    @if ($has_prev_year)
    datasets.push({
        label: 'Pendapatan {{ $prev_year }}',
        data: @json($chart_prev),
        backgroundColor: 'rgba(0, 100, 200, 0.3)',
        borderColor: 'rgba(0, 100, 200, 0.8)',
        borderWidth: 1
    });
    @endif
    new Chart(incomeCtx, {
        type: 'bar',
        data: { labels, datasets },
        options: {
            responsive: true,
            plugins: { legend: { display: true } },
            scales: { y: { beginAtZero: true } }
        }
    });
}
</script>
@endsection
