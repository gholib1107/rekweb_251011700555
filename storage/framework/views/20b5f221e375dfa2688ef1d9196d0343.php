<!DOCTYPE html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Tambah Produk | API Client</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><style>body{background:#f4f6fb}.form-card{border:0;border-radius:20px;box-shadow:0 12px 35px rgba(25,40,75,.08)}.topbar{background:#111a2e}.btn-primary{background:#465bd8;border-color:#465bd8}</style></head>
<body><nav class="navbar navbar-dark topbar py-3"><div class="container"><a class="navbar-brand fw-bold" href="<?php echo e(route('client.products.index')); ?>">REKAYASA WEB / API CLIENT</a></div></nav>
<main class="container py-5" style="max-width:850px"><div class="mb-4"><div class="text-primary small fw-bold">REST API · POST</div><h1 class="h2 fw-bold">Tambah Produk Baru</h1><p class="text-secondary">Isi informasi produk, lalu simpan ke API.</p></div>
<?php if(session('error')): ?><div class="alert alert-danger"><?php echo e(session('error')); ?></div><?php endif; ?>
<?php if($errors->has('api')): ?><div class="alert alert-danger"><?php echo e($errors->first('api')); ?></div><?php endif; ?>
<?php if($errors->any()): ?><div class="alert alert-danger"><strong>Periksa kembali input:</strong><ul class="mb-0 mt-2"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div><?php endif; ?>
<div class="card form-card"><div class="card-body p-4 p-lg-5"><form action="<?php echo e(route('client.products.store')); ?>" method="POST" enctype="multipart/form-data"><?php echo csrf_field(); ?>
<div class="mb-3"><label class="form-label fw-semibold">Nama Produk</label><input name="name" value="<?php echo e(old('name')); ?>" class="form-control form-control-lg" placeholder="Contoh: Keyboard Mechanical" required maxlength="255"></div>
<div class="mb-3"><label class="form-label fw-semibold">Deskripsi</label><textarea name="description" rows="4" class="form-control" placeholder="Jelaskan produk secara singkat"><?php echo e(old('description')); ?></textarea></div>
<div class="row"><div class="col-md-6 mb-3"><label class="form-label fw-semibold">Harga (Rp)</label><input type="number" name="price" min="0" step="0.01" value="<?php echo e(old('price')); ?>" class="form-control form-control-lg" placeholder="150000" required></div><div class="col-md-6 mb-3"><label class="form-label fw-semibold">Stok</label><input type="number" name="stock" min="0" step="1" value="<?php echo e(old('stock')); ?>" class="form-control form-control-lg" placeholder="25" required></div></div>
<div class="mb-3"><label class="form-label fw-semibold">Gambar Produk</label><input type="file" name="image" accept="image/jpeg,image/png,image/jpg" class="form-control"><?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="text-danger small mt-1"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><small class="text-secondary">Format JPG, JPEG, PNG. Maksimal 2 MB.</small></div>
<div class="d-flex gap-2 mt-3"><button class="btn btn-primary btn-lg px-4" type="submit">Simpan ke API</button><a href="<?php echo e(route('client.products.index')); ?>" class="btn btn-light btn-lg">Kembali</a></div></form></div></div></main></body></html>
<?php /**PATH C:\laragon\www\rekweb_251011700555\resources\views\products_client\create.blade.php ENDPATH**/ ?>