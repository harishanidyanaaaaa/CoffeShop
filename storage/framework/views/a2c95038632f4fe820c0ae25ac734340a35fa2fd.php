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
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link href="<?php echo e(url('')); ?>/template/assets/css/nucleo-svg.css" rel="stylesheet" />
    <!-- CSS Files -->
    <link id="pagestyle" href="<?php echo e(url('')); ?>/template/assets/css/argon-dashboard.css?v=2.0.4" rel="stylesheet" />
</head>

<body class="g-sidenav-show   bg-gray-100">
    <div class="min-height-300 bg-primary position-absolute w-100"></div>
    <?php echo $__env->make('Layout.head', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <main class="main-content position-relative border-radius-lg ">
        <!-- Navbar -->
        <?php echo $__env->make('Layout.navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <!-- End Navbar -->
        <div class="container-fluid">
         <?php if(Auth::user()->role_id == 1): ?>
            <div class="row">

                <div class="card">

                    <div class="card-body px-0 pb-0">



                        <div class="row mt-4">
                            <div class="col-lg-12 mb-lg-0 ">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Proses Antrian</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <form action="<?php echo e(route('process.queue')); ?>" method="POST">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit" class="btn btn-primary">Proses Antrian</button>
                                            </form>
                                            <?php if(session('success')): ?>
                                                <div class="alert alert-success">
                                                    <?php echo e(session('success')); ?>

                                                </div>
                                            <?php endif; ?>
                                            <table class='table mb-0'>
                                                <thead>
                                                    <tr>
                                                        <th scope="col">No</th>
                                                        <th scope="col">Pesanan Atas Nama</th>
                                                        <th scope="col">Menu Yang Di Pesan</th>
                                                        <th scope="col">Jumlah</th>
                                                        <th scope="col">Level Antrian</th>
                                                        <th scope="col">Status</th>
                                                        <th scope="col">Waktu Eksekusi</th>
                                                        <th scope="col">Level</th>
                                                        <th scope="col">Prioritas</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $__currentLoopData = $queues; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $q): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <tr>
                                                            <td><?php echo e($index + 1); ?></td>
                                                            <td><?php echo e($q->order->user->name); ?></td>
                                                            <td><?php echo e($q->order->menu->nama_menu); ?></td>
                                                            <td><?php echo e($q->order->jumlah); ?></td>
                                                            <td>
                                                                <?php if($q->order->level_antrian == 1): ?>
                                                                    Dine in
                                                                <?php elseif($q->order->level_antrian == 2): ?>
                                                                    Take away
                                                                <?php else: ?>
                                                                    N/A
                                                                <?php endif; ?>
                                                            </td>
                                                            <td><?php echo e($q->level); ?></td>
                                                            <td><?php echo e($q->priority); ?> detik</td>
                                                            <td><?php echo e($q->level); ?></td>
                                                            <td><?php echo e($q->priority); ?></td>
                                                        </tr>
                                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </tbody>
                                            </table>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>




                    </div>
                </div>


            </div>
             
         <?php endif; ?>

            <br>

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">

                    <div class="d-flex ">
                        <i data-feather="download"></i>
                    </div>

                </div>
                <div class="card-body px-0 pb-0">
                    <div class="table-responsive">

                        <?php if(session('success')): ?>
                            <div class="alert alert-success">
                                <?php echo e(session('success')); ?>

                            </div>
                        <?php endif; ?>
                        <table class='table mb-0' id="table1">
                            <thead>
                                <tr>
                                    <th scope="col">No</th>
                                    <th scope="col">Nama Menu</th>
                                    <th scope="col">Nama User</th>
                                    <th scope="col">Jumlah Pesanan</th>
                                    <th scope="col">Total Harga</th>
                                    <th scope="col">Total Bayar</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php ($counter = 1); ?>

                                <?php $__currentLoopData = $orderGrouped; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $createdAt => $orders): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td colspan="8" class="font-weight-bold">Tanggal: <?php echo e($createdAt); ?></td>
                                    </tr>

                                    <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <tr>
                                            <td><?php echo e($counter); ?></td>
                                            <td><?php echo e($o->menu->nama_menu); ?></td>
                                            <td><?php echo e($o->user->name); ?></td>
                                            <td><?php echo e($o->jumlah); ?></td>
                                            <td><?php echo e(number_format($o->total_harga, 2)); ?></td>
                                            <td><?php echo e(number_format($o->total_bayar, 2)); ?></td>
                                            <td><?php echo e($o->status); ?></td>
                                            <td>
                                                <!-- Hanya tampilkan tombol Detail Transaksi sekali per grup -->
                                                <?php if($loop->first): ?>
                                                    <a href="<?php echo e(route('transaksi.detail', ['createdAt' => $createdAt])); ?>"
                                                        class="btn btn-info">
                                                        Detail Transaksi
                                                    </a>
                                                <?php endif; ?>

                                                <a href="<?php echo e(route('Order-Delete', $o->id)); ?>"
                                                    class="btn btn-danger delete-btn"
                                                    onclick="event.preventDefault();
                           if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                               document.getElementById('delete-form-<?php echo e($o->id); ?>').submit();
                           }">
                                                    Hapus
                                                </a>

                                                <form id="delete-form-<?php echo e($o->id); ?>"
                                                    action="<?php echo e(route('Order-Delete', $o->id)); ?>" method="POST"
                                                    style="display: none;">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                </form>
                                                

                                            </td>
                                        </tr>
                                        <?php ($counter++); ?>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>


                    </div>
                </div>
            </div>
            <?php echo $__env->make('Layout.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        </div>
    </main>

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
<?php /**PATH C:\program saya\CoffeShop\resources\views/Order/index.blade.php ENDPATH**/ ?>