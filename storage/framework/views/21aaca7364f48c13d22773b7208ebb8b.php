<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Ulasan - SyBook Admin</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* --- 1. RESET & VARIABLES --- */
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --primary-light: #eff6ff;
            --bg-body: #f8fafc;
            --surface: #ffffff;
            --text-main: #0f172a;
            --text-sub: #64748b;
            --border: #e2e8f0;
            --sidebar-width: 260px;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.1);
            --radius: 12px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background-color: var(--bg-body); color: var(--text-main); display: flex; min-height: 100vh; }
        a { text-decoration: none; color: inherit; }
        ul { list-style: none; }

        /* --- 2. SIDEBAR --- */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--surface);
            border-right: 1px solid var(--border);
            position: fixed; height: 100vh; top: 0; left: 0;
            display: flex; flex-direction: column;
            z-index: 100;
        }

        .sidebar-header {
            padding: 24px;
            display: flex; align-items: center; gap: 10px;
            border-bottom: 1px solid var(--border);
        }
        .logo-text { font-size: 1.5rem; font-weight: 800; color: var(--primary); letter-spacing: -0.5px; }

        .nav-menu { padding: 20px 15px; flex: 1; }
        .nav-item { margin-bottom: 5px; }
        
        .nav-link {
            display: flex; align-items: center; gap: 12px;
            padding: 12px 16px; border-radius: 8px;
            color: var(--text-sub); font-weight: 600; font-size: 0.95rem;
            transition: all 0.2s;
        }
        
        .nav-link:hover { background-color: var(--bg-body); color: var(--primary); }
        
        .nav-link.active {
            background-color: var(--primary-light);
            color: var(--primary);
        }
        .nav-link i { width: 20px; text-align: center; font-size: 1.1rem; }

        .sidebar-footer {
            padding: 20px; border-top: 1px solid var(--border);
        }
        .user-profile {
            display: flex; align-items: center; gap: 10px;
        }
        .avatar {
            width: 40px; height: 40px; background: var(--primary); color: white;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-weight: 700;
        }
        .user-info h4 { font-size: 0.9rem; margin-bottom: 2px; }
        .user-info p { font-size: 0.75rem; color: var(--text-sub); }

        /* --- 3. MAIN CONTENT --- */
        .main-content {
            margin-left: var(--sidebar-width);
            flex: 1; display: flex; flex-direction: column;
            width: calc(100% - var(--sidebar-width));
        }

        .content-body { padding: 30px; }

        .card{background: var(--surface); padding: 20px; border-radius: 12px; border: 1px solid var(--border);} 
        table{width:100%;border-collapse:collapse;margin-top:12px}
        th,td{padding:10px;border-bottom:1px solid #f1f5f9;text-align:left}
        th{background:#fbfeff}
        .badge{padding:6px 8px;border-radius:8px;background:#eef2ff;color:#1e40af;font-weight:700}
        .empty{color:var(--text-sub);text-align:center;padding:28px}
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-header">
            <i class="fa-solid fa-book-open-reader" style="font-size: 1.8rem; color: var(--primary);"></i>
            <span class="logo-text">SyBook</span>
        </div>
        
        <nav class="nav-menu">
            <ul>
                <li class="nav-item">
                    <a href="<?php echo e(route('dashboardadmin')); ?>" class="nav-link">
                        <i class="fa-solid fa-book"></i> Daftar Buku
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('dashboardadmin2')); ?>" class="nav-link">
                        <i class="fa-solid fa-users"></i> Daftar Pengguna
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('dashboardadmin3')); ?>" class="nav-link">
                        <i class="fa-solid fa-user-shield"></i> Daftar Petugas
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('dashboardadmin4')); ?>" class="nav-link">
                        <i class="fa-solid fa-clipboard-list"></i> Peminjaman
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('ulasan.index')); ?>" class="nav-link active">
                        <i class="fa-solid fa-comments"></i> Ulasan
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?php echo e(route('peminjaman.exportPdf')); ?>" class="nav-link">
                        <i class="fa-solid fa-file-pdf"></i> Export PDF
                    </a>
                </li>
            </ul>
        </nav>

        <div class="sidebar-footer">
            <a href="<?php echo e(route('profile')); ?>" class="user-profile">
                <div class="avatar">
                    <?php if(Auth::user()->foto_profil): ?>
                        <img src="<?php echo e(asset('storage/' . Auth::user()->foto_profil)); ?>" alt="Avatar" style="width: 100%; height: 100%; border-radius: 50%; object-fit: cover;">
                    <?php else: ?>
                        <?php echo e(substr(Auth::user()->nama ?? 'A', 0, 1)); ?>

                    <?php endif; ?>
                </div>                <div class="user-info">
                    <h4><?php echo e(Auth::user()->nama ?? 'Admin'); ?></h4>
                    <p>Administrator</p>
                </div>
            </a>
        </div>
    </aside>

    <main class="main-content">
        <header class="top-header" style="background: var(--surface); padding: 16px 30px; border-bottom: 1px solid var(--border);">
            <div style="font-weight: 600; color: var(--text-sub);"><?php echo e(\Carbon\Carbon::now()->format('d M Y')); ?></div>
        </header>

        <div class="content-body">
            <div class="card">
                <h2>Daftar Ulasan</h2>
                <p style="color:var(--text-sub)">Menampilkan seluruh ulasan dari pengguna.</p>

                <div style="overflow:auto; margin-top:12px">
                    <table>
                        <thead>
                            <tr>
                                <th style="width:60px">No</th>
                                <th>Pengguna</th>
                                <th>Buku</th>
                                <th style="width:90px">Rating</th>
                                <th>Isi Ulasan</th>
                                <th style="width:140px">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $ulasans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($i + 1); ?></td>
                                <td><?php echo e($u->user->nama ?? 'Pengguna terhapus'); ?></td>
                                <td><?php echo e($u->buku->judul ?? 'Buku terhapus'); ?></td>
                                <td><span class="badge"><?php echo e($u->rating); ?>/5</span></td>
                                <td><?php echo e(\Illuminate\Support\Str::limit($u->isi_ulasan, 200)); ?></td>
                                <td><?php echo e($u->created_at->format('d M Y H:i')); ?></td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="6" class="empty">Belum ada ulasan.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

</body>
</html>
<?php /**PATH C:\xampp\htdocs\Perpussybook\resources\views/ulasan/index.blade.php ENDPATH**/ ?>