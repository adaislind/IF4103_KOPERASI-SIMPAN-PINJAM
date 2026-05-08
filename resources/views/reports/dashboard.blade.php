@extends('layouts.masterAdmin')

@section('title', 'Dashboard Laporan & Analytics')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Dashboard Laporan & Analytics</h1>
        <a href="{{ route('reports.transactions') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-download fa-sm text-white-50"></i> Lihat Laporan Lengkap
        </a>
    </div>

    <!-- Stats Cards Row -->
    <div class="row">
        <!-- Total Anggota -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Anggota</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($totalAnggota) }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Simpanan -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Simpanan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($totalSimpanan, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-piggy-bank fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Pinjaman -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Pinjaman Aktif</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($totalPinjaman, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-hand-holding-usd fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Angsuran -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Total Angsuran Dibayar</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">Rp {{ number_format($totalAngsuran, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-wallet fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row">
        <!-- Monthly Trend Chart -->
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Trend Transaksi (12 Bulan Terakhir)</h6>
                </div>
                <div class="card-body">
                    <canvas id="monthlyTrendChart" height="100"></canvas>
                </div>
            </div>
        </div>

        <!-- Distribution Chart -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Distribusi Status Pinjaman</h6>
                </div>
                <div class="card-body">
                    <canvas id="loanStatusChart" height="220"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Members & Overdue Loans -->
    <div class="row">
        <!-- Top Savers -->
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">Top 5 Penabung</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Total Simpanan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topSavers as $index => $saver)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $saver->nama }}</td>
                                    <td class="text-success font-weight-bold">
                                        Rp {{ number_format($saver->total_simpanan, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Borrowers -->
        <div class="col-lg-6">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">Top 5 Peminjam</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Total Pinjaman</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topBorrowers as $index => $borrower)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $borrower->nama }}</td>
                                    <td class="text-info font-weight-bold">
                                        Rp {{ number_format($borrower->total_pinjaman, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Overdue Loans Alert -->
    @if($overdueLoans->count() > 0)
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4 border-left-danger">
                <div class="card-header py-3 bg-danger text-white">
                    <h6 class="m-0 font-weight-bold"><i class="fas fa-exclamation-triangle"></i> Pinjaman Jatuh Tempo ({{ $overdueLoans->count() }})</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>No Anggota</th>
                                    <th>Nama</th>
                                    <th>Jumlah Pinjaman</th>
                                    <th>Jatuh Tempo</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($overdueLoans->take(5) as $loan)
                                <tr>
                                    <td>{{ $loan->no_anggota ?? '-' }}</td>
                                    <td>{{ $loan->nama }}</td>
                                    <td>Rp {{ number_format($loan->jumlah_pinjaman, 0, ',', '.') }}</td>
                                    <td class="text-danger font-weight-bold">{{ \Carbon\Carbon::parse($loan->jatuh_tempo)->format('d M Y') }}</td>
                                    <td>
                                        <span class="badge badge-danger">Overdue</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('loan-approvals.show', $loan->id_pinjaman) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($overdueLoans->count() > 5)
                    <div class="alert alert-warning mt-2">
                        <i class="fas fa-info-circle"></i> Dan {{ $overdueLoans->count() - 5 }} pinjaman lainnya yang jatuh tempo.
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Quick Reports Links -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Laporan Cepat</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('reports.transactions') }}" class="btn btn-outline-primary btn-block">
                                <i class="fas fa-file-invoice-dollar"></i><br>
                                Laporan Transaksi
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('reports.loans') }}" class="btn btn-outline-info btn-block">
                                <i class="fas fa-hand-holding-usd"></i><br>
                                Laporan Pinjaman
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('reports.members') }}" class="btn btn-outline-success btn-block">
                                <i class="fas fa-users"></i><br>
                                Laporan Anggota
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('reports.export-transactions') }}" class="btn btn-outline-secondary btn-block">
                                <i class="fas fa-download"></i><br>
                                Export CSV
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js"></script>
<script>
// Monthly Trend Chart
var ctx = document.getElementById('monthlyTrendChart').getContext('2d');
var monthlyTrendChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode(array_column($monthlyData, 'label')) !!},
        datasets: [
            {
                label: 'Simpanan',
                data: {!! json_encode(array_column($monthlyData, 'simpanan')) !!},
                borderColor: '#1cc88a',
                backgroundColor: 'rgba(28, 200, 138, 0.1)',
                tension: 0.4,
                fill: true
            },
            {
                label: 'Penarikan',
                data: {!! json_encode(array_column($monthlyData, 'penarikan')) !!},
                borderColor: '#e74a3b',
                backgroundColor: 'rgba(231, 74, 59, 0.1)',
                tension: 0.4,
                fill: true
            },
            {
                label: 'Pinjaman',
                data: {!! json_encode(array_column($monthlyData, 'pinjaman')) !!},
                borderColor: '#36b9cc',
                backgroundColor: 'rgba(54, 185, 204, 0.1)',
                tension: 0.4,
                fill: true
            },
            {
                label: 'Angsuran',
                data: {!! json_encode(array_column($monthlyData, 'angsuran')) !!},
                borderColor: '#f6c23e',
                backgroundColor: 'rgba(246, 194, 62, 0.1)',
                tension: 0.4,
                fill: true
            }
        ]
    },
    options: {
        maintainAspectRatio: false,
        responsive: true,
        scales: {
            xAxes: [{
                gridLines: {
                    display: false,
                    drawBorder: false
                }
            }],
            yAxes: [{
                ticks: {
                    beginAtZero: true,
                    callback: function(value) {
                        return 'Rp ' + value.toLocaleString('id-ID');
                    }
                },
                gridLines: {
                    color: "rgb(234, 236, 244)",
                    zeroLineColor: "rgb(234, 236, 244)",
                    drawBorder: false,
                    borderDash: [2],
                    zeroLineBorderDash: [2]
                }
            }]
        },
        legend: {
            display: true,
            position: 'top'
        }
    }
});

// Loan Status Distribution Chart
var loanStatusCtx = document.getElementById('loanStatusChart').getContext('2d');
var loanStatusChart = new Chart(loanStatusCtx, {
    type: 'doughnut',
    data: {
        labels: ['Disetujui', 'Pending', 'Ditolak', 'Lunas'],
        datasets: [{
            data: [
                {{ $summary['total_disetujui'] ?? 0 }},
                {{ $summary['total_pending'] ?? 0 }},
                {{ $summary['total_ditolak'] ?? 0 }},
                {{ $summary['total_lunas'] ?? 0 }}
            ],
            backgroundColor: [
                '#1cc88a',
                '#f6c23e',
                '#e74a3b',
                '#36b9cc'
            ],
            hoverBackgroundColor: [
                '#17a673',
                '#dda214',
                '#be2617',
                '#2c9faf'
            ],
            hoverBorderColor: "rgba(234, 236, 244, 1)"
        }]
    },
    options: {
        maintainAspectRatio: false,
        responsive: true,
        legend: {
            position: 'bottom',
            labels: {
                padding: 10,
                usePointStyle: true
            }
        },
        tooltips: {
            callbacks: {
                label: function(tooltipItem, data) {
                    var label = data.labels[tooltipItem.index] || '';
                    var value = data.datasets[tooltipItem.datasetIndex].data[tooltipItem.index];
                    return label + ': ' + value;
                }
            }
        }
    }
});
</script>
@endsection
