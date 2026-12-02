<?php $__env->startSection('title', 'Daftar Gangguan IT - IT Helpdesk System'); ?>
<?php $__env->startSection('topbar-title', 'Modul Kategori Masalah IT'); ?>
<?php $__env->startSection('menu-kategori', 'active'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-1">Daftar Laporan Gangguan IT</h2>
        <p class="text-github-muted mb-0">Monitoring dan pengelolaan laporan kendala teknis perangkat maupun jaringan.</p>
    </div>
    <?php if(auth()->guard()->check()): ?>
        <a href="<?php echo e(route('gangguan.index')); ?>" class="btn btn-custom-gold">
            <i class="bi bi-plus-lg me-1"></i> Ajukan Gangguan
        </a>
    <?php endif; ?>
</div>

<?php if(session('success')): ?>
    <div class="alert alert-success alert-dismissible fade show py-2 small" role="alert">
        <?php echo e(session('success')); ?>

        <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="card card-custom shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle table-github mb-0" style="--bs-table-bg: transparent; --bs-table-color: inherit;">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Jenis Gangguan</th>
                        <th style="width: 150px;">Tingkat Prioritas</th>
                        <th>Deskripsi</th>
                        <th style="width: 170px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $gangguan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="text-github-muted"><?php echo e($index + 1); ?></td>
                            <td class="fw-semibold"><?php echo e($item->jenis_gangguan); ?></td>
                            <td>
                                <?php if($item->tingkat_prioritas === 'Tinggi'): ?>
                                    <span class="badge bg-danger">Tinggi</span>
                                <?php elseif($item->tingkat_prioritas === 'Sedang'): ?>
                                    <span class="badge badge-gold">Sedang</span>
                                <?php else: ?>
                                    <span class="badge badge-draft">Rendah</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-github-muted"><?php echo e($item->deskripsi_gangguan); ?></td>
                            <td>
                                <?php if(auth()->guard()->check()): ?>
                                    <div class="d-flex align-items-center gap-2">
                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $item)): ?>
                                            <a href="<?php echo e(route('gangguan.edit', $item)); ?>" class="btn btn-outline-gold btn-sm py-1 px-2">Edit</a>
                                        <?php endif; ?>

                                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $item)): ?>
                                            <form action="<?php echo e(route('gangguan.destroy', $item)); ?>" method="POST" class="d-inline m-0" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="btn btn-danger btn-sm py-1 px-2">Hapus</button>
                                            </form>
                                        <?php endif; ?>

                                        <?php if(Auth::user()->role === 'user'): ?>
                                            <span class="badge badge-draft">Hanya Lihat</span>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <span class="text-github-muted small">Login untuk melapor</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" class="text-center text-github-muted py-4">Belum ada data laporan gangguan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\circle9\resources\views/gangguan/daftar.blade.php ENDPATH**/ ?>