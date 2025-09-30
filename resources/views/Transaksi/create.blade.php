<div class="container">
    <h1>Transaksi Baru untuk Tanggal: {{ $createdAt }}</h1>
    
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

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
            @foreach($orders as $index => $order)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $order->menu->nama_menu }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td>{{ $order->jumlah }}</td>
                    <td>{{ number_format($order->total_harga, 2) }}</td>
                    <td>{{ number_format($order->total_bayar, 2) }}</td>
                    <td>{{ $order->status }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>