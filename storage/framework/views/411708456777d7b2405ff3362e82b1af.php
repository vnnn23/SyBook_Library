<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - SyBook</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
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
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background-color: var(--bg-body); color: var(--text-main); padding-top: 90px; }
        .container { width: 92%; max-width: 1100px; margin: 0 auto; }

        /* --- NAVBAR --- */
        /* --- 2. NAVBAR (GLASSMORPHISM) --- */
        .navbar {
            position: fixed; top: 0; left: 0; width: 100%;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border);
            z-index: 1000;
            padding: 15px 0;
            transition: all 0.3s ease;
        }

        .container {
            width: 92%; max-width: 1280px; margin: 0 auto;
        }

        .nav-content {
            display: flex; justify-content: space-between; align-items: center;
        }

        .logo {
            font-size: 1.5rem; font-weight: 800; color: var(--primary);
            display: flex; align-items: center; gap: 8px;
            letter-spacing: -0.5px; text-decoration: none;
        }
        .logo span { color: var(--text-main); font-weight: 600; font-size: 0.9rem; margin-top: 4px; }

        .nav-links {
            display: flex; align-items: center; gap: 30px;
        }
        .nav-link {
            font-weight: 600; color: var(--text-sub); font-size: 0.95rem;
            transition: color 0.2s; position: relative; text-decoration: none;
        }
        .nav-link:hover, .nav-link.active { color: var(--primary); }

        /* --- MAIN CONTENT --- */
        .profile-container {
            background: white;
            border-radius: var(--radius-lg);
            border: 1px solid var(--border);
            padding: 40px;
            box-shadow: var(--shadow-sm);
            max-width: 600px;
            margin: 40px auto;
        }

        .profile-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .profile-header h1 {
            font-size: 1.8rem;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .profile-header p {
            color: var(--text-sub);
        }

        /* Profile Photo Section */
        .photo-section {
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 40px;
            border-bottom: 1px solid var(--border);
        }

        .photo-preview {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--primary);
            margin: 0 auto 20px;
            display: block;
        }

        .photo-preview.placeholder {
            background: var(--primary);
            color: white;
            font-weight: 700;
            font-size: 3rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text-main);
        }

        .form-control {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-family: inherit;
            font-size: 0.95rem;
            outline: none;
            transition: border 0.2s;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
        }

        .file-input-wrapper {
            position: relative;
            display: inline-block;
            width: 100%;
        }

        .file-input-wrapper input[type="file"] {
            display: none;
        }

        .file-input-label {
            display: block;
            padding: 12px;
            border: 2px dashed var(--border);
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
            background: #f8fafc;
        }

        .file-input-label:hover {
            border-color: var(--primary);
            background: #eff6ff;
            color: var(--primary);
        }

        .button-group {
            display: flex;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            flex: 1;
            padding: 14px;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 1rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(37, 99, 235, 0.2);
        }

        .btn-secondary {
            background: var(--bg-body);
            color: var(--text-main);
            border: 1px solid var(--border);
        }

        .btn-secondary:hover {
            background: var(--border);
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
        }

        @media (max-width: 768px) {
            .profile-container {
                padding: 25px;
            }
            .button-group {
                flex-direction: column;
            }
        }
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
</nav>

    <div class="container">
        <div class="profile-container">
            <div class="profile-header">
                <h1>Edit Profil Saya</h1>
                <p>Perbarui informasi profil dan foto Anda</p>
            </div>

            <?php if($errors->any()): ?>
                <div class="alert alert-error">
                    <i class="fa-solid fa-circle-exclamation"></i>
                    <div>
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div><?php echo e($error); ?></div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if(session('success')): ?>
                <div class="alert alert-success">
                    <i class="fa-solid fa-check-circle"></i>
                    <div><?php echo e(session('success')); ?></div>
                </div>
            <?php endif; ?>

            <!-- Foto Profil Section -->
            <div class="photo-section">
                <?php
                    $fotoPath = $user->foto_profil ? asset('storage/' . $user->foto_profil) : null;
                ?>
                <?php if($fotoPath): ?>
                    <img src="<?php echo e($fotoPath); ?>" alt="Profile" class="photo-preview">
                <?php else: ?>
                    <div class="photo-preview placeholder">
                        <?php echo e(substr($user->nama, 0, 2)); ?>

                    </div>
                <?php endif; ?>

                <form action="<?php echo e(route('profile.uploadFoto')); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div class="file-input-wrapper">
                        <input type="file" name="foto" id="foto" accept="image/*" onchange="previewImage(this)">
                        <label for="foto" class="file-input-label">
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                            <div>Klik untuk upload atau drag foto di sini</div>
                            <div style="font-size: 0.8rem; color: var(--text-sub); margin-top: 5px;">PNG, JPG, GIF (Max 2MB)</div>
                        </label>
                    </div>
                    <button type="submit" class="btn btn-primary" style="margin-top: 15px; width: 100%;">
                        <i class="fa-solid fa-upload"></i> Upload Foto
                    </button>
                </form>
            </div>

            <!-- Form Edit Profil -->
            <form action="<?php echo e(route('profile.update')); ?>" method="POST">
                <?php echo csrf_field(); ?>

                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" value="<?php echo e(old('nama', $user->nama)); ?>" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" value="<?php echo e($user->email); ?>" disabled>
                    <small style="color: var(--text-sub); display: block; margin-top: 5px;">Email tidak dapat diubah</small>
                </div>

                <div class="form-group">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-control">
                        <option value="">-- Pilih Jenis Kelamin --</option>
                        <option value="Laki-laki" <?php if(old('jenis_kelamin', $user->jenis_kelamin) === 'Laki-laki'): echo 'selected'; endif; ?>>Laki-laki</option>
                        <option value="Perempuan" <?php if(old('jenis_kelamin', $user->jenis_kelamin) === 'Perempuan'): echo 'selected'; endif; ?>>Perempuan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="text" name="nomor_telepon" class="form-control" value="<?php echo e(old('nomor_telepon', $user->nomor_telepon)); ?>" placeholder="+62 812 3456 7890">
                </div>

                <div class="form-group">
                    <label class="form-label">Alamat</label>
                    <input type="text" name="alamat" class="form-control" value="<?php echo e(old('alamat', $user->alamat)); ?>" placeholder="Jalan, No. Rumah">
                </div>

                <div class="form-group">
                    <label class="form-label">Kecamatan</label>
                    <input type="text" name="kecamatan" class="form-control" value="<?php echo e(old('kecamatan', $user->kecamatan)); ?>" placeholder="Nama Kecamatan">
                </div>

                <div class="button-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="<?php echo e(route('books')); ?>" class="btn btn-secondary">
                        <i class="fa-solid fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        function previewImage(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Update preview jika ada
                    const preview = document.querySelector('.photo-preview');
                    if (preview && !preview.classList.contains('placeholder')) {
                        preview.src = e.target.result;
                    }
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\Perpussybook\resources\views/profile/edit.blade.php ENDPATH**/ ?>