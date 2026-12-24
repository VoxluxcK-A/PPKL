@extends('layouts.app')

@section('title', 'Super Admin Dashboard')

@section('content')
<div class="space-y-6 sm:space-y-8">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Dashboard</h1>
            <p class="text-gray-600 mt-1">Welcome back, {{ auth()->user()->name }}</p>
        </div>
        <div class="flex items-center space-x-3">
            <div class="text-right">
                <p class="text-sm text-gray-500">{{ now()->format('l') }}</p>
                <p class="text-lg font-semibold text-gray-900">{{ now()->format('M d, Y') }}</p>
            </div>
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        <div class="stats-card blue hover-lift">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-slate-300 text-sm font-medium">Total Students</p>
                    <p class="text-2xl sm:text-3xl font-bold text-white mt-2">{{ $totalStudents }}</p>
                    <p class="text-slate-300 text-xs mt-1">All registered students</p>
                </div>
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-users text-white text-lg sm:text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="stats-card green hover-lift">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-teal-300 text-sm font-medium">Active Students</p>
                    <p class="text-2xl sm:text-3xl font-bold text-white mt-2">{{ $activeStudents }}</p>
                    <p class="text-teal-300 text-xs mt-1">Currently active</p>
                </div>
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-user-check text-white text-lg sm:text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="stats-card purple hover-lift">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-300 text-sm font-medium">Total Tasks</p>
                    <p class="text-2xl sm:text-3xl font-bold text-white mt-2">{{ $totalTasks }}</p>
                    <p class="text-blue-300 text-xs mt-1">All assigned tasks</p>
                </div>
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-tasks text-white text-lg sm:text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="stats-card orange hover-lift">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-red-300 text-sm font-medium">Pending Reviews</p>
                    <p class="text-2xl sm:text-3xl font-bold text-white mt-2">{{ $pendingSubmissions }}</p>
                    <p class="text-red-300 text-xs mt-1">Awaiting review</p>
                </div>
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-clock text-white text-lg sm:text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 sm:gap-8">
        <!-- Recent Behavior Reports -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Recent Behavior Reports</h2>
                <a href="{{ route('behavior-reports.index') }}" class="text-teal-600 hover:text-teal-700 text-sm font-medium">
                    View All <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            
            @if($recentReports->count() > 0)
                <div class="space-y-4">
                    @foreach($recentReports as $report)
                        <div class="behavior-card {{ $report->behavior_type }}">
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between space-y-3 sm:space-y-0">
                                <div class="flex items-start space-x-3">
                                    <div class="avatar-sm flex-shrink-0">
                                        {{ substr($report->student->name, 0, 1) }}
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <h4 class="font-semibold text-gray-900 truncate">{{ $report->student->name }}</h4>
                                        <p class="text-sm text-gray-600 truncate">{{ $report->category }}</p>
                                        <p class="text-xs text-gray-500 mt-1">by {{ $report->reportedBy->name }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between sm:flex-col sm:items-end sm:text-right">
                                    <div class="flex items-center space-x-1 mb-1">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star text-xs {{ $i <= $report->rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                                        @endfor
                                    </div>
                                    <p class="text-xs text-gray-500">{{ $report->report_date->format('M d') }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-clipboard-list text-gray-400 text-xl"></i>
                    </div>
                    <p class="text-gray-500">No recent reports</p>
                </div>
            @endif
        </div>

        <!-- Today's Attendance -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Today's Attendance</h2>
                <a href="{{ route('attendances.index') }}" class="text-teal-600 hover:text-teal-700 text-sm font-medium">
                    View All <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            
            @if($attendanceToday->count() > 0)
                <div class="space-y-3">
                    @foreach($attendanceToday as $attendance)
                        <div class="flex items-center justify-between p-4 bg-gray-50/50 rounded-xl">
                            <div class="flex items-center space-x-3">
                                <div class="avatar-sm flex-shrink-0">
                                    {{ substr($attendance->student->name, 0, 1) }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <h4 class="font-medium text-gray-900 truncate">{{ $attendance->student->name }}</h4>
                                    <p class="text-sm text-gray-600 truncate">{{ $attendance->student->nis }}</p>
                                </div>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <span class="badge 
                                    @if($attendance->status == 'present') badge-success
                                    @elseif($attendance->status == 'late') badge-warning
                                    @elseif($attendance->status == 'absent') badge-danger
                                    @else badge-info @endif">
                                    {{ ucfirst($attendance->status) }}
                                </span>
                                @if($attendance->check_in)
                                    <p class="text-xs text-gray-500 mt-1">{{ $attendance->check_in->format('H:i') }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-calendar-check text-gray-400 text-xl"></i>
                    </div>
                    <p class="text-gray-500">No attendance records for today</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Quick Actions</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <a href="{{ route('students.create') }}" class="btn btn-primary justify-center hover-lift">
                <i class="fas fa-user-plus mr-2"></i>
                Add Student
            </a>
            <a href="{{ route('students.index') }}" class="btn btn-secondary justify-center hover-lift">
                <i class="fas fa-users mr-2"></i>
                Manage Students
            </a>
        </div>
    </div>
</div>
@endsection