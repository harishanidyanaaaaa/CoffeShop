<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="{{ url('') }}/template/assets/img/apple-icon.png">
  <link rel="icon" type="image/png" href="{{ url('') }}/template/assets/img/favicon.png">
  <title>Create</title>
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
  <link href="{{ url('') }}/template/assets/css/nucleo-icons.css" rel="stylesheet" />
  <link href="{{ url('') }}/template/assets/css/nucleo-svg.css" rel="stylesheet" />
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <link id="pagestyle" href="{{ url('') }}/template/assets/css/argon-dashboard.css?v=2.0.4" rel="stylesheet" />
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
              @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif
                <h1>Pesanan Anda</h1>
                <form role="form" method="POST" enctype="multipart/form-data" action="{{ route('order.store') }}">
                  @csrf
                  <div class="mb-3">
                    Nama Anda: {{ $auth->name }}
                    <input type="number" class="form-control form-control-lg" value="{{ $auth->id }}" name="id_user" readonly hidden>
                  </div>
                  @foreach ($menus as $menu)
                  <div>
                    <label for="">Nama Menu {{ $menu->nama_menu }}</label>
                    <input type="number" id="" value="{{ $menu->id }}" name="id_menu[]" class="form-control" readonly hidden>
                  </div>
                  <div>
                    <label for="">Deskripsi</label>
                    <input type="text" id="" value="{{ $menu->deskripsi }}" class="form-control" readonly>
                  </div>
                  <div>
                    <label for="">Harga</label>
                    <input type="number" id="harga_{{ $loop->index }}" value="{{ $menu->harga }}" class="form-control" readonly>
                  </div>
                  <div>
                    <label for="">Waktu Proses</label>
                    <input type="number" id="" value="{{ $menu->waktu_proses }}" class="form-control" readonly>
                  </div>
                  <div>
                    <label for="">Jumlah Pesanan</label>
                    <input type="number" id="jumlah_{{ $loop->index }}" placeholder="Jumlah Pesanan" name="jumlah[]" class="form-control" oninput="calculateTotal({{ $loop->index }})">
                  </div>
                  <div>
                    <label for="">Total Harga</label>
                    <input type="number" id="total_harga_{{ $loop->index }}" placeholder="Total Harga" name="total_harga[]" class="form-control" readonly>
                  </div>
                  @endforeach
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

                <a href="{{ route('Home') }}" class="btn btn-secondary">Kembali</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

  <script src="{{ url('') }}/template/assets/js/core/popper.min.js"></script>
  <script src="{{ url('') }}/template/assets/js/core/bootstrap.min.js"></script>
  <script src="{{ url('') }}/template/assets/js/plugins/perfect-scrollbar.min.js"></script>
  <script src="{{ url('') }}/template/assets/js/plugins/smooth-scrollbar.min.js"></script>
  <script src="{{ url('') }}/template/assets/js/plugins/chartjs.min.js"></script>
  <script src="{{ url('') }}/template/assets/js/argon-dashboard.min.js?v=2.0.4"></script>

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

      @foreach ($menus as $menu)
        var total_harga = parseFloat(document.getElementById('total_harga_{{ $loop->index }}').value) || 0;
        totalBayar += total_harga;
      @endforeach

      document.getElementById('total_bayar').value = totalBayar;
    }
  </script>
</body>

</html>
