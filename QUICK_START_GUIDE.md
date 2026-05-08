# 🚀 QUICK START GUIDE - Fitur Laporan & Analytics
## Koperasi Simpan Pinjam (KSP) v2.2.0

---

## ⚡ LANGKAH CEPAT (5 MENIT)

### 1️⃣ Update Database (Jika Belum)
```bash
mysql -u root -p
USE koperasi_simpan_pinjam;
source /workspace/database/updates/update_database_new_features.sql;
exit;
```

### 2️⃣ Clear Cache
```bash
cd /workspace
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### 3️⃣ Login sebagai Admin
- URL: `http://localhost/homePengurus`
- Username: `admin`
- Password: `admin123`

### 4️⃣ Akses Fitur Baru
Klik menu **"Laporan & Analytics"** di navbar

---

## 📊 FITUR YANG TERSEDIA

| Menu | URL | Deskripsi |
|------|-----|-----------|
| Dashboard | `/reports` | Analytics lengkap dengan charts |
| Laporan Transaksi | `/reports/transactions` | Filter by bulan/tahun, export CSV |
| Laporan Pinjaman | `/reports/loans` | Filter by status/date, export CSV |
| Laporan Anggota | `/reports/members` | Search anggota, statistik lengkap |

---

## 🎯 USE CASES POPULER

### Case 1: Cek Kinerja Bulan Ini
1. Buka Dashboard (`/reports`)
2. Lihat 4 stats cards di atas
3. Scroll ke grafik trend 12 bulan
4. Bandingkan bulan ini dengan bulan lalu

### Case 2: Export Laporan Transaksi untuk Akuntan
1. Klik "Laporan Transaksi"
2. Pilih bulan dan tahun yang diinginkan
3. Klik "Filter"
4. Klik "Export CSV"
5. File otomatis terdownload
6. Buka dengan Excel

### Case 3: Cek Anggota yang Belum Lunas Pinjaman
1. Klik "Laporan Anggota"
2. Lihat kolom "Sisa Pinjaman"
3. Angka berwarna merah = belum lunas
4. Klik "Detail" untuk info lengkap

### Case 4: Monitoring Pinjaman Jatuh Tempo
1. Buka Dashboard
2. Scroll ke bagian bawah
3. Lihat alert "Pinjaman Jatuh Tempo"
4. Klik "Detail" untuk tindak lanjut

---

## 🔥 TIPS & TRICKS

### 💡 Tip 1: Keyboard Shortcuts
- `Ctrl + F` - Search di halaman anggota
- `F5` - Refresh data terbaru
- `Ctrl + S` - Save CSV (setelah buka di Excel)

### 💡 Tip 2: Filter Kombinasi
Di laporan pinjaman, kombinasikan filter:
- Status: "Disetujui"
- Date Range: 6 bulan terakhir
→ Untuk lihat pinjaman aktif saja

### 💡 Tip 3: Export Data Besar
Untuk export data > 1000 baris:
1. Filter dulu agar lebih spesifik
2. Export per bulan (jangan yearly)
3. Gabungkan di Excel jika perlu

### 💡 Tip 4: Cek Overdue Loans
Dashboard akan show alert MERAH jika ada pinjaman jatuh tempo
- Klik langsung untuk action
- Hubungi anggota via no HP yang tersedia

---

## ❗ TROUBLESHOOTING

### Problem: Menu "Laporan & Analytics" tidak muncul
**Solusi:**
```bash
# Cek role user di database
mysql -u root -p
USE koperasi_simpan_pinjam;
SELECT * FROM pengurus WHERE username='admin';
# Pastikan role = 'admin'
```

### Problem: Charts tidak muncul (blank)
**Solusi:**
- Buka browser console (F12)
- Cek error Chart.js
- Pastikan internet connect (CDN)
- Atau download Chart.js lokal

### Problem: Export CSV kosong
**Solusi:**
```sql
-- Cek apakah ada data
SELECT COUNT(*) FROM transaksi;
SELECT COUNT(*) FROM pinjaman;
```

### Problem: Error 500 saat akses reports
**Solusi:**
```bash
# Cek log error
tail -f /workspace/storage/logs/laravel.log

# Common fix: permission
chmod -R 755 /workspace/storage
chown -R www-data:www-data /workspace/storage
```

---

## 📞 SUPPORT

Jika masih ada masalah:
1. Cek log file: `/workspace/storage/logs/laravel.log`
2. Screenshot error message
3. Contact developer team

---

## 🎉 SELAMAT MENGGUNAKAN!

Fitur laporan ini akan membantu Anda:
✅ Memantau kesehatan finansial koperasi
✅ Membuat keputusan berbasis data
✅ Generate laporan untuk rapat pengurus
✅ Audit trail yang lengkap

**Happy Reporting! 📊**

