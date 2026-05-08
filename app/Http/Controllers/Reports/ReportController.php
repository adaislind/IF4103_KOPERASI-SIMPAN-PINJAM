<?php

namespace App\Http\Controllers\Reports;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Display report dashboard
     */
    public function index()
    {
        // Summary statistics
        $totalAnggota = DB::table('anggota')->count();
        $totalSimpanan = DB::table('transaksi')
            ->where('jenis_transaksi', 'simpanan')
            ->sum('jumlah');
        $totalPinjaman = DB::table('pinjaman')
            ->where('status', 'disetujui')
            ->sum('jumlah_pinjaman');
        $totalAngsuran = DB::table('angsuran')
            ->sum('jumlah_bayar');
        
        // Monthly trend data (last 12 months)
        $monthlyData = $this->getMonthlyTrendData();
        
        // Top savers
        $topSavers = DB::table('anggota as a')
            ->join('transaksi as t', 'a.id_anggota', '=', 't.id_anggota')
            ->where('t.jenis_transaksi', 'simpanan')
            ->select('a.id_anggota', 'a.nama', DB::raw('SUM(t.jumlah) as total_simpanan'))
            ->groupBy('a.id_anggota', 'a.nama')
            ->orderBy('total_simpanan', 'DESC')
            ->limit(5)
            ->get();
        
        // Top borrowers
        $topBorrowers = DB::table('anggota as a')
            ->join('pinjaman as p', 'a.id_anggota', '=', 'p.id_anggota')
            ->where('p.status', 'disetujui')
            ->select('a.id_anggota', 'a.nama', DB::raw('SUM(p.jumlah_pinjaman) as total_pinjaman'))
            ->groupBy('a.id_anggota', 'a.nama')
            ->orderBy('total_pinjaman', 'DESC')
            ->limit(5)
            ->get();
        
        // Overdue loans
        $overdueLoans = DB::table('pinjaman as p')
            ->join('anggota as a', 'p.id_anggota', '=', 'a.id_anggota')
            ->join('angsuran as ang', 'p.id_pinjaman', '=', 'ang.id_pinjaman')
            ->where('p.status', 'disetujui')
            ->where('ang.tanggal_bayar', '<', Carbon::now())
            ->whereNull('ang.bukti_bayar')
            ->select('p.*', 'a.nama', 'ang.tanggal_bayar as jatuh_tempo')
            ->distinct()
            ->get();
        
        return view('reports.dashboard', compact(
            'totalAnggota',
            'totalSimpanan',
            'totalPinjaman',
            'totalAngsuran',
            'monthlyData',
            'topSavers',
            'topBorrowers',
            'overdueLoans'
        ));
    }
    
    /**
     * Generate monthly transaction report
     */
    public function transactionReport(Request $request)
    {
        $month = $request->input('month', date('m'));
        $year = $request->input('year', date('Y'));
        
        $transactions = DB::table('transaksi as t')
            ->join('anggota as a', 't.id_anggota', '=', 'a.id_anggota')
            ->whereMonth('t.tanggal', $month)
            ->whereYear('t.tanggal', $year)
            ->select('t.*', 'a.nama')
            ->orderBy('t.tanggal', 'DESC')
            ->get();
        
        $summary = [
            'total_masuk' => $transactions->where('jenis_transaksi', 'simpanan')->sum('jumlah'),
            'total_keluar' => $transactions->whereIn('jenis_transaksi', ['penarikan', 'transfer'])->sum('jumlah'),
            'total_transaksi' => $transactions->count(),
        ];
        
        return view('reports.transactions', compact('transactions', 'summary', 'month', 'year'));
    }
    
    /**
     * Generate loan report
     */
    public function loanReport(Request $request)
    {
        $status = $request->input('status', 'all');
        $startDate = $request->input('start_date', Carbon::now()->subMonths(6)->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));
        
        $query = DB::table('pinjaman as p')
            ->join('anggota as a', 'p.id_anggota', '=', 'a.id_anggota')
            ->whereBetween('p.tanggal_pengajuan', [$startDate, $endDate]);
        
        if ($status !== 'all') {
            $query->where('p.status', $status);
        }
        
        $loans = $query->select('p.*', 'a.nama', 'a.no_anggota')
            ->orderBy('p.tanggal_pengajuan', 'DESC')
            ->get();
        
        $summary = [
            'total_pinjaman' => $loans->where('status', 'disetujui')->sum('jumlah_pinjaman'),
            'total_disetujui' => $loans->where('status', 'disetujui')->count(),
            'total_pending' => $loans->where('status', 'pending')->count(),
            'total_ditolak' => $loans->where('status', 'ditolak')->count(),
            'total_lunas' => $loans->where('status', 'lunas')->count(),
        ];
        
        return view('reports.loans', compact('loans', 'summary', 'status', 'startDate', 'endDate'));
    }
    
    /**
     * Generate member report
     */
    public function memberReport(Request $request)
    {
        $search = $request->input('search', '');
        
        $members = DB::table('anggota')
            ->when($search, function($q) use ($search) {
                return $q->where(function($q2) use ($search) {
                    $q2->where('nama', 'LIKE', "%{$search}%")
                       ->orWhere('no_anggota', 'LIKE', "%{$search}%");
                });
            })
            ->orderBy('created_at', 'DESC')
            ->get();
        
        // Add summary data for each member
        foreach ($members as $member) {
            $member->total_simpanan = DB::table('transaksi')
                ->where('id_anggota', $member->id_anggota)
                ->where('jenis_transaksi', 'simpanan')
                ->sum('jumlah');
            
            $member->total_pinjaman = DB::table('pinjaman')
                ->where('id_anggota', $member->id_anggota)
                ->where('status', 'disetujui')
                ->sum('jumlah_pinjaman');
            
            $member->sisa_pinjaman = DB::table('pinjaman')
                ->where('id_anggota', $member->id_anggota)
                ->where('status', 'disetujui')
                ->sum('jumlah_pinjaman') - 
                DB::table('angsuran')
                ->join('pinjaman', 'angsuran.id_pinjaman', '=', 'pinjaman.id_pinjaman')
                ->where('pinjaman.id_anggota', $member->id_anggota)
                ->sum('angsuran.jumlah_bayar');
        }
        
        return view('reports.members', compact('members', 'search'));
    }
    
    /**
     * Export transaction report to CSV
     */
    public function exportTransactions(Request $request)
    {
        $month = $request->input('month', date('m'));
        $year = $request->input('year', date('Y'));
        
        $transactions = DB::table('transaksi as t')
            ->join('anggota as a', 't.id_anggota', '=', 'a.id_anggota')
            ->whereMonth('t.tanggal', $month)
            ->whereYear('t.tanggal', $year)
            ->select('t.*', 'a.nama', 'a.no_anggota')
            ->orderBy('t.tanggal', 'DESC')
            ->get();
        
        $filename = "laporan_transaksi_{$year}_{$month}.csv";
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];
        
        $callback = function() use ($transactions) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Headers
            fputcsv($file, [
                'Tanggal',
                'No Anggota',
                'Nama',
                'Jenis Transaksi',
                'Jumlah',
                'Keterangan'
            ]);
            
            // Data
            foreach ($transactions as $trx) {
                fputcsv($file, [
                    $trx->tanggal,
                    $trx->no_anggota ?? '-',
                    $trx->nama,
                    $trx->jenis_transaksi,
                    number_format($trx->jumlah, 0, ',', '.'),
                    $trx->keterangan ?? '-'
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    /**
     * Export loan report to CSV
     */
    public function exportLoans(Request $request)
    {
        $status = $request->input('status', 'all');
        $startDate = $request->input('start_date', Carbon::now()->subMonths(6)->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));
        
        $query = DB::table('pinjaman as p')
            ->join('anggota as a', 'p.id_anggota', '=', 'a.id_anggota')
            ->whereBetween('p.tanggal_pengajuan', [$startDate, $endDate]);
        
        if ($status !== 'all') {
            $query->where('p.status', $status);
        }
        
        $loans = $query->select('p.*', 'a.nama', 'a.no_anggota')
            ->orderBy('p.tanggal_pengajuan', 'DESC')
            ->get();
        
        $filename = "laporan_pinjaman_" . date('Y-m-d') . ".csv";
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];
        
        $callback = function() use ($loans) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // Headers
            fputcsv($file, [
                'Tanggal Pengajuan',
                'No Anggota',
                'Nama',
                'Jumlah Pinjaman',
                'Jangka Waktu',
                'Bunga (%)',
                'Total Angsuran',
                'Status',
                'Catatan'
            ]);
            
            // Data
            foreach ($loans as $loan) {
                fputcsv($file, [
                    $loan->tanggal_pengajuan,
                    $loan->no_anggota ?? '-',
                    $loan->nama,
                    number_format($loan->jumlah_pinjaman, 0, ',', '.'),
                    $loan->jangka_waktu . ' bulan',
                    $loan->bunga ?? 0,
                    number_format($loan->total_angsuran ?? 0, 0, ',', '.'),
                    ucfirst($loan->status),
                    $loan->catatan ?? '-'
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    /**
     * Get monthly trend data for charts
     */
    private function getMonthlyTrendData()
    {
        $data = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $month = $date->format('m');
            $year = $date->format('Y');
            $label = $date->format('M Y');
            
            $simpanan = DB::table('transaksi')
                ->whereMonth('tanggal', $month)
                ->whereYear('tanggal', $year)
                ->where('jenis_transaksi', 'simpanan')
                ->sum('jumlah');
            
            $penarikan = DB::table('transaksi')
                ->whereMonth('tanggal', $month)
                ->whereYear('tanggal', $year)
                ->whereIn('jenis_transaksi', ['penarikan', 'transfer'])
                ->sum('jumlah');
            
            $pinjaman = DB::table('pinjaman')
                ->whereMonth('tanggal_pengajuan', $month)
                ->whereYear('tanggal_pengajuan', $year)
                ->where('status', 'disetujui')
                ->sum('jumlah_pinjaman');
            
            $angsuran = DB::table('angsuran')
                ->whereMonth('tanggal_bayar', $month)
                ->whereYear('tanggal_bayar', $year)
                ->sum('jumlah_bayar');
            
            $data[] = [
                'label' => $label,
                'simpanan' => (int)$simpanan,
                'penarikan' => (int)$penarikan,
                'pinjaman' => (int)$pinjaman,
                'angsuran' => (int)$angsuran,
            ];
        }
        
        return $data;
    }
}
