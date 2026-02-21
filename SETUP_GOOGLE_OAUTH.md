# SETUP GOOGLE OAUTH LOGIN

## Step 1: Dapatkan Google Client ID & Secret

1. Buka [Google Cloud Console](https://console.cloud.google.com/)
2. Buat project baru atau pilih yang existing
3. Aktifkan **Google+ API** dan **OAuth 2.0**
4. Buat "OAuth 2.0 Client ID" (tipe: Web application)
5. Tambahkan URI yang diizinkan:
   - Authorized redirect URIs: `http://localhost:8000/auth/google/callback`
   - (Ganti localhost:8000 dengan domain Anda di production)

## Step 2: Konfigurasi .env

Tambahkan baris berikut ke file `.env` di root project:

```
GOOGLE_CLIENT_ID=your_client_id.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=your_client_secret
GOOGLE_REDIRECT_URI=http://localhost:8000/auth/google/callback
```

## Step 3: Migrasi Database

Pastikan tabel `pengguna` sudah ada. Jika belum, jalankan:

```bash
php artisan migrate
```

## Step 4: Clear Cache

```bash
php artisan config:cache
```

## Fitur Login

### Google Login
- User dapat login dengan mengklik tombol "Masuk dengan Google"
- User baru akan otomatis terdaftar dengan role default: `user`
- User yang sudah ada akan langsung login
- Avatar dari Google akan disimpan di field `foto_profil`

### Default Role
- Semua user baru yang login via Google akan mendapat role: `user`
- Role TIDAK bisa diubah oleh user (hanya admin yang bisa mengubahnya)

### Logout
- User dapat logout dengan route: `/logout`
- Tambahkan tombol logout di halaman dashboard:

```html
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Logout</button>
</form>
```

## File yang Dibuat/Diupdate

1. **app/Http/Controllers/AuthController.php** - Controller untuk handle Google login
2. **resources/views/login.blade.php** - Halaman login dengan tombol Google
3. **routes/web.php** - Tambah routes untuk auth
4. **config/services.php** - Konfigurasi Google OAuth
5. **app/Models/User.php** - Update model untuk tabel `pengguna`

## Struktur Tabel Pengguna

```
- id (integer, primary key)
- nama (string)
- email (string, unique)
- password (string)
- role (string) - default: 'user'
- foto_profil (string, nullable)
- timestamps
```

## Testing

1. Akses: `http://localhost:8000/login`
2. Klik "Masuk dengan Google"
3. Login dengan akun Google Anda
4. User akan disimpan ke tabel `pengguna` dengan role `user`
5. Anda akan redirect ke `/dashboard`

## Catatan Penting

- User yang login via Google tidak memiliki password yang bisa digunakan untuk login biasa
- Untuk login biasa (email/password), Anda perlu membuat controller register terpisah
- Role hanya bisa diubah melalui database atau admin panel (tidak dari halaman user)
