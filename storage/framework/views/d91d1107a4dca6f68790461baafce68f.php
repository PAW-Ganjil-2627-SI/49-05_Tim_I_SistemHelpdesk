<?php $__env->startSection('title', 'Knowledge Base & FAQ - IT Helpdesk System'); ?>
<?php $__env->startSection('topbar-title', 'Modul Knowledge Base & FAQ'); ?>
<?php $__env->startSection('menu-faq', 'active'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <h2 class="fw-bold mb-1">Knowledge Base & FAQ</h2>
        <p class="text-github-muted mb-0">Kelola master artikel solusi teknis, panduan mandiri, dan langkah
            troubleshooting.</p>
    </div>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('kelola-faq-baru')): ?>
    <a href="<?php echo e(route('faq.create')); ?>" class="btn btn-custom-gold">
        <i class="bi bi-plus-lg me-1"></i> Tambah Artikel
    </a>
    <?php endif; ?>
</div>

<div class="card card-custom shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-github align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col" class="ps-4">No</th>
                        <th scope="col">Judul Artikel Solusi</th>
                        <th scope="col">Kategori</th>
                        <th scope="col">Penulis</th>
                        <th scope="col">Langkah Troubleshooting</th>
                        <th scope="col">Status</th>
                        <?php if(Auth::check() && Auth::user()->hasRole('admin', 'teknisi')): ?>
                        <th scope="col" class="text-center">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="ps-4 fw-semibold"><?php echo e($loop->iteration); ?></td>
                        <td class="fw-bold text-gold"><?php echo e($item->judul); ?></td>
                        <td>
                            <?php switch($item->kategori):
                            case ('Hardware'): ?>
                            <span class="badge bg-primary text-white px-3 py-2"><?php echo e($item->kategori); ?></span>
                            <?php break; ?>
                            <?php case ('Software'): ?>
                            <span class="badge bg-info text-dark fw-semibold px-3 py-2"><?php echo e($item->kategori); ?></span>
                            <?php break; ?>
                            <?php case ('Jaringan'): ?>
                            <span class="badge bg-warning text-dark fw-semibold px-3 py-2"><?php echo e($item->kategori); ?></span>
                            <?php break; ?>
                            <?php case ('Akses & Akun'): ?>
                            <span class="badge bg-secondary text-white px-3 py-2"><?php echo e($item->kategori); ?></span>
                            <?php break; ?>
                            <?php default: ?>
                            <span class="badge bg-dark text-white px-3 py-2"><?php echo e($item->kategori); ?></span>
                            <?php endswitch; ?>
                        </td>
                        <td><?php echo e($item->penulis); ?></td>
                        <td style="max-width: 250px;" class="text-github-muted"><?php echo e($item->langkah_troubleshooting); ?>

                        </td>
                        <td>
                            <?php if($item->status === 'Published'): ?>
                            <span class="badge bg-success">Published</span>
                            <?php else: ?>
                            <span class="badge badge-draft">Draft</span>
                            <?php endif; ?>
                        </td>
                        <?php if(Auth::check() && Auth::user()->hasRole('admin', 'teknisi')): ?>
                        <td class="text-center">
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $item)): ?>
                            <a href="<?php echo e(route('faq.edit', $item->id)); ?>" class="btn btn-sm btn-warning mb-1">Edit</a>
                            <?php endif; ?>

                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('delete', $item)): ?>
                            <form action="<?php echo e(route('faq.destroy', $item->id)); ?>" method="POST" class="d-inline"
                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel ini?')">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-danger mb-1">Hapus</button>
                            </form>
                            <?php endif; ?>

                            <?php if($item->status === 'Published' && !Auth::user()->hasRole('admin')): ?>
                            <span class="text-github-muted small fst-italic">Terkunci (Published)</span>
                            <?php endif; ?>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="<?php echo e((Auth::check() && Auth::user()->hasRole('admin', 'teknisi')) ? '7' : '6'); ?>"
                            class="text-center py-4 text-github-muted">
                            Belum ada data artikel.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\circle9\resources\views/faq/daftar.blade.php ENDPATH**/ ?>