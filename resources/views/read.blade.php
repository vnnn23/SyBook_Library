<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baca Buku - SyBook</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="{{ asset('css/sybook-style.css') }}">
</head>
<body>

    <nav class="navbar">
        <div class="container nav-wrapper">
            <div class="logo">
                <span class="logo-main">SyBook</span>
                <span class="logo-sub">by Hasy</span>
            </div>
            <button class="hamburger" id="hamburger">☰</button>
            <div class="nav-right" id="nav-menu">
                <a href="/" class="nav-link-sybook"><img src="https://via.placeholder.com/20" alt=""> SyBook</a>
                <a href="/books" class="nav-link-buku">Buku</a>
                @auth
                    <!-- User sudah login - tampilkan foto profil -->
                    <div class="profile-nav">
                        <a href="/dashboard" class="profile-link">
                            <img src="{{ Auth::user()->foto_profil ?? 'https://via.placeholder.com/32x32/667eea/ffffff?text=' . substr(Auth::user()->nama, 0, 1) }}"
                                 alt="Profile"
                                 class="profile-avatar"
                                 title="{{ Auth::user()->nama }}">
                        </a>
                    </div>
                @else
                    <!-- User belum login - tampilkan tombol login -->
                    <a href="{{ route('login') }}" class="btn-primary">Login</a>
                @endauth
            </div>
        </div>
    </nav>

    <section class="section-common">
        <div class="container">
            <div class="section-header center">
                <h2>Baca Buku</h2>
                <p>Nikmati membaca buku langsung di browser</p>
            </div>

            <div class="pdf-viewer">
                <embed src="{{ asset('pdfs/' . $filename) }}" width="100%" height="800px" type="application/pdf">
                <p>Jika PDF tidak muncul, <a href="{{ asset('pdfs/' . $filename) }}" target="_blank">klik di sini untuk membuka</a></p>
            </div>
        </div>
    </section>

    <footer class="main-footer">
        <div class="container footer-content">
            <div class="footer-left">
                <div class="footer-logo">SyBook <span class="small">Perpustakaan Digital</span></div>
        <div class="footer-bottom">
            <div class="container bottom-flex">
                <p>&copy; 2026 All Rights Reserved. SyBook by Hasy is a registered trademark of Gramedia Digital.</p>
                <div class="socials">
                    <span>f</span> <span>✖</span> <span>📷</span>
                </div>
            </div>
        </div>
    </footer>

    <script src="{{ asset('js/sybook-script.js') }}"></script>
</body>
</html>