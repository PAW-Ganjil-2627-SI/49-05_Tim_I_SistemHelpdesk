<?php $__env->startSection('title', 'Manajemen Aset PC - IT Helpdesk System'); ?>

<?php $__env->startSection('content'); ?>
    <div class="d-flex flex-wrap justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="page-title">Manajemen Aset PC</h1>
            <p class="page-subtitle">Kelola data unit kerja dan inventaris PC/laptop per departemen.</p>
        </div>

        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage-aset')): ?>
            <a href="<?php echo e(route('aset.create')); ?>" class="btn btn-gold">+ Tambah Aset</a>
        <?php endif; ?>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <?php if(Auth::check() && Auth::user()->isUser()): ?>
            <div class="d-flex align-items-center gap-2">
                <span class="badge-pill-sm badge-outline-gold">
                    Unit Kerja: <?php echo e(Auth::user()->departemen?->nama ?? 'Belum Ditentukan'); ?>

                </span>
            </div>
        <?php else: ?>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?php echo e(route('aset.index', ['q' => request('q')])); ?>"
                    class="<?php echo \Illuminate\Support\Arr::toCssClasses(['btn-filter', 'active' => !$departemenId]); ?>">Semua</a>
                <?php $__currentLoopData = $departemenList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dept): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('aset.index', ['departemen_id' => $dept->id, 'q' => request('q')])); ?>"
                        class="<?php echo \Illuminate\Support\Arr::toCssClasses(['btn-filter', 'active' => $departemenId === $dept->id]); ?>"><?php echo e($dept->nama); ?></a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('aset.index')); ?>" method="GET" class="d-flex gap-2">
            <?php if($departemenId): ?>
                <input type="hidden" name="departemen_id" value="<?php echo e($departemenId); ?>">
            <?php endif; ?>
            <input type="text" name="q" value="<?php echo e(request('q')); ?>" class="form-control form-control-sm search-input"
                placeholder="Cari kode atau nama perangkat...">
            <button type="submit" class="btn btn-sm btn-outline-gold px-3">Cari</button>
            <?php if(request('q') || $departemenId): ?>
                <a href="<?php echo e(route('aset.index')); ?>" class="btn btn-sm btn-outline-muted">Reset</a>
            <?php endif; ?>
        </form>
    </div>

    <?php
        $showActions = Auth::check() && (Gate::allows('manage-aset') || Gate::allows('update-kondisi-aset'));
    ?>

    <div class="table-card">
        <div class="table-responsive">
            <table class="table table-helpdesk align-middle">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 55px;">No</th>
                        <th>Kode Aset</th>
                        <th>Nama Perangkat</th>
                        <th>Jenis</th>
                        <th>Departemen</th>
                        <th class="text-center">Kondisi</th>
                        <th class="text-center">Status</th>
                        <?php if($showActions): ?>
                            <th class="text-center">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $aset; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td class="text-center"><?php echo e($loop->iteration); ?></td>
                            <td class="text-nowrap"><?php echo e($item->kode_aset); ?></td>
                            <td>
                                <a href="<?php echo e(route('aset.show', $item)); ?>" class="link-gold">
                                    <?php echo e($item->nama_perangkat); ?>

                                </a>
                            </td>
                            <td><?php echo e($item->jenis); ?></td>
                            <td><?php echo e($item->departemen?->nama ?? '-'); ?></td>
                            <td class="text-center">
                                <span class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                                    'badge-pill-sm',
                                    'badge-outline-red' => $item->kondisi === 'Rusak',
                                    'badge-outline-gold' => $item->kondisi !== 'Rusak',
                                ]); ?>">
                                    <?php echo e($item->kondisi); ?>

                                </span>
                            </td>
                            <td class="text-center">
                                <span class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                                    'badge-pill-sm',
                                    'badge-status-aktif' => $item->status === 'Aktif',
                                    'badge-status-perbaikan' => $item->status === 'Perbaikan',
                                    'badge-status-rusak' => !in_array($item->status, ['Aktif', 'Perbaikan'], true),
                                ]); ?>">
                                    <?php echo e($item->status); ?>

                                </span>
                            </td>
                            <?php if($showActions): ?>
                                <td class="text-center text-nowrap">
                                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('manage-aset')): ?>
                                        <a href="<?php echo e(route('aset.edit', $item)); ?>"
                                            class="btn btn-sm btn-outline-gold me-1">Edit</a>
                                        <form action="<?php echo e(route('aset.destroy', $item)); ?>" method="POST" class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menghapus aset ini?')">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            <button type="submit" class="btn btn-sm btn-outline-danger-dark">Hapus</button>
                                        </form>
                                    <?php elseif (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update-kondisi-aset')): ?>
                                        <a href="<?php echo e(route('aset.kondisi.edit', $item)); ?>"
                                            class="btn btn-sm btn-outline-gold">Update Kondisi</a>
                                    <?php endif; ?>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="<?php echo e($showActions ? 8 : 7); ?>" class="text-center py-4" style="color: var(--muted);">
                                Belum ada data aset PC.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\circle9\resources\views/aset/index.blade.php ENDPATH**/ ?>