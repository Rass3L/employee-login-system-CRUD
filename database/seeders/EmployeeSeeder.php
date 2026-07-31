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
            'employee_id' => 'it-admin',
            'first_name' => 'IT',
            'last_name' => 'Administrator',
            'email' => 'it.admin@example.com',
            'password' => Hash::make('123456789'),
            'department' => 'IT',
            'position' => 'Programmer',
        ]);
    }
}