# Dokumentasi Update Fitur Sistem Peminjaman Buku

## Fitur yang Diimplementasikan

### 1. **Status Antrian untuk Stok Habis** ✅
- **Deskripsi**: Ketika stok buku sedang habis (0 atau tidak tersedia), peminjaman user akan masuk ke status `menunggu antrian` bukan langsung ditolak.
- **Implementasi**:
  - Update `PeminjamanController.php` - Function `store()` 
  - Tambah logika pengecekan stok: jika stok habis, status = `menunggu antrian`
  - Admin dapat mengkonfirmasi peminjaman antrian ketika stok tersedia kembali
  - Update view `index.blade.php` untuk menambahkan tombol konfirmasi untuk status `menunggu antrian`

### 2. **Denda Keterlambatan - Rp 5.000 per Hari** ✅
- **Deskripsi**: Jika user mengembalikan buku setelah tanggal deadline, akan dikenakan denda Rp 5.000 per hari keterlambatan.
- **Implementasi**:
  - Update `PeminjamanController.php` - Function `kembalikan()`
  - Perubahan: dari `$hariTerlambat * 1000` menjadi `$hariTerlambat * 5000`
  - Perhitungan denda menggunakan `tanggal_kembali_aktual` (waktu benar-benar mengembalikan)
  - Denda ditampilkan di dashboard admin di kolom aksi

### 3. **Peminjaman Kurang dari Sehari (dengan Jam)** ✅
- **Deskripsi**: User dapat meminjam buku hanya untuk durasi kurang dari sehari dengan input jam dan tanggal.
- **Implementasi**:
  - Migration: Ubah `tanggal_pinjam` dan `tanggal_kembali` dari `date` menjadi `datetime`
  - Update Model `Peminjaman.php` - Ubah casts dari `'date'` menjadi `'datetime'`
  - Update `create.blade.php`:
    - Ganti input durasi (dalam hari) dengan:
      - `tanggal_pinjam` (input datetime-local)
      - `tanggal_kembali` (input datetime-local)
    - Tambah JavaScript untuk validasi: durasi minimal 1 jam, maksimal 30 hari
    - Tampilkan info penting tentang antrian dan denda

### 4. **Waktu Pengembalian Aktual** ✅
- **Deskripsi**: Waktu pengembalian yang dicatat adalah waktu saat user benar-benar mengembalikan buku, bukan yang di-input di awal peminjaman.
- **Implementasi**:
  - Kolom `tanggal_kembali_aktual` sudah ada di database
  - Update `PeminjamanController.php` - Function `kembalikan()`:
    - Set `tanggal_kembali_aktual = now()` (waktu saat submit form kembalikan)
    - Perhitungan denda menggunakan `tanggal_kembali_aktual` untuk dibandingkan dengan `tanggal_kembali`

## File yang Diubah

1. **app/Http/Controllers/PeminjamanController.php**
   - Import Carbon\Carbon untuk operasi tanggal
   - Update function `store()` - handle status antrian
   - Update function `kembalikan()` - denda Rp 5.000/hari, gunakan datetime aktual
   - Update function `getPeminjamanByCode()` - format tanggal dengan jam

2. **app/Models/Peminjaman.php**
   - Update casts: `'date'` → `'datetime'` untuk tanggal_pinjam, tanggal_kembali, tanggal_kembali_aktual

3. **database/migrations/2026_02_16_091355_update_peminjaman_table_add_datetime_columns.php**
   - Mengubah tipe kolom dari `date` menjadi `dateTime`

4. **resources/views/peminjaman/create.blade.php**
   - Ganti input durasi dengan datetime-local untuk tanggal_pinjam dan tanggal_kembali
   - Tambah JavaScript untuk default value dan validasi
   - Tambah info penting tentang fitur peminjaman

5. **resources/views/peminjaman/index.blade.php**
   - Update format tanggal menjadi `d/m/Y H:i`
   - Tambah handling untuk status `menunggu antrian` di tombol konfirmasi

6. **resources/views/peminjaman/riwayat.blade.php**
   - Update format tanggal menjadi `d M Y H:i`
   - Tambah badge status `menunggu antrian`
   - Update detail popup untuk menampilkan jam

7. **resources/views/dashboardadmin4.blade.php**
   - Update format tanggal menjadi `d/m/y H:i`
   - Update badge status untuk menampilkan `menunggu antrian`
   - Update aksi untuk mengkonfirmasi `menunggu antrian`

## Status Peminjaman yang Tersedia

| Status | Keterangan |
|--------|-----------|
| menunggu konfirmasi | Peminjaman baru yang menunggu approval admin (stok cukup) |
| menunggu antrian | Peminjaman yang menunggu stok tersedia (stok habis) |
| siap diambil | Admin approve, user bisa ambil buku |
| sedang dipinjam | User sudah ambil buku, menunggu pengembalian |
| menunggu konfirmasi pengembalian | User submit pengembalian, menunggu approval admin |
| dikembalikan | Pengembalian dikonfirmasi admin, transaksi selesai |
| ditolak | Peminjaman ditolak admin |

## Testing Checklist

- [ ] Cek form peminjaman dapat input jam dan tanggal
- [ ] Test peminjaman < 1 hari (misal 2 jam)
- [ ] Test peminjaman dengan stok habis → status `menunggu antrian`
- [ ] Test admin approve dari `menunggu antrian` → `siap diambil`
- [ ] Test perhitungan denda Rp 5.000/hari saat return
- [ ] Cek format tanggal di riwayat dan dashboard menampilkan jam
- [ ] Test validasi tanggal return harus setelah tanggal pinjam

## Database Migration

Jalankan:
```bash
php artisan migrate
```

Jika sudah dijalankan sebelumnya:
```bash
php artisan migrate:refresh --path=database/migrations/2026_02_16_091355_update_peminjaman_table_add_datetime_columns.php
```
