<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class antrians extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //

        DB::table('antrian')->insert([
          
            'id_user' => 1,
            'id_order' => 1,
            'waktu_datang' => '2024-08-02 03:34:52',
            'waktu_mulai' => '2024-08-02 03:34:52',
            'waktu_selesai' => '2024-08-02 03:34:52',
            'status' => 'proses',
        ]);
    }
}
