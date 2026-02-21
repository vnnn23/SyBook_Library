# 📚 PERPUSSYBOOK - SETUP GOOGLE LOGIN

Panduan lengkap untuk setup sistem login dengan Google OAuth.

---

## 📋 CHECKLIST INSTALASI

### ✅ Yang Sudah Dilakukan:

- [x] Install Laravel Socialite package (`composer require laravel/socialite`)
- [x] Update Model User untuk menggunakan tabel `pengguna`
- [x] Konfigurasi services.php untuk Google OAuth
- [x] Membuat AuthController untuk handle login
- [x] Membuat halaman login dengan tombol Google
- [x] Membuat halaman dashboard
- [x] Update routes untuk authentication
- [x] Membuat layout dasar

### ⏳ Yang Perlu Dilakukan:

1. Mendapatkan Google Client ID & Secret
2. Mengisi credentials di file `.env`
3. Run migration (jika belum)
4. Clear cache

---

## 🔐 STEP-BY-STEP SETUP GOOGLE OAUTH

### Step 1: Buat Project di Google Cloud Console

1. Buka https://console.cloud.google.com/
2. Login dengan akun Google Anda
3. Klik menu dropdown di atas, pilih **"Create Project"**
4. Masukkan nama project, contoh: `Perpussybook`
5. Tunggu project terbuat (sekitar 1-2 menit)

### Step 2: Aktifkan Google+ API

1. Di sidebar kiri, pilih **"APIs & Services"** → **"Library"**
2. Cari **"Google+ API"** atau **"Google Identity"**
3. Klik dan tekan **"ENABLE"**

### Step 3: Buat OAuth 2.0 Credentials

1. Di sidebar, pilih **"APIs & Services"** → **"Credentials"**
2. Klik tombol **"+ Create Credentials"** → pilih **"OAuth client ID"**
3. Jika diminta setup Consent Screen:
   - Pilih **"External"** → **"Create"**
   - Isi:
     - App name: `Perpussybook`
     - User support email: email Anda
     - Developer contact: email Anda
   - Klik **"Save and Continue"** sampai selesai

4. Setelah itu, kembali ke **"Credentials"** dan klik **"+ Create Credentials"** → **"OAuth client ID"**
5. Pilih **"Web application"**
6. Isi nama: `Perpussybook Web`
7. Di bagian **"Authorized redirect URIs"**, tambahkan:
   - `http://localhost:8000/auth/google/callback`
   - Jika akan deploy ke server, tambahkan: `https://yourdomain.com/auth/google/callback`
8. Klik **"Create"**

### Step 4: Copy Client ID & Secret

Anda akan melihat popup dengan:
- **Client ID** (berakhiran `.apps.googleusercontent.com`)
- **Client Secret**

Copy kedua nilai tersebut.

---

## 🔧 KONFIGURASI APLIKASI

### 1. Update File `.env`

Buka file `.env` di root project Anda dan tambahkan:

```env
GOOGLE_CLIENT_ID=123456789-abcdefghijklmnopqrstuvwxyz.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=GOCSPX-xxxxxxxxxxxxxxxxxxxx
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

**Ganti nilai di atas dengan credentials Anda!**

### 2. Jalankan Migration

Pastikan tabel `pengguna` sudah ada. Jalankan:

```bash
php artisan migrate
```

### 3. Clear Cache

```bash
php artisan config:cache
```

---

## 🚀 TESTING APLIKASI

### 1. Jalankan Laravel Development Server

```bash
php artisan serve
```

Server akan running di: `http://localhost:8000`

### 2. Akses Halaman Login

Buka browser dan buka: http://localhost:8000/login

Anda akan melihat:
- Halaman login dengan gradient purple
- Tombol "Masuk dengan Google"
- Form email/password (untuk future implementation)

### 3. Login dengan Google

1. Klik tombol **"Masuk dengan Google"**
2. Anda akan redirect ke halaman login Google
3. Login dengan akun Google Anda
4. Izinkan aplikasi untuk mengakses profil Anda
5. Anda akan redirect ke `/dashboard`

### 4. Cek Database

Buka database `perpussybook` dan periksa tabel `pengguna`:

