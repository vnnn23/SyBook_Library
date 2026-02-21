<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Scan QR Code</title>
    <link rel="stylesheet" href="{{ asset('css/sybook-style.css') }}">
</head>
<body>
    <nav class="navbar">
        <div class="container nav-wrapper">
            <div class="logo">
                <span class="logo-main">SyBook</span>
                <span class="logo-sub">by Hasy</span>
            </div>
            <div class="nav-right">
                <a href="{{ route('peminjaman.index') }}" class="nav-link-buku">Kelola Peminjaman</a>
                @auth
                    <div class="profile-nav">
                        <a href="@if(Auth::user()->role === 'admin') /dashboardadmin @elseif(Auth::user()->role === 'petugas') /dashboardpetugas @else /dashboard @endif" class="profile-link">
                            <img src="{{ Auth::user()->foto_profil ?? 'https://via.placeholder.com/32x32/667eea/ffffff?text=' . substr(Auth::user()->nama, 0, 1) }}"
                                 alt="Profile"
                                 class="profile-avatar"
                                 title="{{ Auth::user()->nama }}">
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <section class="section-common">
        <div class="container">
            <h2>Scan QR Code untuk Pickup Buku</h2>
            <form action="#" method="POST" id="scanForm">
                @csrf
                <div>
                    <label for="qr_code">Masukkan Kode QR:</label>
                    <input type="text" id="qr_code" name="qr_code" required>
                </div>
                <button type="submit" class="btn-primary">Scan</button>
            </form>
            <div id="result"></div>
        </div>
    </section>

    <script>
        document.getElementById('scanForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const qrCode = document.getElementById('qr_code').value;
            fetch(`/peminjaman/scan-qr/${qrCode}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('result').innerHTML = data.message;
            });
        });
    </script>
</body>
</html>