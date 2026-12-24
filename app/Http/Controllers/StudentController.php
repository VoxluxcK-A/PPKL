<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if ($user->isSuperAdmin()) {
            // Super admin can see all students
            $students = Student::with('supervisor')->paginate(15);
        } else {
            // Admin can only see their supervised students
            $students = Student::with('supervisor')
                ->where('supervisor_id', $user->id)
                ->paginate(15);
        }
        
        return view('students.index', compact('students'));
    }

    public function create()
    {
        $user = auth()->user();
        
        if ($user->isSuperAdmin()) {
            // Super admin can assign to any admin
            $supervisors = User::where('role_id', 2)->where('is_active', true)->get();
        } else {
            // Admin can only assign to themselves
            $supervisors = collect([$user]);
        }
        
        return view('students.create', compact('supervisors'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        
        $request->validate([
            'nis' => 'required|string|unique:students,nis',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'school' => 'required|string|max:255',
            'major' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'address' => 'nullable|string',
            'supervisor_id' => 'required|exists:users,id',
        ]);

        // If admin, force supervisor_id to be themselves
        if ($user->isAdmin()) {
            $request->merge(['supervisor_id' => $user->id]);
        }

        // Create student record
        $student = Student::create($request->all());
        
        // Create user account for student
        User::create([
            'name' => $student->name,
            'email' => $student->email,
            'password' => Hash::make($student->nis), // Password = NIS
            'role_id' => 3, // Student role
            'phone' => $student->phone,
            'is_active' => true,
        ]);

        return redirect()->route('students.index')
            ->with('success', 'Student created successfully! Login credentials: Email/NIS and password is NIS.');
    }

    public function show(Student $student)
    {
        $user = auth()->user();
        
        // Check if admin is trying to view a student they don't supervise
        if ($user->isAdmin() && $student->supervisor_id !== $user->id) {
            abort(403, 'You can only view students you supervise.');
        }
        
        $student->load(['supervisor', 'attendances', 'tasks', 'behaviorReports.reportedBy']);
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $user = auth()->user();
        
        // Check if admin is trying to edit a student they don't supervise
        if ($user->isAdmin() && $student->supervisor_id !== $user->id) {
            abort(403, 'You can only edit students you supervise.');
        }
        
        if ($user->isSuperAdmin()) {
            $supervisors = User::where('role_id', 2)->where('is_active', true)->get();
        } else {
            $supervisors = collect([$user]);
        }
        
        return view('students.edit', compact('student', 'supervisors'));
    }

    public function update(Request $request, Student $student)
    {
        $user = auth()->user();
        
        // Check if admin is trying to update a student they don't supervise
        if ($user->isAdmin() && $student->supervisor_id !== $user->id) {
            abort(403, 'You can only update students you supervise.');
        }
        
        $request->validate([
            'nis' => 'required|string|unique:students,nis,' . $student->id,
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'phone' => 'nullable|string|max:20',
            'school' => 'required|string|max:255',
            'major' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'address' => 'nullable|string',
            'supervisor_id' => 'required|exists:users,id',
            'status' => 'required|in:active,completed,terminated',
        ]);

        // If admin, force supervisor_id to be themselves
        if ($user->isAdmin()) {
            $request->merge(['supervisor_id' => $user->id]);
        }

        $student->update($request->all());
        
        // Update user account if email changed
        $studentUser = User::where('email', $student->getOriginal('email'))->first();
        if ($studentUser && $request->email !== $student->getOriginal('email')) {
            $studentUser->update([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
            ]);
        }

        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student)
    {
        // Also delete the user account
        $studentUser = User::where('email', $student->email)->first();
        if ($studentUser) {
            $studentUser->delete();
        }
        
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }
}