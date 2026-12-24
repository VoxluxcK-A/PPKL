@extends('layouts.app')

@section('title', 'My Tasks')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">My Tasks</h1>

    @if($tasks->count() > 0)
        <div class="space-y-6">
            @foreach($tasks as $task)
                <div class="border rounded-lg p-6 
                    @if($task->status == 'completed') bg-green-50 border-green-200
                    @elseif($task->status == 'overdue') bg-red-50 border-red-200
                    @elseif($task->status == 'in_progress') bg-yellow-50 border-yellow-200
                    @else bg-gray-50 border-gray-200 @endif">
                    
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">{{ $task->title }}</h3>
                            <p class="text-sm text-gray-600">Assigned by: {{ $task->assignedBy->name }}</p>
                            <p class="text-sm text-gray-600">Due: {{ $task->due_date->format('d/m/Y') }}</p>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="px-2 py-1 rounded text-xs font-semibold
                                @if($task->priority == 'high') bg-red-100 text-red-800
                                @elseif($task->priority == 'medium') bg-yellow-100 text-yellow-800
                                @else bg-green-100 text-green-800 @endif">
                                {{ ucfirst($task->priority) }}
                            </span>
                            <span class="px-2 py-1 rounded text-xs font-semibold
                                @if($task->status == 'completed') bg-green-100 text-green-800
                                @elseif($task->status == 'in_progress') bg-yellow-100 text-yellow-800
                                @elseif($task->status == 'overdue') bg-red-100 text-red-800
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                            </span>
                        </div>
                    </div>

                    <div class="mb-4">
                        <p class="text-gray-700">{{ $task->description }}</p>
                    </div>

                    @if($task->latestSubmission)
                        <div class="bg-white border rounded p-4 mb-4">
                            <h4 class="font-medium text-gray-900 mb-2">Your Submission</h4>
                            <p class="text-sm text-gray-600 mb-2">Submitted: {{ $task->latestSubmission->submitted_at->format('d/m/Y H:i') }}</p>
                            <p class="text-gray-700">{{ $task->latestSubmission->submission_text }}</p>
                            
                            @if($task->latestSubmission->file_path)
                                <p class="text-sm text-blue-600 mt-2">
                                    <i class="fas fa-file"></i> File attached
                                </p>
                            @endif

                            @if($task->latestSubmission->status !== 'submitted')
                                <div class="mt-3 p-3 rounded 
                                    @if($task->latestSubmission->status == 'approved') bg-green-100
                                    @elseif($task->latestSubmission->status == 'rejected') bg-red-100
                                    @else bg-blue-100 @endif">
                                    <p class="font-medium">Status: {{ ucfirst($task->latestSubmission->status) }}</p>
                                    @if($task->latestSubmission->score)
                                        <p class="text-sm">Score: {{ $task->latestSubmission->score }}/100</p>
                                    @endif
                                    @if($task->latestSubmission->feedback)
                                        <p class="text-sm mt-1">Feedback: {{ $task->latestSubmission->feedback }}</p>
                                    @endif
                                </div>
                            @endif
                        </div>
                    @endif

                    @if($task->status !== 'completed' && !$task->latestSubmission)
                        <form method="POST" action="{{ route('tasks.submit', $task) }}" enctype="multipart/form-data" class="mt-4">
                            @csrf
                            <div class="space-y-4">
                                <div>
                                    <label for="submission_text_{{ $task->id }}" class="block text-sm font-medium text-gray-700">Your Submission</label>
                                    <textarea name="submission_text" id="submission_text_{{ $task->id }}" rows="3" required
                                              class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                              placeholder="Describe your work and findings..."></textarea>
                                </div>
                                
                                <div>
                                    <label for="file_{{ $task->id }}" class="block text-sm font-medium text-gray-700">Attach File (Optional)</label>
                                    <input type="file" name="file" id="file_{{ $task->id }}"
                                           class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                </div>
                                
                                <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                                    Submit Task
                                </button>
                            </div>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-8">
            <i class="fas fa-tasks text-gray-400 text-4xl mb-4"></i>
            <p class="text-gray-500">No tasks assigned yet</p>
        </div>
    @endif
</div>
@endsection