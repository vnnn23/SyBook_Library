<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Peminjaman</title>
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
            <h2>Kelola Peminjaman</h2>
            <?php $__currentLoopData = $peminjaman; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="book-card">
                    <h3><?php echo e($p->buku->judul ?? 'Buku terhapus'); ?></h3>
                    <p>User: <?php echo e($p->user->nama); ?></p>
                    <p>Status: <?php echo e($p->statuspeminjaman); ?></p>
                    <p>Tanggal Pinjam: <?php echo e($p->tanggal_pinjam->format('d/m/Y')); ?></p>
                    <p>Tanggal Kembali: <?php echo e($p->tanggal_kembali->format('d/m/Y')); ?></p>
                    <?php if($p->statuspeminjaman === 'menunggu konfirmasi'): ?>
                        <form action="<?php echo e(route('peminjaman.confirm', $p->PeminjamanID)); ?>" method="POST" style="display:inline;">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('POST'); ?>
                            <button type="submit" class="btn-primary">Konfirmasi Peminjaman</button>
                        </form>
                    <?php endif; ?>
                    <?php if($p->statuspeminjaman === 'menunggu konfirmasi pengembalian'): ?>
                        <form action="<?php echo e(route('peminjaman.confirmReturn', $p->PeminjamanID)); ?>" method="POST" style="display:inline;">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('POST'); ?>
                            <button type="submit" class="btn-primary">Konfirmasi Pengembalian</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>
</body>
</html><?php /**PATH C:\xampp\htdocs\Perpussybook\resources\views/peminjaman/index.blade.php ENDPATH**/ ?>