<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'email' => 'student@university.edu',
                'name' => 'Juan Dela Cruz',
                'student_id' => '2021-00123',
                'role' => 'student',
                'password' => Hash::make('password123')
            ],
            [
                'email' => 'mark@university.edu',
                'name' => 'Marky Mark',
                'student_id' => '2021-00456',
                'role' => 'student',
                'password' => Hash::make('password123')
            ],
            [
                'email' => 'pedro@university.edu',
                'name' => 'Pedro Reyes',
                'student_id' => '2021-00789',
                'role' => 'student',
                'password' => Hash::make('password123')
            ],
            [
                'email' => 'mike@university.edu',
                'name' => 'Prof. mike hawk',
                'student_id' => null,
                'role' => 'faculty',
                'password' => Hash::make('faculty@2025')
            ],
            [
                'email' => 'admin@university.edu',
                'name' => 'Admin User',
                'student_id' => null,
                'role' => 'admin',
                'password' => Hash::make('admin@2025')
            ]
        ];

        foreach ($users as $userData) {
            User::firstOrCreate(
                ['email' => $userData['email']],
                $userData
            );
        }
    }
}