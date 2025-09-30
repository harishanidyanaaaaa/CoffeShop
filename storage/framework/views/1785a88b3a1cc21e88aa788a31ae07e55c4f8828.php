    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <link rel="apple-touch-icon" sizes="76x76" href="<?php echo e(url('')); ?>/template/assets/img/apple-icon.png">
        <link rel="icon" type="image/png" href="<?php echo e(url('')); ?>/template/assets/img/favicon.png">
        <title>
            Data Order
        </title>
        <!--     Fonts and icons     -->
        <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
        <!-- Nucleo Icons -->
        <link href="<?php echo e(url('')); ?>/template/assets/css/nucleo-icons.css" rel="stylesheet" />
        <link href="<?php echo e(url('')); ?>/template/assets/css/nucleo-svg.css" rel="stylesheet" />
        <!-- Font Awesome Icons -->
     
        <link href="<?php echo e(url('')); ?>/template/assets/css/nucleo-svg.css" rel="stylesheet" />
        <!-- CSS Files -->
        <link id="pagestyle" href="<?php echo e(url('')); ?>/template/assets/css/argon-dashboard.css?v=2.0.4" rel="stylesheet" />
    </head>

    <body class="g-sidenav-show   bg-gray-100">
    <div class="container">
        
        <h3>Detail Transaksi untuk Tanggal: <?php echo e($createdAt); ?></h3>
    <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>
        
                <?php if($orders->isEmpty()): ?>
                    <tr>
                        <td colspan="6" class="text-center">Tidak ada data untuk tanggal ini.</td>
                    </tr>
                <?php else: ?>

                <?php endif; ?>
                
              <form action="<?php echo e(route('transaksi.store')); ?>" class="form-group" method="POST" enctype="multipart/form-data">
    <?php echo csrf_field(); ?>
    <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="form-group">
            <label for="">
                ID Order
            </label>
            <input type="text" name="id_order[]" value="<?php echo e($order->id); ?>" class="form-control" readonly>
        </div>
        <div class="form-group">
            <label for="">
              Total Harga
            </label>
            <input type="text" value="<?php echo e($order->total_harga); ?>" class="form-control" readonly>
        </div>
        <div class="form-group">
            <label for="">
              Total Yang Harus Anda Bayar
            </label>
            <input type="text" value="<?php echo e($order->total_bayar); ?>" class="form-control" readonly>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <div class="form-group">
        <label for="">Tanggal Transaksi</label>
        <input type="date" name="tgl_transaksi" class="form-control" placeholder="Tgl Transaksi" required>
    </div>
    <div class="form-group">
        <label for="">Bayar</label>
        <input type="number" name="bayar" class="form-control" placeholder="Anda Membayar" required oninput="checkBayar()">
    </div>
    <div class="form-group" id="error-message" style="display: none; color: red;">
        Tolong isikan nilai yang sesuai di bawah kolom bayar.
    </div>
    <div class="form-group">
    <label for="">Status</label>
    <input type="text" name="status" class="form-control" placeholder="Status" value="success" required readonly id="status-input">
</div>

    <div class="form-group">
<label for="" class="form-control">No rekening : 9987090773464</label>
    </div>
    <div class="form-group">
        <label for="">Bukti Bayar</label>
        <input type="file" name="bukti_transaksi" class="form-control" placeholder="Bukti Bayar" required>
    </div>
    <div class="form-footer">
        <button type="submit" class="form-control btn btn-secondary" id="submit-button" style="display: none;">Submit</button>
    </div>
</form>

<script>
    function checkBayar() {
        const bayarInput = document.querySelector('input[name="bayar"]');
        const totalBayar = <?php echo e($order->total_bayar); ?>; // Ambil nilai total_bayar dari server
        const submitButton = document.getElementById('submit-button');
        const errorMessage = document.getElementById('error-message');
        const statusInput = document.getElementById('status-input');

        if (parseFloat(bayarInput.value) === totalBayar) {
            submitButton.style.display = 'block'; // Tampilkan tombol submit
            errorMessage.style.display = 'none'; // Sembunyikan pesan error
            statusInput.value = 'success'; // Set status ke 'success'
        } else {
            submitButton.style.display = 'none'; // Sembunyikan tombol submit
            errorMessage.style.display = 'block'; // Tampilkan pesan error
            statusInput.value = 'error'; // Set status ke 'error'
        }
    }
</script>

    </div>
    <!--   Core JS Files   -->
        <script src="<?php echo e(url('')); ?>/template/assets/js/core/popper.min.js"></script>
        <script src="<?php echo e(url('')); ?>/template/assets/js/core/bootstrap.min.js"></script>
        <script src="<?php echo e(url('')); ?>/template/assets/js/plugins/perfect-scrollbar.min.js"></script>
        <script src="<?php echo e(url('')); ?>/template/assets/js/plugins/smooth-scrollbar.min.js"></script>
        <script src="<?php echo e(url('')); ?>/template/assets/js/plugins/chartjs.min.js"></script>

        <!-- Github buttons -->
        <script async defer src="https://buttons.github.io/buttons.js"></script>
        <!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
        <script src="<?php echo e(url('')); ?>/template/assets/js/argon-dashboard.min.js?v=2.0.4"></script>
    </body>

    </html>
<?php /**PATH C:\program saya\CoffeShop\resources\views/Transaksi/show.blade.php ENDPATH**/ ?>