<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="<?php echo e(url('')); ?>/template/assets/img/apple-icon.png">
  <link rel="icon" type="image/png" href="<?php echo e(url('')); ?>/template/assets/img/favicon.png">
  <title>Create</title>
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
  <link href="<?php echo e(url('')); ?>/template/assets/css/nucleo-icons.css" rel="stylesheet" />
  <link href="<?php echo e(url('')); ?>/template/assets/css/nucleo-svg.css" rel="stylesheet" />
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <link id="pagestyle" href="<?php echo e(url('')); ?>/template/assets/css/argon-dashboard.css?v=2.0.4" rel="stylesheet" />
</head>

<body class="g-sidenav-show bg-gray-100">
  <div class="min-height-300 bg-primary position-absolute w-100"></div>

  <main class="main-content position-relative border-radius-lg ">
    <div class="container-fluid py-4">
      <div class="row mt-4">
        <div class="col-lg-7 mb-lg-0 mb-4">
          <div class="card z-index-2 h-100">
            <div class="card-body p-3">
              <div class="container">
              <?php if(session('success')): ?>
    <div class="alert alert-success">
        <?php echo e(session('success')); ?>

    </div>
<?php endif; ?>

<?php if(session('error')): ?>
    <div class="alert alert-danger">
        <?php echo e(session('error')); ?>

    </div>
<?php endif; ?>
                <h1>Pesanan Anda</h1>
                <form role="form" method="POST" enctype="multipart/form-data" action="<?php echo e(route('order.store')); ?>">
                  <?php echo csrf_field(); ?>
                  <div class="mb-3">
                    Nama Anda: <?php echo e($auth->name); ?>

                    <input type="number" class="form-control form-control-lg" value="<?php echo e($auth->id); ?>" name="id_user" readonly hidden>
                  </div>
                  <?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <div>
                    <label for="">Nama Menu <?php echo e($menu->nama_menu); ?></label>
                    <input type="number" id="" value="<?php echo e($menu->id); ?>" name="id_menu[]" class="form-control" readonly hidden>
                  </div>
                  <div>
                    <label for="">Deskripsi</label>
                    <input type="text" id="" value="<?php echo e($menu->deskripsi); ?>" class="form-control" readonly>
                  </div>
                  <div>
                    <label for="">Harga</label>
                    <input type="number" id="harga_<?php echo e($loop->index); ?>" value="<?php echo e($menu->harga); ?>" class="form-control" readonly>
                  </div>
                  <div>
                    <label for="">Waktu Proses</label>
                    <input type="number" id="" value="<?php echo e($menu->waktu_proses); ?>" class="form-control" readonly>
                  </div>
                  <div>
                    <label for="">Jumlah Pesanan</label>
                    <input type="number" id="jumlah_<?php echo e($loop->index); ?>" placeholder="Jumlah Pesanan" name="jumlah[]" class="form-control" oninput="calculateTotal(<?php echo e($loop->index); ?>)">
                  </div>
                  <div>
                    <label for="">Total Harga</label>
                    <input type="number" id="total_harga_<?php echo e($loop->index); ?>" placeholder="Total Harga" name="total_harga[]" class="form-control" readonly>
                  </div>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  <div>
                    <label for="">Total Bayar</label>
                    <input type="number" id="total_bayar" placeholder="Total Bayar" name="total_bayar" class="form-control" readonly>
                  </div>
                  <div hidden>
                    
                    <input type="text"  placeholder="Total Bayar" name="status" class="form-control" readonly value="baru masuk">
                  </div>
                  <div class="form-group">
    <label for="level_antrian">Pilih Antrian:</label>
    <input type="radio" id="option1" name="level_antrian" value="1">
    <label for="option1">Dine In</label>
    
    <input type="radio" id="option2" name="level_antrian" value="2">
    <label for="option2">Take Away</label>
</div>
                  <div class="text-center">
                    <button type="submit" class="btn btn-lg btn-primary btn-lg w-100 mt-4 mb-3">Kirim</button>
                  </div>
                </form>

                <a href="<?php echo e(route('Home')); ?>" class="btn btn-secondary">Kembali</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <script src="<?php echo e(url('')); ?>/template/assets/js/core/popper.min.js"></script>
  <script src="<?php echo e(url('')); ?>/template/assets/js/core/bootstrap.min.js"></script>
  <script src="<?php echo e(url('')); ?>/template/assets/js/plugins/perfect-scrollbar.min.js"></script>
  <script src="<?php echo e(url('')); ?>/template/assets/js/plugins/smooth-scrollbar.min.js"></script>
  <script src="<?php echo e(url('')); ?>/template/assets/js/plugins/chartjs.min.js"></script>
  <script src="<?php echo e(url('')); ?>/template/assets/js/argon-dashboard.min.js?v=2.0.4"></script>

  <script>
    function calculateTotal(index) {
      // Ambil nilai harga dan jumlah
      var harga = parseFloat(document.getElementById('harga_' + index).value) || 0;
      var jumlah = parseInt(document.getElementById('jumlah_' + index).value) || 0;

      // Hitung total harga
      var total_harga = harga * jumlah;

      // Masukkan hasil ke input total_harga
      document.getElementById('total_harga_' + index).value = total_harga;

      // Update total bayar
      calculateTotalBayar();
    }

    function calculateTotalBayar() {
      var totalBayar = 0;

      <?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        var total_harga = parseFloat(document.getElementById('total_harga_<?php echo e($loop->index); ?>').value) || 0;
        totalBayar += total_harga;
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

      document.getElementById('total_bayar').value = totalBayar;
    }
  </script>
</body>

</html>
<?php /**PATH C:\program saya\CoffeShop\resources\views/order/create.blade.php ENDPATH**/ ?>