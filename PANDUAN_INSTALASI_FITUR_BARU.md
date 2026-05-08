# Panduan Instalasi Fitur Baru
## Aplikasi Koperasi Simpan Pinjam (KSP)

---

## 📋 DAFTAR FITUR BARU YANG DITAMBAHKAN

### 1. **Middleware System** ⭐⭐⭐⭐⭐
- ✅ `CheckRole` - Authorization berdasarkan role (admin/member)
- ✅ `ActivityLog` - Audit trail untuk semua aktivitas user

### 2. **Dashboard Modern** ⭐⭐⭐⭐⭐
- ✅ Dashboard Anggota dengan statistik lengkap
- ✅ Dashboard Pengurus/Admin dengan analytics
- ✅ Grafik transaksi 7 hari terakhir
- ✅ Top savers leaderboard
- ✅ Quick actions untuk pengurus
- ✅ Notifikasi real-time

### 3. **Database Enhancements** ⭐⭐⭐⭐
- ✅ Tabel `activity_logs` untuk audit trail
- ✅ Tabel `loan_schedules` untuk jadwal angsuran
- ✅ Tabel `notifications` untuk notifikasi
- ✅ Tabel `loan_products` untuk produk pinjaman
- ✅ Tabel `savings_products` untuk produk simpanan
- ✅ Tabel `configurations` untuk pengaturan aplikasi
- ✅ Tabel `guarantors` untuk penjamin
- ✅ Tabel `collaterals` untuk agunan
- ✅ Indexes untuk optimasi performa

### 4. **Security Improvements** ⭐⭐⭐⭐⭐
- ✅ Password hashing untuk pengurus (bcrypt)
- ✅ Session management yang lebih baik
- ✅ Middleware authorization

---

## 🚀 CARA INSTALASI

### Step 1: Update Database

Jalankan file SQL update untuk menambahkan tabel dan kolom baru:

```bash
# Masuk ke MySQL/MariaDB
mysql -u root -p

# Pilih database
USE koperasi_simpan_pinjam;

# Jalankan script update
source /workspace/database/updates/update_database_new_features.sql;
```

Atau via phpMyAdmin:
1. Buka phpMyAdmin
2. Pilih database `koperasi_simpan_pinjam`
3. Klik tab "SQL"
4. Copy-paste isi file `/workspace/database/updates/update_database_new_features.sql`
5. Klik "Go"

### Step 2: Update Password Pengurus

Setelah update database, password pengurus akan otomatis ter-update ke bcrypt hash.
Login dengan credentials:
- Username: `admin`
- Password: `admin123`

### Step 3: Konfigurasi Middleware

File middleware sudah dibuat di:
- `/workspace/app/Http/Middleware/CheckRole.php`
- `/workspace/app/Http/Middleware/ActivityLog.php`

Untuk mengaktifkan middleware secara global, edit file `/workspace/app/Http/Kernel.php`:

```php
protected $routeMiddleware = [
    // ... middleware lainnya
    'check.role' => \App\Http\Middleware\CheckRole::class,
    'activity.log' => \App\Http\Middleware\ActivityLog::class,
];
```

### Step 4: Testing Dashboard

#### Untuk Anggota:
1. Login sebagai anggota (username: A01, password: 123456)
2. Akses: `http://localhost/ksp/dashboard/member`
3. Lihat statistik, riwayat transaksi, dan angsuran

#### Untuk Pengurus:
1. Login sebagai pengurus (username: admin, password: admin123)
2. Akses: `http://localhost/ksp/dashboard/admin`
3. Lihat analytics, grafik, top savers, dan quick actions

---

## 📁 FILE YANG DITAMBAHKAN/DIUBAH

### Controllers
- ✅ `/workspace/app/Http/Controllers/DashboardController.php` (BARU)

### Middleware
- ✅ `/workspace/app/Http/Middleware/CheckRole.php` (BARU)
- ✅ `/workspace/app/Http/Middleware/ActivityLog.php` (BARU)

### Views
- ✅ `/workspace/resources/views/dashboard/member.blade.php` (BARU)
- ✅ `/workspace/resources/views/dashboard/admin.blade.php` (BARU)

### Routes
- ✅ `/workspace/routes/web.php` (DIUBAH - tambah route dashboard)

### Database
- ✅ `/workspace/database/updates/update_database_new_features.sql` (BARU)
- ✅ `/workspace/database/migrations/2024_01_01_000001_create_activity_logs_table.php` (BARU)

