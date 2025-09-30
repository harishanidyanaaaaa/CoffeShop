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
              <form role="form" method="POST" enctype="multipart/form-data" action="">
                <?php echo csrf_field(); ?>
                <div class="mb-3">
                  Nama Anda: <?php echo e($auth->name); ?>

                  <input type="text" class="form-control form-control-lg" value="<?php echo e($auth->id); ?>" name="id_user" readonly hidden>
                </div>

                <div id="menu-container">
                  <div class="mb-3 menu-item">
                    <label for="menu-select">Pilih Menu:</label>
                    <div class="input-group">
                      <select class="form-control form-control-lg" name="menu[]" onchange="updateMenuDetails(this)">
                        <option value="">-- Pilih Menu --</option>
                        <?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <option value="<?php echo e($menu->id); ?>" data-harga="<?php echo e($menu->harga); ?>" data-deskripsi="<?php echo e($menu->deskripsi); ?>" data-waktu="<?php echo e($menu->waktu_proses); ?>"><?php echo e($menu->nama_menu); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                      </select>
                      <button type="button" class="btn btn-danger" onclick="removeMenuItem(this)">Remove</button>
                    </div>
                    <input type="text" class="form-control form-control-lg mt-2" name="harga[]" placeholder="Harga" readonly>
                    <input type="text" class="form-control form-control-lg mt-2" name="deskripsi[]" placeholder="Deskripsi" readonly>
                    <input type="text" class="form-control form-control-lg mt-2" name="waktu_proses[]" placeholder="Waktu Proses" readonly>
                  </div>
                </div>

                <button type="button" class="btn btn-lg btn-primary mt-4" onclick="addMenuItem()">Tambah Menu Baru</button>

                <div class="text-center">
                  <button type="submit" class="btn btn-lg btn-primary btn-lg w-100 mt-4 mb-0">Kirim</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <script>
    function addMenuItem() {
      const menuContainer = document.getElementById('menu-container');
      const newMenuItem = document.createElement('div');
      newMenuItem.classList.add('mb-3', 'menu-item');
      newMenuItem.innerHTML = `
        <label for="menu-select">Pilih Menu:</label>
        <div class="input-group">
          <select class="form-control form-control-lg" name="menu[]" onchange="updateMenuDetails(this)">
            <option value="">-- Pilih Menu --</option>
            <?php $__currentLoopData = $menus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $menu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              <option value="<?php echo e($menu->id); ?>" data-harga="<?php echo e($menu->harga); ?>" data-deskripsi="<?php echo e($menu->deskripsi); ?>" data-waktu="<?php echo e($menu->waktu_proses); ?>"><?php echo e($menu->nama_menu); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </select>
          <button type="button" class="btn btn-danger" onclick="removeMenuItem(this)">Remove</button>
        </div>
        <input type="text" class="form-control form-control-lg mt-2" name="harga[]" placeholder="Harga" readonly>
        <input type="text" class="form-control form-control-lg mt-2" name="deskripsi[]" placeholder="Deskripsi" readonly>
        <input type="text" class="form-control form-control-lg mt-2" name="waktu_proses[]" placeholder="Waktu Proses" readonly>
      `;
      menuContainer.appendChild(newMenuItem);
    }

    function removeMenuItem(button) {
      const menuItem = button.closest('.menu-item');
      if (menuItem) {
        menuItem.remove();
      }
    }

    function updateMenuDetails(select) {
      const selectedOption = select.options[select.selectedIndex];
      const hargaInput = select.parentElement.parentElement.querySelector('input[name="harga[]"]');
      const deskripsiInput = select.parentElement.parentElement.querySelector('input[name="deskripsi[]"]');
      const waktuInput = select.parentElement.parentElement.querySelector('input[name="waktu_proses[]"]');

      if (selectedOption.value) {
        hargaInput.value = selectedOption.getAttribute('data-harga');
        deskripsiInput.value = selectedOption.getAttribute('data-deskripsi');
        waktuInput.value = selectedOption.getAttribute('data-waktu');
      } else {
        hargaInput.value = '';
        deskripsiInput.value = '';
        waktuInput.value = '';
      }
    }
  </script>

  <script src="<?php echo e(url('')); ?>/template/assets/js/core/popper.min.js"></script>
  <script src="<?php echo e(url('')); ?>/template/assets/js/core/bootstrap.min.js"></script>
  <script src="<?php echo e(url('')); ?>/template/assets/js/plugins/perfect-scrollbar.min.js"></script>
  <script src="<?php echo e(url('')); ?>/template/assets/js/plugins/smooth-scrollbar.min.js"></script>
  <script src="<?php echo e(url('')); ?>/template/assets/js/plugins/chartjs.min.js"></script>
  <script src="<?php echo e(url('')); ?>/template/assets/js/argon-dashboard.min.js?v=2.0.4"></script>
</body>

</html>
<?php /**PATH C:\program saya\CoffeShop\resources\views/Order/create.blade.php ENDPATH**/ ?>