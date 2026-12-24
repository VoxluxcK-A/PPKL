<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            [
                'nis' => '2024001',
                'name' => 'Ahmad Rizki',
                'email' => 'ahmad.rizki@student.com',
                'phone' => '081234567893',
                'school' => 'SMK Negeri 1 Jakarta',
                'major' => 'Rekayasa Perangkat Lunak',
                'start_date' => '2024-01-15',
                'end_date' => '2024-06-15',
                'address' => 'Jakarta Selatan',
                'supervisor_id' => 2,
                'status' => 'active',
            ],
            [
                'nis' => '2024002',
                'name' => 'Siti Nurhaliza',
                'email' => 'siti.nurhaliza@student.com',
                'phone' => '081234567894',
                'school' => 'SMK Negeri 2 Jakarta',
                'major' => 'Teknik Komputer Jaringan',
                'start_date' => '2024-01-15',
                'end_date' => '2024-06-15',
                'address' => 'Jakarta Timur',
                'supervisor_id' => 2,
                'status' => 'active',
            ],
            [
                'nis' => '2024003',
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@student.com',
                'phone' => '081234567895',
                'school' => 'SMK Negeri 3 Jakarta',
                'major' => 'Multimedia',
                'start_date' => '2024-02-01',
                'end_date' => '2024-07-01',
                'address' => 'Jakarta Barat',
                'supervisor_id' => 3,
                'status' => 'active',
            ]
        ];

        foreach ($students as $studentData) {
            $student = Student::create($studentData);
            
            // Create user account for student
            User::create([
                'name' => $student->name,
                'email' => $student->email,
                'password' => Hash::make($student->nis), // Password = NIS
                'role_id' => 3, // Student role
                'phone' => $student->phone,
                'is_active' => true,
            ]);
        }
    }
}