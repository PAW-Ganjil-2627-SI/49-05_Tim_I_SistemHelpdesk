<?php $__env->startSection('title', 'Ajukan Gangguan IT - IT Helpdesk System'); ?>
<?php $__env->startSection('topbar-title', 'Modul Kategori Masalah IT'); ?>
<?php $__env->startSection('menu-kategori', 'active'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-1">Form Pengajuan Gangguan IT</h2>
        <p class="text-github-muted mb-0">Laporkan kendala teknis perangkat atau jaringan Anda.</p>
    </div>
    <a href="<?php echo e(route('gangguan.daftar')); ?>" class="btn btn-outline-gold">
        <i class="bi bi-list-ul me-1"></i> Lihat Daftar
    </a>
</div>

<div class="card card-custom shadow-sm">
    <div class="card-body p-4">
        <?php if($errors->any()): ?>
            <div class="alert alert-danger py-2 small">
                <ul class="mb-0 ps-3">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('gangguan.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="mb-3">
                <label for="jenis_gangguan" class="form-label text-github-muted small fw-semibold">Jenis Gangguan</label>
                <input type="text" class="form-control form-control-github" id="jenis_gangguan" name="jenis_gangguan" value="<?php echo e(old('jenis_gangguan')); ?>" placeholder="Contoh: Jaringan Wi-Fi Mati" maxlength="100" required>
            </div>

            <div class="mb-3">
                <label for="tingkat_prioritas" class="form-label text-github-muted small fw-semibold">Tingkat Prioritas</label>
                <select class="form-select form-select-github" id="tingkat_prioritas" name="tingkat_prioritas" required>
                    <option value="">-- Pilih Prioritas --</option>
                    <option value="Tinggi" <?php echo e(old('tingkat_prioritas') === 'Tinggi' ? 'selected' : ''); ?>>Tinggi</option>
                    <option value="Sedang" <?php echo e(old('tingkat_prioritas') === 'Sedang' ? 'selected' : ''); ?>>Sedang</option>
                    <option value="Rendah" <?php echo e(old('tingkat_prioritas') === 'Rendah' ? 'selected' : ''); ?>>Rendah</option>
                </select>
            </div>

            <div class="mb-4">
                <label for="deskripsi_gangguan" class="form-label text-github-muted small fw-semibold">Deskripsi Gangguan</label>
                <textarea class="form-control form-control-github" id="deskripsi_gangguan" name="deskripsi_gangguan" rows="4" maxlength="200" placeholder="Jelaskan detail gangguan maksimal 200 karakter" required><?php echo e(old('deskripsi_gangguan')); ?></textarea>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-custom-gold">Kirim Laporan</button>
                <a href="<?php echo e(route('gangguan.daftar')); ?>" class="btn btn-outline-gold">Batal</a>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\circle9\resources\views/gangguan/index.blade.php ENDPATH**/ ?>