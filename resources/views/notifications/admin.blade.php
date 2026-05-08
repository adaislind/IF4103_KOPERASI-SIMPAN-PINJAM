@extends('masterAdmin')

@section('title', 'Pusat Notifikasi - Admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Left Column -->
        <div class="col-md-8">
            <!-- Pending Loans Alert -->
            @if($pendingLoans->count() > 0)
            <div class="card card-warning mb-3">
                <div class="card-header bg-warning text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-exclamation-triangle"></i> 
                        Pinjaman Menunggu Persetujuan ({{ $pendingLoans->count() }})
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>No. Transaksi</th>
                                    <th>Nama Anggota</th>
                                    <th>Nominal</th>
                                    <th>Tanggal</th>
                                    <th>Hari Pending</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendingLoans as $loan)
                                <tr>
                                    <td>{{ $loan->noTransaksi }}</td>
                                    <td>{{ $loan->nama }}</td>
                                    <td>Rp {{ number_format($loan->nominal, 0, ',', '.') }}</td>
                                    <td>{{ date('d/m/Y', strtotime($loan->tgl)) }}</td>
                                    <td>
                                        <span class="badge badge-{{ $loan->days_pending > 7 ? 'danger' : 'warning' }}">
                                            {{ $loan->days_pending }} hari
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.loans.show', $loan->noTransaksi) }}" 
                                           class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i> Review
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            <!-- Overdue Loans Alert -->
            @if($overdueLoans->count() > 0)
            <div class="card card-danger mb-3">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-bell"></i> 
                        Pinjaman Jatuh Tempo ({{ $overdueLoans->count() }})
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>No. Transaksi</th>
                                    <th>Nama Anggota</th>
                                    <th>Sisa Kredit</th>
                                    <th>Tanggal</th>
                                    <th>Keterlambatan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($overdueLoans as $loan)
                                <tr>
                                    <td>{{ $loan->noTransaksi }}</td>
                                    <td>{{ $loan->nama }}</td>
                                    <td>Rp {{ number_format($loan->kredit, 0, ',', '.') }}</td>
                                    <td>{{ date('d/m/Y', strtotime($loan->tgl)) }}</td>
                                    <td>
                                        <span class="badge badge-danger">
                                            {{ $loan->days_overdue - 30 }} hari
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ url('homePengurus/detail/' . $loan->idAnggota) }}" 
                                           class="btn btn-sm btn-info">
                                            <i class="fas fa-user"></i> Lihat Profil
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            <!-- No Notifications -->
            @if($pendingLoans->count() == 0 && $overdueLoans->count() == 0)
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                    <h4 class="mt-3">Tidak Ada Notifikasi Baru</h4>
                    <p class="text-muted">Semua pinjaman telah diproses dan tidak ada yang jatuh tempo.</p>
                </div>
            </div>
            @endif
        </div>

        <!-- Right Column -->
        <div class="col-md-4">
            <!-- Statistics Card -->
            <div class="card mb-3">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0"><i class="fas fa-chart-bar"></i> Statistik Notifikasi</h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6 mb-3">
                            <div class="border rounded p-3">
                                <h3 class="text-warning">{{ $stats['pending_loans'] }}</h3>
                                <small class="text-muted">Pending Loans</small>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="border rounded p-3">
                                <h3 class="text-danger">{{ $stats['overdue_loans'] }}</h3>
                                <small class="text-muted">Overdue Loans</small>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="border rounded p-3">
                                <h3 class="text-info">{{ $stats['total_activities'] }}</h3>
                                <small class="text-muted">Total Aktivitas</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activities -->
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0"><i class="fas fa-history"></i> Aktivitas Terbaru</h6>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($recentActivities as $activity)
                        <div class="list-group-item px-3 py-2">
                            <div class="d-flex w-100 justify-content-between">
                                <small class="text-muted">{{ $activity->action }}</small>
                                <small class="text-muted">{{ \Carbon\Carbon::parse($activity->created_at)->diffForHumans() }}</small>
                            </div>
                            <p class="mb-1 small">
                                <strong>{{ $activity->nama ?: $activity->username }}</strong>
                            </p>
                            <small class="text-muted">{{ $activity->description }}</small>
                        </div>
                        @empty
                        <div class="list-group-item text-center text-muted py-4">
                            Belum ada aktivitas
                        </div>
                        @endforelse
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ route('reports.dashboard') }}" class="btn btn-sm btn-outline-primary">
                        Lihat Semua Aktivitas
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .card-warning { border-left: 4px solid #ffc107; }
    .card-danger { border-left: 4px solid #dc3545; }
    .list-group-item:hover { background-color: #f8f9fa; }
</style>
@endsection
