<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;
use Illuminate\Support\Facades\Hash;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        Employee::create([
            'employee_id' => 'admin1',
            'first_name' => 'Marc Rassel',
            'last_name' => 'De Las Alas',
            'email' => 'marc@example.com',
            'password' => Hash::make('123456789'),
            'department' => 'IT',
            'position' => 'Programmer',
        ]);
    }
}