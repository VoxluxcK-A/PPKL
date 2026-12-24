<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Task;
use App\Models\Attendance;
use App\Models\BehaviorReport;
use App\Models\TaskSubmission;
use Carbon\Carbon;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        // Create sample tasks
        $tasks = [
            [
                'title' => 'Membuat Dokumentasi API',
                'description' => 'Buatlah dokumentasi lengkap untuk API yang telah dikembangkan, termasuk endpoint, parameter, dan contoh response.',
                'assigned_by' => 2, // Admin
                'assigned_to' => 1, // Ahmad Rizki
                'due_date' => Carbon::now()->addDays(7),
                'priority' => 'high',
                'status' => 'pending',
            ],
            [
                'title' => 'Testing Aplikasi Mobile',
                'description' => 'Lakukan testing menyeluruh pada aplikasi mobile yang sedang dikembangkan. Catat semua bug yang ditemukan.',
                'assigned_by' => 2,
                'assigned_to' => 2, // Siti Nurhaliza
                'due_date' => Carbon::now()->addDays(5),
                'priority' => 'medium',
                'status' => 'in_progress',
            ],
            [
                'title' => 'Desain UI Dashboard',
                'description' => 'Buatlah desain UI untuk dashboard admin dengan menggunakan Figma atau tools desain lainnya.',
                'assigned_by' => 3, // Admin 2
                'assigned_to' => 3, // Budi Santoso
                'due_date' => Carbon::now()->addDays(10),
                'priority' => 'medium',
                'status' => 'pending',
            ],
        ];

        foreach ($tasks as $taskData) {
            Task::create($taskData);
        }

        // Create sample attendance records
        $students = [1, 2, 3];
        $statuses = ['present', 'late', 'present', 'present', 'late'];
        
        for ($i = 0; $i < 10; $i++) {
            $date = Carbon::now()->subDays($i);
            
            foreach ($students as $studentId) {
                if (rand(0, 10) > 2) { // 80% chance of attendance
                    $status = $statuses[array_rand($statuses)];
                    $checkIn = $status === 'late' ? 
                        $date->copy()->setTime(8, rand(15, 45)) : 
                        $date->copy()->setTime(7, rand(30, 59));
                    
                    Attendance::create([
                        'student_id' => $studentId,
                        'date' => $date->toDateString(),
                        'check_in' => $checkIn,
                        'check_out' => $checkIn->copy()->addHours(8),
                        'status' => $status,
                        'notes' => $status === 'late' ? 'Terlambat karena macet' : null,
                    ]);
                }
            }
        }

        // Create sample behavior reports
        $behaviorReports = [
            [
                'student_id' => 1,
                'reported_by' => 2,
                'report_date' => Carbon::now()->subDays(2),
                'behavior_type' => 'positive',
                'category' => 'Inisiatif',
                'description' => 'Ahmad menunjukkan inisiatif yang baik dalam menyelesaikan tugas tambahan tanpa diminta.',
                'rating' => 5,
                'notes' => 'Sangat proaktif dan membantu tim.',
            ],
            [
                'student_id' => 2,
                'reported_by' => 2,
                'report_date' => Carbon::now()->subDays(1),
                'behavior_type' => 'positive',
                'category' => 'Kerjasama',
                'description' => 'Siti bekerja sama dengan baik dalam tim dan membantu rekan yang kesulitan.',
                'rating' => 4,
                'notes' => 'Komunikasi yang baik dengan tim.',
            ],
            [
                'student_id' => 3,
                'reported_by' => 3,
                'report_date' => Carbon::now()->subDays(3),
                'behavior_type' => 'neutral',
                'category' => 'Kedisiplinan',
                'description' => 'Budi perlu meningkatkan kedisiplinan dalam mengikuti jadwal meeting.',
                'rating' => 3,
                'notes' => 'Perlu reminder untuk meeting.',
            ],
        ];

        foreach ($behaviorReports as $reportData) {
            BehaviorReport::create($reportData);
        }

        // Create sample task submission
        TaskSubmission::create([
            'task_id' => 2, // Testing task
            'student_id' => 2, // Siti
            'submission_text' => 'Saya telah melakukan testing pada aplikasi mobile dan menemukan beberapa bug minor pada fitur login dan navigasi. Semua bug telah didokumentasikan dengan screenshot.',
            'submitted_at' => Carbon::now()->subHours(2),
            'status' => 'submitted',
        ]);
    }
}