# ⚡ QUICK START - GOOGLE LOGIN

## 3 LANGKAH SETUP:

### 1️⃣ Daftar Google OAuth (5 menit)
```
Buka: https://console.cloud.google.com/
- Buat project baru
- Aktifkan Google+ API
- Buat OAuth 2.0 Client ID (Web app)
- Masukkan redirect URI: http://localhost:8000/auth/google/callback
- Copy Client ID & Secret
```

### 2️⃣ Update .env file
```bash
GOOGLE_CLIENT_ID=your_client_id.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=your_secret_key
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

### 3️⃣ Clear cache & run
```bash
php artisan config:cache
php artisan serve
```

Buka: http://localhost:8000/login

---

## 🎯 FITUR UTAMA:

✅ **Login dengan Google** - User bisa login via Google
✅ **Default Role: user** - Semua user baru dapat role "user"
✅ **Role Tidak Bisa Diubah** - User tidak bisa ubah role sendiri
✅ **Auto User Register** - User baru otomatis terdaftar di database
✅ **Photo Profile** - Avatar dari Google tersimpan
✅ **Protected Dashboard** - /dashboard hanya bisa diakses saat login

---

## 📂 FILE BARU:

```
AuthController.php       - Handle login/logout
login.blade.php          - Halaman login
dashboard.blade.php      - Halaman dashboard
layouts/app.blade.php    - Layout base
```

---

## 🔐 DATABASE STRUCTURE:

Tabel `pengguna` akan menyimpan:
- nama (dari Google)
- email (dari Google)
- password (random)
- role (default: "user" - tidak bisa diubah)
- foto_profil (avatar Google)

---

## 💡 TIPS:

- User yang login via Google tidak bisa login email/password
- Untuk ubah role, gunakan database/admin panel
- Logout di halaman dashboard atau navbar

---

**Siap testing? Ikuti 3 langkah di atas! 🚀**
