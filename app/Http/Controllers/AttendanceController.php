<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Attendance;
use App\Models\Student;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->isSuperAdmin()) {
            $attendances = Attendance::with('student')
                ->latest('date')
                ->paginate(20);
        } else {
            // Admin can only see their supervised students' attendance
            $attendances = Attendance::whereHas('student', function($query) use ($user) {
                $query->where('supervisor_id', $user->id);
            })
            ->with('student')
            ->latest('date')
            ->paginate(20);
        }

        return view('attendances.index', compact('attendances'));
    }

    public function checkIn(Request $request)
    {
        $user = auth()->user();
        $student = Student::where('email', $user->email)->first();
        
        if (!$student) {
            return back()->with('error', 'Student profile not found');
        }

        $today = Carbon::today();
        $now = Carbon::now();
        
        // Check if already checked in today
        $existingAttendance = Attendance::where('student_id', $student->id)
            ->whereDate('date', $today)
            ->first();
            
        if ($existingAttendance) {
            return back()->with('error', 'Anda sudah check-in hari ini');
        }

        // Determine status based on time (assuming work starts at 08:00)
        $status = $now->format('H:i') > '08:00' ? 'late' : 'present';
        
        // Get notes from request
        $notes = $request->input('notes');
        
        // Add automatic note for late attendance if no custom note provided
        if ($status === 'late' && empty($notes)) {
            $notes = 'Terlambat masuk';
        }

        Attendance::create([
            'student_id' => $student->id,
            'date' => $today,
            'check_in' => $now,
            'status' => $status,
            'notes' => $notes,
        ]);

        $message = $status === 'late' 
            ? 'Check-in berhasil! Usahakan tepat waktu ya.' 
            : 'Check-in berhasil! Selamat bekerja!';

        return back()->with('success', $message);
    }

    public function checkOut(Request $request)
    {
        $user = auth()->user();
        $student = Student::where('email', $user->email)->first();
        
        if (!$student) {
            return back()->with('error', 'Student profile not found');
        }

        $today = Carbon::today();
        $now = Carbon::now();
        
        $attendance = Attendance::where('student_id', $student->id)
            ->whereDate('date', $today)
            ->first();
            
        if (!$attendance) {
            return back()->with('error', 'Anda belum check-in hari ini');
        }

        if ($attendance->check_out) {
            return back()->with('error', 'Anda sudah check-out hari ini');
        }

        $attendance->update([
            'check_out' => $now,
        ]);

        return back()->with('success', 'Check-out berhasil! Hati-hati di jalan.');
    }

    public function absent(Request $request)
    {
        $request->validate([
            'absent_type' => 'required|in:sakit,izin,emergency',
            'notes' => 'required|string|max:100',
        ]);

        $user = auth()->user();
        $student = Student::where('email', $user->email)->first();
        
        if (!$student) {
            return back()->with('error', 'Student profile not found');
        }

        $today = Carbon::today();
        
        // Check if already has attendance record today
        $existingAttendance = Attendance::where('student_id', $student->id)
            ->whereDate('date', $today)
            ->first();
            
        if ($existingAttendance) {
            return back()->with('error', 'Anda sudah ada record kehadiran hari ini');
        }

        $absentTypeMap = [
            'sakit' => 'Sakit',
            'izin' => 'Izin',
            'emergency' => 'Keperluan Mendadak'
        ];

        $notes = $absentTypeMap[$request->absent_type] . ': ' . $request->notes;

        Attendance::create([
            'student_id' => $student->id,
            'date' => $today,
            'check_in' => null,
            'check_out' => null,
            'status' => 'absent',
            'notes' => $notes,
        ]);

        return back()->with('success', 'Laporan ketidakhadiran berhasil dicatat.');
    }
}