---

## 🎯 FITUR YANG DIRENCANAKAN (NEXT PHASE)

### Phase 2 - High Priority
1. **Loan Approval Workflow**
   - Sistem approval untuk pinjaman > threshold
   - Notifikasi email/SMS saat status berubah
   
2. **Installment Schedule Generator**
   - Generate jadwal angsuran otomatis
   - Perhitungan bunga flat/efektif menurun
   - Reminder jatuh tempo

3. **Export Reports**
   - Export ke Excel (PHPExcel/Laravel Excel)
   - Export ke PDF (DomPDF/mPDF)
   - Laporan bulanan otomatis

4. **Email Notifications**
   - Welcome email
   - Transaction receipt
   - Payment reminders
   - Monthly statements

### Phase 3 - Medium Priority
1. **Mobile Responsive UI**
   - Bootstrap 5 upgrade
   - PWA (Progressive Web App)
   - Mobile app (Flutter/React Native)

2. **Payment Gateway Integration**
   - Virtual accounts
   - E-wallet (GoPay, OVO, Dana)
   - QRIS

3. **Advanced Analytics**
   - NPL (Non-Performing Loan) ratio
   - Cash flow analysis
   - Member segmentation

### Phase 4 - Nice to Have
1. **Two-Factor Authentication**
2. **Credit Scoring System**
3. **AI Fraud Detection**
4. **Blockchain for Immutable Records**

---

## 🔧 TROUBLESHOOTING

### Error: "Class 'DashboardController' not found"
**Solusi:** Pastikan namespace di controller benar:
```php
namespace App\Http\Controllers;
```

### Error: "Table 'activity_logs' doesn't exist"
**Solusi:** Jalankan script SQL update database

### Error: "Route not defined"
**Solusi:** Clear cache route:
```bash
php artisan route:clear
php artisan route:cache
```

### Dashboard tidak menampilkan data
**Solusi:** 
1. Cek koneksi database
2. Pastikan session sudah ada (`user_id` dan `user_type`)
3. Cek log error di `storage/logs/laravel.log`

---

## 📊 STRUKTUR DATABASE BARU

### activity_logs
```
- id (bigint, PK)
- user_type (varchar: 'anggota'/'pengurus')
- user_id (varchar)
- action (varchar)
- ip_address (varchar)
- user_agent (varchar)
- details (text)
- created_at, updated_at
```

### loan_schedules
```
- id (bigint, PK)
- noTransaksi (varchar, FK)
- installment_number (int)
- due_date (date)
- principal_amount, interest_amount, total_amount (decimal)
- paid_amount (decimal)
- status (enum: pending/paid/overdue)
- paid_at, late_fee
- created_at, updated_at
```

### notifications
```
- id (bigint, PK)
- user_type, user_id
- title, message
- type (info/success/warning/danger)
- is_read (boolean)
- read_at
- created_at, updated_at
```

---

## 💡 BEST PRACTICES

### 1. Security
- Selalu gunakan `Hash::make()` untuk password baru
- Gunakan middleware untuk proteksi route
- Implement CSRF protection untuk semua form POST
- Sanitasi input user

### 2. Performance
- Gunakan indexing pada kolom yang sering di-query
- Implement caching untuk data yang jarang berubah
- Lazy load relationships di Eloquent
- Paginate hasil query yang besar

### 3. Code Quality
- Follow PSR-12 coding standards
- Gunakan type hinting
- Write unit tests untuk critical functions
- Document complex business logic

---

## 📞 SUPPORT

Jika mengalami kendala:
1. Cek file log di `storage/logs/laravel.log`
2. Enable debug mode di `.env`: `APP_DEBUG=true`
3. Dokumentasi Laravel: https://laravel.com/docs/5.8

---

## 📝 CHANGELOG

### Version 2.0.0 (Current)
**Added:**
- Dashboard anggota dan pengurus
- Middleware authorization
- Audit trail system
- Loan schedule management
- Notification system
- Multiple savings/loan products support
- Configuration management
- Guarantor and collateral tracking

**Fixed:**
- Security vulnerability pada login pengurus
- Wrong Eloquent relationships
- Logic error pada perhitungan kredit
- Route conflicts

**Changed:**
- Password hashing untuk semua user
- Improved session management
- Better error handling

---

*Dokumentasi ini dibuat untuk memudahkan instalasi dan penggunaan fitur baru*
*Last Updated: 2024*
