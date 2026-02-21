<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinjam Buku - <?php echo e($buku->judul); ?></title>
    <link rel="stylesheet" href="<?php echo e(asset('css/sybook-style.css')); ?>">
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
                <?php if(auth()->guard()->check()): ?>
                    <div class="profile-nav">
                        <a href="<?php if(Auth::user()->role === 'admin'): ?> /dashboardadmin <?php elseif(Auth::user()->role === 'petugas'): ?> /dashboardpetugas <?php else: ?> /dashboard <?php endif; ?>" class="profile-link">
                            <img src="<?php echo e(Auth::user()->foto_profil ?? 'https://via.placeholder.com/32x32/667eea/ffffff?text=' . substr(Auth::user()->nama, 0, 1)); ?>"
                                 alt="Profile"
                                 class="profile-avatar"
                                 title="<?php echo e(Auth::user()->nama); ?>">
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <section class="section-common">
        <div class="container">
            <h2>Pinjam Buku: <?php echo e($buku->judul); ?></h2>
            <form action="<?php echo e(route('peminjaman.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="buku_id" value="<?php echo e($buku->BukuID); ?>">
                <div>
                    <label for="durasi">Durasi Peminjaman (hari, maks 30):</label>
                    <input type="number" id="durasi" name="durasi" min="1" max="30" value="7" required>
                </div>
                <button type="submit" class="btn-primary">Ajukan Peminjaman</button>
            </form>
        </div>
    </section>
</body>
</html><?php /**PATH C:\xampp\htdocs\Perpussybook\resources\views/peminjaman/create.blade.php ENDPATH**/ ?>