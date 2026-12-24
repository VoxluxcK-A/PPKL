<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\User;
use App\Models\Task;
use App\Models\TaskSubmission;
use App\Models\BehaviorReport;
use App\Models\Attendance;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class AdditionalDataSeeder extends Seeder
{
    public function run(): void
    {
        // Get admin users
        $admin1 = User::where('email', 'admin@pkl.com')->first();
        $admin2 = User::where('email', 'admin2@pkl.com')->first();

        // Create additional students for Admin 1 (5 students)
        $admin1Students = [
            [
                'nis' => '2024004',
                'name' => 'Dewi Sartika',
                'email' => 'dewi.sartika@student.com',
                'phone' => '081234567894',
                'school' => 'SMK Negeri 1 Jakarta',
                'major' => 'Teknik Komputer dan Jaringan',
                'start_date' => Carbon::now()->subDays(45),
                'end_date' => Carbon::now()->addDays(75),
                'address' => 'Jl. Merdeka Raya No. 123 RT 05/RW 02 Kelurahan Menteng Jakarta Pusat',
                'supervisor_id' => $admin1->id,
                'status' => 'active',
            ],
            [
                'nis' => '2024005',
                'name' => 'Rizky Pratama',
                'email' => 'rizky.pratama@student.com',
                'phone' => '081234567895',
                'school' => 'SMK Negeri 2 Bandung',
                'major' => 'Rekayasa Perangkat Lunak',
                'start_date' => Carbon::now()->subDays(30),
                'end_date' => Carbon::now()->addDays(90),
                'address' => 'Jl. Sudirman No. 456 Komplek Griya Asri Blok B12 Bandung Selatan',
                'supervisor_id' => $admin1->id,
                'status' => 'active',
            ],
            [
                'nis' => '2024006',
                'name' => 'Indira Putri',
                'email' => 'indira.putri@student.com',
                'phone' => '081234567896',
                'school' => 'SMK Swasta Harapan Bangsa',
                'major' => 'Multimedia',
                'start_date' => Carbon::now()->subDays(60),
                'end_date' => Carbon::now()->addDays(60),
                'address' => 'Jl. Pahlawan No. 789 Gang Melati RT 03/RW 01 Surabaya Timur',
                'supervisor_id' => $admin1->id,
                'status' => 'active',
            ],
            [
                'nis' => '2024007',
                'name' => 'Fajar Nugroho',
                'email' => 'fajar.nugroho@student.com',
                'phone' => '081234567897',
                'school' => 'SMK Negeri 3 Yogyakarta',
                'major' => 'Sistem Informasi',
                'start_date' => Carbon::now()->subDays(20),
                'end_date' => Carbon::now()->addDays(100),
                'address' => 'Jl. Diponegoro No. 321 Perumahan Citra Garden Blok C7 Yogyakarta',
                'supervisor_id' => $admin1->id,
                'status' => 'active',
            ],
            [
                'nis' => '2024008',
                'name' => 'Maya Sari',
                'email' => 'maya.sari@student.com',
                'phone' => '081234567898',
                'school' => 'SMK Negeri 1 Medan',
                'major' => 'Administrasi Perkantoran',
                'start_date' => Carbon::now()->subDays(75),
                'end_date' => Carbon::now()->addDays(45),
                'address' => 'Jl. Gatot Subroto No. 654 Komplek Villa Indah RT 07/RW 03 Medan Barat',
                'supervisor_id' => $admin1->id,
                'status' => 'active',
            ],
        ];

        // Create additional students for Admin 2 (5 students)
        $admin2Students = [
            [
                'nis' => '2024009',
                'name' => 'Andi Wijaya',
                'email' => 'andi.wijaya@student.com',
                'phone' => '081234567899',
                'school' => 'SMK Negeri 1 Makassar',
                'major' => 'Teknik Elektronika',
                'start_date' => Carbon::now()->subDays(40),
                'end_date' => Carbon::now()->addDays(80),
                'address' => 'Jl. Ahmad Yani No. 987 Perumahan Bumi Tamalanrea Blok D15 Makassar',
                'supervisor_id' => $admin2->id,
                'status' => 'active',
            ],
            [
                'nis' => '2024010',
                'name' => 'Sinta Dewi',
                'email' => 'sinta.dewi@student.com',
                'phone' => '081234567800',
                'school' => 'SMK Swasta Teknologi Maju',
                'major' => 'Desain Grafis',
                'start_date' => Carbon::now()->subDays(55),
                'end_date' => Carbon::now()->addDays(65),
                'address' => 'Jl. Veteran No. 147 Gang Mawar RT 02/RW 04 Denpasar Selatan Bali',
                'supervisor_id' => $admin2->id,
                'status' => 'active',
            ],
            [
                'nis' => '2024011',
                'name' => 'Bayu Setiawan',
                'email' => 'bayu.setiawan@student.com',
                'phone' => '081234567801',
                'school' => 'SMK Negeri 2 Semarang',
                'major' => 'Teknik Mesin',
                'start_date' => Carbon::now()->subDays(25),
                'end_date' => Carbon::now()->addDays(95),
                'address' => 'Jl. Pemuda No. 258 Komplek Graha Estetika RT 06/RW 02 Semarang Tengah',
                'supervisor_id' => $admin2->id,
                'status' => 'active',
            ],
            [
                'nis' => '2024012',
                'name' => 'Lestari Wulandari',
                'email' => 'lestari.wulandari@student.com',
                'phone' => '081234567802',
                'school' => 'SMK Negeri 1 Palembang',
                'major' => 'Akuntansi',
                'start_date' => Carbon::now()->subDays(35),
                'end_date' => Carbon::now()->addDays(85),
                'address' => 'Jl. Sriwijaya No. 369 Perumahan Bukit Sejahtera Blok E8 Palembang',
                'supervisor_id' => $admin2->id,
                'status' => 'active',
            ],
            [
                'nis' => '2024013',
                'name' => 'Dimas Pratama',
                'email' => 'dimas.pratama@student.com',
                'phone' => '081234567803',
                'school' => 'SMK Swasta Nusantara',
                'major' => 'Otomotif',
                'start_date' => Carbon::now()->subDays(50),
                'end_date' => Carbon::now()->addDays(70),
                'address' => 'Jl. Kartini No. 741 Gang Anggrek RT 01/RW 05 Banjarmasin Selatan',
                'supervisor_id' => $admin2->id,
                'status' => 'active',
            ],
        ];

        // Create students and their user accounts
        $allStudents = array_merge($admin1Students, $admin2Students);
        $createdStudents = [];

        foreach ($allStudents as $studentData) {
            $student = Student::create($studentData);
            $createdStudents[] = $student;

            // Create user account for student
            User::create([
                'name' => $student->name,
                'email' => $student->email,
                'password' => Hash::make($student->nis),
                'role_id' => 3, // Student role
                'phone' => $student->phone,
                'is_active' => true,
            ]);
        }

        // Create tasks for Admin 1 (4 tasks)
        $admin1Tasks = [
            [
                'title' => 'Membuat Sistem Database Inventory',
                'description' => 'Buatlah sistem database untuk mengelola inventory barang di gudang. Sistem harus mencakup fitur CRUD (Create, Read, Update, Delete) untuk data barang, kategori, supplier, dan stock. Gunakan MySQL sebagai database dan buat interface yang user-friendly. Sertakan juga fitur pencarian dan filtering data.',
                'assigned_by' => $admin1->id,
                'assigned_to' => $createdStudents[0]->id, // Dewi Sartika
                'due_date' => Carbon::now()->addDays(14),
                'priority' => 'high',
                'status' => 'pending',
            ],
            [
                'title' => 'Analisis Keamanan Jaringan Perusahaan',
                'description' => 'Lakukan analisis keamanan terhadap infrastruktur jaringan perusahaan. Identifikasi potensi celah keamanan, buat laporan vulnerability assessment, dan berikan rekomendasi perbaikan. Gunakan tools seperti Nmap, Wireshark, atau tools security lainnya yang sesuai.',
                'assigned_by' => $admin1->id,
                'assigned_to' => $createdStudents[1]->id, // Rizky Pratama
                'due_date' => Carbon::now()->addDays(21),
                'priority' => 'high',
                'status' => 'in_progress',
            ],
            [
                'title' => 'Desain UI/UX untuk Aplikasi Mobile',
                'description' => 'Buatlah desain UI/UX untuk aplikasi mobile e-commerce. Desain harus mencakup wireframe, mockup, dan prototype interaktif. Perhatikan prinsip-prinsip user experience yang baik, accessibility, dan responsive design. Gunakan tools seperti Figma atau Adobe XD.',
                'assigned_by' => $admin1->id,
                'assigned_to' => $createdStudents[2]->id, // Indira Putri
                'due_date' => Carbon::now()->addDays(10),
                'priority' => 'medium',
                'status' => 'completed',
            ],
            [
                'title' => 'Implementasi API RESTful dengan Laravel',
                'description' => 'Kembangkan API RESTful menggunakan framework Laravel untuk sistem manajemen perpustakaan. API harus mencakup endpoint untuk books, authors, categories, dan borrowing transactions. Implementasikan authentication menggunakan JWT dan dokumentasikan API menggunakan Swagger.',
                'assigned_by' => $admin1->id,
                'assigned_to' => $createdStudents[3]->id, // Fajar Nugroho
                'due_date' => Carbon::now()->addDays(28),
                'priority' => 'high',
                'status' => 'pending',
            ],
        ];

        // Create tasks for Admin 2 (4 tasks)
        $admin2Tasks = [
            [
                'title' => 'Optimasi Performa Website E-commerce',
                'description' => 'Lakukan optimasi performa pada website e-commerce yang sudah ada. Analisis loading time, optimize images, implement caching, minify CSS/JS, dan improve database queries. Target adalah mengurangi loading time hingga di bawah 3 detik. Buat laporan before-after performance.',
                'assigned_by' => $admin2->id,
                'assigned_to' => $createdStudents[5]->id, // Andi Wijaya
                'due_date' => Carbon::now()->addDays(18),
                'priority' => 'medium',
                'status' => 'in_progress',
            ],
            [
                'title' => 'Kampanye Digital Marketing untuk Produk Baru',
                'description' => 'Buatlah strategi dan implementasi kampanye digital marketing untuk peluncuran produk baru. Termasuk content planning, social media strategy, email marketing, dan paid advertising. Buat creative assets yang menarik dan ukur effectiveness campaign menggunakan analytics tools.',
                'assigned_by' => $admin2->id,
                'assigned_to' => $createdStudents[6]->id, // Sinta Dewi
                'due_date' => Carbon::now()->addDays(25),
                'priority' => 'high',
                'status' => 'pending',
            ],
            [
                'title' => 'Maintenance dan Troubleshooting Server',
                'description' => 'Lakukan maintenance rutin pada server production dan troubleshooting issues yang ada. Termasuk monitoring system resources, backup data, update security patches, dan optimize server configuration. Dokumentasikan semua aktivitas maintenance yang dilakukan.',
                'assigned_by' => $admin2->id,
                'assigned_to' => $createdStudents[7]->id, // Bayu Setiawan
                'due_date' => Carbon::now()->addDays(7),
                'priority' => 'high',
                'status' => 'overdue',
            ],
            [
                'title' => 'Audit Laporan Keuangan Bulanan',
                'description' => 'Lakukan audit terhadap laporan keuangan bulan ini. Periksa keakuratan data, reconcile bank statements, verify transactions, dan pastikan compliance dengan standar akuntansi. Buat summary report dan highlight any discrepancies yang ditemukan.',
                'assigned_by' => $admin2->id,
                'assigned_to' => $createdStudents[8]->id, // Lestari Wulandari
                'due_date' => Carbon::now()->addDays(12),
                'priority' => 'medium',
                'status' => 'completed',
            ],
        ];

        // Create all tasks
        $allTasks = array_merge($admin1Tasks, $admin2Tasks);
        $createdTasks = [];

        foreach ($allTasks as $taskData) {
            $task = Task::create($taskData);
            $createdTasks[] = $task;
        }

        // Create task submissions for completed and in_progress tasks
        $this->createTaskSubmissions($createdTasks);

        // Create behavior reports with varied ratings
        $this->createBehaviorReports($createdStudents, $admin1, $admin2);

        // Create attendance records
        $this->createAttendanceRecords($createdStudents);
    }

    private function createTaskSubmissions($tasks)
    {
        foreach ($tasks as $task) {
            if (in_array($task->status, ['completed', 'in_progress'])) {
                $student = Student::find($task->assigned_to);
                
                TaskSubmission::create([
                    'task_id' => $task->id,
                    'student_id' => $student->id,
                    'submission_text' => $this->generateSubmissionText($task->title),
                    'file_path' => null,
                    'submitted_at' => Carbon::now()->subDays(rand(1, 5)),
                    'status' => $task->status === 'completed' ? 'approved' : 'submitted',
                    'score' => $task->status === 'completed' ? rand(75, 95) : null,
                    'feedback' => $task->status === 'completed' ? $this->generateFeedback() : null,
                    'reviewed_by' => $task->status === 'completed' ? $task->assigned_by : null,
                    'reviewed_at' => $task->status === 'completed' ? Carbon::now()->subDays(rand(1, 3)) : null,
                ]);
            }
        }
    }

    private function createBehaviorReports($students, $admin1, $admin2)
    {
        $categories = [
            'Kedisiplinan', 'Kerjasama', 'Inisiatif', 'Komunikasi', 'Tanggung Jawab',
            'Kreativitas', 'Kehadiran', 'Sikap Kerja', 'Pembelajaran', 'Etika Kerja'
        ];

        $positiveDescriptions = [
            'Menunjukkan inisiatif yang sangat baik dalam menyelesaikan tugas dan selalu proaktif mencari solusi.',
            'Memiliki kemampuan komunikasi yang excellent dan dapat bekerja sama dengan tim dengan sangat baik.',
            'Selalu datang tepat waktu dan menunjukkan dedikasi tinggi terhadap pekerjaan.',
            'Menunjukkan kreativitas luar biasa dalam menyelesaikan masalah dan memberikan ide-ide inovatif.',
            'Memiliki etika kerja yang sangat baik dan menjadi contoh positif bagi rekan-rekan lainnya.'
        ];

        $neutralDescriptions = [
            'Menunjukkan performa yang cukup baik namun masih ada ruang untuk improvement.',
            'Dapat menyelesaikan tugas sesuai standar namun kurang menunjukkan inisiatif.',
            'Komunikasi cukup baik namun perlu lebih aktif dalam diskusi tim.',
            'Kehadiran cukup konsisten namun sesekali terlambat tanpa pemberitahuan.',
            'Menunjukkan kemampuan dasar yang memadai namun perlu pengembangan lebih lanjut.'
        ];

        $negativeDescriptions = [
            'Sering terlambat dan menunjukkan kurangnya komitmen terhadap jadwal kerja.',
            'Memiliki kesulitan dalam berkomunikasi dengan tim dan cenderung bekerja sendiri.',
            'Kurang menunjukkan inisiatif dan cenderung menunggu instruksi untuk setiap langkah.',
            'Sering tidak menyelesaikan tugas tepat waktu dan kualitas pekerjaan di bawah standar.',
            'Menunjukkan sikap yang kurang profesional dan perlu perbaikan dalam etika kerja.'
        ];

        foreach ($students as $student) {
            $reportCount = rand(2, 4); // 2-4 reports per student
            
            for ($i = 0; $i < $reportCount; $i++) {
                // Determine behavior type and rating
                $rand = rand(1, 10);
                if ($rand <= 3) {
                    // 30% negative
                    $behaviorType = 'negative';
                    $rating = rand(1, 2);
                    $descriptions = $negativeDescriptions;
                } elseif ($rand <= 6) {
                    // 30% neutral
                    $behaviorType = 'neutral';
                    $rating = rand(3, 3);
                    $descriptions = $neutralDescriptions;
                } else {
                    // 40% positive
                    $behaviorType = 'positive';
                    $rating = rand(4, 5);
                    $descriptions = $positiveDescriptions;
                }

                BehaviorReport::create([
                    'student_id' => $student->id,
                    'reported_by' => $student->supervisor_id,
                    'report_date' => Carbon::now()->subDays(rand(1, 30)),
                    'behavior_type' => $behaviorType,
                    'category' => $categories[array_rand($categories)],
                    'description' => $descriptions[array_rand($descriptions)],
                    'rating' => $rating,
                    'notes' => rand(1, 3) === 1 ? $this->generateNotes($behaviorType) : null,
                ]);
            }
        }
    }

    private function createAttendanceRecords($students)
    {
        foreach ($students as $student) {
            // Create attendance for current month (February 2026) - working days only
            $startDate = Carbon::create(2026, 2, 1); // February 1, 2026
            $endDate = Carbon::create(2026, 2, 3);   // Up to today (February 3, 2026)
            
            $currentDate = $startDate->copy();
            
            while ($currentDate->lte($endDate)) {
                // Skip weekends (Saturday = 6, Sunday = 0)
                if (!$currentDate->isWeekend()) {
                    // 90% chance of attendance for current month
                    if (rand(1, 100) <= 90) {
                        // Realistic working hours: 8:00-17:00
                        $checkInHour = rand(7, 9);
                        $checkInMinute = rand(0, 59);
                        $checkInTime = $currentDate->copy()->setTime($checkInHour, $checkInMinute);
                        
                        $checkOutHour = rand(16, 18);
                        $checkOutMinute = rand(0, 59);
                        $checkOutTime = $currentDate->copy()->setTime($checkOutHour, $checkOutMinute);
                        
                        // Determine status based on check-in time
                        $status = $checkInTime->format('H:i') > '08:00' ? 'late' : 'present';

                        Attendance::create([
                            'student_id' => $student->id,
                            'date' => $currentDate->toDateString(),
                            'check_in' => $checkInTime,
                            'check_out' => $checkOutTime,
                            'status' => $status,
                            'notes' => $status === 'late' ? 'Terlambat karena macet' : null,
                        ]);
                    } else {
                        // Absent
                        Attendance::create([
                            'student_id' => $student->id,
                            'date' => $currentDate->toDateString(),
                            'check_in' => null,
                            'check_out' => null,
                            'status' => 'absent',
                            'notes' => 'Sakit/Izin',
                        ]);
                    }
                }
                
                $currentDate->addDay();
            }
            
            // Add some historical data for January 2026 (last month)
            $januaryStart = Carbon::create(2026, 1, 1);
            $januaryEnd = Carbon::create(2026, 1, 31);
            $currentDate = $januaryStart->copy();
            
            while ($currentDate->lte($januaryEnd)) {
                if (!$currentDate->isWeekend()) {
                    // 85% attendance rate for historical data
                    if (rand(1, 100) <= 85) {
                        $checkInHour = rand(7, 9);
                        $checkInMinute = rand(0, 59);
                        $checkInTime = $currentDate->copy()->setTime($checkInHour, $checkInMinute);
                        
                        $checkOutHour = rand(16, 18);
                        $checkOutMinute = rand(0, 59);
                        $checkOutTime = $currentDate->copy()->setTime($checkOutHour, $checkOutMinute);
                        
                        $status = $checkInTime->format('H:i') > '08:00' ? 'late' : 'present';

                        Attendance::create([
                            'student_id' => $student->id,
                            'date' => $currentDate->toDateString(),
                            'check_in' => $checkInTime,
                            'check_out' => $checkOutTime,
                            'status' => $status,
                            'notes' => $status === 'late' ? 'Terlambat' : null,
                        ]);
                    } else {
                        Attendance::create([
                            'student_id' => $student->id,
                            'date' => $currentDate->toDateString(),
                            'check_in' => null,
                            'check_out' => null,
                            'status' => 'absent',
                            'notes' => rand(1, 2) === 1 ? 'Sakit' : 'Izin',
                        ]);
                    }
                }
                
                $currentDate->addDay();
            }
        }
    }

    private function generateSubmissionText($taskTitle)
    {
        $submissions = [
            'Saya telah menyelesaikan tugas ini dengan mengikuti semua requirement yang diberikan. Proses pengerjaan dimulai dengan analisis kebutuhan, dilanjutkan dengan design dan implementation. Hasil akhir sudah ditest dan berfungsi dengan baik sesuai ekspektasi.',
            'Tugas telah diselesaikan dengan menggunakan metodologi yang tepat. Saya mengalami beberapa challenge dalam prosesnya namun berhasil diatasi dengan research dan konsultasi. Dokumentasi lengkap sudah disertakan dalam submission ini.',
            'Alhamdulillah tugas sudah selesai dikerjakan. Saya belajar banyak hal baru selama mengerjakan project ini. Semua fitur yang diminta sudah diimplementasikan dan sudah melalui testing. Terima kasih atas bimbingannya.',
        ];
        
        return $submissions[array_rand($submissions)];
    }

    private function generateFeedback()
    {
        $feedbacks = [
            'Excellent work! Hasil yang diserahkan sudah sesuai dengan requirement dan menunjukkan pemahaman yang baik terhadap konsep yang diajarkan.',
            'Good job! Ada beberapa area yang bisa diperbaiki untuk project selanjutnya, namun secara keseluruhan sudah memenuhi standar yang diharapkan.',
            'Well done! Kreativitas dan problem-solving skills yang ditunjukkan sangat baik. Keep up the good work!',
        ];
        
        return $feedbacks[array_rand($feedbacks)];
    }

    private function generateNotes($behaviorType)
    {
        $positiveNotes = [
            'Sangat recommended untuk diberikan tanggung jawab lebih besar.',
            'Bisa menjadi mentor untuk junior lainnya.',
            'Menunjukkan potensi leadership yang baik.',
        ];

        $neutralNotes = [
            'Perlu lebih banyak guidance dan monitoring.',
            'Disarankan untuk mengikuti training tambahan.',
            'Butuh motivasi lebih untuk meningkatkan performa.',
        ];

        $negativeNotes = [
            'Perlu tindakan korektif segera.',
            'Disarankan untuk konseling dan pembinaan intensif.',
            'Memerlukan supervisi ketat dalam periode mendatang.',
        ];

        switch ($behaviorType) {
            case 'positive':
                return $positiveNotes[array_rand($positiveNotes)];
            case 'neutral':
                return $neutralNotes[array_rand($neutralNotes)];
            case 'negative':
                return $negativeNotes[array_rand($negativeNotes)];
            default:
                return null;
        }
    }
}