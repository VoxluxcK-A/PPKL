<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Attendance;
use App\Models\Task;
use App\Models\BehaviorReport;
use Carbon\Carbon;

class ExportController extends Controller
{
    public function students()
    {
        $students = Student::with('supervisor')->get();
        
        $csvData = [];
        $csvData[] = ['NIS', 'Name', 'Email', 'Phone', 'School', 'Major', 'Start Date', 'End Date', 'Supervisor', 'Status'];
        
        foreach ($students as $student) {
            $csvData[] = [
                $student->nis,
                $student->name,
                $student->email,
                $student->phone,
                $student->school,
                $student->major,
                $student->start_date->format('Y-m-d'),
                $student->end_date->format('Y-m-d'),
                $student->supervisor ? $student->supervisor->name : 'N/A',
                $student->status,
            ];
        }
        
        return $this->downloadCsv($csvData, 'students_' . Carbon::now()->format('Y-m-d') . '.csv');
    }

    public function attendances(Request $request)
    {
        $query = Attendance::with('student');
        
        if ($request->has('start_date') && $request->start_date) {
            $query->whereDate('date', '>=', $request->start_date);
        }
        
        if ($request->has('end_date') && $request->end_date) {
            $query->whereDate('date', '<=', $request->end_date);
        }
        
        $attendances = $query->get();
        
        $csvData = [];
        $csvData[] = ['Date', 'Student Name', 'NIS', 'Check In', 'Check Out', 'Status', 'Notes'];
        
        foreach ($attendances as $attendance) {
            $csvData[] = [
                $attendance->date->format('Y-m-d'),
                $attendance->student->name,
                $attendance->student->nis,
                $attendance->check_in ? $attendance->check_in->format('H:i') : '',
                $attendance->check_out ? $attendance->check_out->format('H:i') : '',
                $attendance->status,
                $attendance->notes,
            ];
        }
        
        return $this->downloadCsv($csvData, 'attendances_' . Carbon::now()->format('Y-m-d') . '.csv');
    }

    public function tasks()
    {
        $tasks = Task::with(['assignedBy', 'assignedTo', 'submissions'])->get();
        
        $csvData = [];
        $csvData[] = ['Title', 'Description', 'Assigned By', 'Assigned To', 'Due Date', 'Priority', 'Status', 'Submissions Count'];
        
        foreach ($tasks as $task) {
            $csvData[] = [
                $task->title,
                $task->description,
                $task->assignedBy->name,
                $task->assignedTo->name,
                $task->due_date->format('Y-m-d'),
                $task->priority,
                $task->status,
                $task->submissions->count(),
            ];
        }
        
        return $this->downloadCsv($csvData, 'tasks_' . Carbon::now()->format('Y-m-d') . '.csv');
    }

    public function behaviorReports()
    {
        $reports = BehaviorReport::with(['student', 'reportedBy'])->get();
        
        $csvData = [];
        $csvData[] = ['Date', 'Student Name', 'NIS', 'Reported By', 'Behavior Type', 'Category', 'Description', 'Rating', 'Notes'];
        
        foreach ($reports as $report) {
            $csvData[] = [
                $report->report_date->format('Y-m-d'),
                $report->student->name,
                $report->student->nis,
                $report->reportedBy->name,
                $report->behavior_type,
                $report->category,
                $report->description,
                $report->rating,
                $report->notes,
            ];
        }
        
        return $this->downloadCsv($csvData, 'behavior_reports_' . Carbon::now()->format('Y-m-d') . '.csv');
    }

    private function downloadCsv($data, $filename)
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($data) {
            $file = fopen('php://output', 'w');
            
            foreach ($data as $row) {
                fputcsv($file, $row);
            }
            
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}