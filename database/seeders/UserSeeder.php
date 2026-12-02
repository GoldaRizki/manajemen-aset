<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //

        User::create([
        'name' => 'Yanto',
        'is_admin' => true,
        'sandi' => bcrypt('12345'),
        ]);
    }
}
