<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pengguna - SyBook Admin</title>
    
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

        /* Top Header */
        .top-header {
            background: var(--surface);
            padding: 16px 30px;
            border-bottom: 1px solid var(--border);
            display: flex; justify-content: space-between; align-items: center;
            position: sticky; top: 0; z-index: 90;
        }

        .search-wrapper {
            position: relative; width: 400px;
        }
        .search-wrapper input {
            width: 100%; padding: 10px 15px 10px 40px;
            border-radius: 8px; border: 1px solid var(--border);
            background: var(--bg-body); outline: none; transition: 0.2s;
        }
        .search-wrapper input:focus { border-color: var(--primary); background: white; }
        .search-wrapper i {
            position: absolute; left: 12px; top: 50%; transform: translateY(-50%);
            color: var(--text-sub);
        }

        /* Content Body */
        .content-body { padding: 30px; }

        /* Alerts */
        .alert {
            padding: 15px; border-radius: 8px; margin-bottom: 20px; font-weight: 500; display: flex; align-items: center; gap: 10px;
        }
        .alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }

        /* --- 4. TABLE STYLES (NEW) --- */
        .section-title { font-size: 1.25rem; font-weight: 800; margin-bottom: 20px; color: var(--text-main); }
        .section-subtitle { font-size: 0.9rem; color: var(--text-sub); margin-bottom: 20px; }

        .table-container {
            background: white; border-radius: 16px; border: 1px solid var(--border);
            overflow: hidden; box-shadow: var(--shadow-sm);
        }

        table { width: 100%; border-collapse: collapse; }

        th {
            background: #f8fafc; text-align: left; padding: 16px;
            font-weight: 700; color: var(--text-sub); font-size: 0.85rem;
            text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 1px solid var(--border);
        }

        td {
            padding: 16px; border-bottom: 1px solid var(--border);
            color: var(--text-main); font-size: 0.95rem; vertical-align: middle;
        }

        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #fcfcfc; }

        /* User Info in Table */
        .user-cell { display: flex; align-items: center; gap: 12px; }
        .user-avatar-sm {
            width: 32px; height: 32px; background: #e2e8f0; color: #64748b;
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            font-size: 0.8rem; font-weight: 700;
        }
        .user-name { font-weight: 600; color: var(--text-main); }
        .user-email { font-size: 0.85rem; color: var(--text-sub); }

        /* Action Buttons */
        .btn-delete {
            background: #fef2f2; border: 1px solid #fee2e2; color: #dc2626;
            padding: 8px 14px; border-radius: 8px; cursor: pointer;
            font-size: 0.85rem; font-weight: 600; display: inline-flex; align-items: center; gap: 6px;
            transition: 0.2s;
        }
        .btn-delete:hover { background: #fee2e2; border-color: #fca5a5; }

        .empty-state { text-align: center; padding: 40px; color: var(--text-sub); }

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
                    <a href="<?php echo e(route('dashboardadmin2')); ?>" class="nav-link active">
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
                    <a href="<?php echo e(route('ulasan.index')); ?>" class="nav-link">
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
        <header class="top-header">
            <div class="search-wrapper">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" placeholder="Cari nama pengguna atau email...">
            </div>
            <div style="font-weight: 600; color: var(--text-sub);">
                <?php echo e(\Carbon\Carbon::now()->format('d M Y')); ?>

            </div>
        </header>

        <div class="content-body">
            
            <?php if(session('success')): ?>
                <div class="alert alert-success">
                    <i class="fa-solid fa-check-circle"></i> <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <div style="margin-bottom: 25px;">
                <h2 class="section-title" style="margin-bottom: 5px;">Daftar Pengguna</h2>
                <p class="section-subtitle">Kelola data pengguna yang terdaftar di sistem.</p>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Pengguna</th>
                            <th>Kontak</th>
                            <th>Status</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = \App\Models\User::where('role', 'user')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td style="text-align: center; color: var(--text-sub);"><?php echo e($index + 1); ?></td>
                            <td>
                                <div class="user-cell">
                                    <div class="user-avatar-sm">
                                        <?php echo e(substr($user->nama, 0, 1)); ?>

                                    </div>
                                    <div>
                                        <div class="user-name"><?php echo e($user->nama); ?></div>
                                        <div class="user-email"><?php echo e($user->email); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <?php echo e($user->nomor_telepon ?? '-'); ?>

                            </td>
                            <td>
                                <span style="background: #dcfce7; color: #166534; padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 700;">Aktif</span>
                            </td>
                            <td style="text-align: right;">
                                <form action="<?php echo e(route('user.destroy', $user->UserID)); ?>" method="POST" onsubmit="return confirm('Hapus pengguna \"<?php echo e($user->nama); ?>\"?');" style="display:inline-block;">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button class="btn-delete" title="Hapus Pengguna" type="submit">
                                        <i class="fa-solid fa-trash-can"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="empty-state">
                                <i class="fa-solid fa-users-slash" style="font-size: 2rem; margin-bottom: 10px;"></i>
                                <p>Tidak ada data pengguna ditemukan.</p>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <div style="margin-top: 20px; color: var(--text-sub); font-size: 0.9rem; text-align: right;">
                Menampilkan <?php echo e(\App\Models\User::where('role', 'user')->count()); ?> pengguna
            </div>

        </div>
    </main>

</body>
</html><?php /**PATH C:\xampp\htdocs\Perpussybook\resources\views/dashboardadmin2.blade.php ENDPATH**/ ?>