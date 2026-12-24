@extends('layouts.app')

@section('title', 'Task Details')

@section('content')
<div class="space-y-6">
    <!-- Task Details Card -->
    <div class="card">
        <div class="flex flex-col lg:flex-row lg:justify-between lg:items-start space-y-4 lg:space-y-0 mb-6">
            <div class="flex-1">
                <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ $task->title }}</h1>
                <p class="text-gray-600">{{ $task->description }}</p>
            </div>
            <div class="flex flex-row lg:flex-col lg:items-end space-x-2 lg:space-x-0 lg:space-y-2">
                <span class="px-3 py-1 rounded text-sm font-semibold whitespace-nowrap
                    @if($task->priority == 'high') bg-red-100 text-red-800
                    @elseif($task->priority == 'medium') bg-yellow-100 text-yellow-800
                    @else bg-green-100 text-green-800 @endif">
                    {{ ucfirst($task->priority) }} Priority
                </span>
                <span class="px-3 py-1 rounded text-sm font-semibold whitespace-nowrap
                    @if($task->status == 'completed') bg-green-100 text-green-800
                    @elseif($task->status == 'in_progress') bg-yellow-100 text-yellow-800
                    @elseif($task->status == 'overdue') bg-red-100 text-red-800
                    @else bg-gray-100 text-gray-800 @endif">
                    {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                </span>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <div>
                <h3 class="text-sm font-medium text-gray-500">Assigned By</h3>
                <p class="text-lg text-gray-900">{{ $task->assignedBy->name }}</p>
            </div>
            <div>
                <h3 class="text-sm font-medium text-gray-500">Assigned To</h3>
                <p class="text-lg text-gray-900">{{ $task->assignedTo->name }}</p>
                <p class="text-sm text-gray-600">{{ $task->assignedTo->nis }}</p>
            </div>
            <div>
                <h3 class="text-sm font-medium text-gray-500">Due Date</h3>
                <p class="text-lg text-gray-900">{{ $task->due_date->format('d/m/Y') }}</p>
                @if($task->due_date->isPast() && $task->status !== 'completed')
                    <p class="text-sm text-red-600">Overdue</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Submissions -->
    <div class="card">
        <h2 class="text-xl font-semibold text-gray-900 mb-4">Submissions</h2>
        
        @if($task->submissions->count() > 0)
            <div class="space-y-6">
                @foreach($task->submissions as $submission)
                    <div class="border rounded-lg p-6 
                        @if($submission->status == 'approved') bg-green-50 border-green-200
                        @elseif($submission->status == 'rejected') bg-red-50 border-red-200
                        @elseif($submission->status == 'reviewed') bg-blue-50 border-blue-200
                        @else bg-yellow-50 border-yellow-200 @endif">
                        
                        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start space-y-2 sm:space-y-0 mb-4">
                            <div>
                                <h3 class="font-semibold text-gray-900">Submission #{{ $loop->iteration }}</h3>
                                <p class="text-sm text-gray-600">Submitted: {{ $submission->submitted_at->format('d/m/Y H:i') }}</p>
                            </div>
                            <span class="px-2 py-1 rounded text-xs font-semibold self-start
                                @if($submission->status == 'approved') bg-green-100 text-green-800
                                @elseif($submission->status == 'rejected') bg-red-100 text-red-800
                                @elseif($submission->status == 'reviewed') bg-blue-100 text-blue-800
                                @else bg-yellow-100 text-yellow-800 @endif">
                                {{ ucfirst($submission->status) }}
                            </span>
                        </div>

                        <div class="mb-4">
                            <h4 class="font-medium text-gray-900 mb-2">Submission Text:</h4>
                            <p class="text-gray-700 break-words">{{ $submission->submission_text }}</p>
                        </div>

                        @if($submission->file_path)
                            <div class="mb-4">
                                <h4 class="font-medium text-gray-900 mb-2">Attached File:</h4>
                                <a href="{{ asset("storage/{$submission->file_path}") }}" target="_blank" 
                                   class="text-blue-600 hover:text-blue-800 break-all">
                                    <i class="fas fa-file mr-1"></i> View File
                                </a>
                            </div>
                        @endif

                        @if($submission->status !== 'submitted')
                            <div class="border-t pt-4">
                                <h4 class="font-medium text-gray-900 mb-2">Review:</h4>
                                @if($submission->score)
                                    <p class="text-sm text-gray-700 mb-1">
                                        <strong>Score:</strong> {{ $submission->score }}/100
                                    </p>
                                @endif
                                @if($submission->feedback)
                                    <p class="text-sm text-gray-700 mb-1 break-words">
                                        <strong>Feedback:</strong> {{ $submission->feedback }}
                                    </p>
                                @endif
                                <p class="text-xs text-gray-500">
                                    Reviewed by {{ $submission->reviewedBy->name }} on {{ $submission->reviewed_at->format('d/m/Y H:i') }}
                                </p>
                            </div>
                        @else
                            <!-- Review Form -->
                            @if(auth()->user()->isAdmin())
                                <div class="border-t pt-4">
                                    <h4 class="font-medium text-gray-900 mb-3">Review Submission:</h4>
                                    <form method="POST" action="{{ route('tasks.review', $task) }}">
                                        @csrf
                                        <input type="hidden" name="submission_id" value="{{ $submission->id }}">
                                        
                                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                                            <div>
                                                <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                                                <select name="status" id="status" required
                                                        class="form-select">
                                                    <option value="approved">Approved</option>
                                                    <option value="rejected">Rejected</option>
                                                </select>
                                            </div>
                                            
                                            <div>
                                                <label for="score" class="block text-sm font-medium text-gray-700">Score (0-100)</label>
                                                <input type="number" name="score" id="score" min="0" max="100"
                                                       class="form-input">
                                            </div>
                                        </div>
                                        
                                        <div class="mb-4">
                                            <label for="feedback" class="block text-sm font-medium text-gray-700">Feedback</label>
                                            <textarea name="feedback" id="feedback" rows="3"
                                                      class="form-textarea"
                                                      placeholder="Provide feedback to the student..."></textarea>
                                        </div>
                                        
                                        <button type="submit" class="btn btn-primary">
                                            Submit Review
                                        </button>
                                    </form>
                                </div>
                            @endif
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-8">
                <i class="fas fa-file-upload text-gray-400 text-4xl mb-4"></i>
                <p class="text-gray-500">No submissions yet</p>
            </div>
        @endif
    </div>

    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-4 sm:space-y-0">
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-2"></i> Back to Tasks
        </a>
        @if(!auth()->user()->isSuperAdmin() && $task->assigned_by === auth()->id())
            <div class="flex items-center space-x-2 justify-center sm:justify-end">
                <a href="{{ route('tasks.edit', $task) }}" 
                   class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-blue-100 text-blue-600 hover:bg-blue-200 transition-colors duration-200" 
                   title="Edit Task">
                    <i class="fas fa-edit"></i>
                </a>
                <form method="POST" action="{{ route('tasks.destroy', $task) }}" class="inline" id="delete-task-show-form">
                    @csrf
                    @method('DELETE')
                    <button type="button" 
                            class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-red-100 text-red-600 hover:bg-red-200 transition-colors duration-200" 
                            title="Delete Task"
                            onclick="deleteTask(document.getElementById('delete-task-show-form'), '{{ $task->title }}')">
                        <i class="fas fa-trash"></i>
                    </button>
                </form>
            </div>
        @endif
    </div>
</div>
@endsection