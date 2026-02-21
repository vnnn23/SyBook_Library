<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Petugas - SyBook Admin</title>
    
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

        /* Header Flex for Title & Button */
        .page-header-flex {
            display: flex; justify-content: space-between; align-items: end; margin-bottom: 25px;
        }

        .section-title { font-size: 1.25rem; font-weight: 800; margin-bottom: 5px; color: var(--text-main); }
        .section-subtitle { font-size: 0.9rem; color: var(--text-sub); }

        .btn-primary {
            background: var(--primary); color: white; border: none;
            padding: 10px 20px; border-radius: 8px; font-weight: 600;
            cursor: pointer; display: flex; align-items: center; gap: 8px;
            transition: 0.2s;
        }
        .btn-primary:hover { background: var(--primary-dark); }

        /* --- 4. TABLE STYLES --- */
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
            width: 32px; height: 32px; background: #e0f2fe; color: #0369a1;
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

        /* --- 5. MODAL STYLES --- */
        .modal-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.5); backdrop-filter: blur(2px);
            display: none; justify-content: center; align-items: center; z-index: 1000;
        }
        .modal-content {
            background: white; width: 400px; max-width: 90%;
            border-radius: 16px; padding: 30px;
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);
            position: relative; animation: slideUp 0.3s ease;
        }
        @keyframes slideUp { from { transform: translateY(20px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .modal-header h3 { font-size: 1.25rem; font-weight: 700; }
        .close-btn { font-size: 1.5rem; cursor: pointer; color: var(--text-sub); background: none; border: none; }
        
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 0.9rem; }
        .form-group input {
            width: 100%; padding: 10px; border: 1px solid var(--border); border-radius: 8px; outline: none; font-family: inherit;
        }
        .form-group input:focus { border-color: var(--primary); }

        .btn-submit {
            width: 100%; padding: 12px; background: var(--primary); color: white;
            border: none; border-radius: 8px; font-weight: 700; cursor: pointer; margin-top: 10px;
        }
        .btn-submit:hover { background: var(--primary-dark); }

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
                    <a href="<?php echo e(route('dashboardadmin3')); ?>" class="nav-link active">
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
                <input type="text" placeholder="Cari nama petugas atau email...">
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

            <div class="page-header-flex">
                <div>
                    <h2 class="section-title">Daftar Petugas</h2>
                    <p class="section-subtitle">Kelola akses petugas perpustakaan.</p>
                </div>
                <button class="btn-primary" id="btnTambahPetugas">
                    <i class="fa-solid fa-plus"></i> Petugas Baru
                </button>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Nama Petugas</th>
                            <th>Email</th>
                            <th>Nomor Telepon</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = \App\Models\User::where('role', 'petugas')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td style="text-align: center; color: var(--text-sub);"><?php echo e($index + 1); ?></td>
                            <td>
                                <div class="user-cell">
                                    <div class="user-avatar-sm">
                                        <?php echo e(substr($user->nama, 0, 1)); ?>

                                    </div>
                                    <div class="user-name"><?php echo e($user->nama); ?></div>
                                </div>
                            </td>
                            <td><?php echo e($user->email); ?></td>
                            <td><?php echo e($user->nomor_telepon ?? '-'); ?></td>
                            <td style="text-align: right;">
                                <form action="<?php echo e(route('petugas.destroy', $user->UserID)); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Hapus petugas ini?');">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn-delete" title="Hapus Petugas">
                                        <i class="fa-solid fa-trash-can"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="empty-state">
                                <i class="fa-solid fa-user-shield" style="font-size: 2rem; margin-bottom: 10px;"></i>
                                <p>Belum ada data petugas.</p>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <div id="modalRegisterPetugas" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Tambah Petugas Baru</h3>
                <button class="close-btn" id="closeRegisterPetugas">&times;</button>
            </div>

            <form action="<?php echo e(route('petugas.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama" required placeholder="Nama Petugas">
                    <?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span style="color: #dc2626; font-size: 0.85rem;"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required placeholder="petugas@sybook.com">
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span style="color: #dc2626; font-size: 0.85rem;"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-group">
                    <label>Nomor Telepon</label>
                    <input type="tel" name="nomor_telepon" placeholder="08xxxxxxxxxx">
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" required placeholder="••••••••" minlength="8">
                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span style="color: #dc2626; font-size: 0.85rem;"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" required placeholder="••••••••" minlength="8">
                </div>

                <button type="submit" class="btn-submit">Simpan Data</button>
            </form>
        </div>
    </div>

    <script>
        // Modal Logic
        const modal = document.getElementById('modalRegisterPetugas');
        const btn = document.getElementById('btnTambahPetugas');
        const closeBtn = document.getElementById('closeRegisterPetugas');

        btn.onclick = function() {
            modal.style.display = "flex";
        }

        closeBtn.onclick = function() {
            modal.style.display = "none";
        }

        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>
</body>
</html><?php /**PATH C:\xampp\htdocs\Perpussybook\resources\views/dashboardadmin3.blade.php ENDPATH**/ ?>