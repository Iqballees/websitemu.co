<?php ($editing = $portfolio->exists); ?>
<?php $__env->startSection('title', $editing ? 'Edit portofolio' : 'Tambah portofolio'); ?>
<?php $__env->startSection('styles'); ?>
  .grid{display:grid;grid-template-columns:1.2fr 1fr;gap:16px;align-items:start}
  .preview{aspect-ratio:16/9;border-radius:12px;background:var(--bg) center/cover no-repeat;display:grid;place-items:center;color:var(--gray);font-size:14px;border:1.5px dashed var(--line);overflow:hidden}
  .preview img{width:100%;height:100%;object-fit:cover}
  .drop{display:block;margin-top:10px}
  .row2{display:grid;grid-template-columns:1fr 1fr;gap:12px}
  .foot{display:flex;gap:10px;justify-content:flex-end;margin-top:8px;flex-wrap:wrap}
  @media (max-width:820px){.grid{grid-template-columns:1fr}.row2{grid-template-columns:1fr}}
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
  <div class="head">
    <div>
      <h1><?php echo e($editing ? 'Edit portofolio' : 'Tambah portofolio'); ?></h1>
      <p><?php echo e($editing ? 'Perubahan langsung tampil di website setelah disimpan.' : 'Isi data proyek, unggah gambarnya, lalu simpan.'); ?></p>
    </div>
    <a class="btn btn-light" href="<?php echo e(route('admin.portfolios.index')); ?>">← Kembali</a>
  </div>

  <?php if($errors->any()): ?><div class="alert err">Periksa kembali isian yang ditandai merah.</div><?php endif; ?>

  <form method="POST" enctype="multipart/form-data"
        action="<?php echo e($editing ? route('admin.portfolios.update', $portfolio) : route('admin.portfolios.store')); ?>">
    <?php echo csrf_field(); ?>
    <?php if($editing): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
    <div class="grid">
      <div class="card">
        <div class="field">
          <label for="title">Judul proyek*</label>
          <input id="title" type="text" name="title" value="<?php echo e(old('title', $portfolio->title)); ?>" placeholder="Contoh: Katering Masakan Rumahan" class="<?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
          <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        <div class="row2">
          <div class="field">
            <label for="category">Kategori*</label>
            <input id="category" type="text" name="category" list="cats" value="<?php echo e(old('category', $portfolio->category)); ?>" placeholder="Pilih atau ketik baru" class="<?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
            <datalist id="cats"><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c); ?>"><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></datalist>
            <div class="hint">Dipakai untuk tombol filter di website.</div>
            <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
          </div>
          <div class="field">
            <label for="package">Paket</label>
            <select id="package" name="package">
              <option value="">— Tidak ditampilkan —</option>
              <?php $__currentLoopData = \App\Models\Portfolio::PACKAGES; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($pk); ?>" <?php if(old('package', $portfolio->package) === $pk): echo 'selected'; endif; ?>>Paket <?php echo e($pk); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>
        </div>
        <div class="field">
          <label for="description">Deskripsi singkat</label>
          <textarea id="description" name="description" maxlength="500" placeholder="Contoh: Website klinik dengan jadwal dokter, info antrian, dan tombol buat janji."><?php echo e(old('description', $portfolio->description)); ?></textarea>
          <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        <div class="row2">
          <div class="field">
            <label for="link_url">Link website (opsional)</label>
            <input id="link_url" type="url" name="link_url" value="<?php echo e(old('link_url', $portfolio->link_url)); ?>" placeholder="https://..." class="<?php $__errorArgs = ['link_url'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>">
            <div class="hint">Jika diisi, tombol kartu jadi "Lihat website".</div>
            <?php $__errorArgs = ['link_url'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
          </div>
          <div class="field">
            <label for="sort_order">Urutan</label>
            <input id="sort_order" type="number" name="sort_order" min="0" max="9999" value="<?php echo e(old('sort_order', $portfolio->sort_order)); ?>">
            <div class="hint">Angka kecil tampil lebih dulu.</div>
          </div>
        </div>
        <label class="check"><input type="hidden" name="is_published" value="0"><input type="checkbox" name="is_published" value="1" <?php if(old('is_published', $portfolio->is_published)): echo 'checked'; endif; ?>> Tampilkan di website</label>
      </div>

      <div class="card">
        <div class="field" style="margin:0">
          <label for="image">Gambar<?php echo e($editing ? '' : '*'); ?></label>
          <div class="preview" id="preview">
            <?php if($editing): ?><img src="<?php echo e($portfolio->imageUrl()); ?>" alt=""><?php else: ?><span>Belum ada gambar</span><?php endif; ?>
          </div>
          <input class="drop <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp" <?php echo e($editing ? '' : 'required'); ?>>
          <div class="hint">JPG, PNG, atau WebP, maks. 8 MB. Ukuran ideal 16:9 (misal 1600×900). Gambar otomatis dioptimalkan.<?php echo e($editing ? ' Kosongkan jika tidak ingin mengganti gambar.' : ''); ?></div>
          <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
      </div>
    </div>
    <div class="foot">
      <a class="btn btn-light" href="<?php echo e(route('admin.portfolios.index')); ?>">Batal</a>
      <button class="btn btn-dark" type="submit"><?php echo e($editing ? 'Simpan perubahan' : 'Simpan & tampilkan'); ?></button>
    </div>
  </form>

  <script>
    document.getElementById('image').addEventListener('change', e => {
      const f = e.target.files[0], box = document.getElementById('preview');
      if (!f) return;
      const img = document.createElement('img');
      img.src = URL.createObjectURL(f);
      box.replaceChildren(img);
    });
  </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\download 2\websitemu-laravel-siap-upload\websitemu\resources\views/admin/portfolios/form.blade.php ENDPATH**/ ?>