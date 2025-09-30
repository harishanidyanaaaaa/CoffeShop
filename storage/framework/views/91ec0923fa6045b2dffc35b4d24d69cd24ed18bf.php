<div class="container">
    <h2>Transaksi pada Tanggal: <?php echo e($createdAt); ?></h2>
    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Menu</th>
                <th>Nama User</th>
                <th>Jumlah Pesanan</th>
                <th>Total Harga</th>
                <th>Total Bayar</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($index + 1); ?></td>
                <td><?php echo e($order->menu->nama_menu); ?></td>
                <td><?php echo e($order->user->name); ?></td>
                <td><?php echo e($order->jumlah); ?></td>
                <td><?php echo e(number_format($order->total_harga, 2)); ?></td>
                <td><?php echo e(number_format($order->total_bayar, 2)); ?></td>
                <td><?php echo e($order->status); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>
</div><?php /**PATH C:\program saya\CoffeShop\resources\views/Transaksi/create.blade.php ENDPATH**/ ?>