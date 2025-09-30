<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class order extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        

        DB::table('order')->insert([
            'id_menu' => 1,
            'id_user' => 1,
            'jumlah' => 1,
            'total_harga' => 15000,
            'status' => 'proses',
        ]);
    }
}
