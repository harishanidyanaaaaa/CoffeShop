  <h1>Pesanan Tanggal: {{ $createdAt }}</h1>
    @if ($orders->isEmpty())
        <p>Tidak ada pesanan untuk tanggal ini.</p>
    @else
        <table class='table mb-0'>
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
                @foreach ($orders as $index => $o)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $o->menu->nama_menu }}</td>
                        <td>{{ $o->user->name }}</td>
                        <td>{{ $o->jumlah }}</td>
                        <td>{{ number_format($o->total_harga, 2) }}</td>
                        <td>{{ number_format($o->total_bayar, 2) }}</td>
                        <td>{{ $o->status }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif