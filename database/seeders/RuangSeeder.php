<?php

namespace Database\Seeders;

use App\Models\Ruang;
use Illuminate\Database\Seeder;

class RuangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        Ruang::create([
            'nama_ruang' => 'Ruang H1',
            'singkatan_ruang' => 'H1'
        ]);
    }
}
