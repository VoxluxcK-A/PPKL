<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Attendance;
use Carbon\Carbon;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        // Clear existing attendance data
        Attendance::truncate();
        
        // Get all students
        $students = Student::all();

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
}