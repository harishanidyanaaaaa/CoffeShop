<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\Order;
use Illuminate\Http\Request;

class AntrianController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Ambil antrian dan urutkan berdasarkan level
        $antrian = Antrian::all();

        return view('Antrian.index', compact('antrian'));
    }

    public function processQueue()
    {
        // Ambil semua antrian dan urutkan berdasarkan level_antrian
        $antrian = Antrian::orderBy('level_antrian')->get();

        foreach ($antrian as $item) {
            // Hitung waktu pelayanan berdasarkan prioritas
            $serviceTime = $this->calculateServiceTime($item->prioritas);

            // Simulasi waktu pelayanan
            sleep($serviceTime); // Simulasi waktu layanan
            $item->waktu_layanan = now(); // Atur waktu layanan
            $item->service_time = $serviceTime; // Simpan waktu layanan
            $item->save(); // Simpan perubahan waktu layanan

            // Update status di tabel Order
            $order = Order::find($item->id_order);
            if ($order) {
                $order->status = 'Selesai'; // Atur status di tabel Order
                $order->save(); // Simpan perubahan status
            }

            // Pindahkan ke level antrian berikutnya jika tidak selesai
            if ($serviceTime > 2) { // Misalnya, jika waktu layanan lebih dari 2 detik
                $item->level_antrian += 1; // Tingkatkan level antrian
                $item->save(); // Simpan perubahan level antrian
            }
        }

        return redirect()->route('Antrian-Index')->with('success', 'Antrian berhasil diproses.');
    }

    // Fungsi untuk menghitung waktu pelayanan berdasarkan prioritas
    private function calculateServiceTime($prioritas)
    {
        switch ($prioritas) {
            case 1: // Prioritas tinggi
                return 1; // Waktu layanan untuk prioritas tinggi
            case 2: // Prioritas sedang
                return 2; // Waktu layanan untuk prioritas sedang
            case 3: // Prioritas rendah
                return 3; // Waktu layanan untuk prioritas rendah
            default:
                return 2; // Waktu default
        }
    }




    // public function processQueue()
    // {
    //     // Ambil semua antrian dan urutkan berdasarkan level
    //     $antrian = Antrian::orderBy('level_antrian')->get();

    //     foreach ($antrian as $item) {
    //         // Proses item
    //         $item->status = 'sedang diproses';
    //         $item->waktu_pelayanan = now();
    //         $item->save();

    //         // Simulasi pemrosesan
    //         sleep(1); // Simulasi waktu proses

    //         // Update status setelah pemrosesan
    //         $item->status = 'selesai';
    //         $item->order->status = 'selesai'; // Update status di tabel orders
    //         $item->order->save();
    //         $item->save();

    //         // Pindah ke level antrian berikutnya jika perlu
    //         if ($item->level_antrian < 3) {
    //             $item->level_antrian++;
    //             $item->save();
    //         }
    //     }

    //     return redirect()->route('Antrian-Index')->with('success', 'Antrian berhasil diproses!');
    // }
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
