<?php

namespace Database\Seeders;

use Database\Seeders\KategoriSeeder;
use Database\Seeders\PendanaanSeeder;
use Database\Seeders\RuangSeeder;
use Illuminate\Database\Seeder;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();
        $this->call([
            RuangSeeder::class,
            KategoriSeeder::class,
            PendanaanSeeder::class,
            UnitSeeder::class
        ]);
    }
}
