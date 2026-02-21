# CONTOH PENGGUNAAN - USER AUTH DI VIEWS & CONTROLLERS

## Menggunakan User di Blade View:

### Cek apakah user sudah login:
```blade
@auth
    <!-- User sudah login -->
    <p>Selamat datang, {{ Auth::user()->nama }}</p>
@else
    <!-- User belum login -->
    <p>Silakan login terlebih dahulu</p>
@endauth
```

### Mengakses data user:
```blade
{{ Auth::user()->nama }}          {{-- Nama user --}}
{{ Auth::user()->email }}         {{-- Email user --}}
{{ Auth::user()->role }}          {{-- Role user --}}
{{ Auth::user()->foto_profil }}   {{-- URL foto --}}
```

### Tampilkan foto profil:
```blade
@if(Auth::user()->foto_profil)
    <img src="{{ Auth::user()->foto_profil }}" alt="Profile" width="100">
@endif
```

### Logout button:
```blade
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit">Logout</button>
</form>
```

### Cek role user:
```blade
@if(Auth::user()->role === 'admin')
    <p>Anda adalah admin</p>
@elseif(Auth::user()->role === 'user')
    <p>Anda adalah user biasa</p>
@endif
```

---

## Menggunakan User di Controller:

### Dapatkan user yang login:
```php
use Illuminate\Support\Facades\Auth;

$user = Auth::user();
echo $user->nama;
echo $user->email;
echo $user->role;
```

### Cek apakah user sudah login:
```php
if (Auth::check()) {
    // User sudah login
    $user = Auth::user();
} else {
    // User belum login
}
```

### Cek role user:
```php
if (Auth::user()->role === 'admin') {
    // Hanya admin
} else if (Auth::user()->role === 'user') {
    // User biasa
}
```

### Logout user:
```php
Auth::logout();
return redirect('/login');
```

---

## Menggunakan Auth Middleware di Routes:

### Route yang hanya bisa diakses user login:
```php
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth');

// atau lebih dari satu route:
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', ...);
    Route::get('/profile', ...);
    Route::post('/logout', ...);
});
```

### Route yang hanya bisa diakses user tidak login:
```php
Route::get('/login', function () {
    return view('login');
})->middleware('guest');
```

---

## Contoh Lengkap Controller:

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    // Hanya bisa diakses user yang login
    public function profile()
    {
        $user = Auth::user();
        
        return view('profile', [
            'user' => $user,
            'role' => $user->role,
            'photo' => $user->foto_profil
        ]);
    }

    // Cek role
    public function deleteUser($id)
    {
        if (Auth::user()->role !== 'admin') {
            return response('Unauthorized', 403);
        }
        
        // Hanya admin bisa delete user
        User::destroy($id);
        return redirect('/admin/users');
    }

    // Logout
    public function logout()
    {
        Auth::logout();
        return redirect('/')->with('success', 'Berhasil logout');
    }
}
```

---

## Contoh Lengkap Blade View:

```blade
@extends('layouts.app')

@section('content')
<div class="container">
    @auth
        <h1>Selamat datang, {{ Auth::user()->nama }}!</h1>
        
        <div class="profile-card">
            @if(Auth::user()->foto_profil)
                <img src="{{ Auth::user()->foto_profil }}" alt="Photo">
            @endif
            
            <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
            <p><strong>Role:</strong> {{ Auth::user()->role }}</p>
            <p><strong>Member sejak:</strong> {{ Auth::user()->created_at->format('d M Y') }}</p>
        </div>

        @if(Auth::user()->role === 'admin')
            <div class="admin-section">
                <h3>Admin Panel</h3>
                <a href="/admin">Go to Admin</a>
            </div>
        @endif

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Logout</button>
        </form>

    @else
        <p>Anda belum login. <a href="{{ route('login') }}">Login sekarang</a></p>
    @endauth
</div>
@endsection
```

---

## Query Ke Database:

### Ambil user berdasarkan role:
```php
use App\Models\User;

$admins = User::where('role', 'admin')->get();
$users = User::where('role', 'user')->get();
```

### Update role user:
```php
User::where('email', 'user@example.com')
    ->update(['role' => 'admin']);
```

### Hapus user:
```php
User::where('email', 'user@example.com')->delete();
```

---

## Dependency Injection (Recommended):

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user(); // Same as Auth::user()
        
        return view('profile', ['user' => $user]);
    }
}
```

---

**Tips Penting:**
- Selalu gunakan `@auth` dan `@guest` di Blade untuk conditional rendering
- Gunakan middleware `auth` untuk protect routes
- Gunakan `Auth::check()` di controller untuk cek login status
- Jangan lupa `@csrf` di form logout
- Role user tidak bisa diubah sendiri - hanya via database/admin
