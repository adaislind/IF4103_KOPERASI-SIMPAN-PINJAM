@extends('layouts.app')

@section('title', 'Dashboard Anggota')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-2 sidebar bg-light p-3">
            <div class="text-center mb-4">
                <img src="{{ asset('assets/logo.png') }}" alt="Logo" style="width: 80px;">
                <h5 class="mt-2">KSP Dashboard</h5>
            </div>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('dashboard.member') }}">
                        <i class="fas fa-home"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('transaksi.index') }}">
                        <i class="fas fa-exchange-alt"></i> Transaksi
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('profile.index') }}">
                        <i class="fas fa-user"></i> Profil Saya
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('notifications.index') }}">
                        <i class="fas fa-bell"></i> Notifikasi
                        @if($unreadNotifications > 0)
                            <span class="badge badge-danger">{{ $unreadNotifications }}</span>
                        @endif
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
            <h2 class="mb-4">Selamat Datang, {{ $anggota->namaLengkap }}</h2>
            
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

            <!-- Statistik Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h6>Total Simpanan</h6>
                            <h3>Rp {{ number_format($totalSimpanan, 0, ',', '.') }}</h3>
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
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <h6>Sisa Hutang</h6>
                            <h3>Rp {{ number_format($sisaHutang, 0, ',', '.') }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h6>Saldo Aktif</h6>
                            <h3>Rp {{ number_format($totalSimpanan - $sisaHutang, 0, ',', '.') }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Angsuran Berikutnya -->
            @if($angsuranBerikutnya)
            <div class="card mb-4 border-warning">
                <div class="card-header bg-warning text-dark">
                    <h5><i class="fas fa-exclamation-triangle"></i> Angsuran Berikutnya</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <strong>Tanggal Jatuh Tempo:</strong><br>
                            {{ \Carbon\Carbon::parse($angsuranBerikutnya->due_date)->format('d M Y') }}
                        </div>
                        <div class="col-md-3">
                            <strong>Jumlah Angsuran:</strong><br>
                            Rp {{ number_format($angsuranBerikutnya->total_amount, 0, ',', '.') }}
                        </div>
                        <div class="col-md-3">
                            <strong>Sisa yang Harus Dibayar:</strong><br>
                            Rp {{ number_format($angsuranBerikutnya->total_amount - $angsuranBerikutnya->paid_amount, 0, ',', '.') }}
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('angsuran.bayar', $angsuranBerikutnya->id) }}" class="btn btn-warning btn-sm">
                                Bayar Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Ringkasan Transaksi -->
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <h6>Total Simpanan</h6>
                            <h4 class="text-success">Rp {{ number_format($totalSimpan, 0, ',', '.') }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <h6>Total Pinjaman</h6>
                            <h4 class="text-danger">Rp {{ number_format($totalPinjam, 0, ',', '.') }}</h4>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body text-center">
                            <h6>Total Transfer</h6>
                            <h4 class="text-info">Rp {{ number_format($totalTransfer, 0, ',', '.') }}</h4>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Riwayat Transaksi -->
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-history"></i> 5 Transaksi Terakhir</h5>
                </div>
                <div class="card-body">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>No. Transaksi</th>
                                <th>Tanggal</th>
                                <th>Jenis</th>
                                <th>Jumlah</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayatTransaksi as $transaksi)
                                <tr>
                                    <td>{{ $transaksi->noTransaksi }}</td>
                                    <td>{{ \Carbon\Carbon::parse($transaksi->tanggal)->format('d M Y') }}</td>
                                    <td>
                                        <span class="badge 
                                            @if($transaksi->jenisTransaksi == 'Simpanan') badge-success
                                            @elseif($transaksi->jenisTransaksi == 'Pinjaman') badge-danger
                                            @elseif($transaksi->jenisTransaksi == 'Transfer Keluar') badge-warning
                                            @elseif($transaksi->jenisTransaksi == 'Transfer Masuk') badge-info
                                            @else badge-secondary
                                            @endif">
                                            {{ $transaksi->jenisTransaksi }}
                                        </span>
                                    </td>
                                    <td>Rp {{ number_format($transaksi->jumlahUang, 0, ',', '.') }}</td>
                                    <td>{{ $transaksi->keterangan ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">Belum ada transaksi</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <a href="{{ route('transaksi.index') }}" class="btn btn-outline-primary btn-sm">
                        Lihat Semua Transaksi
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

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
