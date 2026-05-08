@extends('master')

@section('title', 'Pusat Notifikasi - Anggota')

@section('content')
<div class="container">
    <div class="row">
        <!-- Left Column -->
        <div class="col-md-8">
            <!-- Active Loans Alert -->
            @if($activeLoans->count() > 0)
            <div class="card card-info mb-3">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-hand-holding-usd"></i> 
                        Pinjaman Aktif ({{ $activeLoans->count() }})
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>No. Transaksi</th>
                                    <th>Nominal</th>
                                    <th>Sisa Kredit</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($activeLoans as $loan)
                                <tr>
                                    <td>{{ $loan->noTransaksi }}</td>
                                    <td>Rp {{ number_format($loan->nominal, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($loan->kredit, 0, ',', '.') }}</td>
                                    <td>{{ date('d/m/Y', strtotime($loan->tgl)) }}</td>
                                    <td>
                                        @if($loan->days_active > 25)
                                            <span class="badge badge-warning">Segera Bayar</span>
                                        @else
                                            <span class="badge badge-success">Aman</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

            <!-- Recent Transactions -->
            <div class="card mb-3">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-history"></i> 
                        10 Transaksi Terakhir
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-striped table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>No. Transaksi</th>
                                    <th>Jenis</th>
                                    <th>Nominal</th>
                                    <th>Kredit</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentTransactions as $trans)
                                <tr>
                                    <td>{{ $trans->noTransaksi }}</td>
                                    <td>
                                        @if($trans->jenis == 'S')
                                            <span class="badge badge-success">Simpanan</span>
                                        @elseif($trans->jenis == 'P')
                                            <span class="badge badge-warning">Pinjaman</span>
                                        @elseif($trans->jenis == 'T')
                                            <span class="badge badge-info">Transfer</span>
                                        @endif
                                    </td>
                                    <td>Rp {{ number_format($trans->nominal, 0, ',', '.') }}</td>
                                    <td>Rp {{ number_format($trans->kredit, 0, ',', '.') }}</td>
                                    <td>{{ date('d/m/Y', strtotime($trans->tgl)) }}</td>
                                    <td>
                                        @if($trans->status == 'active')
                                            <span class="badge badge-success">Aktif</span>
                                        @elseif($trans->status == 'pending')
                                            <span class="badge badge-warning">Pending</span>
                                        @else
                                            <span class="badge badge-secondary">{{ ucfirst($trans->status) }}</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        Belum ada transaksi
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer text-center">
                    <a href="{{ url('home/riwayat') }}" class="btn btn-sm btn-outline-primary">
                        Lihat Semua Transaksi
                    </a>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="col-md-4">
            <!-- Member Info Card -->
            <div class="card mb-3">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0"><i class="fas fa-user-circle"></i> Informasi Anggota</h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <i class="fas fa-user-circle text-success" style="font-size: 4rem;"></i>
                        <h5 class="mt-2">{{ $anggota->nama }}</h5>
                        <small class="text-muted">{{ $anggota->nik }}</small>
                    </div>
                    <hr>
                    <div class="row text-center">
                        <div class="col-12 mb-2">
                            <div class="border rounded p-2">
                                <h6 class="text-success">Rp {{ number_format($stats['savings_balance'], 0, ',', '.') }}</h6>
                                <small class="text-muted">Saldo Simpanan</small>
                            </div>
                        </div>
                        <div class="col-6 mb-2">
                            <div class="border rounded p-2">
                                <h6 class="text-warning">{{ $stats['active_loans'] }}</h6>
                                <small class="text-muted">Pinjaman Aktif</small>
                            </div>
                        </div>
                        <div class="col-6 mb-2">
                            <div class="border rounded p-2">
                                <h6 class="text-info">{{ $stats['total_transactions'] }}</h6>
                                <small class="text-muted">Total Transaksi</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0"><i class="fas fa-bolt"></i> Aksi Cepat</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ url('home/simpanan') }}" class="btn btn-success btn-sm">
                            <i class="fas fa-plus-circle"></i> Setor Simpanan
                        </a>
                        <a href="{{ url('home/pinjaman') }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-hand-holding-usd"></i> Ajukan Pinjaman
                        </a>
                        <a href="{{ url('home/transferan') }}" class="btn btn-info btn-sm">
                            <i class="fas fa-exchange-alt"></i> Transfer
                        </a>
                        <a href="{{ url('home/pelunasan') }}" class="btn btn-danger btn-sm">
                            <i class="fas fa-check-circle"></i> Pelunasan Pinjaman
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .card-info { border-left: 4px solid #17a2b8; }
    .card-success { border-left: 4px solid #28a745; }
    .card-warning { border-left: 4px solid #ffc107; }
    .card-danger { border-left: 4px solid #dc3545; }
</style>
@endsection
