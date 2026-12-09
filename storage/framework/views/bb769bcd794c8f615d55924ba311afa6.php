<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <h2 style="font-size:24px;font-weight:600;color:#1e293b;">Daftar Produk</h2>
     <?php $__env->endSlot(); ?>

    <div style="padding:24px 0;background:#fff;">
        <div style="max-width:1440px;margin:auto;padding:0 24px;">

            <?php if(session('success')): ?>
                <div role="alert" style="background:#d1fae5;border:1px solid #34d399;color:#065f46;padding:16px 20px;border-radius:10px;margin-bottom:18px;">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>

            <div style="background:#f3f4f6;padding:8px;">
                <div style="background:#fff;padding:28px;border-radius:10px;box-shadow:0 1px 3px rgba(0,0,0,0.08);">

                    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:24px;">
                        <h3 style="font-size:20px;font-weight:600;color:#111827;">Data Produk</h3>

                        <?php if(auth()->check() && auth()->user()->role === 'admin'): ?>
                            <a href="<?php echo e(route('products.create')); ?>" style="background:#2563eb;color:white;padding:12px 20px;border-radius:7px;text-decoration:none;font-weight:600;">
                                + Tambah Produk
                            </a>
                        <?php endif; ?>
                    </div>

                    <div style="width:100%;overflow-x:auto;">
                        <table style="width:100%;border-collapse:collapse;min-width:900px;color:#111827;">

                            <thead>
                                <tr style="background:#f3f4f6;">
                                    <th style="border:1px solid #e5e7eb;padding:12px;text-align:left;">No</th>
                                    <th style="border:1px solid #e5e7eb;padding:12px;text-align:left;">Nama Produk</th>
                                    <th style="border:1px solid #e5e7eb;padding:12px;text-align:left;">Deskripsi</th>
                                    <th style="border:1px solid #e5e7eb;padding:12px;text-align:left;">Harga</th>
                                    <th style="border:1px solid #e5e7eb;padding:12px;text-align:left;">Stok</th>

                                    
                                    <th style="border:1px solid #e5e7eb;padding:12px;text-align:center;">Gambar Produk</th>

                                    
                                    <th style="border:1px solid #e5e7eb;padding:12px;text-align:center;">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr>
                                        <td style="border:1px solid #e5e7eb;padding:12px;">
                                            <?php echo e($loop->iteration); ?>

                                        </td>

                                        <td style="border:1px solid #e5e7eb;padding:12px;">
                                            <?php echo e($product->name); ?>

                                        </td>

                                        <td style="border:1px solid #e5e7eb;padding:12px;">
                                            <?php echo e($product->description ?: '-'); ?>

                                        </td>

                                        <td style="border:1px solid #e5e7eb;padding:12px;">
                                            Rp <?php echo e(number_format($product->price,0,',','.')); ?>

                                        </td>

                                        <td style="border:1px solid #e5e7eb;padding:12px;">
                                            <?php echo e($product->stock); ?>

                                        </td>

                                        
                                        <td style="border:1px solid #e5e7eb;padding:12px;text-align:center;">
                                            <?php if($product->image): ?>
                                                <img
                                                    src="<?php echo e(asset('storage/' . $product->image)); ?>"
                                                    alt="<?php echo e($product->name); ?>"
                                                    style="width:90px;height:90px;object-fit:contain;border-radius:6px;border:1px solid #ddd;padding:4px;margin:auto;display:block;">
                                            <?php else: ?>
                                                <span style="color:#9ca3af;">Tidak ada gambar</span>
                                            <?php endif; ?>
                                        </td>

                                        
                                        <td style="border:1px solid #e5e7eb;padding:12px;text-align:center;white-space:nowrap;">

                                            
                                            <a href="<?php echo e(route('products.show',$product)); ?>"
                                               style="display:inline-block;background:#2563eb;color:white;padding:7px 12px;border-radius:6px;text-decoration:none;margin-bottom:4px;">
                                                Detail
                                            </a>

                                            
                                            <?php if(auth()->check() && auth()->user()->role === 'admin'): ?>

                                                <a href="<?php echo e(route('products.edit',$product)); ?>"
                                                   style="display:inline-block;background:#f59e0b;color:white;padding:7px 12px;border-radius:6px;text-decoration:none;margin-bottom:4px;">
                                                    Edit
                                                </a>

                                                <form method="POST"
                                                      action="<?php echo e(route('products.destroy',$product)); ?>"
                                                      style="display:inline-block;margin-left:4px;"
                                                      onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>

                                                    <button type="submit"
                                                            style="background:#dc2626;color:white;padding:7px 12px;border:0;border-radius:6px;cursor:pointer;">
                                                        Hapus
                                                    </button>
                                                </form>

                                            <?php endif; ?>

                                        </td>
                                    </tr>

                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="7" style="border:1px solid #e5e7eb;padding:20px;text-align:center;color:#777;">
                                            Belum ada produk.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>

                        </table>
                    </div>

                    <p style="color:#6b7280;margin-top:18px;font-size:14px;">
                        Menampilkan daftar data produk yang tersedia.
                    </p>

                </div>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\laragon\www\rekweb_251011700555\resources\views\products\index.blade.php ENDPATH**/ ?>