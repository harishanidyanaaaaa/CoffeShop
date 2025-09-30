<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class menu extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        
        DB::table('menu')->insert([
            'nama_menu' => 'Nasi Goreng',
            'id_kategori' => 1,
            'harga' => 15000,
            'deskripsi' => 'Nasi Goreng Spesial',
            'waktu_proses' => 5,
            'gambar' => 'nasi_goreng.jpg',
        ]);
        DB::table('menu')->insert([
            'nama_menu' => 'Mie Goreng',
            'id_kategori' => 1,
            'harga' => 15000,
            'deskripsi' => 'Mie Goreng Spesial',
            'waktu_proses' => 5,
            'gambar' => 'mie_goreng.jpg',
        ]);
        DB::table('menu')->insert([
            'nama_menu' => 'Ayam Goreng',
            'id_kategori' => 1,
            'harga' => 15000,
            'deskripsi' => 'Ayam Goreng Spesial',
            'waktu_proses' => 5,
            'gambar' => 'ayam_goreng.jpg',
        ]);

    }
}
