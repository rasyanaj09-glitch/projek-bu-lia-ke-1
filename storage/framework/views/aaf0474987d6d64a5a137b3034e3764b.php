<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Products</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h3 class="text-center my-4">LIST DATA PRODUCTS</h3>
        <hr>

        <div class="card border-0 shadow-sm rounded">
            <div class="card-body">
                <!-- Tombol ADD PRODUCT tanpa route -->
                <a href="<?php echo e(route('products.create')); ?>" class="btn btn-success mb-3">ADD PRODUCT</a>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">IMAGE</th>
                                <th scope="col">TITLE</th>
                                <th scope="col">PRICE</th>
                                <th scope="col">STOCK</th>
                                <th scope="col" style="width:20%">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="text-center">
                                    <img src="<?php echo e(asset('storage/products/'.$product->image)); ?>" style="width:150px" class="rounded">
                                </td>
                                <td><?php echo e($product->title); ?></td>
                                <td><?php echo e("Rp " . number_format($product->price, 2, ',', '.')); ?></td>
                                <td><?php echo e($product->stock); ?></td>
                                <td class="text-center">
                                    <!-- Tombol tanpa route -->
                                    <a href="#" class="btn btn-sm btn-dark">SHOW</a>
                                    <a href="#" class="btn btn-sm btn-primary">EDIT</a>

                                    <form action="#" method="POST" class="d-inline" onsubmit="return confirm('Apakah anda yakin?');">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-danger">DELETE</button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="5" class="text-center alert alert-danger">Data products belum ada</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination (hanya jika pakai paginate di controller) -->
                <div class="d-flex justify-content-center mt-3">
                    <?php if(method_exists($products, 'links')): ?>
                        <?php echo e($products->links()); ?>

                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        <?php if(session('success')): ?>
            Swal.fire({
                icon: 'success',
                title: 'BERHASIL',
                text: '<?php echo e(session('success')); ?>',
                showConfirmButton: false,
                timer: 2000
            });
        <?php elseif(session('error')): ?>
            Swal.fire({
                icon: 'error',
                title: 'GAGAL!',
                text: '<?php echo e(session('error')); ?>',
                showConfirmButton: false,
                timer: 2000
            });
        <?php endif; ?>
    </script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\NerasyahXIRPL2\resources\views/products/index.blade.php ENDPATH**/ ?>