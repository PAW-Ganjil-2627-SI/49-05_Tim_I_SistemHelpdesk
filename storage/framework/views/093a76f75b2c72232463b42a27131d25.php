<?php $__env->startSection('title', 'Daftar Teknisi | IT Helpdesk'); ?>
<?php $__env->startSection('menu-teknisi', 'active'); ?>
<?php $__env->startSection('topbar-title', 'Teknisi & Support Staff'); ?>

<?php $__env->startSection('content'); ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="text-gold fw-bold">Daftar Teknisi</h2>
        <p class="text-github-muted">
            Kelola data teknisi IT Support, keahlian khusus, dan kontak internal untuk mendukung layanan IT Helpdesk.
        </p>
    </div>

    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage-teknisi')): ?>
        <a href="<?php echo e(route('teknisi.tambah')); ?>"
           class="btn btn-custom-gold">
            <i class="bi bi-plus-circle me-1"></i>
            Tambah Teknisi
        </a>
    <?php endif; ?>
</div>

<div class="card-custom">
    <div class="table-responsive">
        <table class="table table-github align-middle mb-0">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Keahlian</th>
                    <th>Kontak</th>
                    <th>Deskripsi</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $teknisi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($item->id); ?></td>
                        <td><?php echo e($item->nama); ?></td>

                        <td>
                            <span class="badge bg-dark border border-secondary text-gold">
                                <?php echo e($item->keahlian); ?>

                            </span>
                        </td>

                        <td><?php echo e($item->kontak); ?></td>
                        <td><?php echo e($item->deskripsi ?? '-'); ?></td>

                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">

                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $item)): ?>
                                    <a href="<?php echo e(route('teknisi.edit', $item)); ?>"
                                       class="btn btn-outline-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i>
                                        Edit
                                    </a>
                                <?php endif; ?>

                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $item)): ?>
                                    <form action="<?php echo e(route('teknisi.destroy', $item)); ?>"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus teknisi ini?')">

                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>

                                        <button type="submit"
                                                class="btn btn-outline-danger btn-sm">
                                            <i class="bi bi-trash"></i>
                                            Hapus
                                        </button>
                                    </form>
                                <?php endif; ?>

                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6"
                            class="text-center text-github-muted py-4">
                            Belum ada data teknisi yang terdaftar dalam sistem.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>

        </table>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\circle9\resources\views/teknisi/daftar.blade.php ENDPATH**/ ?>