```sql
SELECT * FROM pengguna;
```

Anda akan melihat data user baru dengan:
- `nama`: Nama dari profil Google
- `email`: Email Google Anda
- `role`: `user` (default, tidak bisa diubah user)
- `foto_profil`: URL avatar dari Google
- `password`: Generated random (tidak bisa login dengan email/password)

### 5. Logout

Di halaman dashboard, klik tombol **"Logout"** atau gunakan menu navbar.

---

## 📁 STRUKTUR FILE

File-file yang dibuat/diupdate:

```
app/
  Http/
    Controllers/
      AuthController.php (NEW) - Handle Google login/logout
  Models/
    User.php (UPDATED) - Pointing ke tabel 'pengguna'

config/
  services.php (UPDATED) - Konfigurasi Google OAuth

resources/
  views/
    layouts/
      app.blade.php (NEW) - Layout dasar
    login.blade.php (NEW) - Halaman login
    dashboard.blade.php (NEW) - Halaman dashboard

routes/
  web.php (UPDATED) - Routes untuk auth

SETUP_GOOGLE_OAUTH.md - Dokumentasi ini
```

---

## 🔒 KEAMANAN & ROLE

### Default Role: `user`

Semua user yang login via Google akan mendapat role **`user`** secara otomatis.

### User Tidak Bisa Ubah Role

- Role di-set ke `user` saat registrasi
- User TIDAK bisa mengubah role mereka
- Hanya admin/database yang bisa ubah role

Untuk ubah role:
1. Via database:
```sql
UPDATE pengguna SET role = 'admin' WHERE email = 'user@example.com';
```

2. Via Laravel Tinker:
```bash
php artisan tinker
User::where('email', 'user@example.com')->first()->update(['role' => 'admin']);
```

---

## 🆘 TROUBLESHOOTING

### Error: "Redirect URI mismatch"

**Penyebab**: Redirect URI di Google Console tidak cocok dengan aplikasi Anda.

**Solusi**:
1. Pastikan `GOOGLE_REDIRECT_URI` di `.env` cocok dengan yang di Google Console
2. Pastikan sudah jalankan `php artisan config:cache`
3. Contoh: `http://localhost:8000/auth/google/callback`

### Error: "Invalid client id"

**Penyebab**: Client ID tidak correct atau belum di `.env`

**Solusi**:
1. Copy ulang Client ID dari Google Console
2. Pastikan tidak ada spasi di awal/akhir
3. Jalankan `php artisan config:cache`

### User tidak tersimpan ke database

**Penyebab**: Tabel `pengguna` belum ada atau field tidak sesuai

**Solusi**:
1. Jalankan `php artisan migrate`
2. Pastikan tabel memiliki field: `nama`, `email`, `password`, `role`, `foto_profil`

### Halaman login tidak ada style/CSS

**Penyebab**: CSS dari CDN tidak ter-load

**Solusi**:
1. Buka browser DevTools (F12) → Console
2. Lihat apakah ada error
3. Pastikan koneksi internet aktif

---

## 📊 TABEL PENGGUNA STRUKTUR

```
pengguna
├── id (int, primary key, auto increment)
├── nama (string) - Nama dari profil Google
├── email (string, unique) - Email Google
├── password (string) - Random password (tidak bisa login email/password)
├── role (string) - Default: 'user'
├── foto_profil (string, nullable) - Avatar Google
├── created_at (timestamp)
└── updated_at (timestamp)
```

---

## 🎯 NEXT STEPS (Future Development)

1. **Email/Password Login**: Buat register form untuk user yang ingin login via email
2. **Forgot Password**: Implementasi reset password
3. **User Profile**: Halaman untuk edit profil (tapi role tetap tidak bisa diubah)
4. **Admin Panel**: Dashboard untuk admin mengubah role user
5. **Email Verification**: Verifikasi email sebelum bisa login

---

## 📞 SUPPORT

Jika ada masalah, cek:
1. File `.env` sudah ada credentials
2. `php artisan migrate` sudah dijalankan
3. `php artisan config:cache` sudah dijalankan
4. Redirect URI di Google Console sesuai dengan aplikasi
5. Network/internet connection stabil

---

**Happy Coding! 🚀**
