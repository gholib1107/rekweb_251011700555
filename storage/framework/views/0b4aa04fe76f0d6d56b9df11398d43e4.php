<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Produk API | Rekayasa Web</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f5f5;
            color: #333;
        }

        .navbar {
            background-color: #212529;
        }

        .card {
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .table thead th {
            background-color: #f0f0f0;
            font-size: 14px;
        }

        .table td {
            vertical-align: middle;
        }

        .produk-img {
            width: 65px;
            height: 60px;
            object-fit: contain;
            border: 1px solid #ddd;
            padding: 3px;
        }

        .harga {
            font-weight: bold;
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-dark py-3">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?php echo e(route('welcome')); ?>">
                REKAYASA WEB / API CLIENT
            </a>

            <a href="<?php echo e(route('products.index')); ?>" class="btn btn-outline-light btn-sm">
                Katalog Produk
            </a>
        </div>
    </nav>

    <main class="container py-4">

        <!-- Tombol Tambah -->
        <div class="text-end mb-3">
            <a href="<?php echo e(route('client.products.create')); ?>" class="btn btn-primary">
                + Tambah Produk
            </a>
        </div>

        <!-- Pesan Berhasil -->
        <?php if(session('success')): ?>
            <div class="alert alert-success">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <!-- Pesan Error -->
        <?php if(session('error') || $error): ?>
            <div class="alert alert-danger">
                <?php echo e(session('error') ?? $error); ?>

            </div>
        <?php endif; ?>

        <!-- Daftar Produk -->
        <div class="card">
            <div class="card-body p-4">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="mb-1">Daftar Produk</h4>
                        <p class="text-muted mb-0 small">
                            Kelola data melalui REST API.
                        </p>
                    </div>

                    <span class="badge bg-secondary">
                        <?php echo e(count($products)); ?> Produk
                    </span>
                </div>

                <!-- Form Pencarian -->
                <form action="<?php echo e(route('client.products.index')); ?>"
                    method="GET" class="row g-2 mb-3">

                    <div class="col-md-9">
                        <input type="search"
                            name="search"
                            value="<?php echo e(request('search')); ?>"
                            class="form-control"
                            placeholder="Cari nama atau deskripsi produk...">
                    </div>

                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">
                            Cari Produk
                        </button>
                    </div>

                </form>

                <!-- Tabel Produk -->
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">

                        <thead>
                            <tr>
                                <th width="60">No.</th>
                                <th>Gambar</th>
                                <th>Nama Produk</th>
                                <th>Deskripsi</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th width="140">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>

                                <tr>
                                    <td><?php echo e($loop->iteration); ?></td>

                                    <td>
                                        <?php if(!empty($item['image_url'])): ?>
                                            <img src="<?php echo e($item['image_url']); ?>"
                                                alt="Gambar Produk"
                                                class="produk-img">
                                        <?php else: ?>
                                            <span class="text-muted small">
                                                Tidak ada gambar
                                            </span>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <strong><?php echo e($item['name'] ?? '-'); ?></strong>
                                    </td>

                                    <td>
                                        <?php echo e($item['description'] ?? '-'); ?>

                                    </td>

                                    <td class="harga">
                                        Rp <?php echo e(number_format((float)($item['price'] ?? 0), 0, ',', '.')); ?>

                                    </td>

                                    <td>
                                        <?php echo e($item['stock'] ?? 0); ?> unit
                                    </td>

                                    <td class="text-nowrap">

                                        <a href="<?php echo e(route('client.products.edit', $item['id'])); ?>"
                                            class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <form action="<?php echo e(route('client.products.destroy', $item['id'])); ?>"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>

                                            <button type="submit" class="btn btn-sm btn-danger">
                                                Hapus
                                            </button>

                                        </form>

                                    </td>
                                </tr>

                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>

                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        Belum ada data produk.
                                    </td>
                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>
                </div>

            </div>
        </div>

        <!-- Footer -->
        <p class="text-center text-muted small mt-4">
            Laravel HTTP Client | GET | POST | PUT | DELETE
        </p>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
<?php /**PATH C:\laragon\www\rekweb_251011700555\resources\views\products_client\index.blade.php ENDPATH**/ ?>