  <!DOCTYPE html>
  <html lang="en">

  <head>
      <meta charset="utf-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
      <link rel="apple-touch-icon" sizes="76x76" href="{{ url('') }}/template/assets/img/apple-icon.png">
      <link rel="icon" type="image/png" href="{{ url('') }}/template/assets/img/favicon.png">
      <title>
          Data Antrian
      </title>
      <!--     Fonts and icons     -->
      <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
      <!-- Nucleo Icons -->
      <link href="{{ url('') }}/template/assets/css/nucleo-icons.css" rel="stylesheet" />
      <link href="{{ url('') }}/template/assets/css/nucleo-svg.css" rel="stylesheet" />
      <!-- Font Awesome Icons -->
      <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
      <link href="{{ url('') }}/template/assets/css/nucleo-svg.css" rel="stylesheet" />
      <!-- CSS Files -->
      <link id="pagestyle" href="{{ url('') }}/template/assets/css/argon-dashboard.css?v=2.0.4"
          rel="stylesheet" />
  </head>

  <body class="g-sidenav-show   bg-gray-100">
      <div class="min-height-300 bg-primary position-absolute w-100"></div>
      @include('Layout.head')
      <main class="main-content position-relative border-radius-lg ">
          <!-- Navbar -->
          @include('Layout.navbar')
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

                                              @if ($message = Session::get('success'))
                                                  <div class="alert alert-success">
                                                      <p>{{ $message }}</p>
                                                  </div>
                                              @endif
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
        @foreach ($antrian as $item)
            <tr>
                <td><center>{{ $item->order->id }}</center></td>
                <td><center>{{ $item->order->menu->name }}</center></td>
                <td><center>{{ $item->order->jumlah }}</center></td>
                <td><center>{{ $item->order->total_harga }}</center></td>
                <td><center>{{ $item->order->status }}</center></td>
                <td><center>{{ $item->level_antrian }}</center></td>
                <td><center>{{ $item->prioritas }}</center></td>
                <td><center>{{ $item->waktu_datang }}</center></td>
                <td><center>{{ $item->waktu_layanan }}</center></td>
                <td><center>{{ $item->service_time }}</center></td>
            </tr>
        @endforeach
    </tbody>
</table>
<form action="{{ url('/process-queue') }}" method="POST">
    @csrf
    <button type="submit">Proses Antrian</button>
</form>
                                            
                                          </div>
                                      </div>
                                  </div>
                              </div>
                          </div>
                      </div>

                  </div>
                  @include('Layout.footer')
              </div>
      </main>

      </div>
      <!--   Core JS Files   -->
      <script src="{{ url('') }}/template/assets/js/core/popper.min.js"></script>
      <script src="{{ url('') }}/template/assets/js/core/bootstrap.min.js"></script>
      <script src="{{ url('') }}/template/assets/js/plugins/perfect-scrollbar.min.js"></script>
      <script src="{{ url('') }}/template/assets/js/plugins/smooth-scrollbar.min.js"></script>
      <script src="{{ url('') }}/template/assets/js/plugins/chartjs.min.js"></script>

      <!-- Github buttons -->
      <script async defer src="https://buttons.github.io/buttons.js"></script>
      <!-- Control Center for Soft Dashboard: parallax effects, scripts for the example pages etc -->
      <script src="{{ url('') }}/template/assets/js/argon-dashboard.min.js?v=2.0.4"></script>
  </body>

  </html>
