<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Position;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('employees')->insert([
            [
                'firstname' => 'Rayindarari',
                'lastname' => 'Damba Bijaksana',
                'email' => 'rayindarari.damba@gmail.com',
                'age' => 20,
                'position_id' => 1,
            ],
            [
                'firstname' => 'Nadia',
                'lastname' => 'Pratiwi',
                'email' => 'nadia.pratiwi@gmail.com',
                'age' => 23,
                'position_id' => 2,
            ],
            [
                'firstname' => 'Bagus',
                'lastname' => 'Setiawan',
                'email' => 'bagus.setiawan@gmail.com',
                'age' => 25,
                'position_id' => 3,
            ],
        ]);

        Employee::factory()
            ->count(10)
            ->recycle(Position::all())
            ->create();
    }
}
