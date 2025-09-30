<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class kategori extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        

        DB::table('kategori')->insert([
            'nama_kategori' => 'Makanan',
            'deskripsi' => 'Kategori Makanan',
        ]);

        DB::table('kategori')->insert([
            'nama_kategori' => 'Minuman',
            'deskripsi' => 'Kategori Minuman',
        ]);

        DB::table('kategori')->insert([
            'nama_kategori' => 'Cemilan',
            'deskripsi' => 'Kategori Cemilan',
        ]);
    }
}
