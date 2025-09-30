<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Antrian;

class MLFQMiddleware
{
    public function handle($request, Closure $next)
    {
        // Ambil semua antrian yang ada
        $antrian = Antrian::orderBy('prioritas')->get();

        // Proses antrian
        foreach ($antrian as $atr) {
            // Logika untuk memproses antrian berdasarkan level dan prioritas
            // Misalnya, jika waktu layanan sudah habis, naikkan prioritas
            if ($atr->waktu_layanan < now()) {
                $atr->prioritas = max(1, $atr->prioritas - 1);
                $atr->save();
            }

            // Proses order sesuai prioritas
            // Tambahkan logika pemrosesan di sini
        }

        return $next($request);
    }
}
