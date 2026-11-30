<?php

namespace Database\Seeders;

use App\Models\Pendanaan;
use Illuminate\Database\Seeder;

class PendanaanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //

        Pendanaan::create([
            'sumber_pendanaan' => 'APBN',
            'singkatan_pendanaan' => 'APBN'
        ]);
    }
}
