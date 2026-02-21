# Multi-Session Setup Guide untuk Perpussybook

## Langkah-langkah Setup:

### 1. Clear Cache
```bash
php artisan cache:clear
php artisan config:cache
```

### 2. Run Migration untuk Create Sessions Table
```bash
php artisan migrate
```

### 3. Clear Session Files Lama (Opsional)
```bash
php artisan session:clear
```

### 4. Test Aplikasi

Sekarang Anda bisa:
- **Tab 1**: Login dengan admin
- **Tab 2**: Login dengan petugas (di tab yang sama)
- **Tab 3**: Login dengan user biasa (di tab yang sama)

Semua session akan berjalan **terpisah dan tidak saling mengganggu**.

## Penjelasan Teknis:

### File yang Diubah:
1. **.env** - `SESSION_DRIVER` diubah dari `file` ke `database`
2. **config/session.php** - Default driver diubah ke `database`
3. **app/Http/Kernel.php** - Menambah middleware `EnableMultipleTabSessions`
4. **database/migrations** - Membuat sessions table baru

### Cara Kerja:
- Setiap tab mendapat unique ID (`SYBOOK_TAB_ID`) via cookie
- Laravel database session driver menyimpan session per ID unik
- Ketika user login di tab berbeda, mereka mendapat session ID berbeda
- Session payload disimpan di database, bukan di file

### Keuntungan:
✅ Multiple concurrent sessions dalam 1 browser
✅ Setiap tab bisa login dengan akun berbeda
✅ Session data lebih aman (di database)
✅ Support multiple devices
✅ Bisa cleanup session expired otomatis

### Batasan:
- Hanya bisa dalam 1 browser. Jika buka browser lain (Chrome, Firefox), itu dianggap session baru
- Jika close tab, session di tab tersebut akan expire sesuai SESSION_LIFETIME

## Testing Commands:

```bash
# Clear sessions lama
php artisan tinker
DB::table('sessions')->delete();

# Check sessions aktif
php artisan tinker
DB::table('sessions')->select('id', 'user_id', 'tab_id', 'last_activity')->get()
```

---

**Setup sekarang dengan menjalankan:**
```bash
php artisan migrate
php artisan cache:clear
```
