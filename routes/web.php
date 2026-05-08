<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', 'homeController@index');
Route::get('logout','homeController@logout');
Route::post('login','homeController@login');

// Pengurus routes
Route::get('homePengurus','pengurusController@index')->name('pengurus.home');
Route::get('homePengurus/detail/{nik}','pengurusController@detail');
Route::get('homePengurus/riwayat/{idAnggota}','pengurusController@riwayat');
Route::get('transaksi/homePengurus','pengurusController@transaksi');

// Anggota routes
Route::get('home','anggotaController@home')->name('anggota.home');
Route::get('registrasi','anggotaController@registrasi');
Route::post('registrasi/create','anggotaController@create');

// Dashboard routes (NEW FEATURES)
Route::group(['middleware' => ['auth.session']], function() {
    // Member dashboard
    Route::get('dashboard/member', 'DashboardController@memberDashboard')
        ->name('dashboard.member')
        ->middleware('role:member');
    
    // Admin dashboard
    Route::get('dashboard/admin', 'DashboardController@adminDashboard')
        ->name('dashboard.admin')
        ->middleware('role:admin');
});

// Admin Routes - Loan Approval (NEW FEATURE)
Route::group(['middleware' => ['auth.session', 'role:admin', 'activity.log']], function() {
    // Loan approval routes
    Route::get('admin/loans', 'Admin\LoanApprovalController@index')->name('admin.loans.index');
    Route::get('admin/loans/{noTransaksi}', 'Admin\LoanApprovalController@show')->name('admin.loans.show');
    Route::post('admin/loans/{noTransaksi}/approve', 'Admin\LoanApprovalController@approve')->name('admin.loans.approve');
    Route::post('admin/loans/{noTransaksi}/reject', 'Admin\LoanApprovalController@reject')->name('admin.loans.reject');

    // Notification routes for admin
    Route::get('notifications', 'Notifications\NotificationController@index')->name('notifications.index');
    Route::post('notifications/mark-as-read/{id}', 'Notifications\NotificationController@markAsRead')->name('notifications.mark-as-read');
    Route::post('notifications/mark-all-as-read', 'Notifications\NotificationController@markAllAsRead')->name('notifications.mark-all-as-read');
    Route::get('notifications/unread-count', 'Notifications\NotificationController@unreadCount')->name('notifications.unread-count');
});

// Activity Log Middleware Group
Route::group(['middleware' => ['auth.session', 'activity.log']], function() {
    // Anggota routes with activity logging
    Route::get('home', 'anggotaController@home')->name('anggota.home');
    Route::get('registrasi', 'anggotaController@registrasi');
    Route::post('registrasi/create', 'anggotaController@create');
    
    // Transaksi routes - GET forms
    Route::get('home/simpanan', 'transaksiController@simpanan');
    Route::get('home/pinjaman', 'transaksiController@pinjaman');
    Route::get('home/transferan', 'transaksiController@transferan');
    Route::get('home/penarikan', 'transaksiController@penarikan');
    Route::get('home/pelunasan', 'transaksiController@pelunasan');
    Route::get('home/detail/{noTransaksi}', 'transaksiController@detail');
    Route::get('home/detailx/{noTransaksi}', 'transaksiController@detailx');
    
    // Transaksi routes - POST actions
    Route::post('home/transaksi/simpan', 'transaksiController@simpan');
    Route::post('home/transaksi/pinjam', 'transaksiController@pinjam');
    Route::post('home/transaksi/transfer', 'transaksiController@transfer');
    Route::post('home/transaksi/tarik', 'transaksiController@tarik');
    Route::post('home/transaksi/lunas', 'transaksiController@lunas');
    
    // Pengurus routes with activity logging
    Route::get('homePengurus', 'pengurusController@index')->name('pengurus.home');
    Route::get('homePengurus/detail/{nik}', 'pengurusController@detail');
    Route::get('homePengurus/riwayat/{idAnggota}', 'pengurusController@riwayat');
    Route::get('transaksi/homePengurus', 'pengurusController@transaksi');
    
    // Reports routes
    Route::group(['middleware' => ['role:admin']], function() {
        Route::get('reports', 'Reports\ReportController@index')->name('reports.dashboard');
        Route::get('reports/transactions', 'Reports\ReportController@transactionReport')->name('reports.transactions');
        Route::get('reports/loans', 'Reports\ReportController@loanReport')->name('reports.loans');
        Route::get('reports/members', 'Reports\ReportController@memberReport')->name('reports.members');
        Route::get('reports/export/transactions', 'Reports\ReportController@exportTransactions')->name('reports.export-transactions');
        Route::get('reports/export/loans', 'Reports\ReportController@exportLoans')->name('reports.export-loans');
    });

    // Member notification routes
    Route::get('notifications', 'Notifications\NotificationController@index')->name('notifications.index');
});
