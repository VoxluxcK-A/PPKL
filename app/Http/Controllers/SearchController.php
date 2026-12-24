<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Task;
use App\Models\User;
use App\Models\BehaviorReport;

class SearchController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        if (empty($query)) {
            return response()->json([
                'students' => [],
                'tasks' => [],
                'users' => [],
                'reports' => []
            ]);
        }

        $user = auth()->user();

        // Search Students
        if ($user->isSuperAdmin()) {
            $students = Student::where('name', 'LIKE', "%{$query}%")
                ->orWhere('nis', 'LIKE', "%{$query}%")
                ->orWhere('school', 'LIKE', "%{$query}%")
                ->orWhere('major', 'LIKE', "%{$query}%")
                ->limit(5)
                ->get();
        } else {
            // Admin can only search their supervised students
            $students = $user->supervisedStudents()
                ->where(function($q) use ($query) {
                    $q->where('name', 'LIKE', "%{$query}%")
                      ->orWhere('nis', 'LIKE', "%{$query}%")
                      ->orWhere('school', 'LIKE', "%{$query}%")
                      ->orWhere('major', 'LIKE', "%{$query}%");
                })
                ->limit(5)
                ->get();
        }

        // Search Tasks
        if ($user->isSuperAdmin()) {
            $tasks = Task::where('title', 'LIKE', "%{$query}%")
                ->orWhere('description', 'LIKE', "%{$query}%")
                ->with(['assignedTo', 'assignedBy'])
                ->limit(5)
                ->get();
        } else {
            $tasks = $user->assignedTasks()
                ->where(function($q) use ($query) {
                    $q->where('title', 'LIKE', "%{$query}%")
                      ->orWhere('description', 'LIKE', "%{$query}%");
                })
                ->with('assignedTo')
                ->limit(5)
                ->get();
        }

        // Search Users (Super Admin only)
        $users = collect();
        if ($user->isSuperAdmin()) {
            $users = User::where('name', 'LIKE', "%{$query}%")
                ->orWhere('email', 'LIKE', "%{$query}%")
                ->with('role')
                ->limit(5)
                ->get();
        }

        // Search Behavior Reports
        if ($user->isSuperAdmin()) {
            $reports = BehaviorReport::whereHas('student', function($q) use ($query) {
                    $q->where('name', 'LIKE', "%{$query}%")
                      ->orWhere('nis', 'LIKE', "%{$query}%");
                })
                ->orWhere('category', 'LIKE', "%{$query}%")
                ->orWhere('description', 'LIKE', "%{$query}%")
                ->with(['student', 'reportedBy'])
                ->limit(5)
                ->get();
        } else {
            $reports = $user->behaviorReports()
                ->whereHas('student', function($q) use ($query) {
                    $q->where('name', 'LIKE', "%{$query}%")
                      ->orWhere('nis', 'LIKE', "%{$query}%");
                })
                ->orWhere('category', 'LIKE', "%{$query}%")
                ->orWhere('description', 'LIKE', "%{$query}%")
                ->with('student')
                ->limit(5)
                ->get();
        }

        return response()->json([
            'students' => $students,
            'tasks' => $tasks,
            'users' => $users,
            'reports' => $reports,
            'query' => $query
        ]);
    }

    public function searchPage(Request $request)
    {
        $query = $request->get('q', '');
        $results = [];

        if (!empty($query)) {
            $searchController = new SearchController();
            $searchRequest = new Request(['q' => $query]);
            $results = $searchController->search($searchRequest)->getData(true);
        }

        return view('search.results', compact('query', 'results'));
    }
}