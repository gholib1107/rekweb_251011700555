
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
        <h2 style="font-size:24px;font-weight:700;color:#1e293b;">
            Detail Produk
        </h2>
     <?php $__env->endSlot(); ?>

    <div style="background:#f1f5f9;min-height:80vh;padding:35px 20px;">

        <div style="max-width:1000px;margin:auto;">

            
            <div style="background:white;border-radius:16px;overflow:hidden;box-shadow:0 5px 20px rgba(0,0,0,0.08);">

                
                <div style="background:linear-gradient(135deg,#2563eb,#1d4ed8);padding:25px 30px;color:white;">
                    <h3 style="font-size:24px;font-weight:700;">
                        <?php echo e($product->name); ?>

                    </h3>

                    <p style="font-size:14px;margin-top:5px;opacity:0.9;">
                        Informasi lengkap produk
                    </p>
                </div>

                
                <div style="display:flex;flex-wrap:wrap;gap:30px;padding:30px;">

                    
                    <div style="flex:1;min-width:250px;text-align:center;">
                        <div style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:20px;">

                            <?php if($product->image): ?>
                                <img
                                    src="<?php echo e(asset('storage/' . $product->image)); ?>"
                                    alt="<?php echo e($product->name); ?>"
                                    style="width:100%;max-width:350px;height:300px;object-fit:contain;border-radius:8px;">
                            <?php else: ?>
                                <div style="height:300px;display:flex;align-items:center;justify-content:center;color:#94a3b8;">
                                    <span>Gambar belum tersedia</span>
                                </div>
                            <?php endif; ?>

                        </div>

                        <p style="color:#64748b;font-size:13px;margin-top:12px;">
                            Foto Produk
                        </p>
                    </div>

                    
                    <div style="flex:1.3;min-width:280px;">

                        <h4 style="font-size:19px;font-weight:700;color:#1e293b;margin-bottom:20px;">
                            Informasi Produk
                        </h4>

                        
                        <div style="padding:15px;border-bottom:1px solid #e2e8f0;">
                            <p style="font-size:13px;color:#64748b;">Nama Produk</p>

                            <p style="font-size:17px;font-weight:600;color:#1e293b;">
                                <?php echo e($product->name); ?>

                            </p>
                        </div>

                        
                        <div style="padding:15px;border-bottom:1px solid #e2e8f0;">
                            <p style="font-size:13px;color:#64748b;">Harga Produk</p>

                            <p style="font-size:25px;font-weight:700;color:#2563eb;">
                                Rp <?php echo e(number_format($product->price,0,',','.')); ?>

                            </p>
                        </div>

                        
                        <div style="padding:15px;border-bottom:1px solid #e2e8f0;">
                            <p style="font-size:13px;color:#64748b;">Stok Produk</p>

                            <span style="display:inline-block;background:<?php echo e($product->stock > 0 ? '#dcfce7' : '#fee2e2'); ?>;color:<?php echo e($product->stock > 0 ? '#166534' : '#991b1b'); ?>;padding:6px 14px;border-radius:20px;font-weight:600;">
                                <?php echo e($product->stock > 0 ? $product->stock . ' Tersedia' : 'Stok Habis'); ?>

                            </span>
                        </div>

                        
                        <div style="padding:15px;">
                            <p style="font-size:13px;color:#64748b;margin-bottom:8px;">
                                Deskripsi Produk
                            </p>

                            <p style="font-size:15px;color:#334155;line-height:1.8;">
                                <?php echo e($product->description ?: 'Belum ada deskripsi produk.'); ?>

                            </p>
                        </div>

                        
                        <div style="padding:15px;display:flex;gap:10px;flex-wrap:wrap;">

                            
                            <?php if(auth()->check() && auth()->user()->role === 'admin'): ?>
                                <a href="<?php echo e(route('products.edit',$product)); ?>"
                                   style="background:#f59e0b;color:white;padding:11px 22px;border-radius:8px;text-decoration:none;font-weight:600;">
                                    ✏ Edit Produk
                                </a>
                            <?php endif; ?>

                            
                            <a href="<?php echo e(route('products.index')); ?>"
                               style="background:#64748b;color:white;padding:11px 22px;border-radius:8px;text-decoration:none;font-weight:600;">
                                Kembali
                            </a>

                        </div>

                    </div>
                </div>

                
                <div style="background:#f8fafc;border-top:1px solid #e2e8f0;padding:16px 30px;color:#64748b;font-size:13px;">
                    Halaman Detail Produk - Sistem Informasi Produk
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
<?php /**PATH C:\laragon\www\rekweb_251011700555\resources\views\products\show.blade.php ENDPATH**/ ?>