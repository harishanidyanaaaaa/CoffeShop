<div class="container">
    <h1>Transaksi pada Tanggal: <?php echo e($createdAt); ?></h1>
    
    <?php if($orders->isEmpty()): ?>
        <p>Tidak ada data untuk tanggal ini.</p>
    <?php else: ?>
        <table class='table mb-0'>
            <thead>
                <tr>
                    <th scope="col">No</th>
                    <th scope="col">Nama Menu</th>
                    <th scope="col">Nama User</th>
                    <th scope="col">Jumlah Pesanan</th>
                    <th scope="col">Total Harga</th>
                    <th scope="col">Total Bayar</th>
                    <th scope="col">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php ($counter = 1); ?>

                <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($counter); ?></td>
                        <td><?php echo e($o->menu->nama_menu); ?></td>
                        <td><?php echo e($o->user->name); ?></td>
                        <td><?php echo e($o->jumlah); ?></td>
                        <td><?php echo e(number_format($o->total_harga, 2)); ?></td>
                        <td><?php echo e(number_format($o->total_bayar, 2)); ?></td>
                        <td><?php echo e($o->status); ?></td>
                    </tr>
                    <?php ($counter++); ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    <?php endif; ?>
</div><?php /**PATH C:\program saya\CoffeShop\resources\views/order/transaksi.blade.php ENDPATH**/ ?>