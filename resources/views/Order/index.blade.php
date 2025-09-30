<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ url('') }}/template/assets/img/apple-icon.png">
    <link rel="icon" type="image/png" href="{{ url('') }}/template/assets/img/favicon.png">
    <title>
        Data Order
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
    <link id="pagestyle" href="{{ url('') }}/template/assets/css/argon-dashboard.css?v=2.0.4" rel="stylesheet" />
</head>

<body class="g-sidenav-show   bg-gray-100">
    <div class="min-height-300 bg-primary position-absolute w-100"></div>
    @include('Layout.head')
    <main class="main-content position-relative border-radius-lg ">
        <!-- Navbar -->
        @include('Layout.navbar')
        <!-- End Navbar -->
        <div class="container-fluid">
         @if (Auth::user()->role_id == 1)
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
                                            <form action="{{ route('process.queue') }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-primary">Proses Antrian</button>
                                            </form>
                                            @if (session('success'))
                                                <div class="alert alert-success">
                                                    {{ session('success') }}
                                                </div>
                                            @endif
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
                                                    @foreach ($queues as $index => $q)
                                                        <tr>
                                                            <td>{{ $index + 1 }}</td>
                                                            <td>{{ $q->order->user->name }}</td>
                                                            <td>{{ $q->order->menu->nama_menu }}</td>
                                                            <td>{{ $q->order->jumlah }}</td>
                                                            <td>
                                                                @if ($q->order->level_antrian == 1)
                                                                    Dine in
                                                                @elseif ($q->order->level_antrian == 2)
                                                                    Take away
                                                                @else
                                                                    N/A
                                                                @endif
                                                            </td>
                                                            <td>{{ $q->level }}</td>
                                                            <td>{{ $q->priority }} detik</td>
                                                            <td>{{ $q->level }}</td>
                                                            <td>{{ $q->priority }}</td>
                                                        </tr>
                                                    @endforeach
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
             
         @endif

            <br>

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">

                    <div class="d-flex ">
                        <i data-feather="download"></i>
                    </div>

                </div>
                <div class="card-body px-0 pb-0">
                    <div class="table-responsive">

                        @if (session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif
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
                                @php($counter = 1)

                                @foreach ($orderGrouped as $createdAt => $orders)
                                    <tr>
                                        <td colspan="8" class="font-weight-bold">Tanggal: {{ $createdAt }}</td>
                                    </tr>

                                    @foreach ($orders as $o)
                                        <tr>
                                            <td>{{ $counter }}</td>
                                            <td>{{ $o->menu->nama_menu }}</td>
                                            <td>{{ $o->user->name }}</td>
                                            <td>{{ $o->jumlah }}</td>
                                            <td>{{ number_format($o->total_harga, 2) }}</td>
                                            <td>{{ number_format($o->total_bayar, 2) }}</td>
                                            <td>{{ $o->status }}</td>
                                            <td>
                                                <!-- Hanya tampilkan tombol Detail Transaksi sekali per grup -->
                                                @if ($loop->first)
                                                    <a href="{{ route('transaksi.detail', ['createdAt' => $createdAt]) }}"
                                                        class="btn btn-info">
                                                        Detail Transaksi
                                                    </a>
                                                @endif

                                                <a href="{{ route('Order-Delete', $o->id) }}"
                                                    class="btn btn-danger delete-btn"
                                                    onclick="event.preventDefault();
                           if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                               document.getElementById('delete-form-{{ $o->id }}').submit();
                           }">
                                                    Hapus
                                                </a>

                                                <form id="delete-form-{{ $o->id }}"
                                                    action="{{ route('Order-Delete', $o->id) }}" method="POST"
                                                    style="display: none;">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                                

                                            </td>
                                        </tr>
                                        @php($counter++)
                                    @endforeach
                                @endforeach
                            </tbody>
                        </table>


                    </div>
                </div>
            </div>
            @include('Layout.footer')
        </div>
    </main>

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
