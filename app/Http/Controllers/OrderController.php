<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\Menu;
use App\Models\Order;
use App\Models\Process;
use App\Models\Queue;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    
    public function index()
    {
        $auth = auth()->user();
        $order = Order::all();
        $processes = Process::all();
        $queues = Queue::all();

        if ($auth?->id !== null && $auth?->role !== 1) {
            $order = $order->filter(function ($item) use ($auth) {
                return $item->id_user === $auth->id;
            });
        }

        // Kelompokkan berdasarkan created_at
        $orderGrouped = $order->groupBy(function ($item) {
            // Pastikan created_at tidak null sebelum memanggil format
            return $item->created_at ? $item->created_at->format('Y-m-d H:i:s') : 'unknown'; // Atau nilai default lain
        });

        return view('Order.index', ['orderGrouped' => $orderGrouped, 'auth' => $auth, 'processes' => $processes, 'queues' => $queues]);
    }
   
    public function create(Request $request)
    {
        $user = User::all();
        $auth = auth()->user();

        if (auth()->user()?->id !== null && $auth?->role !== 1) {
            $user = $user->filter(function ($item) {
                return $item->id === auth()->user()->id;
            });
        }
        $menuIds = $request->input('menu_check', []);
        $menus = Menu::whereIn('id', $menuIds)->get();

        return view('order.create',['auth'=>$auth], compact('menus'));
    }
    public function showTransaksi($createdAt)
    {
        // Mengubah format tanggal dari string ke format yang bisa dipahami
        $date = \Carbon\Carbon::parse($createdAt)->format('Y-m-d');

        // Mengambil semua order berdasarkan tanggal
        $orders = Order::whereDate('created_at', $date)->get();

        return view('Order.transaksi', compact('orders', 'createdAt'));
    }
   
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'id_user' => 'required|exists:users,id',
            'jumlah.*' => 'required|integer',
            'id_menu.*' => 'required|exists:menu,id',
            'total_harga.*' => 'required|numeric',
            'total_bayar' => 'required|numeric',
            'status' => 'required|string',
            'level_antrian' => 'required|in:1,2' // Validasi untuk level_antrian
        ]);

        try {
            // Simpan data ke database
            foreach ($request->jumlah as $index => $jumlah) {
                $detail = new Order();
                $detail->id_user = $request->id_user;
                $detail->id_menu = $request->id_menu[$index];
                $detail->jumlah = $jumlah;
                $detail->total_harga = $request->total_harga[$index];
                $detail->total_bayar = $request->total_bayar;
                $detail->status = 'Dalam Proses';
                $detail->level_antrian = $request->level_antrian;
                $detail->save();

                // Tambahkan ke antrian
                Queue::create([
                    'order_id' => $detail->id,
                    'level' => 1, // Level awal
                    'priority' => 1 // Prioritas awal
                ]);
            }

            return redirect()->route('Order-Index')->with('success', 'Pesanan berhasil dibuat.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menambahkan pesanan: ' . $e->getMessage());
        }
    }
    public function processQueue()
    {
        $queues = Queue::orderBy('level')->get(); // Ambil semua antrian berdasarkan level

        foreach ($queues as $queue) {
            $order = Order::find($queue->order_id);

            if ($order) {
                // Simulasi waktu eksekusi
                $execution_time = $queue->priority; // Gunakan prioritas sebagai waktu eksekusi
            

                // Simulasi proses
                sleep($execution_time); // Tunggu sesuai waktu eksekusi

                // Update status order
                $order->status = 'Selesai';
                $order->save();

                // Update level dan priority
                if ($queue->level < 3) {
                    $queue->level++;
                    $queue->priority += 2; // Meningkatkan prioritas
                }
                $queue->save();
            }
        }

        return redirect()->back()->with('success', 'Antrian diproses.');
    }
    public function destroy($id)
    {

        $o = Order::findOrFail($id);
        $o->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus');
    }
    public function process($id)
    {
        // Temukan order berdasarkan ID
        $order = Order::findOrFail($id);

        // Ubah status menjadi 'Diproses'
        $order->status = 'Diproses';
        $order->save();

        // Kembali ke halaman sebelumnya dengan pesan sukses
        return redirect()->back()->with('success', 'Status order berhasil diubah menjadi Diproses.');
    }
    public function selesai($id)
    {
        // Temukan order berdasarkan ID
        $order = Order::findOrFail($id);

        // Ubah status menjadi 'Diproses'
        $order->status = 'Selesai';
        $order->save();

        // Kembali ke halaman sebelumnya dengan pesan sukses
        return redirect()->back()->with('success', 'Status order berhasil diubah menjadi Selesai.');
    }
}
