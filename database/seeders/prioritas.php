<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class prioritas extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //

        DB::table('prioritas')->insert([
            'nama_prioritas' => 'Vip',
            'waktu_tunggu' => 5,
            'waktu_proses' => 10,
        ]);
    }
}
