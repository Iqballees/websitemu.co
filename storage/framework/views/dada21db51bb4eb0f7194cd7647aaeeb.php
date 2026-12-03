<?php $__env->startSection('title', 'Portofolio'); ?>
<?php $__env->startSection('styles'); ?>
  .list{display:grid;gap:10px}
  .item{background:var(--surface);border-radius:var(--r);padding:12px;display:grid;grid-template-columns:150px 1fr auto;gap:18px;align-items:center}
  .item img{width:150px;aspect-ratio:16/9;object-fit:cover;border-radius:10px;background:var(--bg)}
  .item h3{font-size:17px}
  .meta{display:flex;flex-wrap:wrap;gap:6px;margin-top:6px}
  .tag{font-size:12px;font-weight:600;padding:3px 10px;border-radius:999px;background:var(--bg);color:var(--muted)}
  .tag.on{background:#E8F8EE;color:#11663A}
  .tag.off{background:#FDECEC;color:#B42318}
  .item p{color:var(--muted);font-size:13.5px;margin-top:6px;display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical;overflow:hidden}
  .actions{display:flex;gap:6px;flex-wrap:wrap;justify-content:flex-end}
  .empty{text-align:center;padding:60px 20px}
  .empty p{color:var(--muted);margin:8px 0 20px}
  @media (max-width:720px){.item{grid-template-columns:96px 1fr}.item img{width:96px}.actions{grid-column:1 / -1;justify-content:flex-start}}
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
  <div class="head">
    <div>
      <h1>Portofolio</h1>
      <p><?php echo e($portfolios->count()); ?> item · <?php echo e($portfolios->where('is_published', true)->count()); ?> tampil di website. Urutan kecil tampil lebih dulu.</p>
    </div>
    <a class="btn btn-dark" href="<?php echo e(route('admin.portfolios.create')); ?>">+ Tambah portofolio</a>
  </div>

  <?php if($portfolios->isEmpty()): ?>
    <div class="card empty">
      <h3>Belum ada portofolio</h3>
      <p>Tambahkan proyek pertama Anda. Begitu disimpan, langsung tampil di website.</p>
      <a class="btn btn-dark" href="<?php echo e(route('admin.portfolios.create')); ?>">+ Tambah portofolio</a>
    </div>
  <?php else: ?>
    <div class="list">
      <?php $__currentLoopData = $portfolios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="item">
          <img src="<?php echo e($p->imageUrl()); ?>" alt="">
          <div>
            <h3><?php echo e($p->title); ?></h3>
            <div class="meta">
              <span class="tag"><?php echo e($p->category); ?></span>
              <?php if($p->package): ?><span class="tag">Paket <?php echo e($p->package); ?></span><?php endif; ?>
              <span class="tag">Urutan <?php echo e($p->sort_order); ?></span>
              <span class="tag <?php echo e($p->is_published ? 'on' : 'off'); ?>"><?php echo e($p->is_published ? 'Tampil' : 'Disembunyikan'); ?></span>
            </div>
            <?php if($p->description): ?><p><?php echo e($p->description); ?></p><?php endif; ?>
          </div>
          <div class="actions">
            <a class="btn btn-light btn-sm" href="<?php echo e(route('admin.portfolios.edit', $p)); ?>">Edit</a>
            <form method="POST" action="<?php echo e(route('admin.portfolios.toggle', $p)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
              <button class="btn btn-light btn-sm" type="submit"><?php echo e($p->is_published ? 'Sembunyikan' : 'Tampilkan'); ?></button>
            </form>
            <form method="POST" action="<?php echo e(route('admin.portfolios.destroy', $p)); ?>" onsubmit="return confirm('Hapus portofolio &quot;<?php echo e(addslashes($p->title)); ?>&quot;? Gambar juga akan dihapus.')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
              <button class="btn btn-red btn-sm" type="submit">Hapus</button>
            </form>
          </div>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\download 2\websitemu-laravel-siap-upload\websitemu\resources\views/admin/portfolios/index.blade.php ENDPATH**/ ?>