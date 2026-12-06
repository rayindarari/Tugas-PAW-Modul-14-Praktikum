<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            'name' => 'Rayindarari Damba',
            'email' => 'rayindarari@gmail.com',
            'password' => bcrypt('damba123'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
