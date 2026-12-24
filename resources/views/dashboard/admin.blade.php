@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="space-y-6 sm:space-y-8">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Admin Dashboard</h1>
            <p class="text-gray-600 mt-1">Manage your supervised students</p>
        </div>
        <div class="flex items-center space-x-3">
            <div class="text-right">
                <p class="text-sm text-gray-500">{{ now()->format('l') }}</p>
                <p class="text-lg font-semibold text-gray-900">{{ now()->format('M d, Y') }}</p>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
        <a href="{{ route('tasks.create') }}" class="stats-card teal hover-lift cursor-pointer">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-teal-300 text-sm font-medium">Create New Task</p>
                    <p class="text-white text-base sm:text-lg font-semibold mt-2">Assign work to students</p>
                </div>
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-plus-circle text-white text-lg sm:text-xl"></i>
                </div>
            </div>
        </a>
        
        <a href="{{ route('behavior-reports.create') }}" class="stats-card green hover-lift cursor-pointer">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-teal-300 text-sm font-medium">Add Behavior Report</p>
                    <p class="text-white text-base sm:text-lg font-semibold mt-2">Report student behavior</p>
                </div>
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-clipboard-list text-white text-lg sm:text-xl"></i>
                </div>
            </div>
        </a>
        
        <div class="stats-card purple hover-lift sm:col-span-2 lg:col-span-1">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-300 text-sm font-medium">Supervised Students</p>
                    <p class="text-2xl sm:text-3xl font-bold text-white mt-2">{{ auth()->user()->supervisedStudents()->where('status', 'active')->count() }}</p>
                    <p class="text-blue-300 text-xs mt-1">Under your supervision</p>
                </div>
                <div class="w-10 h-10 sm:w-12 sm:h-12 bg-white/20 rounded-xl flex items-center justify-center">
                    <i class="fas fa-users text-white text-lg sm:text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 sm:gap-8">
        <!-- My Recent Tasks -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">My Recent Tasks</h2>
                <a href="{{ route('tasks.index') }}" class="text-teal-600 hover:text-teal-700 text-sm font-medium">
                    View All <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            
            @if($myTasks->count() > 0)
                <div class="space-y-4">
                    @foreach($myTasks->take(4) as $task)
                        <div class="task-card {{ $task->status }}">
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between space-y-3 sm:space-y-0 mb-3">
                                <div class="flex-1 min-w-0 sm:pr-4">
                                    <h4 class="font-semibold text-gray-900 break-words">{{ $task->title }}</h4>
                                    <p class="text-sm text-gray-600 mt-1">Assigned to: {{ $task->assignedTo->name }}</p>
                                    <p class="text-xs text-gray-500 mt-1">Due: {{ $task->due_date->format('M d, Y') }}</p>
                                </div>
                                <div class="flex flex-row sm:flex-col items-start sm:items-end space-x-2 sm:space-x-0 sm:space-y-2 flex-shrink-0">
                                    <span class="badge 
                                        @if($task->status == 'completed') badge-success
                                        @elseif($task->status == 'in_progress') badge-warning
                                        @elseif($task->status == 'overdue') badge-danger
                                        @else badge-secondary @endif">
                                        {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                    </span>
                                    <span class="badge 
                                        @if($task->priority == 'high') badge-danger
                                        @elseif($task->priority == 'medium') badge-warning
                                        @else badge-success @endif">
                                        {{ ucfirst($task->priority) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-tasks text-gray-400 text-xl"></i>
                    </div>
                    <p class="text-gray-500">No tasks created yet</p>
                    <a href="{{ route('tasks.create') }}" class="btn btn-primary mt-4">
                        <i class="fas fa-plus mr-2"></i>
                        Create First Task
                    </a>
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
            
            @if($todayAttendance->count() > 0)
                <div class="space-y-3">
                    @foreach($todayAttendance as $attendance)
                        <div class="flex items-center justify-between p-4 bg-gray-50/50 rounded-xl">
                            <div class="flex items-center space-x-3">
                                <div class="avatar-sm">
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
</div>
@endsection