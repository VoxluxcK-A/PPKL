<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BehaviorReport;
use App\Models\Student;

class BehaviorReportController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->isSuperAdmin()) {
            $reports = BehaviorReport::with(['student', 'reportedBy'])
                ->latest('report_date')
                ->paginate(15);
        } else {
            // Admin can only see reports they created
            $reports = $user->behaviorReports()
                ->with('student')
                ->latest('report_date')
                ->paginate(15);
        }

        return view('behavior-reports.index', compact('reports'));
    }

    public function create()
    {
        $user = auth()->user();
        
        if ($user->isSuperAdmin()) {
            $students = Student::where('status', 'active')->get();
        } else {
            // Admin can only report on their supervised students
            $students = $user->supervisedStudents()->where('status', 'active')->get();
        }

        $categories = [
            'Kedisiplinan',
            'Kerjasama',
            'Inisiatif',
            'Komunikasi',
            'Tanggung Jawab',
            'Kreativitas',
            'Kehadiran',
            'Sikap Kerja',
            'Pembelajaran',
            'Etika Kerja'
        ];

        return view('behavior-reports.create', compact('students', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'report_date' => 'required|date',
            'behavior_type' => 'required|in:positive,negative,neutral',
            'category' => 'required|string|max:255',
            'description' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'notes' => 'nullable|string',
        ]);

        BehaviorReport::create([
            'student_id' => $request->student_id,
            'reported_by' => auth()->id(),
            'report_date' => $request->report_date,
            'behavior_type' => $request->behavior_type,
            'category' => $request->category,
            'description' => $request->description,
            'rating' => $request->rating,
            'notes' => $request->notes,
        ]);

        return redirect()->route('behavior-reports.index')
            ->with('success', 'Behavior report created successfully!');
    }

    public function show(BehaviorReport $behaviorReport)
    {
        $behaviorReport->load(['student', 'reportedBy']);
        return view('behavior-reports.show', compact('behaviorReport'));
    }

    public function edit(BehaviorReport $behaviorReport)
    {
        // Only allow editing by admin (not super admin)
        if (auth()->user()->isSuperAdmin() || $behaviorReport->reported_by !== auth()->id()) {
            abort(403, 'Only the admin who created this report can edit it.');
        }

        $user = auth()->user();
        
        $students = $user->supervisedStudents()->where('status', 'active')->get();

        $categories = [
            'Kedisiplinan',
            'Kerjasama',
            'Inisiatif',
            'Komunikasi',
            'Tanggung Jawab',
            'Kreativitas',
            'Kehadiran',
            'Sikap Kerja',
            'Pembelajaran',
            'Etika Kerja'
        ];

        return view('behavior-reports.edit', compact('behaviorReport', 'students', 'categories'));
    }

    public function update(Request $request, BehaviorReport $behaviorReport)
    {
        // Only allow editing by admin (not super admin)
        if (auth()->user()->isSuperAdmin() || $behaviorReport->reported_by !== auth()->id()) {
            abort(403, 'Only the admin who created this report can edit it.');
        }

        $request->validate([
            'student_id' => 'required|exists:students,id',
            'report_date' => 'required|date',
            'behavior_type' => 'required|in:positive,negative,neutral',
            'category' => 'required|string|max:255',
            'description' => 'required|string',
            'rating' => 'required|integer|min:1|max:5',
            'notes' => 'nullable|string',
        ]);

        $behaviorReport->update([
            'student_id' => $request->student_id,
            'report_date' => $request->report_date,
            'behavior_type' => $request->behavior_type,
            'category' => $request->category,
            'description' => $request->description,
            'rating' => $request->rating,
            'notes' => $request->notes,
        ]);

        return redirect()->route('behavior-reports.index')
            ->with('success', 'Behavior report updated successfully!');
    }

    public function destroy(BehaviorReport $behaviorReport)
    {
        // Only allow deleting by admin (not super admin)
        if (auth()->user()->isSuperAdmin() || $behaviorReport->reported_by !== auth()->id()) {
            abort(403, 'Only the admin who created this report can delete it.');
        }

        $behaviorReport->delete();

        return redirect()->route('behavior-reports.index')
            ->with('success', 'Behavior report deleted successfully!');
    }
}