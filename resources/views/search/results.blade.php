@extends('layouts.app')

@section('title', 'Search Results')

@section('content')
<div class="space-y-6 md:space-y-8">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-gray-900">Search Results</h1>
            @if($query)
                <p class="text-gray-600 mt-1">Results for "<span class="font-medium break-words">{{ $query }}</span>"</p>
            @endif
        </div>
    </div>

    @if(empty($query))
        <!-- Empty Search State -->
        <div class="card text-center py-8 md:py-12">
            <div class="w-20 h-20 md:w-24 md:h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-search text-gray-400 text-2xl md:text-3xl"></i>
            </div>
            <h3 class="text-lg md:text-xl font-semibold text-gray-900 mb-2">Start Searching</h3>
            <p class="text-gray-600 mb-6">Enter a search term to find students, tasks, and more</p>
            <form action="{{ route('search') }}" method="GET" class="max-w-md mx-auto px-4">
                <div class="relative">
                    <input type="text" name="q" placeholder="    Search students, tasks..." 
                           class="form-input pl-12 w-full" autofocus>
                    <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>
                <button type="submit" class="btn btn-primary mt-4 w-full sm:w-auto">
                    <i class="fas fa-search mr-2"></i> Search
                </button>
            </form>
        </div>
    @elseif(empty($results) || (empty($results['students']) && empty($results['tasks']) && empty($results['users']) && empty($results['reports'])))
        <!-- No Results State -->
        <div class="card text-center py-8 md:py-12">
            <div class="w-20 h-20 md:w-24 md:h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-search text-gray-400 text-2xl md:text-3xl"></i>
            </div>
            <h3 class="text-lg md:text-xl font-semibold text-gray-900 mb-2">No Results Found</h3>
            <p class="text-gray-600 mb-6 break-words">We couldn't find anything matching "{{ $query }}"</p>
            <form action="{{ route('search') }}" method="GET" class="max-w-md mx-auto px-4">
                <div class="relative">
                    <input type="text" name="q" value="{{ $query }}" placeholder="    Try a different search..." 
                           class="form-input pl-12 w-full">
                    <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>
                <button type="submit" class="btn btn-primary mt-4 w-full sm:w-auto">
                    <i class="fas fa-search mr-2"></i> Search Again
                </button>
            </form>
        </div>
    @else
        <!-- Search Results -->
        <div class="space-y-6 md:space-y-8">
            <!-- Students Results -->
            @if(!empty($results['students']) && count($results['students']) > 0)
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Students ({{ count($results['students']) }})</h2>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
                    @foreach($results['students'] as $student)
                        <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl p-4 md:p-6 border border-gray-200/50 hover:shadow-md transition-all duration-200">
                            <div class="flex items-start space-x-4">
                                <div class="avatar flex-shrink-0">
                                    {{ substr($student['name'], 0, 1) }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-semibold text-gray-900 truncate">{{ $student['name'] }}</h3>
                                    <p class="text-sm text-gray-600">{{ $student['nis'] }}</p>
                                    <p class="text-sm text-gray-600 truncate">{{ $student['school'] }}</p>
                                    <p class="text-sm text-gray-600 truncate">{{ $student['major'] }}</p>
                                    <div class="mt-3">
                                        <span class="badge badge-success">
                                            {{ ucfirst($student['status']) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Tasks Results -->
            @if(!empty($results['tasks']) && count($results['tasks']) > 0)
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Tasks ({{ count($results['tasks']) }})</h2>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-6">
                    @foreach($results['tasks'] as $task)
                        <div class="task-card {{ $task['status'] }} hover-lift">
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between space-y-2 sm:space-y-0 mb-4">
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-semibold text-gray-900 text-lg mb-2 break-words">{{ $task['title'] }}</h3>
                                    <p class="text-gray-600 text-sm mb-3 break-words">{{ Str::limit($task['description'], 150) }}</p>
                                </div>
                                <div class="flex flex-row sm:flex-col sm:items-end space-x-2 sm:space-x-0 sm:space-y-2 flex-shrink-0">
                                    <span class="badge 
                                        @if($task['priority'] == 'high') badge-danger
                                        @elseif($task['priority'] == 'medium') badge-warning
                                        @else badge-success @endif">
                                        {{ ucfirst($task['priority']) }}
                                    </span>
                                    <span class="badge 
                                        @if($task['status'] == 'completed') badge-success
                                        @elseif($task['status'] == 'in_progress') badge-warning
                                        @elseif($task['status'] == 'overdue') badge-danger
                                        @else badge-secondary @endif">
                                        {{ ucfirst(str_replace('_', ' ', $task['status'])) }}
                                    </span>
                                </div>
                            </div>

                            <div class="flex items-center space-x-4 mb-4">
                                <div class="flex items-center space-x-2">
                                    <div class="avatar-sm flex-shrink-0">
                                        {{ substr($task['assigned_to']['name'], 0, 1) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-medium text-gray-900 truncate">{{ $task['assigned_to']['name'] }}</p>
                                        <p class="text-xs text-gray-500">{{ $task['assigned_to']['nis'] }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between text-sm text-gray-500">
                                <span>Due: {{ \Carbon\Carbon::parse($task['due_date'])->format('M d, Y') }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Users Results (Super Admin only) -->
            @if(auth()->user()->isSuperAdmin() && !empty($results['users']) && count($results['users']) > 0)
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Users ({{ count($results['users']) }})</h2>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-6">
                    @foreach($results['users'] as $user)
                        <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-2xl p-4 md:p-6 border border-gray-200/50">
                            <div class="flex items-start space-x-4">
                                <div class="avatar flex-shrink-0">
                                    {{ substr($user['name'], 0, 1) }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-semibold text-gray-900 truncate">{{ $user['name'] }}</h3>
                                    <p class="text-sm text-gray-600 truncate">{{ $user['email'] }}</p>
                                    <div class="mt-3">
                                        <span class="badge 
                                            @if($user['role']['name'] == 'super_admin') badge-danger
                                            @elseif($user['role']['name'] == 'admin') badge-warning
                                            @else badge-info @endif">
                                            {{ $user['role']['display_name'] }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Behavior Reports Results -->
            @if(!empty($results['reports']) && count($results['reports']) > 0)
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Behavior Reports ({{ count($results['reports']) }})</h2>
                </div>
                <div class="space-y-4">
                    @foreach($results['reports'] as $report)
                        <div class="behavior-card {{ $report['behavior_type'] }}">
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between space-y-3 sm:space-y-0">
                                <div class="flex items-start space-x-3 min-w-0 flex-1">
                                    <div class="avatar-sm flex-shrink-0">
                                        {{ substr($report['student']['name'], 0, 1) }}
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <h4 class="font-semibold text-gray-900 break-words">{{ $report['student']['name'] }}</h4>
                                        <p class="text-sm text-gray-600 break-words">{{ $report['category'] }}</p>
                                        <p class="text-sm text-gray-600 mt-1 break-words">{{ Str::limit($report['description'], 120) }}</p>
                                        <p class="text-xs text-gray-500 mt-1">by {{ $report['reported_by']['name'] }}</p>
                                    </div>
                                </div>
                                <div class="text-left sm:text-right flex-shrink-0">
                                    <div class="flex items-center space-x-1 mb-1 justify-start sm:justify-end">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star text-xs {{ $i <= $report['rating'] ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                                        @endfor
                                    </div>
                                    <p class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($report['report_date'])->format('M d') }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    @endif
</div>
@endsection