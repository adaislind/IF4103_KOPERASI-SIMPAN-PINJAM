@extends('masterAdmin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <a href="{{ route('admin.loans.index') }}" class="btn btn-secondary mb-3">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title">
                        <i class="fas fa-file-invoice-dollar mr-2"></i>
                        Detail Pengajuan Pinjaman
                    </h3>
                </div>
                
                <div class="card-body">
                    <div class="row">
                        <!-- Loan Information -->
                        <div class="col-md-6">
                            <h5 class="border-bottom pb-2">Informasi Pinjaman</h5>
                            <table class="table table-sm">
                                <tr>
                                    <td width="40%">No. Transaksi</td>
                                    <td><strong>{{ $loan->noTransaksi }}</strong></td>
                                </tr>
                                <tr>
                                    <td>Tanggal Pengajuan</td>
                                    <td>{{ date('d/m/Y H:i', strtotime($loan->tglTransaksi)) }}</td>
                                </tr>
                                <tr>
                                    <td>Jumlah Pinjaman</td>
                                    <td class="text-success font-weight-bold">
                                        Rp {{ number_format($loan->nominal, 0, ',', '.') }}
                                    </td>
                                </tr>
                                <tr>
                                    <td>Tenor</td>
                                    <td>{{ $loan->tenor ?? '12' }} bulan</td>
                                </tr>
                                <tr>
                                    <td>Keperluan</td>
                                    <td>{{ $loan->keperluan }}</td>
                                </tr>
                                <tr>
                                    <td>Status</td>
                                    <td>
                                        <span class="badge badge-warning">{{ ucfirst($loan->status) }}</span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        
                        <!-- Member Information -->
                        <div class="col-md-6">
                            <h5 class="border-bottom pb-2">Informasi Anggota</h5>
                            <table class="table table-sm">
                                <tr>
                                    <td width="40%">Nama</td>
                                    <td><strong>{{ $loan->nama }}</strong></td>
                                </tr>
                                <tr>
                                    <td>ID Anggota</td>
                                    <td>{{ $loan->idAnggota }}</td>
                                </tr>
                                <tr>
                                    <td>No. HP</td>
                                    <td>{{ $loan->noHP ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td>Email</td>
                                    <td>{{ $loan->email ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td>Pekerjaan</td>
                                    <td>{{ $loan->pekerjaan ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td>Alamat</td>
                                    <td>{{ $loan->alamat }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Member Statistics -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <h5 class="border-bottom pb-2">Riwayat Keuangan Anggota</h5>
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="info-box bg-success">
                                        <span class="info-box-icon"><i class="fas fa-piggy-bank"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Total Simpanan</span>
                                            <span class="info-box-number">
                                                Rp {{ number_format($memberStats->total_simpanan ?? 0, 0, ',', '.') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="info-box bg-danger">
                                        <span class="info-box-icon"><i class="fas fa-hand-holding-usd"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Total Pinjaman</span>
                                            <span class="info-box-number">
                                                Rp {{ number_format($memberStats->total_pinjaman ?? 0, 0, ',', '.') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="info-box bg-info">
                                        <span class="info-box-icon"><i class="fas fa-wallet"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Total Angsuran</span>
                                            <span class="info-box-number">
                                                Rp {{ number_format($memberStats->total_angsuran ?? 0, 0, ',', '.') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Recent Transaction History -->
                    @if($history->count() > 0)
                    <div class="row mt-4">
                        <div class="col-12">
                            <h5 class="border-bottom pb-2">10 Transaksi Terakhir</h5>
                            <table class="table table-sm table-bordered">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Jenis</th>
                                        <th>Nominal</th>
                                        <th>Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($history as $trans)
                                    <tr>
                                        <td>{{ date('d/m/Y', strtotime($trans->tglTransaksi)) }}</td>
                                        <td>
                                            @if($trans->jenisTransaksi == 'S')
                                            <span class="badge badge-success">Simpanan</span>
                                            @elseif($trans->jenisTransaksi == 'P')
                                            <span class="badge badge-danger">Pinjaman</span>
                                            @elseif($trans->jenisTransaksi == 'A')
                                            <span class="badge badge-info">Angsuran</span>
                                            @endif
                                        </td>
                                        <td>Rp {{ number_format($trans->nominal, 0, ',', '.') }}</td>
                                        <td>{{ $trans->keterangan }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @endif
                    
                    <!-- Approval Actions -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <h5 class="border-bottom pb-2">Aksi Approval</h5>
                            
                            @if($loan->status == 'pending')
                            <form action="{{ route('admin.loans.approve', $loan->noTransaksi) }}" method="POST" class="d-inline">
                                @csrf
                                <div class="form-group">
                                    <label>Catatan (Opsional):</label>
                                    <input type="text" name="notes" class="form-control" placeholder="Catatan untuk anggota">
                                </div>
                                <button type="submit" class="btn btn-success" 
                                        onclick="return confirm('Apakah Anda yakin ingin menyetujui pinjaman ini?')">
                                    <i class="fas fa-check"></i> Setujui Pinjaman
                                </button>
                            </form>
                            
                            <button type="button" class="btn btn-danger ml-2" data-toggle="modal" data-target="#rejectModal">
                                <i class="fas fa-times"></i> Tolak Pinjaman
                            </button>
                            
                            <!-- Reject Modal -->
                            <div class="modal fade" id="rejectModal" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('admin.loans.reject', $loan->noTransaksi) }}" method="POST">
                                            @csrf
                                            <div class="modal-header bg-danger text-white">
                                                <h5 class="modal-title">Tolak Pinjaman</h5>
                                                <button type="button" class="close text-white" data-dismiss="modal">
                                                    <span>&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="form-group">
                                                    <label>Alasan Penolakan <span class="text-danger">*</span></label>
                                                    <textarea name="rejection_reason" class="form-control" rows="4" required 
                                                              placeholder="Jelaskan alasan penolakan pinjaman ini"></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-danger">Tolak Pinjaman</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @else
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> 
                                Pinjaman ini sudah <strong>{{ ucfirst($loan->status) }}</strong> pada 
                                {{ date('d/m/Y H:i', strtotime($loan->updated_at)) }}
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .info-box {
        min-height: 80px;
    }
    .table-sm td {
        vertical-align: middle;
    }
</style>
@endpush
