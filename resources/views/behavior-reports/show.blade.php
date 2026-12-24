@extends('layouts.app')

@section('title', 'Behavior Report Details')

@section('content')
<div class="space-y-8">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Behavior Report Details</h1>
            <p class="text-gray-600 mt-1">View complete behavior report information</p>
        </div>
        <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3">
            @if(!auth()->user()->isSuperAdmin() && $behaviorReport->reported_by === auth()->id())
                <a href="{{ route('behavior-reports.edit', $behaviorReport) }}" class="btn btn-primary">
                    <i class="fas fa-edit mr-2"></i> Edit Report
                </a>
            @endif
            <a href="{{ route('behavior-reports.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-2"></i> Back to Reports
            </a>
        </div>
    </div>

    <!-- Report Details -->
    <div class="behavior-card {{ $behaviorReport->behavior_type }}">
        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between space-y-4 lg:space-y-0 mb-6">
            <div class="flex items-start space-x-4">
                <div class="avatar flex-shrink-0">
                    {{ substr($behaviorReport->student->name, 0, 1) }}
                </div>
                <div class="min-w-0 flex-1">
                    <h2 class="text-2xl font-bold text-gray-900 break-words">{{ $behaviorReport->student->name }}</h2>
                    <p class="text-gray-600 mt-1 break-words">{{ $behaviorReport->student->nis }} • {{ $behaviorReport->student->school }}</p>
                    <p class="text-gray-600 break-words">{{ $behaviorReport->student->major }}</p>
                </div>
            </div>
            <div class="text-left lg:text-right flex-shrink-0">
                <div class="flex items-center space-x-1 mb-2 justify-start lg:justify-end">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="fas fa-star text-lg {{ $i <= $behaviorReport->rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                    @endfor
                </div>
                <p class="text-sm text-gray-500">Rating: {{ $behaviorReport->rating }}/5</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 lg:gap-8 mb-6">
            <div>
                <h3 class="font-semibold text-gray-900 mb-4">Report Information</h3>
                <div class="space-y-3">
                    <div>
                        <label class="text-sm font-medium text-gray-500">Report Date</label>
                        <p class="text-gray-900 break-words">{{ $behaviorReport->report_date->format('l, F d, Y') }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Category</label>
                        <p class="text-gray-900 break-words">{{ $behaviorReport->category }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Behavior Type</label>
                        <span class="badge 
                            @if($behaviorReport->behavior_type == 'positive') badge-success
                            @elseif($behaviorReport->behavior_type == 'negative') badge-danger
                            @else badge-warning @endif">
                            {{ ucfirst($behaviorReport->behavior_type) }}
                        </span>
                    </div>
                </div>
            </div>

            <div>
                <h3 class="font-semibold text-gray-900 mb-4">Reported By</h3>
                <div class="space-y-3">
                    <div>
                        <label class="text-sm font-medium text-gray-500">Reporter</label>
                        <p class="text-gray-900 break-words">{{ $behaviorReport->reportedBy->name }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Role</label>
                        <p class="text-gray-900">{{ $behaviorReport->reportedBy->role->display_name }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Created</label>
                        <p class="text-gray-900">{{ $behaviorReport->created_at->format('M d, Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="mb-6">
            <h3 class="font-semibold text-gray-900 mb-3">Description</h3>
            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-gray-700 leading-relaxed break-words">{{ $behaviorReport->description }}</p>
            </div>
        </div>

        @if($behaviorReport->notes)
        <div>
            <h3 class="font-semibold text-gray-900 mb-3">Additional Notes</h3>
            <div class="bg-blue-50 rounded-xl p-4">
                <p class="text-blue-800 leading-relaxed break-words">{{ $behaviorReport->notes }}</p>
            </div>
        </div>
        @endif
    </div>

    <!-- Student Summary -->
    <div class="card">
        <div class="card-header">
            <h2 class="card-title">Student Summary</h2>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="text-center">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-thumbs-up text-green-600 text-xl"></i>
                </div>
                <p class="text-2xl font-bold text-gray-900">{{ $behaviorReport->student->behaviorReports->where('behavior_type', 'positive')->count() }}</p>
                <p class="text-sm text-gray-600">Positive Reports</p>
            </div>
            
            <div class="text-center">
                <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-minus text-yellow-600 text-xl"></i>
                </div>
                <p class="text-2xl font-bold text-gray-900">{{ $behaviorReport->student->behaviorReports->where('behavior_type', 'neutral')->count() }}</p>
                <p class="text-sm text-gray-600">Neutral Reports</p>
            </div>
            
            <div class="text-center">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-thumbs-down text-red-600 text-xl"></i>
                </div>
                <p class="text-2xl font-bold text-gray-900">{{ $behaviorReport->student->behaviorReports->where('behavior_type', 'negative')->count() }}</p>
                <p class="text-sm text-gray-600">Negative Reports</p>
            </div>
        </div>
    </div>
</div>
@endsection