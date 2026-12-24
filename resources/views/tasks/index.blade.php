@extends('layouts.app')

@section('title', 'Tasks Management')

@section('content')
<div class="space-y-6 sm:space-y-8">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Tasks Management</h1>
            <p class="text-gray-600 mt-1">Manage and track all assigned tasks</p>
        </div>
        @if(!auth()->user()->isSuperAdmin())
            <a href="{{ route('tasks.create') }}" class="btn btn-primary hover-lift justify-center">
                <i class="fas fa-plus mr-2"></i> Create New Task
            </a>
        @endif
    </div>

    @if($tasks->count() > 0)
        <!-- Tasks Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 sm:gap-6">
            @foreach($tasks as $task)
                <div class="task-card {{ $task->status }} hover-lift">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between space-y-3 sm:space-y-0 mb-4">
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-gray-900 text-base sm:text-lg mb-2 break-words">{{ $task->title }}</h3>
                            <p class="text-gray-600 text-sm mb-3 line-clamp-3 break-words">{{ $task->description }}</p>
                        </div>
                        <div class="flex flex-row sm:flex-col items-start sm:items-end space-x-2 sm:space-x-0 sm:space-y-2 sm:ml-4 flex-shrink-0">
                            <span class="badge 
                                @if($task->priority == 'high') badge-danger
                                @elseif($task->priority == 'medium') badge-warning
                                @else badge-success @endif">
                                {{ ucfirst($task->priority) }}
                            </span>
                            <span class="badge 
                                @if($task->status == 'completed') badge-success
                                @elseif($task->status == 'in_progress') badge-warning
                                @elseif($task->status == 'overdue') badge-danger
                                @else badge-secondary @endif">
                                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center space-x-4 mb-4">
                        <div class="flex items-center space-x-2 min-w-0 flex-1">
                            <div class="avatar-sm flex-shrink-0">
                                {{ substr($task->assignedTo->name, 0, 1) }}
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium text-gray-900 truncate">{{ $task->assignedTo->name }}</p>
                                <p class="text-xs text-gray-500 truncate">{{ $task->assignedTo->nis }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between text-sm text-gray-500 mb-4 space-y-1 sm:space-y-0">
                        <span>Due: {{ $task->due_date->format('M d, Y') }}</span>
                        @if($task->due_date->isPast() && $task->status !== 'completed')
                            <span class="text-red-500 font-medium">Overdue</span>
                        @endif
                    </div>

                    <div class="flex justify-center items-center space-x-1">
                        <a href="{{ route('tasks.show', $task) }}" 
                           class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-blue-100 text-blue-600 hover:bg-blue-200 transition-colors duration-200" 
                           title="View Details">
                            <i class="fas fa-eye text-sm"></i>
                        </a>
                        @if(!auth()->user()->isSuperAdmin() && $task->assigned_by === auth()->id())
                            <a href="{{ route('tasks.edit', $task) }}" 
                               class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-green-100 text-green-600 hover:bg-green-200 transition-colors duration-200" 
                               title="Edit Task">
                                <i class="fas fa-edit text-sm"></i>
                            </a>
                            <form method="POST" action="{{ route('tasks.destroy', $task) }}" class="inline" id="delete-task-form-{{ $task->id }}">
                                @csrf
                                @method('DELETE')
                                <button type="button" 
                                        class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-red-100 text-red-600 hover:bg-red-200 transition-colors duration-200" 
                                        title="Delete Task"
                                        onclick="deleteTask(document.getElementById('delete-task-form-{{ $task->id }}'), '{{ $task->title }}')">
                                    <i class="fas fa-trash text-sm"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        @if($tasks->hasPages())
        <div class="pagination-wrapper mt-6">
            <div class="pagination-info">
                @if($tasks->total() > 0)
                    Showing {{ $tasks->firstItem() }} to {{ $tasks->lastItem() }} of {{ $tasks->total() }} results
                @endif
            </div>
            <div class="pagination-links">
                {{ $tasks->links() }}
            </div>
        </div>
        @endif
    @else
        <!-- Empty State -->
        <div class="card text-center py-12">
            <div class="w-20 h-20 sm:w-24 sm:h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-tasks text-gray-400 text-2xl sm:text-3xl"></i>
            </div>
            <h3 class="text-lg sm:text-xl font-semibold text-gray-900 mb-2">No tasks found</h3>
            <p class="text-gray-600 mb-6 px-4">
                @if(auth()->user()->isSuperAdmin())
                    Tasks will appear here when admins create them
                @else
                    Get started by creating your first task
                @endif
            </p>
            @if(!auth()->user()->isSuperAdmin())
                <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus mr-2"></i> Create First Task
                </a>
            @endif
        </div>
    @endif
</div>
@endsection