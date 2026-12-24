<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\BehaviorReportController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\SearchController;

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    
    // Search Routes (Super Admin and Admin only)
    Route::middleware('role:super_admin,admin')->group(function () {
        Route::get('/search', [SearchController::class, 'searchPage'])->name('search');
        Route::get('/api/search', [SearchController::class, 'search'])->name('api.search');
    });
    
    // Dashboard Routes
    Route::get('/dashboard/super-admin', [DashboardController::class, 'superAdmin'])
        ->middleware('role:super_admin')
        ->name('dashboard.super-admin');
        
    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])
        ->middleware('role:admin')
        ->name('dashboard.admin');
        
    Route::get('/dashboard/student', [DashboardController::class, 'student'])
        ->middleware('role:student')
        ->name('dashboard.student');

    // Super Admin and Admin Routes (Create and Edit students)
    Route::middleware('role:super_admin,admin')->group(function () {
        Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
        Route::post('/students', [StudentController::class, 'store'])->name('students.store');
        Route::get('/students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');
        Route::put('/students/{student}', [StudentController::class, 'update'])->name('students.update');
    });

    // Super Admin Only Routes
    Route::middleware('role:super_admin')->group(function () {
        Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');
        Route::get('/export/students', [ExportController::class, 'students'])->name('export.students');
        Route::get('/export/attendances', [ExportController::class, 'attendances'])->name('export.attendances');
        Route::get('/export/tasks', [ExportController::class, 'tasks'])->name('export.tasks');
        Route::get('/export/behavior-reports', [ExportController::class, 'behaviorReports'])->name('export.behavior-reports');
    });

    // Admin Only Routes
    Route::middleware('role:admin')->group(function () {
        // Task CRUD routes
        Route::get('/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
        Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
        Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
        Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
        Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
        Route::post('/tasks/{task}/review', [TaskController::class, 'review'])->name('tasks.review');
        
        // Behavior report CRUD routes
        Route::get('/behavior-reports/create', [BehaviorReportController::class, 'create'])->name('behavior-reports.create');
        Route::post('/behavior-reports', [BehaviorReportController::class, 'store'])->name('behavior-reports.store');
        Route::get('/behavior-reports/{behavior_report}/edit', [BehaviorReportController::class, 'edit'])->name('behavior-reports.edit');
        Route::put('/behavior-reports/{behavior_report}', [BehaviorReportController::class, 'update'])->name('behavior-reports.update');
        Route::delete('/behavior-reports/{behavior_report}', [BehaviorReportController::class, 'destroy'])->name('behavior-reports.destroy');
    });

    // Admin and Super Admin Routes (view access) - SETELAH admin-only routes
    Route::middleware('role:admin,super_admin')->group(function () {
        Route::get('/students', [StudentController::class, 'index'])->name('students.index');
        Route::get('/students/{student}', [StudentController::class, 'show'])->name('students.show');
        Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
        Route::get('/tasks/{task}', [TaskController::class, 'show'])->name('tasks.show');
        Route::get('/behavior-reports', [BehaviorReportController::class, 'index'])->name('behavior-reports.index');
        Route::get('/behavior-reports/{behavior_report}', [BehaviorReportController::class, 'show'])->name('behavior-reports.show');
        Route::get('/attendances', [AttendanceController::class, 'index'])->name('attendances.index');
    });

    // Student Routes
    Route::middleware('role:student')->group(function () {
        Route::get('/my-tasks', [TaskController::class, 'myTasks'])->name('tasks.my');
        Route::post('/tasks/{task}/submit', [TaskController::class, 'submit'])->name('tasks.submit');
        Route::post('/attendance/checkin', [AttendanceController::class, 'checkIn'])->name('attendance.checkin');
        Route::post('/attendance/checkout', [AttendanceController::class, 'checkOut'])->name('attendance.checkout');
        Route::post('/attendance/absent', [AttendanceController::class, 'absent'])->name('attendance.absent');
    });
});
