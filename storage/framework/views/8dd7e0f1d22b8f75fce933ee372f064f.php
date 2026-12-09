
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
        <h2 class="text-xl font-semibold text-gray-800">
            Edit Data Mahasiswa
        </h2>
     <?php $__env->endSlot(); ?>

    <div style="max-width:900px; margin:auto; padding:24px;">
        <div style="background:white; padding:28px; border-radius:10px;
                    box-shadow:0 1px 5px #ddd;">

            <form action="<?php echo e(route('mahasiswa.update', $mahasiswa->id)); ?>"
                  method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>

                <div style="margin-bottom:18px;">
                    <label for="nim">NIM</label>
                    <input type="text" id="nim" name="nim"
                        value="<?php echo e(old('nim', $mahasiswa->nim)); ?>" required
                        style="display:block; width:100%; padding:10px;
                        border:1px solid #d1d5db; border-radius:6px;">
                    <?php $__errorArgs = ['nim'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p style="color:red;"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div style="margin-bottom:18px;">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama"
                        value="<?php echo e(old('nama', $mahasiswa->nama)); ?>" required
                        style="display:block; width:100%; padding:10px;
                        border:1px solid #d1d5db; border-radius:6px;">
                    <?php $__errorArgs = ['nama'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p style="color:red;"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div style="margin-bottom:18px;">
                    <label for="jurusan">Jurusan</label>
                    <input type="text" id="jurusan" name="jurusan"
                        value="<?php echo e(old('jurusan', $mahasiswa->jurusan)); ?>" required
                        style="display:block; width:100%; padding:10px;
                        border:1px solid #d1d5db; border-radius:6px;">
                    <?php $__errorArgs = ['jurusan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p style="color:red;"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <button type="submit"
                    style="background:#2563eb; color:white; padding:10px 20px;
                    border:0; border-radius:6px; cursor:pointer;">
                    Update
                </button>

                <a href="<?php echo e(route('mahasiswa.index')); ?>"
                    style="display:inline-block; background:#6b7280;
                    color:white; padding:10px 20px; border-radius:6px;
                    text-decoration:none;">
                    Kembali
                </a>
            </form>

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
<?php /**PATH C:\laragon\www\rekweb_251011700555\resources\views\mahasiswa\edit.blade.php ENDPATH**/ ?>