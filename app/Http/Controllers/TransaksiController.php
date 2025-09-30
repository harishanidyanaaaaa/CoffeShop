<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Ambil pengguna yang sedang login
        $user = auth()->user();

        // Cek role_id
        if ($user->role_id == 1) {
            // Jika role_id adalah 1, ambil semua data transaksi
            $transaksis = Transaksi::all();
        } else {
            // Jika role_id selain 1, ambil data transaksi milik pengguna yang sedang login
            $transaksis = Transaksi::whereHas('order', function ($query) use ($user) {
                $query->where('id_user', $user->id);
            })->get();
        }

        return view('Transaksi.index', compact('transaksis'));
    }
    public function detail($createdAt)
    {
        // Format tanggal dan waktu
        $dateTime = Carbon::parse($createdAt);

        // Ambil data berdasarkan tanggal dan waktu
        $orders = Order::where('created_at', '>=', $dateTime->copy()->startOfMinute())
            ->where('created_at', '<=', $dateTime->copy()->endOfMinute())
            ->get();

        return view('Transaksi.show', compact('orders', 'createdAt'));
    }
    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
public function store(Request $request)
{
    // Validasi input
    $request->validate([
        'id_order.*' => 'required|integer|exists:order,id', // Pastikan ID order valid
        'tgl_transaksi' => 'required|date',
        'bayar' => 'required|numeric|min:0',
        'status' => 'required|string',
            'bukti_transaksi' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048', // Validasi untuk bukti bayar
    ]);

    try {
        // Loop melalui setiap id_order dan simpan ke database
        foreach ($request->id_order as $id_order) {
            // Simpan file bukti bayar
            $imageName = time() . '.' . $request->file('bukti_transaksi')->getClientOriginalExtension();
            $request->file('bukti_transaksi')->move(public_path('gambar'), $imageName); // Pindahkan file ke folder yang sesuai
            
            // Buat transaksi baru
            Transaksi::create([
                'id_order' => $id_order,
                'tgl_transaksi' => Carbon::parse($request->tgl_transaksi),
                'bayar' => $request->bayar,
                'status' => $request->status,
                'bukti_transaksi' => 'gambar/' . $imageName, // Simpan path file
            ]);
        }

        // Redirect dengan pesan sukses
        return redirect()->route('Transaksi-Index')->with('success', 'Transaksi berhasil disimpan');
    } catch (\Exception $e) {
        return redirect()->route('Transaksi-Index')->with('error', 'Gagal menyimpan transaksi: ' . $e->getMessage())->withInput();
    }
}
    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
 
    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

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
