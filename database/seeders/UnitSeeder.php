<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //

        Unit::create([
            'nama_unit' => 'Kompeten.id',
            'singkatan_unit' => 'kptn',
            'gambar_unit' => 'wodaodwmaowamd'
        ]);
    }
}
