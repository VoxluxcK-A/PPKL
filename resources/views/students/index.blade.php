@extends('layouts.app')

@section('title', 'Students Management')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">
                @if(auth()->user()->isSuperAdmin())
                    Students Management
                @else
                    My Students
                @endif
            </h1>
            <p class="text-gray-600 mt-1">
                @if(auth()->user()->isSuperAdmin())
                    Manage all students in the system
                @else
                    Students under your supervision
                @endif
            </p>
        </div>
        @if(auth()->user()->isSuperAdmin())
        <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3">
            <a href="{{ route('export.students') }}" class="btn btn-success justify-center">
                <i class="fas fa-download mr-2"></i>
                Export CSV
            </a>
            <a href="{{ route('students.create') }}" class="btn btn-primary justify-center">
                <i class="fas fa-plus mr-2"></i>
                Add New Student
            </a>
        </div>
        @else
        <div class="flex">
            <a href="{{ route('students.create') }}" class="btn btn-primary justify-center">
                <i class="fas fa-plus mr-2"></i>
                Add New Student
            </a>
        </div>
        @endif
    </div>

    @if($students->count() > 0)
        <div class="card">
            <div class="overflow-x-auto">
                <table class="table">
                    <thead>
                        <tr>
                            <th class="min-w-48">Student</th>
                            <th class="min-w-40">School & Major</th>
                            <th class="min-w-32">Period</th>
                            @if(auth()->user()->isSuperAdmin())
                            <th class="min-w-32">Supervisor</th>
                            @endif
                            <th class="min-w-20">Status</th>
                            <th class="min-w-32">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $student)
                            <tr>
                                <td>
                                    <div class="flex items-center space-x-3">
                                        <div class="avatar-sm flex-shrink-0">
                                            {{ substr($student->name, 0, 1) }}
                                        </div>
                                        <div class="min-w-0">
                                            <div class="font-medium text-gray-900 truncate">{{ $student->name }}</div>
                                            <div class="text-sm text-gray-500 truncate">{{ $student->nis }}</div>
                                            <div class="text-sm text-gray-500 truncate">{{ $student->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="text-sm text-gray-900 truncate">{{ $student->school }}</div>
                                    <div class="text-sm text-gray-500 truncate">{{ $student->major }}</div>
                                </td>
                                <td>
                                    <div class="text-sm text-gray-900">{{ $student->start_date->format('d/m/Y') }}</div>
                                    <div class="text-sm text-gray-500">to {{ $student->end_date->format('d/m/Y') }}</div>
                                </td>
                                @if(auth()->user()->isSuperAdmin())
                                <td class="text-sm text-gray-900">
                                    <span class="truncate block">{{ $student->supervisor ? $student->supervisor->name : 'Not assigned' }}</span>
                                </td>
                                @endif
                                <td>
                                    <span class="badge 
                                        @if($student->status == 'active') badge-success
                                        @elseif($student->status == 'completed') badge-info
                                        @else badge-danger @endif">
                                        {{ ucfirst($student->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="flex items-center space-x-2">
                                        <a href="{{ route('students.show', $student) }}" class="w-8 h-8 bg-blue-100 hover:bg-blue-200 text-blue-600 rounded-full flex items-center justify-center transition-colors flex-shrink-0">
                                            <i class="fas fa-eye text-xs"></i>
                                        </a>
                                        @if(auth()->user()->isSuperAdmin() || (auth()->user()->isAdmin() && $student->supervisor_id === auth()->user()->id))
                                        <a href="{{ route('students.edit', $student) }}" class="w-8 h-8 bg-green-100 hover:bg-green-200 text-green-600 rounded-full flex items-center justify-center transition-colors flex-shrink-0">
                                            <i class="fas fa-edit text-xs"></i>
                                        </a>
                                        @endif
                                        @if(auth()->user()->isSuperAdmin())
                                        <form method="POST" action="{{ route('students.destroy', $student) }}" class="inline" id="delete-form-{{ $student->id }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="w-8 h-8 bg-red-100 hover:bg-red-200 text-red-600 rounded-full flex items-center justify-center transition-colors flex-shrink-0" 
                                                    onclick="deleteStudent(document.getElementById('delete-form-{{ $student->id }}'), '{{ $student->name }}')">
                                                <i class="fas fa-trash text-xs"></i>
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @if($students->hasPages())
        <div class="pagination-wrapper mt-6">
            <div class="pagination-info">
                @if($students->total() > 0)
                    Showing {{ $students->firstItem() }} to {{ $students->lastItem() }} of {{ $students->total() }} results
                @endif
            </div>
            <div class="pagination-links">
                {{ $students->links() }}
            </div>
        </div>
        @endif
    @else
        <div class="card">
            <div class="text-center py-12">
                <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-users text-gray-400 text-xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">
                    @if(auth()->user()->isSuperAdmin())
                        No students found
                    @else
                        No students assigned to you
                    @endif
                </h3>
                <p class="text-gray-500 mb-6">
                    @if(auth()->user()->isSuperAdmin())
                        Get started by adding your first student to the system.
                    @else
                        You don't have any students under your supervision yet.
                    @endif
                </p>
                @if(auth()->user()->isSuperAdmin())
                <a href="{{ route('students.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus mr-2"></i>
                    Add First Student
                </a>
                @else
                <a href="{{ route('students.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus mr-2"></i>
                    Add First Student
                </a>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection