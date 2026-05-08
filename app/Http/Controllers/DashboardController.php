<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Anggota;
use App\Akun;
use App\Transaksi;
use DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Dashboard untuk anggota
     */
    public function memberDashboard()
    {
        $nik = session('user_id');
        
        // Get data anggota
        $anggota = Anggota::find($nik);
        if (!$anggota) {
            return redirect('/')->with('error', 'Data anggota tidak ditemukan');
        }
        
        // Get data akun
        $akun = Akun::where('NIK', $nik)->first();
        
        // Statistik
        $totalSimpanan = $akun ? $akun->debit : 0;
        $totalPinjaman = $akun ? $akun->kredit : 0;
        $sisaHutang = $totalPinjaman;
        
        // Riwayat transaksi terakhir (5 transaksi)
        $riwayatTransaksi = Transaksi::where('idAnggota', $nik)
            ->orderBy('tanggal', 'desc')
            ->limit(5)
            ->get();
        
        // Hitung total transaksi per jenis
        $totalSimpan = Transaksi::where('idAnggota', $nik)
            ->where('jenisTransaksi', 'Simpanan')
            ->sum('jumlahUang');
            
        $totalPinjam = Transaksi::where('idAnggota', $nik)
            ->where('jenisTransaksi', 'Pinjaman')
            ->sum('jumlahUang');
            
        $totalTransfer = Transaksi::where('idAnggota', $nik)
            ->whereIn('jenisTransaksi', ['Transfer Keluar', 'Transfer Masuk'])
            ->sum('jumlahUang');
        
        // Jadwal angsuran berikutnya (jika ada)
        $angsuranBerikutnya = DB::table('loan_schedules')
            ->join('transaksi', 'loan_schedules.noTransaksi', '=', 'transaksi.noTransaksi')
            ->where('transaksi.idAnggota', $nik)
            ->where('loan_schedules.status', 'pending')
            ->where('loan_schedules.due_date', '>=', now())
            ->orderBy('loan_schedules.due_date', 'asc')
            ->first();
        
        // Notifikasi belum dibaca
        $unreadNotifications = DB::table('notifications')
            ->where('user_type', 'anggota')
            ->where('user_id', $nik)
            ->where('is_read', 0)
            ->count();
        
        return view('dashboard.member', compact(
            'anggota',
            'akun',
            'totalSimpanan',
            'totalPinjaman',
            'sisaHutang',
            'riwayatTransaksi',
            'totalSimpan',
            'totalPinjam',
            'totalTransfer',
            'angsuranBerikutnya',
            'unreadNotifications'
        ));
    }
    
    /**
     * Dashboard untuk pengurus/admin
     */
    public function adminDashboard()
    {
        // Statistik umum
        $totalAnggota = Anggota::count();
        $totalAnggotaAktif = Anggota::where('status', 'active')->count();
        $totalAset = DB::table('akun')->sum('debit');
        $totalPinjaman = DB::table('akun')->sum('kredit');
        $totalSaldoKoperasi = $totalAset - $totalPinjaman;
        
        // Pinjaman aktif
        $pinjamanAktif = Transaksi::where('jenisTransaksi', 'Pinjaman')
            ->count();
        
        // Transaksi hari ini
        $transaksiHariIni = Transaksi::whereDate('tanggal', today())->count();
        $nominalTransaksiHariIni = Transaksi::whereDate('tanggal', today())
            ->sum('jumlahUang');
        
        // Member growth (bulan ini vs bulan lalu)
        $memberBulanIni = Anggota::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
            
        $memberBulanLalu = Anggota::whereMonth('created_at', now()->subMonth()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        
        // Top savers (5 anggota dengan saldo terbesar)
        $topSavers = DB::table('akun')
            ->join('anggota', 'akun.NIK', '=', 'anggota.NIK')
            ->orderBy('akun.debit', 'desc')
            ->limit(5)
            ->select('anggota.namaLengkap', 'akun.debit', 'akun.kredit')
            ->get();
        
        // Pinjaman overdue
        $pinjamanOverdue = DB::table('loan_schedules')
            ->where('status', 'overdue')
            ->count();
        
        // Pending approvals (jika ada sistem approval)
        $pendingApprovals = DB::table('transaksi')
            ->where('status', 'pending')
            ->count();
        
        // Notifikasi belum dibaca
        $unreadNotifications = DB::table('notifications')
            ->where('user_type', 'pengurus')
            ->where('is_read', 0)
            ->count();
        
        // Data untuk chart (transaksi 7 hari terakhir)
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $count = Transaksi::whereDate('tanggal', $date)->count();
            $amount = Transaksi::whereDate('tanggal', $date)->sum('jumlahUang');
            $chartData[] = [
                'date' => $date->format('Y-m-d'),
                'label' => $date->format('d M'),
                'count' => $count,
                'amount' => $amount
            ];
        }
        
        return view('dashboard.admin', compact(
            'totalAnggota',
            'totalAnggotaAktif',
            'totalAset',
            'totalPinjaman',
            'totalSaldoKoperasi',
            'pinjamanAktif',
            'transaksiHariIni',
            'nominalTransaksiHariIni',
            'memberBulanIni',
            'memberBulanLalu',
            'topSavers',
            'pinjamanOverdue',
            'pendingApprovals',
            'unreadNotifications',
            'chartData'
        ));
    }
}
