<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $menu = Menu::all();
        $kategori = Kategori::all();
        return view('Menu.index', compact('menu', 'kategori'));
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
        //

        $request->validate([
            'nama_menu' => 'required|string',
            'id_kategori' => 'required|integer',
            'harga' => 'required|integer',
            'deskripsi' => 'required|string',
            'waktu_proses' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            $menu = new Menu();
            $menu->nama_menu = $request->nama_menu;
            $menu->id_kategori = $request->id_kategori;
            $menu->harga = $request->harga;
            $menu->deskripsi = $request->deskripsi;
            $menu->waktu_proses = $request->waktu_proses;

           

            if ($request->hasFile('gambar')) {
                $imageName = time() . '.' . $request->file('gambar')->getClientOriginalExtension();
                $request->file('gambar')->move(public_path('gambar'), $imageName);
                $menu->gambar = $imageName;
            }

            $menu->save();

            return redirect()->route('Menu-Index')->with('success', 'Menu berhasil diupload');
        } catch (\Exception $e) {
            return redirect()->route('Menu-Index')->with('error', 'Gagal menambahkan data: ' . $e->getMessage())->withInput();
        }
        
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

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

        $request->validate([
            'nama_menu' => 'required|string',
            'id_kategori' => 'required|integer',
            'harga' => 'required|integer',
            'deskripsi' => 'required|string',
            'waktu_proses' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        try {
            $menu = Menu::findOrFail($id);
            $menu->nama_menu = $request->nama_menu;
            $menu->id_kategori = $request->id_kategori;
            $menu->harga = $request->harga;
            $menu->deskripsi = $request->deskripsi;
            $menu->waktu_proses = $request->waktu_proses;

            if ($request->hasFile('gambar')) {
                $imageName = time() . '.' . $request->file('gambar')->getClientOriginalExtension();
                $request->file('gambar')->move(public_path('gambar'), $imageName);
                $menu->gambar = $imageName;
            }

            $menu->save();

            return redirect()->route('Menu-Index')->with('success', 'Menu berhasil diupload');
        } catch (\Exception $e) {
            return redirect()->route('User-Index')->with('error', 'Gagal menambahkan data: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

        $mn = Menu::findOrFail($id);
        $mn->delete();

        return redirect()->back()->with('success', 'Data berhasil dihapus');
    }
}
