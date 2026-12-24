@extends('layouts.app')

@section('title', 'Create Behavior Report')

@section('content')
<div class="space-y-8">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Create Behavior Report</h1>
            <p class="text-gray-600 mt-1">Record student behavior and performance</p>
        </div>
        <a href="{{ route('behavior-reports.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-2"></i> Back to Reports
        </a>
    </div>

    <!-- Form Card -->
    <div class="card">
        <form method="POST" action="{{ route('behavior-reports.store') }}">
            @csrf
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Left Column -->
                <div class="space-y-6">
                    <div>
                        <label for="student_id" class="block text-sm font-semibold text-gray-700 mb-2">Student</label>
                        <select name="student_id" id="student_id" required class="form-select">
                            <option value="">Select Student</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                    {{ $student->name }} ({{ $student->nis }})
                                </option>
                            @endforeach
                        </select>
                        @error('student_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="report_date" class="block text-sm font-semibold text-gray-700 mb-2">Report Date</label>
                        <input type="date" name="report_date" id="report_date" value="{{ old('report_date', date('Y-m-d')) }}" required
                               class="form-input">
                        @error('report_date')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="behavior_type" class="block text-sm font-semibold text-gray-700 mb-2">Behavior Type</label>
                        <select name="behavior_type" id="behavior_type" required class="form-select">
                            <option value="">Select Type</option>
                            <option value="positive" {{ old('behavior_type') == 'positive' ? 'selected' : '' }}>Positive</option>
                            <option value="neutral" {{ old('behavior_type') == 'neutral' ? 'selected' : '' }}>Neutral</option>
                            <option value="negative" {{ old('behavior_type') == 'negative' ? 'selected' : '' }}>Negative</option>
                        </select>
                        @error('behavior_type')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="category" class="block text-sm font-semibold text-gray-700 mb-2">Category</label>
                        <select name="category" id="category" required class="form-select">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category }}" {{ old('category') == $category ? 'selected' : '' }}>
                                    {{ $category }}
                                </option>
                            @endforeach
                        </select>
                        @error('category')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="rating" class="block text-sm font-semibold text-gray-700 mb-2">Rating (1-5)</label>
                        <select name="rating" id="rating" required class="form-select">
                            <option value="">Select Rating</option>
                            @for($i = 1; $i <= 5; $i++)
                                <option value="{{ $i }}" {{ old('rating') == $i ? 'selected' : '' }}>
                                    {{ $i }} {{ $i == 1 ? '(Poor)' : ($i == 5 ? '(Excellent)' : '') }}
                                </option>
                            @endfor
                        </select>
                        @error('rating')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Right Column -->
                <div class="space-y-6">
                    <div>
                        <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
                        <textarea name="description" id="description" rows="8" required
                                  class="form-textarea"
                                  placeholder="Describe the behavior in detail...">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="notes" class="block text-sm font-semibold text-gray-700 mb-2">Additional Notes (Optional)</label>
                        <textarea name="notes" id="notes" rows="4"
                                  class="form-textarea"
                                  placeholder="Any additional notes or recommendations...">{{ old('notes') }}</textarea>
                        @error('notes')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Report Guidelines -->
                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                        <h4 class="font-semibold text-blue-900 mb-2">
                            <i class="fas fa-lightbulb mr-2"></i>Report Guidelines
                        </h4>
                        <ul class="text-sm text-blue-800 space-y-1">
                            <li>• Be objective and factual in your description</li>
                            <li>• Include specific examples and context</li>
                            <li>• Consider the impact on team and work environment</li>
                            <li>• Provide constructive feedback when possible</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex flex-col sm:flex-row sm:justify-end space-y-3 sm:space-y-0 sm:space-x-4 mt-8 pt-6 border-t border-gray-200">
                <a href="{{ route('behavior-reports.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times mr-2"></i> Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-plus mr-2"></i> Create Report
                </button>
            </div>
        </form>
    </div>
</div>
@endsection