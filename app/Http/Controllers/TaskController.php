<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Student;
use App\Models\TaskSubmission;
use Carbon\Carbon;

class TaskController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->isSuperAdmin()) {
            $tasks = Task::with(['assignedBy', 'assignedTo'])->latest()->paginate(15);
        } else {
            // Admin can only see tasks they created
            $tasks = $user->assignedTasks()->with('assignedTo')->latest()->paginate(15);
        }

        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        $user = auth()->user();
        
        if ($user->isSuperAdmin()) {
            $students = Student::where('status', 'active')->get();
        } else {
            // Admin can only assign tasks to their supervised students
            $students = $user->supervisedStudents()->where('status', 'active')->get();
        }

        return view('tasks.create', compact('students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'assigned_to' => 'required|exists:students,id',
            'due_date' => 'required|date|after:today',
            'priority' => 'required|in:low,medium,high',
        ]);

        Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'assigned_by' => auth()->id(),
            'assigned_to' => $request->assigned_to,
            'due_date' => $request->due_date,
            'priority' => $request->priority,
        ]);

        return redirect()->route('tasks.index')->with('success', 'Task created successfully!');
    }

    public function show(Task $task)
    {
        $task->load(['assignedBy', 'assignedTo', 'submissions.reviewedBy']);
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        // Only allow editing by admin (not super admin)
        if (auth()->user()->isSuperAdmin() || $task->assigned_by !== auth()->id()) {
            abort(403, 'Only the admin who created this task can edit it.');
        }

        $user = auth()->user();
        
        // Admin can only assign tasks to their supervised students
        $students = $user->supervisedStudents()->where('status', 'active')->get();

        return view('tasks.edit', compact('task', 'students'));
    }

    public function update(Request $request, Task $task)
    {
        // Only allow editing by admin (not super admin)
        if (auth()->user()->isSuperAdmin() || $task->assigned_by !== auth()->id()) {
            abort(403, 'Only the admin who created this task can edit it.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'assigned_to' => 'required|exists:students,id',
            'due_date' => 'required|date|after:today',
            'priority' => 'required|in:low,medium,high',
        ]);

        $task->update([
            'title' => $request->title,
            'description' => $request->description,
            'assigned_to' => $request->assigned_to,
            'due_date' => $request->due_date,
            'priority' => $request->priority,
        ]);

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully!');
    }

    public function destroy(Task $task)
    {
        // Only allow deleting by admin (not super admin)
        if (auth()->user()->isSuperAdmin() || $task->assigned_by !== auth()->id()) {
            abort(403, 'Only the admin who created this task can delete it.');
        }

        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully!');
    }

    public function myTasks()
    {
        $user = auth()->user();
        $student = Student::where('email', $user->email)->first();
        
        if (!$student) {
            return redirect()->route('dashboard.student')->with('error', 'Student profile not found');
        }

        $tasks = $student->tasks()->with(['assignedBy', 'latestSubmission'])->latest()->get();
        
        return view('tasks.my-tasks', compact('tasks', 'student'));
    }

    public function submit(Request $request, Task $task)
    {
        $user = auth()->user();
        $student = Student::where('email', $user->email)->first();
        
        if (!$student || $task->assigned_to != $student->id) {
            return back()->with('error', 'Unauthorized');
        }

        $request->validate([
            'submission_text' => 'required|string',
            'file' => 'nullable|file|max:10240', // 10MB max
        ]);

        $filePath = null;
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('submissions', 'public');
        }

        TaskSubmission::create([
            'task_id' => $task->id,
            'student_id' => $student->id,
            'submission_text' => $request->submission_text,
            'file_path' => $filePath,
            'submitted_at' => Carbon::now(),
        ]);

        // Update task status
        $task->update(['status' => 'in_progress']);

        return back()->with('success', 'Task submitted successfully!');
    }

    public function review(Request $request, Task $task)
    {
        $request->validate([
            'submission_id' => 'required|exists:task_submissions,id',
            'status' => 'required|in:approved,rejected',
            'score' => 'nullable|integer|min:0|max:100',
            'feedback' => 'nullable|string',
        ]);

        $submission = TaskSubmission::findOrFail($request->submission_id);
        
        $submission->update([
            'status' => $request->status,
            'score' => $request->score,
            'feedback' => $request->feedback,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => Carbon::now(),
        ]);

        // Update task status
        if ($request->status === 'approved') {
            $task->update(['status' => 'completed']);
        }

        return back()->with('success', 'Submission reviewed successfully!');
    }
}