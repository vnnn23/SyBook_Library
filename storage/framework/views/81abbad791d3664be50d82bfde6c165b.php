<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($buku->judul ?? 'Buku'); ?> - SyBook Library</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* --- 1. VARIABLES & RESET --- */
        :root {
            --primary: #2563eb;       
            --primary-hover: #1d4ed8;
            --secondary: #64748b;
            --bg-body: #f8fafc;       
            --bg-card: #ffffff;
            --text-main: #0f172a;     
            --text-sub: #475569;
            --border: #e2e8f0;
            --radius-lg: 20px;
            --radius-md: 12px;
            --shadow: 0 10px 40px -10px rgba(0,0,0,0.08);
            --shadow-sm: 0 4px 6px -1px rgba(0,0,0,0.05);
            --star-color: #f59e0b;    
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        
        body {
            background-color: var(--bg-body);
            color: var(--text-main);
            padding-top: 90px;
            padding-bottom: 60px;
        }

        .container { width: 92%; max-width: 1100px; margin: 0 auto; }

        /* --- 2. NAVBAR --- */
        .navbar {
            position: fixed; top: 0; left: 0; width: 100%;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
            z-index: 1000; padding: 16px 0;
        }
        .nav-content { display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 1.4rem; font-weight: 800; color: var(--primary); display: flex; align-items: center; gap: 8px; text-decoration: none; }
        .logo span { color: var(--text-main); font-weight: 600; font-size: 0.9rem; margin-top: 4px; }
        .nav-links { display: flex; align-items: center; gap: 25px; }
        .nav-link { font-weight: 600; color: var(--secondary); text-decoration: none; font-size: 0.95rem; transition: 0.2s; }
        .nav-link:hover { color: var(--primary); }

        /* Profile Dropdown */
        .profile-wrapper { position: relative; }
        .avatar-btn {
            width: 40px; height: 40px; border-radius: 50%;
            background: var(--primary) no-repeat center / cover;
            color: white;
            font-weight: 700; display: flex; justify-content: center; align-items: center;
            cursor: pointer; transition: transform 0.2s;
            overflow: hidden;
            flex-shrink: 0;
        }
        .avatar-btn:hover { transform: scale(1.05); }

        .dropdown-menu {
            position: absolute; top: 55px; right: 0; width: 240px;
            background: white; border-radius: 16px; border: 1px solid var(--border);
            box-shadow: var(--shadow); opacity: 0; visibility: hidden;
            transform: translateY(-10px); transition: all 0.2s;
        }
        .dropdown-menu.show { opacity: 1; visibility: visible; transform: translateY(0); }
        .dropdown-item { padding: 12px 20px; display: flex; align-items: center; gap: 10px; cursor: pointer; color: var(--text-main); font-weight: 500; transition: background 0.2s; }
        .dropdown-item:hover { background: var(--bg-body); }
        .dropdown-item.danger { color: #ef4444; border-top: 1px solid var(--border); }


        /* --- 3. MAIN CONTENT --- */
        .breadcrumb {
            margin-bottom: 20px; font-size: 0.9rem; color: var(--secondary); font-weight: 500;
        }
        .breadcrumb a { color: var(--text-sub); text-decoration: none; transition: 0.2s; }
        .breadcrumb a:hover { color: var(--primary); }
        .breadcrumb i { margin-right: 6px; }

        /* Layout Grid Utama */
        .book-detail-grid {
            display: grid; grid-template-columns: 320px 1fr; gap: 40px;
            align-items: start;
        }

        /* Kolom Kiri: Cover & Quick Stats */
        .left-column { position: sticky; top: 100px; }
        
        .book-cover-wrapper {
            background: white; padding: 15px; border-radius: var(--radius-lg);
            box-shadow: var(--shadow); border: 1px solid var(--border);
            margin-bottom: 20px; 
            position: relative; /* Penting untuk tombol koleksi */
            overflow: hidden;
        }
        
        /* Tombol Koleksi (Floating Heart) */
        .btn-wishlist {
            width: 42px; height: 42px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.95);
            border: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            cursor: pointer;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem;
            transition: all 0.2s ease;
            color: #94a3b8; /* Warna default (abu-abu) */
        }
        
        .btn-wishlist:hover {
            transform: scale(1.1);
            color: #ef4444; /* Merah saat hover */
            box-shadow: 0 6px 16px rgba(0,0,0,0.2);
        }

        .btn-wishlist.active {
            color: #ef4444; /* Merah jika sudah dikoleksi */
            background: #fff;
        }

        .book-cover {
            width: 100%; aspect-ratio: 2/3; object-fit: cover;
            border-radius: 12px; display: block;
        }
        .no-cover {
            width: 100%; aspect-ratio: 2/3; background: #e2e8f0; border-radius: 12px;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            color: #94a3b8;
        }

        .quick-stats {
            display: grid; grid-template-columns: 1fr 1fr; gap: 15px;
        }
        .stat-card {
            background: white; padding: 15px; border-radius: var(--radius-md);
            border: 1px solid var(--border); text-align: center;
        }
        .stat-card h5 { font-size: 0.8rem; color: var(--secondary); margin-bottom: 5px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }
        .stat-card p { font-size: 1.1rem; font-weight: 800; color: var(--text-main); }


        /* Kolom Kanan: Info & Tabs */
        .right-column {
            background: white; border-radius: var(--radius-lg);
            border: 1px solid var(--border); padding: 40px;
            box-shadow: var(--shadow-sm);
        }

        .book-meta-header { margin-bottom: 30px; border-bottom: 1px solid var(--border); padding-bottom: 30px; }
        
        .book-category-badge {
            display: inline-block; background: #eff6ff; color: var(--primary);
            font-size: 0.8rem; font-weight: 700; padding: 6px 12px; border-radius: 30px;
            text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 15px;
        }

        .book-title {
            font-size: 2.2rem; font-weight: 800; color: var(--text-main);
            line-height: 1.2; margin-bottom: 10px;
        }

        .book-author {
            font-size: 1.1rem; color: var(--text-sub); margin-bottom: 20px; font-weight: 500;
        }
        .book-author strong { color: var(--text-main); font-weight: 700; }

        /* Rating Section */
        .rating-wrapper {
            display: flex; align-items: center; gap: 15px; margin-bottom: 25px;
        }
        .stars { color: var(--star-color); font-size: 1.2rem; display: flex; gap: 3px; }
        .rating-num { font-size: 1.2rem; font-weight: 800; color: var(--text-main); }
        .rating-count { font-size: 0.9rem; color: var(--secondary); }

        /* Action Buttons */
        .action-area { display: flex; gap: 15px; align-items: center; margin-bottom: 10px; flex-wrap: wrap; }
        
        .btn-pinjam {
            background: var(--primary); color: white; border: none;
            padding: 14px 40px; border-radius: 12px; font-weight: 700; font-size: 1rem;
            cursor: pointer; transition: all 0.2s; display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-pinjam:hover { background: var(--primary-hover); transform: translateY(-2px); box-shadow: 0 5px 15px rgba(37, 99, 235, 0.2); }
        .btn-pinjam.disabled { background: #cbd5e1; cursor: not-allowed; box-shadow: none; transform: none; }

        .stock-status {
            font-size: 0.9rem; font-weight: 600; display: flex; align-items: center; gap: 6px;
        }
        .stock-status.available { color: #16a34a; }
        .stock-status.empty { color: #dc2626; }


        /* --- TABS SYSTEM --- */
        .tabs-container { margin-top: 20px; }
        
        .tabs-nav {
            display: flex; gap: 30px; border-bottom: 2px solid #f1f5f9; margin-bottom: 30px;
        }
        
        .tab-btn {
            background: none; border: none; padding: 15px 0;
            font-size: 1rem; font-weight: 600; color: var(--secondary);
            cursor: pointer; position: relative; transition: color 0.2s;
        }
        .tab-btn:hover { color: var(--text-main); }
        .tab-btn.active { color: var(--primary); }
        .tab-btn.active::after {
            content: ''; position: absolute; bottom: -2px; left: 0; width: 100%; height: 2px; background: var(--primary);
        }

        .tab-content { display: none; animation: fadeIn 0.4s ease; }
        .tab-content.active { display: block; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        /* Tab: Deskripsi & Detail */
        .book-desc { font-size: 1rem; line-height: 1.8; color: var(--text-sub); }
        
        .detail-list { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 10px; }
        .detail-item { padding: 15px; background: var(--bg-body); border-radius: 10px; }
        .detail-label { font-size: 0.85rem; color: var(--secondary); margin-bottom: 5px; }
        .detail-val { font-size: 1rem; font-weight: 600; color: var(--text-main); }


        /* Tab: Ulasan */
        .review-header-sec {
            display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;
        }
        .btn-write-review {
            font-size: 0.9rem; color: var(--primary); font-weight: 700; background: none; border: none; cursor: pointer;
        }
        .btn-write-review:hover { text-decoration: underline; }

        .review-list { display: flex; flex-direction: column; gap: 20px; }
        
        .review-item {
            display: flex; gap: 15px; padding-bottom: 20px; border-bottom: 1px solid var(--border);
        }
        .review-item:last-child { border-bottom: none; }
        
        .reviewer-avatar {
            width: 45px; height: 45px; background: #e0f2fe no-repeat center / cover;
            color: #0369a1;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-weight: 700; flex-shrink: 0; font-size: 1.1rem;
            overflow: hidden;
        }
        
        .review-body h4 { font-size: 0.95rem; font-weight: 700; color: var(--text-main); margin-bottom: 2px; }
        .review-date { font-size: 0.8rem; color: var(--secondary); display: block; margin-bottom: 8px; }
        .review-text { font-size: 0.95rem; line-height: 1.5; color: var(--text-sub); margin-top: 8px; }
        .review-stars { color: var(--star-color); font-size: 0.85rem; }

        /* Form Ulasan */
        .review-form-box {
            background: var(--bg-body); padding: 25px; border-radius: 12px; margin-bottom: 30px; border: 1px solid var(--border);
        }
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; font-weight: 600; margin-bottom: 8px; color: var(--text-main); }
        
        /* Star Input */
        .star-input { display: flex; flex-direction: row-reverse; justify-content: flex-end; gap: 5px; }
        .star-input input { display: none; }
        .star-input label { font-size: 1.8rem; color: #cbd5e1; cursor: pointer; transition: color 0.2s; }
        .star-input input:checked ~ label, .star-input label:hover, .star-input label:hover ~ label { color: var(--star-color); }

        .form-control {
            width: 100%; padding: 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-family: inherit; font-size: 0.95rem; outline: none; transition: border 0.2s;
        }
        .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }


        /* --- RESPONSIVE --- */
        @media (max-width: 900px) {
            .book-detail-grid { grid-template-columns: 1fr; gap: 0; }
            .left-column { position: static; max-width: 300px; margin: 0 auto 30px; }
            .right-column { padding: 25px; }
            .book-title { font-size: 1.8rem; }
            .detail-list { grid-template-columns: 1fr; }
        }

        /* --- MODAL STYLES (Pinjam & Success) --- */
        .modal-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px);
            display: none; justify-content: center; align-items: center; z-index: 2000;
        }
        .modal-box {
            background: white; width: 90%; max-width: 480px; padding: 30px;
            border-radius: 20px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25);
            position: relative; animation: slideUp 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        .modal-header h3 { font-size: 1.4rem; font-weight: 700; margin-bottom: 20px; text-align: center; }
        
        .modal-book-summary {
            display: flex; gap: 15px; background: var(--bg-body); padding: 15px; border-radius: 12px; margin-bottom: 25px;
        }
        .modal-thumb { width: 60px; height: 80px; object-fit: cover; border-radius: 6px; }
        
        .checkbox-wrapper {
            display: flex; align-items: flex-start; gap: 12px; margin-bottom: 25px; font-size: 0.9rem; color: var(--text-sub);
        }
        .checkbox-wrapper input { width: 18px; height: 18px; margin-top: 2px; accent-color: var(--primary); }

        .btn-full { width: 100%; padding: 14px; background: var(--primary); color: white; border: none; border-radius: 10px; font-weight: 700; cursor: pointer; }
        .btn-full:hover { background: var(--primary-hover); }

        .close-modal {
            position: absolute; top: 20px; right: 20px; background: none; border: none; font-size: 1.2rem; color: #94a3b8; cursor: pointer;
        }
        .close-modal:hover { color: var(--text-main); }
        
        /* Success Modal Specifics */
        .success-icon { width: 80px; height: 80px; background: #dcfce7; color: #16a34a; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px; font-size: 2.5rem; }
        .success-msg { text-align: center; margin-bottom: 25px; }
        .success-msg h4 { font-size: 1.5rem; font-weight: 800; margin-bottom: 5px; }
        .success-msg p { color: var(--text-sub); }

    </style>
</head>
<body>

    <nav class="navbar">
        <div class="container nav-content">
            <a href="/" class="logo">
                <i class="fa-solid fa-book-open-reader"></i>
                SyBook <span>Library</span>
            </a>
            <div class="nav-links">
                <a href="<?php echo e(route('books')); ?>" class="nav-link">Beranda</a>
                <a href="<?php echo e(route('koleksi.index')); ?>" class="nav-link">Koleksi Saya</a>
                <a href="<?php echo e(route('peminjaman.riwayat')); ?>" class="nav-link">Riwayat</a>

                <?php if(auth()->guard()->check()): ?>
                    <div class="profile-wrapper" id="profileBtn">
                        <?php
                            $fotoPath = Auth::user()->foto_profil ? asset('storage/' . Auth::user()->foto_profil) : null;
                        ?>
                        <div class="avatar-btn" <?php if($fotoPath): ?> style="background-image: url('<?php echo e($fotoPath); ?>');" <?php else: ?> style="background-color: var(--primary);" <?php endif; ?>>
                            <?php if(!$fotoPath): ?>
                                <?php echo e(substr(Auth::user()->nama, 0, 2)); ?>

                            <?php endif; ?>
                        </div>
                        <div class="dropdown-menu" id="profileDropdown">
                            <div class="dropdown-item">
                                <i class="fa-solid fa-user"></i> <?php echo e(Auth::user()->nama); ?>

                            </div>
                            <div class="dropdown-item danger">
                                <form method="POST" action="<?php echo e(route('logout')); ?>" style="width: 100%;">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" style="background:none; border:none; width:100%; text-align:left; color:inherit; font:inherit; cursor:pointer; display:flex; align-items:center; gap:10px;">
                                        <i class="fa-solid fa-right-from-bracket"></i> Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="nav-link" style="color: var(--primary);">Masuk</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main class="container">
        
        <div class="breadcrumb">
            <a href="<?php echo e(route('books')); ?>"><i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Buku</a>
        </div>

        <div class="book-detail-grid">
            
            <div class="left-column">
                <div class="book-cover-wrapper">
                    <?php if(auth()->guard()->check()): ?>
                        <?php if($inKoleksi): ?>
                            <form action="<?php echo e(route('koleksi.destroyByBuku', $buku->BukuID)); ?>" method="POST" style="position: absolute; top: 15px; right: 15px; z-index: 20;">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn-wishlist active" title="Hapus dari Koleksi">
                                    <i class="fa-solid fa-heart"></i>
                                </button>
                            </form>
                        <?php else: ?>
                            <form action="<?php echo e(route('koleksi.store')); ?>" method="POST" style="position: absolute; top: 15px; right: 15px; z-index: 20;">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="BukuID" value="<?php echo e($buku->BukuID); ?>">
                                <button type="submit" class="btn-wishlist" title="Tambah ke Koleksi">
                                    <i class="fa-regular fa-heart"></i>
                                </button>
                            </form>
                        <?php endif; ?>
                    <?php endif; ?>

                    <?php if($buku->cover): ?>
                        <img src="<?php echo e($buku->cover ? asset('storage/' . $buku->cover) : 'https://placehold.co/200x300/e2e8f0/64748b?text=' . urlencode($buku->judul ?? 'Buku')); ?>" alt="<?php echo e($buku->judul ?? 'Buku'); ?>" class="book-cover">
                    <?php else: ?>
                        <div class="no-cover">
                            <i class="fa-solid fa-image" style="font-size: 3rem; margin-bottom: 10px;"></i>
                            <span>No Cover</span>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="quick-stats">
                    <div class="stat-card">
                        <h5>Total Stok</h5>
                        <p><?php echo e($totalBuku ?? 0); ?></p>
                    </div>
                    <div class="stat-card">
                        <h5>Tersedia</h5>
                        <p><?php echo e($bukuTersedia ?? 0); ?></p>
                    </div>
                    <div class="stat-card">
                        <h5>Pembaca</h5>
                        <p><?php echo e($pembacaCount ?? 0); ?></p>
                    </div>
                    <div class="stat-card">
                        <h5>Dipinjam</h5>
                        <p><?php echo e($peminjamanCount ?? 0); ?></p>
                    </div>
                </div>
            </div>

            <div class="right-column">
                <div class="book-meta-header">
                    <div class="book-category-badge">
                        <?php echo e($buku->kategoris->pluck('nama_kategori')->first() ?? 'Umum'); ?>

                    </div>
                    
                    <h1 class="book-title"><?php echo e($buku->judul ?? 'Buku tidak ditemukan'); ?></h1>
                    <div class="book-author">Penulis: <strong><?php echo e($buku->penulis); ?></strong></div>

                    <?php
                        $avgRating = $buku->ulasan ? $buku->ulasan->avg('rating') : 0;
                        $ratingValue = $avgRating ? number_format($avgRating, 1) : '0.0';
                        $ratingCount = $buku->ulasan ? $buku->ulasan->count() : 0;
                    ?>

                    <div class="rating-wrapper">
                        <div class="rating-num"><?php echo e($ratingValue); ?></div>
                        <div class="stars">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <?php if($i <= $ratingValue): ?>
                                    <i class="fa-solid fa-star"></i>
                                <?php elseif($i - 0.5 <= $ratingValue): ?>
                                    <i class="fa-solid fa-star-half-stroke"></i>
                                <?php else: ?>
                                    <i class="fa-regular fa-star" style="color: #cbd5e1;"></i>
                                <?php endif; ?>
                            <?php endfor; ?>
                        </div>
                        <div class="rating-count">(<?php echo e($ratingCount); ?> Ulasan)</div>
                    </div>

                    <div class="action-area">
                        <?php if(auth()->guard()->check()): ?>
                            <?php if($buku->stok > 0): ?>
                                <button class="btn-pinjam" onclick="toggleModal(true)">
                                    <i class="fa-solid fa-book-bookmark"></i> Pinjam Buku Ini
                                </button>
                                <span class="stock-status available"><i class="fa-solid fa-check-circle"></i> Stok Tersedia</span>
                            <?php else: ?>
                                <button class="btn-pinjam disabled" disabled>Stok Habis</button>
                                <span class="stock-status empty"><i class="fa-solid fa-circle-xmark"></i> Tidak Tersedia</span>
                            <?php endif; ?>
                        <?php else: ?>
                            <a href="<?php echo e(route('login')); ?>" class="btn-pinjam">Login untuk Pinjam</a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="tabs-container">
                    <div class="tabs-nav">
                        <button class="tab-btn active" onclick="openTab(event, 'deskripsi')">Sinopsis</button>
                        <button class="tab-btn" onclick="openTab(event, 'detail')">Detail Buku</button>
                        <button class="tab-btn" onclick="openTab(event, 'ulasan')">Ulasan (<?php echo e($ratingCount); ?>)</button>
                    </div>

                    <div id="deskripsi" class="tab-content active">
                        <p class="book-desc">
                            <?php echo e($buku->deskripsi ?? 'Belum ada deskripsi untuk buku ini. Namun buku ini sangat direkomendasikan untuk dibaca.'); ?>

                        </p>
                    </div>

                    <div id="detail" class="tab-content">
                        <div class="detail-list">
                            <div class="detail-item">
                                <div class="detail-label">Penerbit</div>
                                <div class="detail-val"><?php echo e($buku->penerbit); ?></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Tahun Terbit</div>
                                <div class="detail-val"><?php echo e($buku->tahun_terbit); ?></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">ISBN</div>
                                <div class="detail-val"><?php echo e($buku->isbn); ?></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Kategori Lengkap</div>
                                <div class="detail-val">
                                    <?php echo e($buku->kategoris->pluck('nama_kategori')->implode(', ')); ?>

                                </div>
                            </div>
                        </div>
                    </div>

                    <div id="ulasan" class="tab-content">
                        
                        <?php if(auth()->guard()->check()): ?>
                            <?php if($hasBorrowedAndReturned && !$sudahMemberiBulasan): ?>
                            <div class="review-form-box">
                                <h4 style="margin-bottom: 15px;">Tulis Ulasan Anda</h4>
                                <form id="reviewForm">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="buku_id" value="<?php echo e($buku->BukuID); ?>">
                                    
                                    <div class="form-group">
                                        <label class="form-label">Berikan Rating</label>
                                        <div class="star-input">
                                            <input type="radio" id="star5" name="rating" value="5" required><label for="star5" title="Sempurna"><i class="fa-solid fa-star"></i></label>
                                            <input type="radio" id="star4" name="rating" value="4"><label for="star4" title="Bagus"><i class="fa-solid fa-star"></i></label>
                                            <input type="radio" id="star3" name="rating" value="3"><label for="star3" title="Cukup"><i class="fa-solid fa-star"></i></label>
                                            <input type="radio" id="star2" name="rating" value="2"><label for="star2" title="Kurang"><i class="fa-solid fa-star"></i></label>
                                            <input type="radio" id="star1" name="rating" value="1"><label for="star1" title="Buruk"><i class="fa-solid fa-star"></i></label>
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Ulasan</label>
                                        <textarea name="isi_ulasan" class="form-control" rows="4" placeholder="Apa pendapat Anda tentang buku ini?" minlength="10" required></textarea>
                                    </div>
                                    <button type="submit" class="btn-pinjam" style="padding: 10px 25px; font-size: 0.9rem;">Kirim Ulasan</button>
                                </form>
                            </div>
                            <?php elseif($sudahMemberiBulasan): ?>
                                <div style="background: #ecfdf5; color: #166534; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 500;">
                                    <i class="fa-solid fa-check-circle"></i> Terima kasih! Anda sudah memberikan ulasan untuk buku ini.
                                </div>
                            <?php elseif(!$hasBorrowedAndReturned): ?>
                                <div style="background: #fef2f2; color: #991b1b; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 500;">
                                    <i class="fa-solid fa-circle-info"></i> Anda hanya dapat memberikan ulasan setelah meminjam dan mengembalikan buku ini.
                                </div>
                            <?php endif; ?>
                        <?php else: ?>
                            <div style="background: #fef2f2; color: #991b1b; padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 500;">
                                <i class="fa-solid fa-circle-info"></i> Silakan <a href="<?php echo e(route('login')); ?>" style="color: #991b1b; text-decoration: underline;">login</a> untuk memberikan ulasan.
                            </div>
                        <?php endif; ?>

                        <div class="review-list">
                            <?php $__empty_1 = true; $__currentLoopData = $buku->ulasan ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ulasan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="review-item">
                                    <?php
                                        $reviewerFotoPath = $ulasan->user && $ulasan->user->foto_profil ? asset('storage/' . $ulasan->user->foto_profil) : null;
                                    ?>
                                    <div class="reviewer-avatar" <?php if($reviewerFotoPath): ?> style="background-image: url('<?php echo e($reviewerFotoPath); ?>');" <?php else: ?> style="background-color: #e0f2fe;" <?php endif; ?>>
                                        <?php if(!$reviewerFotoPath): ?>
                                            <?php echo e(substr($ulasan->user->nama ?? 'U', 0, 1)); ?>

                                        <?php endif; ?>
                                    </div>
                                    <div class="review-body">
                                        <h4><?php echo e($ulasan->user->nama ?? 'Pengguna'); ?></h4>
                                        <span class="review-date"><?php echo e($ulasan->created_at->format('d M Y')); ?></span>
                                        <div class="review-stars">
                                            <?php for($i=0; $i<$ulasan->rating; $i++): ?> <i class="fa-solid fa-star"></i> <?php endfor; ?>
                                        </div>
                                        <p class="review-text"><?php echo e($ulasan->isi_ulasan); ?></p>

                                        <?php if(Auth::id() == $ulasan->UserID): ?>
                                            <button onclick="deleteReview(<?php echo e($ulasan->UlasanID); ?>)" style="color: #ef4444; background: none; border: none; font-size: 0.8rem; cursor: pointer; margin-top: 5px; font-weight: 600;">Hapus</button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div style="text-align: center; color: var(--secondary); padding: 30px;">
                                    <i class="fa-regular fa-comment-dots" style="font-size: 2rem; margin-bottom: 10px; opacity: 0.5;"></i>
                                    <p>Belum ada ulasan. Jadilah yang pertama mereview!</p>
                                </div>
                            <?php endif; ?>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </main>


    <div id="loanModal" class="modal-overlay">
        <div class="modal-box">
            <button class="close-modal" onclick="toggleModal(false)"><i class="fa-solid fa-times"></i></button>
            <div class="modal-header"><h3>Konfirmasi Peminjaman</h3></div>
            
            <div class="modal-book-summary">
                <?php if($buku->cover): ?>
                    <img src="<?php echo e(asset('storage/' . $buku->cover)); ?>" class="modal-thumb">
                <?php endif; ?>
                <div>
                    <h4 style="font-size: 1rem; margin-bottom: 4px;"><?php echo e($buku->judul ?? 'Buku'); ?></h4>
                    <span style="font-size: 0.85rem; color: var(--secondary);">Maksimal: 30 Hari | Jam: 08:00 - 17:00</span>
                </div>
            </div>

            <form action="<?php echo e(route('peminjaman.store')); ?>" method="POST" id="loanForm">
                <?php echo csrf_field(); ?>
                <input type="hidden" name="buku_id" value="<?php echo e($buku->BukuID); ?>">
                
                <div class="form-group">
                    <label class="form-label">Tanggal dan Waktu Pinjam</label>
                    <input type="datetime-local" name="tanggal_pinjam" id="tanggal_pinjam" class="form-control" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Tanggal dan Waktu Pengembalian</label>
                    <input type="datetime-local" name="tanggal_kembali" id="tanggal_kembali" class="form-control" required>
                </div>

                <div class="checkbox-wrapper">
                    <input type="checkbox" id="agreement" required>
                    <label for="agreement">Saya setuju untuk mengembalikan buku tepat waktu dan menjaga kondisi buku.</label>
                </div>

                <button type="submit" class="btn-full">Konfirmasi Pinjam</button>
            </form>
        </div>
    </div>

    <div id="successModal" class="modal-overlay">
        <div class="modal-box" style="text-align: center;">
            <button class="close-modal" onclick="closeSuccess()"><i class="fa-solid fa-times"></i></button>
            
            <div class="success-icon"><i class="fa-solid fa-check"></i></div>
            <div class="success-msg">
                <h4>Peminjaman Berhasil!</h4>
                <p>Silakan tunggu konfirmasi dari petugas perpustakaan.</p>
            </div>
            
            <a href="<?php echo e(route('peminjaman.riwayat')); ?>" class="btn-full" style="text-decoration: none; display: inline-block;">Lihat Riwayat Saya</a>
        </div>
    </div>


    <script>
        // --- TABS LOGIC ---
        function openTab(evt, tabName) {
            let i, tabContent, tabBtns;
            
            tabContent = document.getElementsByClassName("tab-content");
            for (i = 0; i < tabContent.length; i++) {
                tabContent[i].classList.remove("active");
                tabContent[i].style.display = "none";
            }
            
            tabBtns = document.getElementsByClassName("tab-btn");
            for (i = 0; i < tabBtns.length; i++) {
                tabBtns[i].classList.remove("active");
            }
            
            document.getElementById(tabName).style.display = "block";
            setTimeout(() => document.getElementById(tabName).classList.add("active"), 10);
            evt.currentTarget.classList.add("active");
            // If the Ulasan tab was opened, (re)attach review submit handler
            if (tabName === 'ulasan') attachReviewHandler();
        }

        // --- MODAL LOGIC ---
        function toggleModal(show) {
            const modal = document.getElementById('loanModal');
            modal.style.display = show ? 'flex' : 'none';
            
            // Helper function to check if hour is within operating hours (08:00-17:00)
            function isValidHour(date) {
                return date.getHours() >= 8 && date.getHours() < 17;
            }
            
            // Helper function to adjust time to nearest valid hour
            function adjustTimeToValidHour(date) {
                const hour = date.getHours();
                if (hour < 8) {
                    date.setHours(8, 0, 0, 0);
                } else if (hour >= 17) {
                    date.setHours(16, 59, 0, 0); // 16:59 (sebelum jam 17:00)
                }
                return date;
            }
            
            // Initialize datetime fields when modal is opened
            if(show) {
                const now = new Date();
                
                // Remove seconds and milliseconds
                now.setSeconds(0);
                now.setMilliseconds(0);
                
                // Adjust to valid hour if needed
                adjustTimeToValidHour(now);
                
                const sevenDaysLater = new Date(now.getTime() + 7 * 24 * 60 * 60 * 1000);
                sevenDaysLater.setSeconds(0);
                sevenDaysLater.setMilliseconds(0);
                
                // Adjust kembali time to valid hour if needed
                adjustTimeToValidHour(sevenDaysLater);
                
                // Format datetime-local: YYYY-MM-DDTHH:mm
                const pinjamValue = now.toISOString().slice(0, 16);
                const kembaliValue = sevenDaysLater.toISOString().slice(0, 16);
                
                // Set input fields
                const pinjamInput = document.getElementById('tanggal_pinjam');
                const kembaliInput = document.getElementById('tanggal_kembali');
                
                pinjamInput.value = pinjamValue;
                pinjamInput.min = pinjamValue;
                
                kembaliInput.value = kembaliValue;
                kembaliInput.min = pinjamValue;
                
                // Validasi jam saat input berubah
                function validateHour(input, fieldName) {
                    input.addEventListener('change', function() {
                        const selectedDate = new Date(this.value);
                        const hour = selectedDate.getHours();
                        
                        if (hour < 8 || hour >= 17) {
                            alert(fieldName + ' hanya bisa dipilih antara jam 08:00 - 17:00.');
                            this.value = (fieldName === 'Tanggal pinjam' ? pinjamValue : kembaliValue);
                        }
                    });
                }
                
                validateHour(pinjamInput, 'Tanggal pinjam');
                validateHour(kembaliInput, 'Tanggal kembali');
                
                // Update min tanggal_kembali when tanggal_pinjam changes
                pinjamInput.addEventListener('change', function() {
                    const pinjamTime = new Date(this.value);
                    // Kembali minimal hanya perlu lebih maju dari pinjam (tidak perlu +1 jam)
                    document.getElementById('tanggal_kembali').min = pinjamTime.toISOString().slice(0, 16);
                });
            }
        }
        function closeSuccess() {
            document.getElementById('successModal').style.display = 'none';
        }

        // Close on outside click
        window.onclick = function(e) {
            if (e.target == document.getElementById('loanModal')) toggleModal(false);
            if (e.target == document.getElementById('successModal')) closeSuccess();
            
            // Dropdown Profile Close
            if(!e.target.closest('#profileBtn')) {
                document.getElementById('profileDropdown')?.classList.remove('show');
            }
        }

        // --- PROFILE DROPDOWN ---
        const profileBtn = document.getElementById('profileBtn');
        if(profileBtn) {
            profileBtn.addEventListener('click', () => {
                document.getElementById('profileDropdown').classList.toggle('show');
            });
        }

        // --- AJAX SUBMIT LOAN ---
        function attachLoanHandler() {
            const loanForm = document.getElementById('loanForm');
            if (!loanForm) return;
            if (loanForm._handlerAttached) return;
            loanForm._handlerAttached = true;

            loanForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Client-side validation
                const tanggalPinjamStr = document.getElementById('tanggal_pinjam').value;
                const tanggalKembaliStr = document.getElementById('tanggal_kembali').value;
                
                if (!tanggalPinjamStr || !tanggalKembaliStr) {
                    alert('Tanggal pinjam dan pengembalian harus diisi');
                    return;
                }
                
                const tanggalPinjam = new Date(tanggalPinjamStr);
                const tanggalKembali = new Date(tanggalKembaliStr);
                const now = new Date();
                now.setSeconds(0);
                now.setMilliseconds(0);
                
                // Validasi 1: Tanggal pinjam tidak boleh di masa lalu
                if (tanggalPinjam < now) {
                    alert('Tanggal pinjam tidak boleh di masa lalu. Pilih tanggal dan waktu hari ini atau di kemudian hari.');
                    return;
                }
                
                // Validasi 2: Jam pinjam harus antara 08:00-17:00
                const jamPinjam = tanggalPinjam.getHours();
                if (jamPinjam < 8 || jamPinjam >= 17) {
                    alert('Peminjaman hanya bisa dilakukan antara jam 08:00 - 17:00.');
                    return;
                }
                
                // Validasi 3: Jam kembali harus antara 08:00-17:00
                const jamKembali = tanggalKembali.getHours();
                if (jamKembali < 8 || jamKembali >= 17) {
                    alert('Pengembalian hanya bisa dilakukan antara jam 08:00 - 17:00.');
                    return;
                }
                
                // Validasi 4: Tanggal pengembalian harus lebih maju dari tanggal pinjam
                if (tanggalKembali <= tanggalPinjam) {
                    alert('Tanggal dan waktu pengembalian harus lebih maju dari tanggal dan waktu pinjam.');
                    return;
                }
                
                // Validasi 5: Maksimal peminjaman 30 hari
                const diffMs = tanggalKembali - tanggalPinjam;
                const diffDays = diffMs / (1000 * 60 * 60 * 24);
                
                if (diffDays > 30) {
                    alert('Durasi peminjaman maksimal 30 hari. Durasi yang Anda pilih adalah ' + Math.round(diffDays) + ' hari.');
                    return;
                }
                
                // Ubah format tanggal dari datetime-local (YYYY-MM-DDTHH:mm) ke format server (YYYY-MM-DD HH:mm)
                const formatTanggal = (datetime) => {
                    return datetime.replace('T', ' ');
                };
                
                const formData = new FormData(this);
                formData.set('tanggal_pinjam', formatTanggal(tanggalPinjamStr));
                formData.set('tanggal_kembali', formatTanggal(tanggalKembaliStr));
                
                fetch("<?php echo e(route('peminjaman.store')); ?>", {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>', 'Accept': 'application/json' }
                })
                .then(res => res.json())
                .then(data => {
                    if(data.success) {
                        toggleModal(false);
                        document.getElementById('successModal').style.display = 'flex';
                        loanForm.reset();
                    } else {
                        alert('Gagal: ' + (data.message || 'Peminjaman gagal'));
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert('Terjadi kesalahan. Silakan coba lagi.');
                });
            });
        }

        document.addEventListener('DOMContentLoaded', attachLoanHandler);

        // --- AJAX SUBMIT REVIEW ---
        function attachReviewHandler() {
            const reviewForm = document.getElementById('reviewForm');
            if (!reviewForm) return;
            if (reviewForm._handlerAttached) return;
            reviewForm._handlerAttached = true;

            reviewForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);

                fetch("<?php echo e(route('ulasan.store')); ?>", {
                    method: 'POST',
                    body: formData,
                    headers: { 
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                        'Accept': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if(data.success) {
                        location.reload();
                    } else {
                        alert('Error: ' + (data.message || 'Gagal mengirim ulasan'));
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert('Terjadi kesalahan saat mengirim ulasan. Silakan coba lagi.');
                });
            });
        }

        document.addEventListener('DOMContentLoaded', attachReviewHandler);

        // --- DELETE REVIEW ---
        function deleteReview(id) {
            if(!confirm("Hapus ulasan ini?")) return;
            
            fetch(`/ulasan/${id}`, {
                method: 'DELETE',
                headers: { 
                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                    'Content-Type': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if(data.success || data.message) location.reload();
            });
        }
    </script>
</body>
</html><?php /**PATH C:\xampp\htdocs\Perpussybook\resources\views/detailbooks.blade.php ENDPATH**/ ?>