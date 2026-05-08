<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use DB;
use Carbon\Carbon;

class LoanApprovalController extends Controller
{
    /**
     * Display pending loan approvals
     */
    public function index()
    {
        // Get all pending loan applications
        $pendingLoans = DB::table('transaksi')
            ->join('anggota', 'transaksi.idAnggota', '=', 'anggota.idAnggota')
            ->where('transaksi.jenisTransaksi', 'P')
            ->where('transaksi.status', 'pending')
            ->select(
                'transaksi.*',
                'anggota.nama',
                'anggota.alamat',
                'anggota.noHP',
                'anggota.email'
            )
            ->orderBy('transaksi.tglTransaksi', 'desc')
            ->paginate(10);
        
        return view('admin.loan-approvals.index', compact('pendingLoans'));
    }
    
    /**
     * Show loan details for approval
     */
    public function show($noTransaksi)
    {
        $loan = DB::table('transaksi')
            ->join('anggota', 'transaksi.idAnggota', '=', 'anggota.idAnggota')
            ->where('transaksi.noTransaksi', $noTransaksi)
            ->select(
                'transaksi.*',
                'anggota.nama',
                'anggota.alamat',
                'anggota.noHP',
                'anggota.email',
                'anggota.pekerjaan',
                'anggota.tempatLahir',
                'anggota.tanggalLahir'
            )
            ->first();
        
        if (!$loan) {
            return redirect()->route('admin.loans.index')
                ->with('error', 'Pinjaman tidak ditemukan');
        }
        
        // Get member's transaction history
        $history = DB::table('transaksi')
            ->where('idAnggota', $loan->idAnggota)
            ->whereIn('jenisTransaksi', ['S', 'P', 'A'])
            ->orderBy('tglTransaksi', 'desc')
            ->limit(10)
            ->get();
        
        // Calculate member's total savings and loans
        $memberStats = DB::table('transaksi')
            ->where('idAnggota', $loan->idAnggota)
            ->selectRaw('
                SUM(CASE WHEN jenisTransaksi = "S" THEN nominal ELSE 0 END) as total_simpanan,
                SUM(CASE WHEN jenisTransaksi = "P" THEN nominal ELSE 0 END) as total_pinjaman,
                SUM(CASE WHEN jenisTransaksi = "A" THEN nominal ELSE 0 END) as total_angsuran
            ')
            ->first();
        
        return view('admin.loan-approvals.show', compact('loan', 'history', 'memberStats'));
    }
    
    /**
     * Approve a loan application
     */
    public function approve(Request $request, $noTransaksi)
    {
        $request->validate([
            'notes' => 'nullable|string|max:500'
        ]);
        
        try {
            DB::beginTransaction();
            
            // Update transaction status
            DB::table('transaksi')
                ->where('noTransaksi', $noTransaksi)
                ->update([
                    'status' => 'approved',
                    'keterangan' => $request->notes ?? 'Pinjaman disetujui',
                    'updated_at' => now()
                ]);
            
            // Generate installment schedule
            $this->generateInstallmentSchedule($noTransaksi);
            
            // Create notification for member
            $loan = DB::table('transaksi')
                ->where('noTransaksi', $noTransaksi)
                ->first();
            
            DB::table('notifications')->insert([
                'user_type' => 'member',
                'user_id' => $loan->idAnggota,
                'title' => 'Pinjaman Disetujui',
                'message' => 'Pinjaman Anda sebesar Rp ' . number_format($loan->nominal, 0, ',', '.') . ' telah disetujui.',
                'type' => 'success',
                'created_at' => now()
            ]);
            
            // Log activity
            DB::table('activity_logs')->insert([
                'user_type' => 'admin',
                'user_id' => session('user_id'),
                'action' => 'APPROVE_LOAN',
                'details' => 'Menyetujui pinjaman ' . $noTransaksi,
                'ip_address' => request()->ip(),
                'created_at' => now()
            ]);
            
            DB::commit();
            
            return redirect()->route('admin.loans.index')
                ->with('success', 'Pinjaman berhasil disetujui');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal menyetujui pinjaman: ' . $e->getMessage());
        }
    }
    
    /**
     * Reject a loan application
     */
    public function reject(Request $request, $noTransaksi)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500'
        ]);
        
        try {
            DB::beginTransaction();
            
            // Update transaction status
            DB::table('transaksi')
                ->where('noTransaksi', $noTransaksi)
                ->update([
                    'status' => 'rejected',
                    'keterangan' => 'Ditolak: ' . $request->rejection_reason,
                    'updated_at' => now()
                ]);
            
            // Create notification for member
            $loan = DB::table('transaksi')
                ->where('noTransaksi', $noTransaksi)
                ->first();
            
            DB::table('notifications')->insert([
                'user_type' => 'member',
                'user_id' => $loan->idAnggota,
                'title' => 'Pinjaman Ditolak',
                'message' => 'Pinjaman Anda ditolak dengan alasan: ' . $request->rejection_reason,
                'type' => 'danger',
                'created_at' => now()
            ]);
            
            // Log activity
            DB::table('activity_logs')->insert([
                'user_type' => 'admin',
                'user_id' => session('user_id'),
                'action' => 'REJECT_LOAN',
                'details' => 'Menolak pinjaman ' . $noTransaksi . ' - ' . $request->rejection_reason,
                'ip_address' => request()->ip(),
                'created_at' => now()
            ]);
            
            DB::commit();
            
            return redirect()->route('admin.loans.index')
                ->with('success', 'Pinjaman berhasil ditolak');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal menolak pinjaman: ' . $e->getMessage());
        }
    }
    
    /**
     * Generate installment schedule for approved loan
     */
    private function generateInstallmentSchedule($noTransaksi)
    {
        $loan = DB::table('transaksi')
            ->where('noTransaksi', $noTransaksi)
            ->first();
        
        // Assuming 2% monthly interest and equal installments
        $interestRate = 2; // 2% per month
        $tenor = 12; // Default 12 months (can be customized)
        
        $totalInterest = ($loan->nominal * $interestRate * $tenor) / 100;
        $totalAmount = $loan->nominal + $totalInterest;
        $monthlyInstallment = $totalAmount / $tenor;
        
        $startDate = Carbon::now()->addMonth();
        
        for ($i = 1; $i <= $tenor; $i++) {
            $dueDate = Carbon::now()->addMonths($i);
            $principalAmount = $loan->nominal / $tenor;
            $interestAmount = ($loan->nominal * $interestRate) / 100;
            
            DB::table('loan_schedules')->insert([
                'noTransaksi' => $noTransaksi,
                'installment_number' => $i,
                'due_date' => $dueDate,
                'principal_amount' => $principalAmount,
                'interest_amount' => $interestAmount,
                'total_amount' => $monthlyInstallment,
                'paid_amount' => 0,
                'status' => 'pending',
                'late_fee' => 0,
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}
