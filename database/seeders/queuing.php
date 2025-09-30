<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class queuing extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //

        DB::table('multi_level_feedback_queueing')->insert([
            'id_user' => 1,
            'id_antrian' => 1,
            'prioritas' => 1,
        ]);

    }
}
