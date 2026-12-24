@extends('layouts.app')

@section('title', 'Behavior Reports')

@section('content')
<div class="space-y-6">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
        <div>
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Behavior Reports</h1>
            <p class="text-gray-600 mt-1">Track and manage student behavior reports</p>
        </div>
        @if(!auth()->user()->isSuperAdmin())
            <a href="{{ route('behavior-reports.create') }}" class="btn btn-primary justify-center">
                <i class="fas fa-plus mr-2"></i> Create New Report
            </a>
        @endif
    </div>

    @if($reports->count() > 0)
        <div class="space-y-4 sm:space-y-6">
            @foreach($reports as $report)
                <div class="card border-l-4 
                    @if($report->behavior_type == 'positive') border-l-green-400 bg-green-50/30
                    @elseif($report->behavior_type == 'negative') border-l-red-400 bg-red-50/30
                    @else border-l-yellow-400 bg-yellow-50/30 @endif">
                    
                    <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between space-y-4 lg:space-y-0 mb-4">
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between space-y-2 sm:space-y-0 mb-2">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900">{{ $report->student->name }}</h3>
                                    <p class="text-sm text-gray-600">{{ $report->student->nis }} - {{ $report->category }}</p>
                                    <p class="text-sm text-gray-600">{{ $report->report_date->format('d/m/Y') }}</p>
                                </div>
                                <div class="flex items-center space-x-2 flex-shrink-0">
                                    <div class="flex items-center space-x-1">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star text-sm {{ $i <= $report->rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                                        @endfor
                                    </div>
                                    <span class="px-2 py-1 rounded text-xs font-semibold
                                        @if($report->behavior_type == 'positive') bg-green-100 text-green-800
                                        @elseif($report->behavior_type == 'negative') bg-red-100 text-red-800
                                        @else bg-yellow-100 text-yellow-800 @endif">
                                        {{ ucfirst($report->behavior_type) }}
                                    </span>
                                </div>
                            </div>

                            <div class="mb-4">
                                <p class="text-gray-700 break-words">{{ $report->description }}</p>
                                @if($report->notes)
                                    <p class="text-sm text-gray-600 mt-2 break-words"><strong>Notes:</strong> {{ $report->notes }}</p>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-3 sm:space-y-0 pt-4 border-t border-gray-200">
                        <p class="text-sm text-gray-500">
                            Reported by: {{ $report->reportedBy->name }}
                        </p>
                        
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('behavior-reports.show', $report) }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-eye mr-1"></i> View
                            </a>
                            @if(!auth()->user()->isSuperAdmin() && $report->reported_by === auth()->id())
                                <a href="{{ route('behavior-reports.edit', $report) }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-edit mr-1"></i> Edit
                                </a>
                                <form method="POST" action="{{ route('behavior-reports.destroy', $report) }}" class="inline" id="delete-report-form-{{ $report->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-danger btn-sm" 
                                            onclick="deleteBehaviorReport(document.getElementById('delete-report-form-{{ $report->id }}'))">
                                        <i class="fas fa-trash mr-1"></i> Delete
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($reports->hasPages())
        <div class="pagination-wrapper mt-6">
            <div class="pagination-info">
                @if($reports->total() > 0)
                    Showing {{ $reports->firstItem() }} to {{ $reports->lastItem() }} of {{ $reports->total() }} results
                @endif
            </div>
            <div class="pagination-links">
                {{ $reports->links() }}
            </div>
        </div>
        @endif
    @else
        <div class="card text-center py-12">
            <div class="w-20 h-20 sm:w-24 sm:h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-clipboard-list text-gray-400 text-2xl sm:text-3xl"></i>
            </div>
            <h3 class="text-lg sm:text-xl font-semibold text-gray-900 mb-2">No behavior reports found</h3>
            <p class="text-gray-500 px-4">
                @if(auth()->user()->isSuperAdmin())
                    Behavior reports will appear here when admins create them
                @else
                    Get started by creating your first behavior report
                @endif
            </p>
            @if(!auth()->user()->isSuperAdmin())
                <a href="{{ route('behavior-reports.create') }}" class="btn btn-primary mt-6">
                    <i class="fas fa-plus mr-2"></i> Create First Report
                </a>
            @endif
        </div>
    @endif
</div>
@endsection