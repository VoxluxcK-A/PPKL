@extends('layouts.app')

@section('title', 'Create New Task')

@section('content')
<div class="space-y-8">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Create New Task</h1>
            <p class="text-gray-600 mt-1">Assign a new task to a student</p>
        </div>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-2"></i> Back to Tasks
        </a>
    </div>

    <!-- Form Card -->
    <div class="card">
        <form method="POST" action="{{ route('tasks.store') }}">
            @csrf
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Left Column -->
                <div class="space-y-6">
                    <div>
                        <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">Task Title</label>
                        <input type="text" name="title" id="title" value="{{ old('title') }}" required
                               class="form-input" placeholder="Enter task title">
                        @error('title')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="assigned_to" class="block text-sm font-semibold text-gray-700 mb-2">Assign To Student</label>
                        <select name="assigned_to" id="assigned_to" required class="form-select">
                            <option value="">Select Student</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" {{ old('assigned_to') == $student->id ? 'selected' : '' }}>
                                    {{ $student->name }} ({{ $student->nis }})
                                </option>
                            @endforeach
                        </select>
                        @error('assigned_to')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="due_date" class="block text-sm font-semibold text-gray-700 mb-2">Due Date</label>
                        <input type="date" name="due_date" id="due_date" value="{{ old('due_date') }}" required
                               class="form-input" min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                        @error('due_date')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="priority" class="block text-sm font-semibold text-gray-700 mb-2">Priority Level</label>
                        <select name="priority" id="priority" required class="form-select">
                            <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>
                                Low Priority
                            </option>
                            <option value="medium" {{ old('priority') == 'medium' ? 'selected' : '' }}>
                                Medium Priority
                            </option>
                            <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>
                                High Priority
                            </option>
                        </select>
                        @error('priority')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Right Column -->
                <div class="space-y-6">
                    <div>
                        <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">Task Description</label>
                        <textarea name="description" id="description" rows="8" required
                                  class="form-textarea" 
                                  placeholder="Provide detailed instructions for the task...">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Task Guidelines -->
                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                        <h4 class="font-semibold text-blue-900 mb-2">
                            <i class="fas fa-lightbulb mr-2"></i>Task Guidelines
                        </h4>
                        <ul class="text-sm text-blue-800 space-y-1">
                            <li>• Be specific about what needs to be accomplished</li>
                            <li>• Include any resources or references needed</li>
                            <li>• Set clear expectations for deliverables</li>
                            <li>• Consider the student's skill level and experience</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex flex-col sm:flex-row sm:justify-end space-y-3 sm:space-y-0 sm:space-x-4 mt-8 pt-6 border-t border-gray-200">
                <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times mr-2"></i> Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-plus mr-2"></i> Create Task
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Auto-set minimum date to tomorrow
document.addEventListener('DOMContentLoaded', function() {
    const dueDateInput = document.getElementById('due_date');
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    dueDateInput.min = tomorrow.toISOString().split('T')[0];
});
</script>
@endsection