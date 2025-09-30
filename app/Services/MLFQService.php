<?php

namespace App\Services;

use App\Models\Queue;
use App\Models\Process;
use Illuminate\Contracts\Queue\Queue as ContractsQueueQueue;
use Illuminate\Queue\Queue as QueueQueue;
use Illuminate\Support\Facades\Queue as FacadesQueue;

class MLFQService
{
    protected $quantum = [10, 20, 30]; // Waktu kuota untuk setiap antrian

    public function schedule()
    {
        $queues = FacadesQueue::orderBy('priority')->get();

        foreach ($queues as $queue) {
            $processes = $queue->processes()->where('remaining_time', '>', 0)->get();

            foreach ($processes as $process) {
                $this->executeProcess($process, $queue->priority);
            }
        }
    }

    protected function executeProcess($process, $priority)
    {
        $timeSlice = $this->quantum[$priority];
        $executionTime = min($process->remaining_time, $timeSlice);

        // Simulasi eksekusi
        sleep($executionTime);

        // Update sisa waktu
        $process->remaining_time -= $executionTime;
        $process->save();

        // Jika proses belum selesai, pindahkan ke antrian dengan prioritas lebih rendah
        if ($process->remaining_time > 0 && $priority < count($this->quantum) - 1) {
            $process->queue_id = $priority + 1; // Pindah ke antrian berikutnya
            $process->save();
        }
    }
}
