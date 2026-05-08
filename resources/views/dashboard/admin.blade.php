@extends('layouts.app')

@section('title', 'Dashboard Pengurus')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar bg-dark text-white p-3">
            <div class="text-center mb-4">
                <img src="{{ asset('assets/logo.png') }}" alt="Logo" style="width: 80px;">
                <h5 class="mt-2">KSP Admin</h5>
            </div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('dashboard.admin') }}">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('anggota.index') }}">
                        <i class="fas fa-users"></i> Data Anggota
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('transaksi.index') }}">
                        <i class="fas fa-exchange-alt"></i> Transaksi
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('pinjaman.index') }}">
                        <i class="fas fa-hand-holding-usd"></i> Pinjaman
                        @if($pinjamanOverdue > 0)
                            <span class="badge badge-danger">{{ $pinjamanOverdue }}</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('laporan.index') }}">
                        <i class="fas fa-file-alt"></i> Laporan
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('pengaturan.index') }}">
                        <i class="fas fa-cog"></i> Pengaturan
                    </a>
                </li>
                <li class="nav-item mt-4">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-block">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="col-md-10 main-content p-4">
            <h2 class="mb-4">Dashboard Pengurus</h2>
            
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            @endif

            <!-- Statistik Utama -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h6>Total Anggota</h6>
                            <h3>{{ $totalAnggota }}</h3>
                            <small>Aktif: {{ $totalAnggotaAktif }}</small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h6>Total Aset</h6>
                            <h3>Rp {{ number_format($totalAset, 0, ',', '.') }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white">
                        <div class="card-body">
                            <h6>Total Pinjaman</h6>
                            <h3>Rp {{ number_format($totalPinjaman, 0, ',', '.') }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <h6>Saldo Koperasi</h6>
                            <h3>Rp {{ number_format($totalSaldoKoperasi, 0, ',', '.') }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Statistik Harian -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h6>Transaksi Hari Ini</h6>
                            <h4>{{ $transaksiHariIni }} transaksi</h4>
                            <p class="text-muted">Rp {{ number_format($nominalTransaksiHariIni, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h6>Pinjaman Aktif</h6>
                            <h4>{{ $pinjamanAktif }}</h4>
                            @if($pinjamanOverdue > 0)
                                <p class="text-danger"><i class="fas fa-exclamation-circle"></i> {{ $pinjamanOverdue }} overdue</p>
                            @else
                                <p class="text-success"><i class="fas fa-check-circle"></i> Tidak ada overdue</p>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h6>Pertumbuhan Anggota</h6>
                            <h4>{{ $memberBulanIni }} baru</h4>
                            <p class="{{ $memberBulanIni >= $memberBulanLalu ? 'text-success' : 'text-danger' }}">
                                Bulan lalu: {{ $memberBulanLalu }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chart & Top Savers -->
            <div class="row mb-4">
                <!-- Chart Transaksi 7 Hari -->
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header">
                            <h5><i class="fas fa-chart-line"></i> Grafik Transaksi (7 Hari Terakhir)</h5>
                        </div>
                        <div class="card-body">
                            <canvas id="transactionChart" height="100"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Top Savers -->
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5><i class="fas fa-trophy"></i> Top 5 Penabung</h5>
                        </div>
                        <div class="card-body">
                            <ol class="list-group list-group-numbered">
                                @foreach($topSavers as $index => $saver)
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        {{ $saver->namaLengkap }}
                                        <span class="badge badge-primary">
                                            Rp {{ number_format($saver->debit, 0, ',', '.') }}
                                        </span>
                                    </li>
                                @endforeach
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h5><i class="fas fa-bolt"></i> Aksi Cepat</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <a href="{{ route('anggota.create') }}" class="btn btn-primary btn-block">
                                        <i class="fas fa-user-plus"></i> Tambah Anggota
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="{{ route('transaksi.create') }}" class="btn btn-success btn-block">
                                        <i class="fas fa-plus-circle"></i> Transaksi Baru
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="{{ route('laporan.export') }}" class="btn btn-info btn-block">
                                        <i class="fas fa-download"></i> Export Laporan
                                    </a>
                                </div>
                                <div class="col-md-3">
                                    <a href="{{ route('notifications.broadcast') }}" class="btn btn-warning btn-block">
                                        <i class="fas fa-bullhorn"></i> Kirim Pengumuman
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pending Approvals -->
            @if($pendingApprovals > 0)
            <div class="card mb-4 border-warning">
                <div class="card-header bg-warning text-dark">
                    <h5><i class="fas fa-clock"></i> Menunggu Persetujuan</h5>
                </div>
                <div class="card-body">
                    <p>Ada <strong>{{ $pendingApprovals }}</strong> transaksi yang menunggu persetujuan Anda.</p>
                    <a href="{{ route('transaksi.pending') }}" class="btn btn-warning btn-sm">
                        Lihat Transaksi Pending
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
var ctx = document.getElementById('transactionChart').getContext('2d');
var transactionChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode(array_column($chartData, 'label')) !!},
        datasets: [{
            label: 'Jumlah Transaksi',
            data: {!! json_encode(array_column($chartData, 'count')) !!},
            borderColor: 'rgba(54, 162, 235, 1)',
            backgroundColor: 'rgba(54, 162, 235, 0.2)',
            tension: 0.4,
            fill: true
        }, {
            label: 'Nominal (Juta Rp)',
            data: {!! json_encode(array_map(function($d) { return round($d['amount'] / 1000000, 2); }, $chartData)) !!},
            borderColor: 'rgba(75, 192, 192, 1)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            tension: 0.4,
            fill: true,
            yAxisID: 'y1'
        }]
    },
    options: {
        responsive: true,
        interaction: {
            mode: 'index',
            intersect: false,
        },
        scales: {
            y: {
                beginAtZero: true,
                title: {
                    display: true,
                    text: 'Jumlah Transaksi'
                }
            },
            y1: {
                type: 'linear',
                display: true,
                position: 'right',
                grid: {
                    drawOnChartArea: false,
                },
                title: {
                    display: true,
                    text: 'Nominal (Juta Rp)'
                }
            }
        }
    }
});
</script>

<style>
.sidebar {
    min-height: 100vh;
}
.main-content {
    background-color: #f8f9fa;
}
.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}
</style>
@endsection
