<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Task;
use App\Models\Attendance;
use App\Models\BehaviorReport;
use App\Models\TaskSubmission;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function superAdmin()
    {
        $totalStudents = Student::count();
        $activeStudents = Student::where('status', 'active')->count();
        $totalTasks = Task::count();
        $pendingSubmissions = TaskSubmission::where('status', 'submitted')->count();
        
        $recentReports = BehaviorReport::with(['student', 'reportedBy'])
            ->latest()
            ->take(5)
            ->get();
            
        $attendanceToday = Attendance::whereDate('date', Carbon::today())
            ->with('student')
            ->get();

        return view('dashboard.super-admin', compact(
            'totalStudents', 
            'activeStudents', 
            'totalTasks', 
            'pendingSubmissions',
            'recentReports',
            'attendanceToday'
        ));
    }

    public function admin()
    {
        $user = auth()->user();
        $myTasks = $user->assignedTasks()->with('assignedTo')->latest()->take(10)->get();
        $pendingSubmissions = TaskSubmission::whereHas('task', function($query) use ($user) {
            $query->where('assigned_by', $user->id);
        })->where('status', 'submitted')->count();
        
        $todayAttendance = Attendance::whereDate('date', Carbon::today())
            ->whereHas('student', function($query) use ($user) {
                $query->where('supervisor_id', $user->id);
            })
            ->with('student')
            ->get();

        return view('dashboard.admin', compact(
            'myTasks',
            'pendingSubmissions',
            'todayAttendance'
        ));
    }

    public function student()
    {
        $user = auth()->user();
        $student = Student::where('email', $user->email)->first();
        
        if (!$student) {
            return redirect()->route('login')->withErrors(['error' => 'Student profile not found']);
        }

        $myTasks = $student->tasks()->with('assignedBy')->latest()->get();
        $mySubmissions = $student->taskSubmissions()->with(['task', 'reviewedBy'])->latest()->take(10)->get();
        $myAttendances = $student->attendances()->latest()->take(10)->get();
        $myBehaviorReports = $student->behaviorReports()->with('reportedBy')->latest()->take(10)->get();
        
        // Today's attendance
        $todayAttendance = $student->attendances()->whereDate('date', Carbon::today())->first();

        return view('dashboard.student', compact(
            'student',
            'myTasks',
            'mySubmissions',
            'myAttendances',
            'myBehaviorReports',
            'todayAttendance'
        ));
    }
}