@extends('layouts.app')

@section('title', 'Student Dashboard')

@section('content')
<div class="space-y-6 sm:space-y-8">
    <!-- Student Profile Card -->
    <div class="card">
        <div class="flex flex-col sm:flex-row sm:items-center space-y-4 sm:space-y-0 sm:space-x-6">
            <div class="w-16 h-16 sm:w-20 sm:h-20 bg-gradient-to-r from-teal-500 to-teal-600 rounded-2xl flex items-center justify-center mx-auto sm:mx-0">
                <span class="text-white text-xl sm:text-2xl font-bold">{{ substr($student->name, 0, 1) }}</span>
            </div>
            <div class="flex-1 text-center sm:text-left">
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">{{ $student->name }}</h1>
                <p class="text-gray-600 mt-1">{{ $student->nis }} • {{ $student->major }}</p>
                <p class="text-gray-600 truncate">{{ $student->school }}</p>
                <div class="flex flex-col sm:flex-row sm:items-center space-y-2 sm:space-y-0 sm:space-x-4 mt-3">
                    <span class="badge badge-success">{{ ucfirst($student->status) }}</span>
                    <span class="text-sm text-gray-500">
                        {{ $student->start_date->format('M d') }} - {{ $student->end_date->format('M d, Y') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Attendance Section -->
    <div class="card">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-2 sm:space-y-0 mb-6">
            <h2 class="card-title">Today's Attendance</h2>
            <div class="text-sm text-gray-500">{{ now()->format('l, M d, Y') }}</div>
        </div>
        
        @if($todayAttendance)
            @if($todayAttendance->status === 'absent')
                <div class="bg-red-50 border border-red-200 rounded-xl p-6">
                    <div class="text-center">
                        <div class="w-12 h-12 bg-red-500 rounded-full flex items-center justify-center mx-auto mb-3">
                            <i class="fas fa-times text-white"></i>
                        </div>
                        <p class="font-semibold text-red-800 mb-1">Tidak Hadir Hari Ini</p>
                        @if($todayAttendance->notes)
                            <p class="text-sm text-red-600">{{ $todayAttendance->notes }}</p>
                        @endif
                    </div>
                </div>
            @else
                <div class="bg-green-50 border border-green-200 rounded-xl p-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center">
                                <i class="fas fa-check text-white"></i>
                            </div>
                            <div>
                                <p class="font-semibold text-green-800">Sudah Check-in</p>
                                <p class="text-sm text-green-600">
                                    Masuk: {{ $todayAttendance->check_in->format('H:i') }}
                                    @if($todayAttendance->check_out)
                                        • Pulang: {{ $todayAttendance->check_out->format('H:i') }}
                                    @endif
                                </p>
                                @if($todayAttendance->notes)
                                    <p class="text-xs text-green-600 mt-1">{{ $todayAttendance->notes }}</p>
                                @endif
                            </div>
                        </div>
                        @if(!$todayAttendance->check_out)
                            <form method="POST" action="{{ route('attendance.checkout') }}">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-sign-out-alt mr-1"></i> Check Out
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endif
        @else
            <!-- Tab Navigation -->
            <div class="flex border-b border-gray-200 mb-6">
                <button onclick="switchTab('checkin')" id="checkin-tab" class="tab-button active">
                    <i class="fas fa-sign-in-alt mr-2"></i>Check In
                </button>
                <button onclick="switchTab('absent')" id="absent-tab" class="tab-button">
                    <i class="fas fa-exclamation-triangle mr-2"></i>Tidak Hadir
                </button>
            </div>

            <!-- Check-in Tab -->
            <div id="checkin-content" class="tab-content active">
                <div class="text-center py-6">
                    <div class="w-16 h-16 bg-teal-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-clock text-teal-600 text-xl"></i>
                    </div>
                    <p class="text-gray-600 mb-4">Siap memulai hari?</p>
                    
                    <form method="POST" action="{{ route('attendance.checkin') }}" class="space-y-3">
                        @csrf
                        <input type="text" 
                               name="notes" 
                               placeholder="Keterangan (opsional)"
                               class="form-input w-full max-w-sm mx-auto text-sm"
                               maxlength="100">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-sign-in-alt mr-2"></i> Check In Sekarang
                        </button>
                    </form>
                </div>
            </div>

            <!-- Absent Tab -->
            <div id="absent-content" class="tab-content">
                <div class="text-center py-6">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-home text-red-600 text-xl"></i>
                    </div>
                    <p class="text-gray-600 mb-4">Tidak bisa hadir hari ini?</p>
                    
                    <form method="POST" action="{{ route('attendance.absent') }}" class="space-y-3">
                        @csrf
                        <select name="absent_type" class="form-select w-full max-w-sm mx-auto text-sm" required>
                            <option value="">Pilih alasan...</option>
                            <option value="sakit">Sakit</option>
                            <option value="izin">Izin</option>
                            <option value="emergency">Keperluan Mendadak</option>
                        </select>
                        <input type="text" 
                               name="notes" 
                               placeholder="Keterangan (wajib diisi)"
                               class="form-input w-full max-w-sm mx-auto text-sm"
                               required
                               maxlength="100">
                        <button type="submit" class="btn btn-secondary">
                            <i class="fas fa-paper-plane mr-2"></i> Lapor Tidak Hadir
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 sm:gap-8">
        <!-- My Tasks -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">My Tasks</h2>
                <a href="{{ route('tasks.my') }}" class="text-teal-600 hover:text-teal-700 text-sm font-medium">
                    View All <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
            
            @if($myTasks->count() > 0)
                <div class="space-y-4">
                    @foreach($myTasks->take(5) as $task)
                        <div class="task-card {{ $task->status }}">
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between space-y-3 sm:space-y-0 mb-3">
                                <div class="flex-1 min-w-0 sm:pr-4">
                                    <h4 class="font-semibold text-gray-900 break-words">{{ $task->title }}</h4>
                                    <p class="text-sm text-gray-600 mt-1">Due: {{ $task->due_date->format('M d, Y') }}</p>
                                    <p class="text-xs text-gray-500 mt-1">by {{ $task->assignedBy->name }}</p>
                                </div>
                                <div class="flex flex-row sm:flex-col items-start sm:items-end space-x-2 sm:space-x-0 sm:space-y-2 flex-shrink-0">
                                    <span class="badge 
                                        @if($task->status == 'completed') badge-success
                                        @elseif($task->status == 'in_progress') badge-warning
                                        @elseif($task->status == 'overdue') badge-danger
                                        @else badge-secondary @endif">
                                        {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                    </span>
                                    <span class="badge 
                                        @if($task->priority == 'high') badge-danger
                                        @elseif($task->priority == 'medium') badge-warning
                                        @else badge-success @endif">
                                        {{ ucfirst($task->priority) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-tasks text-gray-400 text-xl"></i>
                    </div>
                    <p class="text-gray-500">No tasks assigned yet</p>
                </div>
            @endif
        </div>

        <!-- Recent Submissions -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Recent Submissions</h2>
            </div>
            
            @if($mySubmissions->count() > 0)
                <div class="space-y-4">
                    @foreach($mySubmissions->take(5) as $submission)
                        <div class="bg-gray-50/50 rounded-xl p-4 border border-gray-200/50">
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between space-y-2 sm:space-y-0 mb-2">
                                <div class="min-w-0 flex-1">
                                    <h4 class="font-medium text-gray-900 break-words">{{ $submission->task->title }}</h4>
                                    <p class="text-sm text-gray-600">Submitted: {{ $submission->submitted_at->format('M d, Y H:i') }}</p>
                                </div>
                                <span class="badge flex-shrink-0
                                    @if($submission->status == 'approved') badge-success
                                    @elseif($submission->status == 'rejected') badge-danger
                                    @elseif($submission->status == 'reviewed') badge-info
                                    @else badge-warning @endif">
                                    {{ ucfirst($submission->status) }}
                                </span>
                            </div>
                            @if($submission->score)
                                <div class="flex items-center space-x-2 mt-2">
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div class="bg-teal-500 h-2 rounded-full" style="width: {{ $submission->score }}%"></div>
                                    </div>
                                    <span class="text-sm font-medium text-teal-600 flex-shrink-0">{{ $submission->score }}/100</span>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-file-upload text-gray-400 text-xl"></i>
                    </div>
                    <p class="text-gray-500">No submissions yet</p>
                </div>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 sm:gap-8">
        <!-- Recent Attendance -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Recent Attendance</h2>
            </div>
            
            @if($myAttendances->count() > 0)
                <div class="space-y-3">
                    @foreach($myAttendances as $attendance)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div>
                                <p class="font-medium text-gray-900">{{ $attendance->date->format('M d, Y') }}</p>
                                @if($attendance->check_in)
                                    <p class="text-sm text-gray-600">
                                        {{ $attendance->check_in->format('H:i') }}
                                        @if($attendance->check_out) - {{ $attendance->check_out->format('H:i') }} @endif
                                    </p>
                                @endif
                                @if($attendance->notes)
                                    <p class="text-xs text-gray-500 italic">{{ $attendance->notes }}</p>
                                @endif
                            </div>
                            <span class="badge
                                @if($attendance->status == 'present') badge-success
                                @elseif($attendance->status == 'late') badge-warning
                                @elseif($attendance->status == 'absent') badge-danger
                                @else badge-info @endif">
                                {{ ucfirst($attendance->status) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-calendar-check text-gray-400 text-xl"></i>
                    </div>
                    <p class="text-gray-500">No attendance records yet</p>
                </div>
            @endif
        </div>

        <!-- Behavior Reports -->
        <div class="card">
            <div class="card-header">
                <h2 class="card-title">Behavior Reports</h2>
            </div>
            
            @if($myBehaviorReports->count() > 0)
                <div class="space-y-4">
                    @foreach($myBehaviorReports as $report)
                        <div class="behavior-card {{ $report->behavior_type }}">
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between space-y-3 sm:space-y-0">
                                <div class="min-w-0 flex-1">
                                    <h4 class="font-semibold text-gray-900">{{ $report->category }}</h4>
                                    <p class="text-sm text-gray-600 mt-1 leading-relaxed break-words">{{ $report->description }}</p>
                                    <p class="text-xs text-gray-500 mt-1">by {{ $report->reportedBy->name }}</p>
                                </div>
                                <div class="flex items-center justify-between sm:flex-col sm:items-end sm:text-right">
                                    <div class="flex items-center space-x-1 mb-1">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star text-xs {{ $i <= $report->rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                                        @endfor
                                    </div>
                                    <p class="text-xs text-gray-500">{{ $report->report_date->format('M d') }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-clipboard-list text-gray-400 text-xl"></i>
                    </div>
                    <p class="text-gray-500">No behavior reports yet</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection