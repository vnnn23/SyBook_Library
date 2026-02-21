<!DOCTYPE html>
<html>
<head>
    <title>Daftar Peminjaman</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>Daftar Peminjaman</h1>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Buku</th>
                <th>Durasi</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $peminjaman; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($index + 1); ?></td>
                <td><?php echo e($p->user->nama); ?></td>
                <td><?php echo e($p->buku->judul ?? 'Buku terhapus'); ?></td>
                <td><?php echo e($p->durasi); ?> hari</td>
                <td><?php echo e($p->tanggal_pinjam->format('d/m/Y')); ?></td>
                <td><?php echo e($p->tanggal_kembali->format('d/m/Y')); ?></td>
                <td><?php echo e(ucfirst($p->statuspeminjaman)); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</body>
</html><?php /**PATH C:\xampp\htdocs\Perpussybook\resources\views/peminjaman/pdf.blade.php ENDPATH**/ ?>