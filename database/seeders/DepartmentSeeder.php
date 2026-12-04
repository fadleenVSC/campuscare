<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $departments = [
            ['name' => 'IT & Network Services', 'email' => 'it-support@campuscare.edu', 'slas_hours' => 24],
            ['name' => 'Electrical & Mechanical', 'email' => 'electrical@campuscare.edu', 'slas_hours' => 24],
            ['name' => 'Plumbing & Sanitation', 'email' => 'plumbing@campuscare.edu', 'slas_hours' => 24],
            ['name' => 'Housekeeping & Grounds', 'email' => 'cleaning@campuscare.edu', 'slas_hours' => 48],
            ['name' => 'General Facilities & Safety', 'email' => 'facilities@campuscare.edu', 'slas_hours' => 48],
        ];

        foreach ($departments as $dept) {
            Department::firstOrCreate(['name' => $dept['name']], $dept);
        }
    }
}