<div class="container">
    <h1>Antrian Proses</h1>

    {{-- Tampilkan antrian dan proses --}}
    @foreach ($queues as $queue)
        <h2>Antrian Prioritas {{ $queue->priority }}</h2>
        <table class="table">
            <thead>
                <tr>
                    <th>Nama Proses</th>
                    <th>Waktu Eksekusi</th>
                    <th>Sisa Waktu</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($queue->processes as $process)
                    <tr>
                        <td>{{ $process->name }}</td>
                        <td>{{ $process->execution_time }}</td>
                        <td>{{ $process->remaining_time }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach

    {{-- Tombol untuk menjalankan penjadwalan --}}
    <form action="{{ route('schedule') }}" method="GET">
        <button type="submit" class="btn btn-primary">Jalankan Penjadwalan</button>
    </form>
</div>