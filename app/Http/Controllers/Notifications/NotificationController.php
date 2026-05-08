<?php

namespace App\Http\Controllers\Notifications;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Display notifications for current user
     */
    public function index()
    {
        $session = session('logged');
        
        if (!$session) {
            return redirect('/')->with('error', 'Silakan login terlebih dahulu');
        }

        // Check if admin or member
        $isAdmin = DB::table('pengurus')
            ->where('username', $session['username'])
            ->exists();

        if ($isAdmin) {
            return $this->adminNotifications();
        } else {
            return $this->memberNotifications();
        }
    }

    /**
     * Admin notifications
     */
    private function adminNotifications()
    {
        $pendingLoans = DB::table('transaksi')
            ->join('anggota', 'transaksi.idAnggota', '=', 'anggota.id')
            ->where('transaksi.jenis', 'P')
            ->where('transaksi.status', 'pending')
            ->select(
                'transaksi.*',
                'anggota.nama',
                'anggota.noHP',
                DB::raw('DATEDIFF(NOW(), transaksi.tgl) as days_pending')
            )
            ->orderBy('transaksi.tgl', 'asc')
            ->get();

        $overdueLoans = DB::table('transaksi')
            ->join('anggota', 'transaksi.idAnggota', '=', 'anggota.id')
            ->where('transaksi.jenis', 'P')
            ->where('transaksi.status', 'active')
            ->whereRaw('transaksi.tgl < DATE_SUB(NOW(), INTERVAL 30 DAY)')
            ->select(
                'transaksi.*',
                'anggota.nama',
                'anggota.noHP',
                DB::raw('DATEDIFF(NOW(), transaksi.tgl) as days_overdue')
            )
            ->orderBy('transaksi.tgl', 'asc')
            ->get();

        $recentActivities = DB::table('activity_logs')
            ->join('pengurus', 'activity_logs.user_id', '=', 'pengurus.id')
            ->select(
                'activity_logs.*',
                'pengurus.username',
                'pengurus.nama'
            )
            ->orderBy('activity_logs.created_at', 'desc')
            ->limit(20)
            ->get();

        $stats = [
            'pending_loans' => $pendingLoans->count(),
            'overdue_loans' => $overdueLoans->count(),
            'total_activities' => DB::table('activity_logs')->count(),
        ];

        return view('notifications.admin', compact(
            'pendingLoans',
            'overdueLoans',
            'recentActivities',
            'stats'
        ));
    }

    /**
     * Member notifications
     */
    private function memberNotifications()
    {
        $session = session('logged');
        $anggota = DB::table('anggota')
            ->where('nik', $session['nik'])
            ->first();

        if (!$anggota) {
            return redirect('/home')->with('error', 'Data anggota tidak ditemukan');
        }

        // Get member's active loans
        $activeLoans = DB::table('transaksi')
            ->where('idAnggota', $anggota->id)
            ->where('jenis', 'P')
            ->where('status', 'active')
            ->select(
                'noTransaksi',
                'nominal',
                'kredit',
                'tgl',
                'keterangan',
                DB::raw('DATEDIFF(NOW(), tgl) as days_active')
            )
            ->orderBy('tgl', 'desc')
            ->get();

        // Get recent transactions
        $recentTransactions = DB::table('transaksi')
            ->where('idAnggota', $anggota->id)
            ->select(
                'noTransaksi',
                'jenis',
                'nominal',
                'kredit',
                'tgl',
                'status',
                'keterangan'
            )
            ->orderBy('tgl', 'desc')
            ->limit(10)
            ->get();

        // Get savings balance
        $savings = DB::table('akun')
            ->where('idAnggota', $anggota->id)
            ->where('jenis', 'S')
            ->first();

        $stats = [
            'active_loans' => $activeLoans->count(),
            'total_transactions' => DB::table('transaksi')->where('idAnggota', $anggota->id)->count(),
            'savings_balance' => $savings ? $savings->saldo : 0,
        ];

        return view('notifications.member', compact(
            'activeLoans',
            'recentTransactions',
            'savings',
            'stats',
            'anggota'
        ));
    }

    /**
     * Mark notification as read
     */
    public function markAsRead($id)
    {
        DB::table('notifications')
            ->where('id', $id)
            ->update(['is_read' => 1, 'read_at' => now()]);

        return redirect()->back()->with('success', 'Notifikasi ditandai sebagai dibaca');
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead()
    {
        $session = session('logged');
        
        $isAdmin = DB::table('pengurus')
            ->where('username', $session['username'])
            ->exists();

        if ($isAdmin) {
            // For admin - mark loan notifications as read
            DB::table('notifications')
                ->where('type', 'loan_approval')
                ->update(['is_read' => 1, 'read_at' => now()]);
        } else {
            // For member
            $anggota = DB::table('anggota')
                ->where('nik', $session['nik'])
                ->first();

            DB::table('notifications')
                ->where('user_type', 'member')
                ->where('user_id', $anggota->id)
                ->update(['is_read' => 1, 'read_at' => now()]);
        }

        return redirect()->back()->with('success', 'Semua notifikasi ditandai sebagai dibaca');
    }

    /**
     * Get unread count
     */
    public function unreadCount()
    {
        $session = session('logged');
        
        $isAdmin = DB::table('pengurus')
            ->where('username', $session['username'])
            ->exists();

        if ($isAdmin) {
            $count = DB::table('notifications')
                ->where('type', 'loan_approval')
                ->where('is_read', 0)
                ->count();
        } else {
            $anggota = DB::table('anggota')
                ->where('nik', $session['nik'])
                ->first();

            $count = DB::table('notifications')
                ->where('user_type', 'member')
                ->where('user_id', $anggota->id)
                ->where('is_read', 0)
                ->count();
        }

        return response()->json(['count' => $count]);
    }
}
