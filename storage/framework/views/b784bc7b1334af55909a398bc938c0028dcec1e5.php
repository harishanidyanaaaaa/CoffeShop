  <!DOCTYPE html>
  <html lang="en">

  <head>
      <meta charset="utf-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      <link rel="apple-touch-icon" sizes="76x76" href="<?php echo e(url('')); ?>/template/assets/img/apple-icon.png">
      <link rel="icon" type="image/png" href="<?php echo e(url('')); ?>/template/assets/img/favicon.png">
      <title>
          Data Antrian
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
      <link id="pagestyle" href="<?php echo e(url('')); ?>/template/assets/css/argon-dashboard.css?v=2.0.4"
          rel="stylesheet" />
  </head>

  <body class="g-sidenav-show   bg-gray-100">
      <div class="min-height-300 bg-primary position-absolute w-100"></div>
      <?php echo $__env->make('Layout.head', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
      <main class="main-content position-relative border-radius-lg ">
          <!-- Navbar -->
          <?php echo $__env->make('Layout.navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
          <!-- End Navbar -->
          <div class="container-fluid py-4">
              <div class="row">


              </div>

              <div class="row mt-4">
                  <div class="col-lg-12 mb-lg-0 mb-4">
                      <div class="card">
                          <div class="card-header d-flex justify-content-between align-items-center">


                              <!-- Modal -->

                              <div class="d-flex ">
                                  <i data-feather="download"></i>
                              </div>
                          </div>

                          <div class="card-body px-0 pb-0">
                              <div class="table-responsive">

                                  <div class="container">

                                      <div class="container">
                                          <div class="container">
                                              <h1>Antrian Pesanan</h1>

                                              <?php if($message = Session::get('success')): ?>
                                                  <div class="alert alert-success">
                                                      <p><?php echo e($message); ?></p>
                                                  </div>
                                              <?php endif; ?>
<table class="table">
    <thead>
        <tr>
            <th>ID Order</th>
            <th>Menu</th>
            <th>Jumlah</th>
            <th>Total Harga</th>
            <th>Status</th>
            <th>Level Antrian</th>
            <th>Prioritas</th>
            <th>Waktu Datang</th>
            <th>Waktu Layanan</th>
            <th>Service Time</th>
        </tr>
    </thead>
    <tbody>
        <?php $__currentLoopData = $antrian; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><center><?php echo e($item->order->id); ?></center></td>
                <td><center><?php echo e($item->order->menu->name); ?></center></td>
                <td><center><?php echo e($item->order->jumlah); ?></center></td>
                <td><center><?php echo e($item->order->total_harga); ?></center></td>
                <td><center><?php echo e($item->order->status); ?></center></td>
                <td><center><?php echo e($item->level_antrian); ?></center></td>
                <td><center><?php echo e($item->prioritas); ?></center></td>
                <td><center><?php echo e($item->waktu_datang); ?></center></td>
                <td><center><?php echo e($item->waktu_layanan); ?></center></td>
                <td><center><?php echo e($item->service_time); ?></center></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
</table>
<form action="<?php echo e(url('/process-queue')); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <button type="submit">Proses Antrian</button>
</form>
                                            
                                          </div>
                                      </div>
                                  </div>
                              </div>
                          </div>
                      </div>

                  </div>
                  <?php echo $__env->make('Layout.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
              </div>
      </main>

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
<?php /**PATH C:\program saya\CoffeShop\resources\views/Antrian/index.blade.php ENDPATH**/ ?>