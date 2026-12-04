<?php

namespace Database\Seeders;

use App\Models\Department;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $itDept = Department::where('name', 'IT & Network Services')->first();

        User::firstOrCreate(
            ['email' => 'admin@campuscare.edu'],
            [
                'name' => 'Campus Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'status' => 'active',
            ]
        );

        User::firstOrCreate(
            ['email' => 'staff@campuscare.edu'],
            [
                'name' => 'Maintenance Technician',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'department_id' => $itDept?->id,
                'phone' => '012-3456789',
                'status' => 'active',
            ]
        );

        User::firstOrCreate(
            ['email' => 'student@campuscare.edu'],
            [
                'name' => 'Student Reporter',
                'password' => Hash::make('password'),
                'role' => 'student',
                'phone' => '019-8765432',
                'status' => 'active',
            ]
        );
    }
}