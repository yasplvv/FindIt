<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Initial Admin Account (credentials documented in README.md)
        User::updateOrCreate(
            ['email' => 'admin@findit.sch.id'],
            [
                'name' => 'FindIt School Admin',
                'student_id' => null,
                'password' => Hash::make('AdminFindIt2026!'),
                'role' => User::ROLE_ADMIN,
                'class_name' => null,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $students = [
            [
                'name' => 'Alya Putri Pratama',
                'student_id' => '20260101',
                'email' => 'alya.pratama@student.sch.id',
                'class_name' => '11-IPA-1',
            ],
            [
                'name' => 'Bima Sakti Nugroho',
                'student_id' => '20260102',
                'email' => 'bima.nugroho@student.sch.id',
                'class_name' => '11-IPA-2',
            ],
            [
                'name' => 'Citra Dewi Lestari',
                'student_id' => '20260103',
                'email' => 'citra.lestari@student.sch.id',
                'class_name' => '10-A',
            ],
            [
                'name' => 'Dimas Aditya Saputra',
                'student_id' => '20260104',
                'email' => 'dimas.saputra@student.sch.id',
                'class_name' => '12-IPS-1',
            ],
            [
                'name' => 'Elena Maharani Wijaya',
                'student_id' => '20260105',
                'email' => 'elena.wijaya@student.sch.id',
                'class_name' => '10-B',
            ],
            [
                'name' => 'Farhan Rizky Maulana',
                'student_id' => '20260106',
                'email' => 'farhan.maulana@student.sch.id',
                'class_name' => '12-IPA-1',
            ],
        ];

        foreach ($students as $student) {
            User::updateOrCreate(
                ['email' => $student['email']],
                [
                    'name' => $student['name'],
                    'student_id' => $student['student_id'],
                    'password' => Hash::make('StudentFindIt2026!'),
                    'role' => User::ROLE_STUDENT,
                    'class_name' => $student['class_name'],
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
