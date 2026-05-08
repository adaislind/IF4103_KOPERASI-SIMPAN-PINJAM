@extends('masterAdmin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-file-contract mr-2"></i>
                        Approval Pinjaman
                    </h3>
                    <div class="card-tools">
                        <span class="badge badge-info">{{ $pendingLoans->total() }} Pending</span>
                    </div>
                </div>
                
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                    {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
                @endif
                
                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                    {{ session('error') }}
                    <button type="button" class="close" data-dismiss="alert">
                        <span>&times;</span>
                    </button>
                </div>
                @endif
                
                <div class="card-body">
                    @if($pendingLoans->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">
                            <thead class="thead-dark">
                                <tr>
                                    <th>No. Transaksi</th>
                                    <th>Tanggal</th>
                                    <th>Nama Anggota</th>
                                    <th>Jumlah Pinjaman</th>
                                    <th>Tenor (Bulan)</th>
                                    <th>Keperluan</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendingLoans as $loan)
                                <tr>
                                    <td><strong>{{ $loan->noTransaksi }}</strong></td>
                                    <td>{{ date('d/m/Y', strtotime($loan->tglTransaksi)) }}</td>
                                    <td>
                                        {{ $loan->nama }}
                                        @if($loan->noHP)
                                        <br><small class="text-muted"><i class="fas fa-phone"></i> {{ $loan->noHP }}</small>
                                        @endif
                                    </td>
                                    <td>Rp {{ number_format($loan->nominal, 0, ',', '.') }}</td>
                                    <td>{{ $loan->tenor ?? '-' }}</td>
                                    <td>{{ Str::limit($loan->keperluan, 50) }}</td>
                                    <td>
                                        <span class="badge badge-warning">{{ ucfirst($loan->status) }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.loans.show', $loan->noTransaksi) }}" 
                                           class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <div class="mt-3">
                        {{ $pendingLoans->links() }}
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-check-circle text-success fa-4x mb-3"></i>
                        <h4>Tidak ada pinjaman pending</h4>
                        <p class="text-muted">Semua pinjaman telah diproses</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .table-hover tbody tr:hover {
        background-color: #f8f9fa;
        cursor: pointer;
    }
    .card-header {
        background-color: #007bff;
        color: white;
    }
</style>
@endpush
