@extends('layouts.masterAdmin')

@section('title', 'Laporan Anggota')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Laporan Anggota</h1>
        <div>
            <a href="{{ route('reports.dashboard') }}" class="btn btn-sm btn-secondary shadow-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Search Form -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Cari Anggota</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('reports.members') }}" class="form-inline">
                <div class="form-group mr-3">
                    <input type="text" name="search" id="search" class="form-control" 
                           placeholder="Cari nama atau no anggota..." value="{{ $search }}">
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Cari
                </button>
                @if($search)
                <a href="{{ route('reports.members') }}" class="btn btn-secondary ml-2">
                    <i class="fas fa-times"></i> Reset
                </a>
                @endif
            </form>
        </div>
    </div>

    <!-- Members Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                Daftar Anggota ({{ $members->count() }} anggota)
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No Anggota</th>
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>No HP</th>
                            <th>Total Simpanan</th>
                            <th>Total Pinjaman</th>
                            <th>Sisa Pinjaman</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($members as $index => $member)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $member->no_anggota }}</strong></td>
                            <td>{{ $member->nama }}</td>
                            <td>{{ Str::limit($member->alamat, 30) }}</td>
                            <td>{{ $member->noHP ?? '-' }}</td>
                            <td class="text-success font-weight-bold">
                                Rp {{ number_format($member->total_simpanan ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="text-info font-weight-bold">
                                Rp {{ number_format($member->total_pinjaman ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="{{ ($member->sisa_pinjaman ?? 0) > 0 ? 'text-danger' : 'text-success' }} font-weight-bold">
                                @if(($member->sisa_pinjaman ?? 0) > 0)
                                    Rp {{ number_format($member->sisa_pinjaman, 0, ',', '.') }}
                                @else
                                    Lunas
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('anggota.show', $member->id_anggota) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                <i class="fas fa-users-slash fa-3x mb-3"></i><br>
                                @if($search)
                                    Tidak ada anggota ditemukan dengan kata kunci "{{ $search }}"
                                @else
                                    Belum ada data anggota
                                @endif
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Summary Stats -->
    <div class="row">
        <div class="col-md-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Anggota</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $members->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Simpanan Semua Anggota</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                        Rp {{ number_format($members->sum('total_simpanan'), 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total Pinjaman Aktif</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                        Rp {{ number_format($members->sum('total_pinjaman'), 0, ',', '.') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
