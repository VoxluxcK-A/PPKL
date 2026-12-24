@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
<div class="space-y-8">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Edit Student</h1>
            <p class="text-gray-600 mt-1">Update student information</p>
        </div>
        <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3">
            <a href="{{ route('students.show', $student) }}" class="btn btn-secondary">
                <i class="fas fa-eye mr-2"></i> View Details
            </a>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i> Back to Students
            </a>
        </div>
    </div>

    <!-- Form Card -->
    <div class="card">
        <form method="POST" action="{{ route('students.update', $student) }}">
            @csrf
            @method('PUT')
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Left Column -->
                <div class="space-y-6">
                    <div>
                        <label for="nis" class="block text-sm font-semibold text-gray-700 mb-2">Student ID (NIS)</label>
                        <input type="text" name="nis" id="nis" value="{{ old('nis', $student->nis) }}" required
                               class="form-input" placeholder="Enter student ID">
                        @error('nis')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Full Name</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $student->name) }}" required
                               class="form-input" placeholder="Enter full name">
                        @error('name')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $student->email) }}" required
                               class="form-input" placeholder="Enter email address">
                        @error('email')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">Phone Number</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone', $student->phone) }}"
                               class="form-input" placeholder="Enter phone number">
                        @error('phone')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="school" class="block text-sm font-semibold text-gray-700 mb-2">School</label>
                        <input type="text" name="school" id="school" value="{{ old('school', $student->school) }}" required
                               class="form-input" placeholder="Enter school name">
                        @error('school')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Right Column -->
                <div class="space-y-6">
                    <div>
                        <label for="major" class="block text-sm font-semibold text-gray-700 mb-2">Major</label>
                        <input type="text" name="major" id="major" value="{{ old('major', $student->major) }}" required
                               class="form-input" placeholder="Enter major/specialization">
                        @error('major')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="supervisor_id" class="block text-sm font-semibold text-gray-700 mb-2">Supervisor</label>
                        <select name="supervisor_id" id="supervisor_id" required class="form-select">
                            <option value="">Select Supervisor</option>
                            @foreach($supervisors as $supervisor)
                                <option value="{{ $supervisor->id }}" 
                                    {{ old('supervisor_id', $student->supervisor_id) == $supervisor->id ? 'selected' : '' }}>
                                    {{ $supervisor->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('supervisor_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                        <select name="status" id="status" required class="form-select">
                            <option value="active" {{ old('status', $student->status) == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="completed" {{ old('status', $student->status) == 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="terminated" {{ old('status', $student->status) == 'terminated' ? 'selected' : '' }}>Terminated</option>
                        </select>
                        @error('status')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="start_date" class="block text-sm font-semibold text-gray-700 mb-2">Start Date</label>
                            <input type="date" name="start_date" id="start_date" 
                                   value="{{ old('start_date', $student->start_date->format('Y-m-d')) }}" required
                                   class="form-input">
                            @error('start_date')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="end_date" class="block text-sm font-semibold text-gray-700 mb-2">End Date</label>
                            <input type="date" name="end_date" id="end_date" 
                                   value="{{ old('end_date', $student->end_date->format('Y-m-d')) }}" required
                                   class="form-input">
                            @error('end_date')
                                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="address" class="block text-sm font-semibold text-gray-700 mb-2">Address</label>
                        <textarea name="address" id="address" rows="4"
                                  class="form-textarea" 
                                  placeholder="Enter full address">{{ old('address', $student->address) }}</textarea>
                        @error('address')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-4 sm:space-y-0 mt-8 pt-6 border-t border-gray-200">
                @if(auth()->user()->isSuperAdmin())
                <form method="POST" action="{{ route('students.destroy', $student) }}" class="inline" id="delete-form-edit">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-danger" 
                            onclick="deleteStudent(document.getElementById('delete-form-edit'), '{{ $student->name }}')">
                        <i class="fas fa-trash mr-2"></i> Delete Student
                    </button>
                </form>
                @else
                <div></div>
                @endif

                <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-4">
                    <a href="{{ route('students.show', $student) }}" class="btn btn-secondary">
                        <i class="fas fa-times mr-2"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-2"></i> Update Student
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Warning Card -->
    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6">
        <h4 class="font-semibold text-yellow-900 mb-2">
            <i class="fas fa-exclamation-triangle mr-2"></i>Important Notes
        </h4>
        <ul class="text-sm text-yellow-800 space-y-1">
            <li>• Changing the email will also update the student's login credentials</li>
            <li>• The student's password remains their NIS (Student ID)</li>
            <li>• Deleting a student will permanently remove all their data including tasks, attendance, and reports</li>
        </ul>
    </div>
</div>
@endsection