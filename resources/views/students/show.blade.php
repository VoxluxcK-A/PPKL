@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Student Details</h1>
            <p class="text-gray-600 mt-1">Complete student information and progress</p>
        </div>
        <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3">
            @if(auth()->user()->isSuperAdmin() || (auth()->user()->isAdmin() && $student->supervisor_id === auth()->user()->id))
            <a href="{{ route('students.edit', $student) }}" class="btn btn-primary justify-center">
                <i class="fas fa-edit mr-2"></i> Edit
            </a>
            @endif
            <a href="{{ route('students.index') }}" class="btn btn-secondary justify-center">
                <i class="fas fa-arrow-left mr-2"></i> Back
            </a>
        </div>
    </div>

    <!-- Student Profile & Stats -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Student Profile -->
        <div class="lg:col-span-2 card">
            <div class="flex flex-col sm:flex-row sm:items-center space-y-4 sm:space-y-0 sm:space-x-6">
                <div class="w-12 h-12 sm:w-16 sm:h-16 bg-gradient-to-r from-teal-500 to-teal-600 rounded-2xl flex items-center justify-center mx-auto sm:mx-0">
                    <span class="text-white text-lg sm:text-xl font-bold">{{ substr($student->name, 0, 1) }}</span>
                </div>
                <div class="flex-1 text-center sm:text-left">
                    <h2 class="text-lg sm:text-xl font-bold text-gray-900">{{ $student->name }}</h2>
                    <p class="text-gray-600">{{ $student->nis }} • {{ $student->major }}</p>
                    <p class="text-sm text-gray-500 truncate">{{ $student->school }}</p>
                    <div class="flex flex-col sm:flex-row sm:items-center space-y-2 sm:space-y-0 sm:space-x-3 mt-2">
                        <span class="badge 
                            @if($student->status == 'active') badge-success
                            @elseif($student->status == 'completed') badge-info
                            @else badge-danger @endif">
                            {{ ucfirst($student->status) }}
                        </span>
                        <span class="text-xs text-gray-500">
                            {{ $student->start_date->format('M d') }} - {{ $student->end_date->format('M d, Y') }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mt-6 pt-6 border-t border-gray-100">
                <div class="space-y-3">
                    <div>
                        <label class="text-xs font-medium text-gray-500 uppercase tracking-wide">Email</label>
                        <p class="text-sm text-gray-900 break-words">{{ $student->email }}</p>
                    </div>
                    <div>
                        <label class="text-xs font-medium text-gray-500 uppercase tracking-wide">Phone</label>
                        <p class="text-sm text-gray-900">{{ $student->phone ?: 'Not provided' }}</p>
                    </div>
                </div>
                <div class="space-y-3">
                    <div>
                        <label class="text-xs font-medium text-gray-500 uppercase tracking-wide">Supervisor</label>
                        <p class="text-sm text-gray-900">{{ $student->supervisor ? $student->supervisor->name : 'Not assigned' }}</p>
                    </div>
                    <div>
                        <label class="text-xs font-medium text-gray-500 uppercase tracking-wide">Address</label>
                        <p class="text-sm text-gray-900 leading-relaxed break-words">{{ $student->address ?: 'Not provided' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="space-y-4">
            <div class="bg-gradient-to-r from-slate-700 to-slate-800 rounded-2xl p-4 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-slate-300 text-sm">Total Tasks</p>
                        <p class="text-xl sm:text-2xl font-bold">{{ $student->tasks->count() }}</p>
                    </div>
                    <div class="w-8 h-8 sm:w-10 sm:h-10 bg-white/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-tasks text-sm sm:text-base"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-r from-teal-700 to-teal-800 rounded-2xl p-4 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-teal-300 text-sm">Completed</p>
                        <p class="text-xl sm:text-2xl font-bold">{{ $student->tasks->where('status', 'completed')->count() }}</p>
                    </div>
                    <div class="w-8 h-8 sm:w-10 sm:h-10 bg-white/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-check-circle text-sm sm:text-base"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-r from-blue-700 to-blue-800 rounded-2xl p-4 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-300 text-sm">Attendance</p>
                        <p class="text-xl sm:text-2xl font-bold">{{ $student->attendances->count() }}</p>
                    </div>
                    <div class="w-8 h-8 sm:w-10 sm:h-10 bg-white/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-calendar-check text-sm sm:text-base"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-r from-red-700 to-red-800 rounded-2xl p-4 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-red-300 text-sm">Reports</p>
                        <p class="text-xl sm:text-2xl font-bold">{{ $student->behaviorReports->count() }}</p>
                    </div>
                    <div class="w-8 h-8 sm:w-10 sm:h-10 bg-white/20 rounded-xl flex items-center justify-center">
                        <i class="fas fa-clipboard-list text-sm sm:text-base"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        <!-- Recent Tasks -->
        <div class="card">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Recent Tasks</h3>
                <span class="text-sm text-gray-500">{{ $student->tasks->count() }} total</span>
            </div>
            
            @if($student->tasks->count() > 0)
                <div class="space-y-3">
                    @foreach($student->tasks->take(4) as $task)
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between p-3 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors duration-200 space-y-2 sm:space-y-0">
                            <div class="flex-1 min-w-0 sm:pr-3">
                                <h4 class="font-medium text-gray-900 text-sm leading-tight break-words">{{ $task->title }}</h4>
                                <p class="text-xs text-gray-500">Due: {{ $task->due_date->format('M d, Y') }}</p>
                            </div>
                            <span class="px-2 py-1 text-xs rounded-full font-medium flex-shrink-0
                                @if($task->status == 'completed') bg-green-100 text-green-700
                                @elseif($task->status == 'in_progress') bg-yellow-100 text-yellow-700
                                @elseif($task->status == 'overdue') bg-red-100 text-red-700
                                @else bg-gray-100 text-gray-700 @endif">
                                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-tasks text-gray-400"></i>
                    </div>
                    <p class="text-sm text-gray-500">No tasks assigned yet</p>
                </div>
            @endif
        </div>

        <!-- Behavior Reports -->
        <div class="card">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Behavior Reports</h3>
                <span class="text-sm text-gray-500">{{ $student->behaviorReports->count() }} total</span>
            </div>
            
            @if($student->behaviorReports->count() > 0)
                <div class="space-y-3">
                    @foreach($student->behaviorReports->take(4) as $report)
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between p-3 rounded-xl transition-colors duration-200 space-y-2 sm:space-y-0
                            @if($report->behavior_type == 'positive') bg-green-50 hover:bg-green-100
                            @elseif($report->behavior_type == 'negative') bg-red-50 hover:bg-red-100
                            @else bg-yellow-50 hover:bg-yellow-100 @endif">
                            <div class="flex-1 min-w-0">
                                <h4 class="font-medium text-gray-900 text-sm">{{ $report->category }}</h4>
                                <p class="text-xs text-gray-500">{{ $report->report_date->format('M d') }} • {{ $report->reportedBy->name }}</p>
                            </div>
                            <div class="flex items-center space-x-2 flex-shrink-0">
                                <div class="flex items-center">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star text-xs {{ $i <= $report->rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                                    @endfor
                                </div>
                                <span class="w-2 h-2 rounded-full
                                    @if($report->behavior_type == 'positive') bg-green-500
                                    @elseif($report->behavior_type == 'negative') bg-red-500
                                    @else bg-yellow-500 @endif">
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-clipboard-list text-gray-400"></i>
                    </div>
                    <p class="text-sm text-gray-500">No behavior reports yet</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection