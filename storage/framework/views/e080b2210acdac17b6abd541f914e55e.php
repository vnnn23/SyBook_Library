<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SyBook</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?php echo e(asset('css/sybook-style.css')); ?>">
    <style>
        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .user-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--primary-blue);
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            text-align: center;
        }
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: var(--primary-blue);
        }
        .recent-books {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .book-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #eee;
        }
        .book-item:last-child {
            border-bottom: none;
        }
        .book-cover {
            width: 50px;
            height: 70px;
            object-fit: cover;
            border-radius: 5px;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="container nav-wrapper">
            <div class="logo">
                <span class="logo-main">SyBook</span>
                <span class="logo-sub">Perpustakaan Digital</span>
            </div>
            <div class="nav-right">
                <a href="/" class="nav-link-sybook">Home</a>
                <a href="/books" class="nav-link-buku">Buku</a>
                <?php if(auth()->guard()->check()): ?>
                    <div class="profile-nav">
                        <a href="/dashboard" class="profile-link">
                            <?php
                                $fotoPath = Auth::user()->foto_profil ? asset('storage/' . Auth::user()->foto_profil) : null;
                            ?>
                            <?php if($fotoPath): ?>
                                <img src="<?php echo e($fotoPath); ?>"
                                     alt="Profile"
                                     class="profile-avatar"
                                     title="<?php echo e(Auth::user()->nama); ?>">
                            <?php else: ?>
                                <div class="profile-avatar" style="background: var(--primary-blue); color: white; font-weight: 700; display: flex; align-items: center; justify-content: center;">
                                    <?php echo e(substr(Auth::user()->nama, 0, 2)); ?>

                                </div>
                            <?php endif; ?>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="dashboard-container">
        <div class="dashboard-header">
            <div>
                <h1>Selamat Datang, <?php echo e(Auth::user()->nama); ?>!</h1>
                <p>Kelola koleksi buku digital Anda</p>
            </div>
            <div class="user-info">
                <?php
                    $fotoPath = Auth::user()->foto_profil ? asset('storage/' . Auth::user()->foto_profil) : null;
                ?>
                <?php if($fotoPath): ?>
                    <img src="<?php echo e($fotoPath); ?>"
                         alt="Profile"
                         class="user-avatar">
                <?php else: ?>
                    <div class="user-avatar" style="background: var(--primary-blue); color: white; font-weight: 700; display: flex; align-items: center; justify-content: center; font-size: 1.5rem;">
                        <?php echo e(substr(Auth::user()->nama, 0, 2)); ?>

                    </div>
                <?php endif; ?>
                <div>
                    <h4><?php echo e(Auth::user()->nama); ?></h4>
                    <p><?php echo e(Auth::user()->email); ?></p>
                    <div style="display: flex; gap: 10px;">
                        <a href="<?php echo e(route('profile.edit')); ?>" class="btn-secondary" style="padding: 5px 10px; font-size: 0.8rem; text-decoration: none; display: inline-block;">Edit Profil</a>
                        <form method="POST" action="<?php echo e(route('logout')); ?>" style="display: inline;">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn-secondary" style="padding: 5px 10px; font-size: 0.8rem;">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <h3>Buku Dibaca</h3>
                <div class="stat-number">12</div>
                <p>Buku yang telah selesai dibaca</p>
            </div>
            <div class="stat-card">
                <h3>Buku Dipinjam</h3>
                <div class="stat-number">3</div>
                <p>Buku yang sedang dipinjam</p>
            </div>
            <div class="stat-card">
                <h3>Favorit</h3>
                <div class="stat-number">8</div>
                <p>Buku favorit Anda</p>
            </div>
            <div class="stat-card">
                <h3>Review</h3>
                <div class="stat-number">5</div>
                <p>Review yang telah diberikan</p>
            </div>
        </div>

        <div class="recent-books">
            <h2>Buku Terbaru</h2>
            <div class="book-item">
                <img src="<?php echo e(asset('asset/cover tpom.jpg')); ?>" alt="Buku 1" class="book-cover">
                <div>
                    <h4>Judul Buku 1</h4>
                    <p>Penulis: Author 1</p>
                    <a href="/read/book1.pdf" class="btn-primary" style="padding: 5px 10px; font-size: 0.8rem;">Baca Sekarang</a>
                </div>
            </div>
            <div class="book-item">
                <img src="https://placehold.co/50x70/2d4cc8/FFF?text=Buku+2" alt="Buku 2" class="book-cover">
                <div>
                    <h4>Judul Buku 2</h4>
                    <p>Penulis: Author 2</p>
                    <a href="/read/book2.pdf" class="btn-primary" style="padding: 5px 10px; font-size: 0.8rem;">Baca Sekarang</a>
                </div>
            </div>
            <div class="book-item">
                <img src="https://placehold.co/50x70/2d4cc8/FFF?text=Buku+3" alt="Buku 3" class="book-cover">
                <div>
                    <h4>Judul Buku 3</h4>
                    <p>Penulis: Author 3</p>
                    <a href="/read/book3.pdf" class="btn-primary" style="padding: 5px 10px; font-size: 0.8rem;">Baca Sekarang</a>
                </div>
            </div>
        </div>
    </div>

    <script src="<?php echo e(asset('js/sybook-script.js')); ?>"></script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\Perpussybook\resources\views/dashboard.blade.php ENDPATH**/ ?>