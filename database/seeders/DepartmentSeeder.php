<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            'IT',
            'Human Resources',
            'Finance',
            'Accounting',
            'Marketing',
            'Sales',
            'Operations',
            'Customer Service',
        ];

        foreach ($departments as $department) {
            Department::create([
                'department_name' => $department,
            ]);
        }
    }
}