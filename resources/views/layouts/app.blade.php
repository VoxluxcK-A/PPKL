<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PKL Monitoring System')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 font-inter min-h-screen">
    @auth
    <!-- Top Navigation -->
    <nav class="bg-white/80 backdrop-blur-md border-b border-gray-200/50 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-gradient-to-r from-teal-500 to-teal-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-graduation-cap text-white text-sm"></i>
                        </div>
                        <h1 class="text-lg sm:text-xl font-semibold text-gray-900">PKL Monitor</h1>
                    </div>
                    <div class="hidden sm:flex items-center space-x-2">
                        <span class="px-3 py-1 bg-teal-50 text-teal-700 text-sm rounded-full font-medium">
                            {{ auth()->user()->role->display_name }}
                        </span>
                    </div>
                </div>
                
                <div class="flex items-center space-x-2 sm:space-x-4">
                    <!-- Search Bar (Only for Super Admin and Admin) -->
                    @if(auth()->check() && (auth()->user()->isSuperAdmin() || auth()->user()->isAdmin()))
                    <div class="hidden md:block relative">
                        <form action="{{ route('search') }}" method="GET" class="relative">
                            <input type="text" name="q" placeholder="Search students, tasks..." 
                                   value="{{ request('q') }}"
                                   class="w-48 lg:w-64 pl-10 pr-4 py-2 bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500 focus:border-transparent text-sm"
                                   id="searchInput">
                            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            <div id="searchResults" class="absolute top-full left-0 right-0 bg-white border border-gray-200 rounded-xl shadow-lg mt-1 hidden z-50 max-h-96 overflow-y-auto"></div>
                        </form>
                    </div>
                    @endif
                    
                    <!-- User Menu -->
                    <div class="flex items-center space-x-2 sm:space-x-3">
                        <div class="w-8 h-8 bg-gradient-to-r from-teal-500 to-teal-600 rounded-full flex items-center justify-center">
                            <span class="text-white text-sm font-medium">{{ substr(auth()->user()->name, 0, 1) }}</span>
                        </div>
                        <div class="hidden sm:block">
                            <p class="text-sm font-medium text-gray-900 truncate max-w-32 lg:max-w-none">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-500 truncate max-w-32 lg:max-w-none">{{ auth()->user()->email }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="p-2 text-gray-400 hover:text-gray-600 transition-colors">
                                <i class="fas fa-sign-out-alt"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 sm:py-8">
        <div class="flex flex-col lg:flex-row gap-4 lg:gap-6">
            <!-- Sidebar -->
            <div class="w-full lg:w-64 lg:flex-shrink-0">
                <div class="bg-white/70 backdrop-blur-sm rounded-2xl border border-gray-200/50 p-4 lg:sticky lg:top-24">
                    <!-- Mobile menu button -->
                    <div class="lg:hidden mb-4">
                        <button id="mobile-menu-btn" class="w-full flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                            <span class="font-medium text-gray-900">Menu</span>
                            <i class="fas fa-chevron-down transition-transform duration-200" id="menu-icon"></i>
                        </button>
                    </div>
                    
                    <nav class="space-y-1 hidden lg:block" id="navigation-menu">
                        @if(auth()->user()->isSuperAdmin())
                            <a href="{{ route('dashboard.super-admin') }}" class="nav-link {{ request()->routeIs('dashboard.super-admin') ? 'active' : '' }}">
                                <i class="fas fa-chart-pie"></i>
                                <span>Dashboard</span>
                            </a>
                            <a href="{{ route('students.index') }}" class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
                                <i class="fas fa-users"></i>
                                <span>Students</span>
                            </a>
                            <a href="{{ route('tasks.index') }}" class="nav-link {{ request()->routeIs('tasks.*') ? 'active' : '' }}">
                                <i class="fas fa-tasks"></i>
                                <span>Tasks</span>
                            </a>
                            <a href="{{ route('behavior-reports.index') }}" class="nav-link {{ request()->routeIs('behavior-reports.*') ? 'active' : '' }}">
                                <i class="fas fa-clipboard-list"></i>
                                <span>Behavior Reports</span>
                            </a>
                            <a href="{{ route('attendances.index') }}" class="nav-link {{ request()->routeIs('attendances.*') ? 'active' : '' }}">
                                <i class="fas fa-calendar-check"></i>
                                <span>Attendances</span>
                            </a>
                            <div class="border-t border-gray-200 my-4"></div>
                            <div class="px-3 py-2">
                                <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Export Data</p>
                            </div>
                            <a href="{{ route('export.students') }}" class="nav-link text-sm">
                                <i class="fas fa-download"></i>
                                <span>Students CSV</span>
                            </a>
                            <a href="{{ route('export.attendances') }}" class="nav-link text-sm">
                                <i class="fas fa-download"></i>
                                <span>Attendances CSV</span>
                            </a>
                        @elseif(auth()->user()->isAdmin())
                            <a href="{{ route('dashboard.admin') }}" class="nav-link {{ request()->routeIs('dashboard.admin') ? 'active' : '' }}">
                                <i class="fas fa-chart-pie"></i>
                                <span>Dashboard</span>
                            </a>
                            <a href="{{ route('students.index') }}" class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
                                <i class="fas fa-users"></i>
                                <span>My Students</span>
                            </a>
                            <a href="{{ route('tasks.index') }}" class="nav-link {{ request()->routeIs('tasks.*') ? 'active' : '' }}">
                                <i class="fas fa-tasks"></i>
                                <span>My Tasks</span>
                            </a>
                            <a href="{{ route('behavior-reports.index') }}" class="nav-link {{ request()->routeIs('behavior-reports.*') ? 'active' : '' }}">
                                <i class="fas fa-clipboard-list"></i>
                                <span>Behavior Reports</span>
                            </a>
                            <a href="{{ route('attendances.index') }}" class="nav-link {{ request()->routeIs('attendances.*') ? 'active' : '' }}">
                                <i class="fas fa-calendar-check"></i>
                                <span>Student Attendance</span>
                            </a>
                        @else
                            <a href="{{ route('dashboard.student') }}" class="nav-link {{ request()->routeIs('dashboard.student') ? 'active' : '' }}">
                                <i class="fas fa-chart-pie"></i>
                                <span>Dashboard</span>
                            </a>
                            <a href="{{ route('tasks.my') }}" class="nav-link {{ request()->routeIs('tasks.my') ? 'active' : '' }}">
                                <i class="fas fa-tasks"></i>
                                <span>My Tasks</span>
                            </a>
                        @endif
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="flex-1 min-w-0">
                @if(session('success'))
                    <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl flex items-center space-x-2">
                        <i class="fas fa-check-circle text-green-500"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl flex items-center space-x-2">
                        <i class="fas fa-exclamation-circle text-red-500"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>
    @else
        @yield('content')
    @endauth

    <!-- Search JavaScript -->
    @if(auth()->check() && (auth()->user()->isSuperAdmin() || auth()->user()->isAdmin()))
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const searchResults = document.getElementById('searchResults');
        let searchTimeout;

        if (searchInput && searchResults) {
            searchInput.addEventListener('input', function() {
                const query = this.value.trim();
                
                clearTimeout(searchTimeout);
                
                if (query.length < 2) {
                    searchResults.classList.add('hidden');
                    return;
                }

                searchTimeout = setTimeout(() => {
                    fetch(`{{ route('api.search') }}?q=${encodeURIComponent(query)}`)
                        .then(response => response.json())
                        .then(data => {
                            displaySearchResults(data);
                        })
                        .catch(error => {
                            console.error('Search error:', error);
                        });
                }, 300);
            });

            // Hide results when clicking outside
            document.addEventListener('click', function(e) {
                if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                    searchResults.classList.add('hidden');
                }
            });

            searchInput.addEventListener('focus', function() {
                if (this.value.trim().length >= 2) {
                    searchResults.classList.remove('hidden');
                }
            });
        }

        function displaySearchResults(data) {
            const results = document.getElementById('searchResults');
            let html = '';

            if (data.students.length === 0 && data.tasks.length === 0 && data.users.length === 0 && data.reports.length === 0) {
                html = '<div class="p-4 text-gray-500 text-sm">No results found</div>';
            } else {
                // Students
                if (data.students.length > 0) {
                    html += '<div class="p-3 border-b border-gray-100"><h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Students</h4>';
                    data.students.forEach(student => {
                        html += `
                            <a href="/students/${student.id}" class="block p-2 hover:bg-gray-50 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 bg-teal-500 rounded-full flex items-center justify-center text-white text-sm font-medium">
                                        ${student.name.charAt(0)}
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">${student.name}</p>
                                        <p class="text-xs text-gray-500">${student.nis} • ${student.school}</p>
                                    </div>
                                </div>
                            </a>
                        `;
                    });
                    html += '</div>';
                }

                // Tasks
                if (data.tasks.length > 0) {
                    html += '<div class="p-3 border-b border-gray-100"><h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Tasks</h4>';
                    data.tasks.forEach(task => {
                        const statusColor = task.status === 'completed' ? 'bg-green-100 text-green-800' : 
                                          task.status === 'in_progress' ? 'bg-yellow-100 text-yellow-800' : 
                                          task.status === 'overdue' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800';
                        html += `
                            <a href="/tasks/${task.id}" class="block p-2 hover:bg-gray-50 rounded-lg">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">${task.title}</p>
                                        <p class="text-xs text-gray-500">Assigned to: ${task.assigned_to ? task.assigned_to.name : 'Unknown'}</p>
                                    </div>
                                    <span class="px-2 py-1 rounded-full text-xs font-medium ${statusColor}">
                                        ${task.status.replace('_', ' ')}
                                    </span>
                                </div>
                            </a>
                        `;
                    });
                    html += '</div>';
                }

                // View all results link
                html += `<div class="p-3"><a href="/search?q=${encodeURIComponent(data.query)}" class="block text-center text-sm text-teal-600 hover:text-teal-700 font-medium">View all results</a></div>`;
            }

            results.innerHTML = html;
            results.classList.remove('hidden');
        }
    });
    </script>
    @endif

    <!-- Mobile Menu Script -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        const navigationMenu = document.getElementById('navigation-menu');
        const menuIcon = document.getElementById('menu-icon');
        
        if (mobileMenuBtn && navigationMenu) {
            mobileMenuBtn.addEventListener('click', function() {
                const isHidden = navigationMenu.classList.contains('hidden');
                
                if (isHidden) {
                    navigationMenu.classList.remove('hidden');
                    navigationMenu.classList.add('block');
                    menuIcon.style.transform = 'rotate(180deg)';
                } else {
                    navigationMenu.classList.add('hidden');
                    navigationMenu.classList.remove('block');
                    menuIcon.style.transform = 'rotate(0deg)';
                }
            });
        }
    });
    </script>

    <!-- Beautiful Delete Confirmation -->
    <script>
    function showDeleteModal(title, message, confirmText, onConfirm) {
        // Create modal HTML
        const modalHTML = `
            <div id="deleteModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-sm">
                <div class="bg-white/90 backdrop-blur-md rounded-2xl border border-gray-200/50 shadow-2xl w-full max-w-sm sm:max-w-md mx-4 transform transition-all duration-300 scale-95 opacity-0">
                    <div class="p-4 sm:p-6">
                        <!-- Icon -->
                        <div class="w-10 h-10 sm:w-12 sm:h-12 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-3 sm:mb-4">
                            <i class="fas fa-exclamation-triangle text-red-600 text-lg sm:text-xl"></i>
                        </div>
                        
                        <!-- Title -->
                        <h3 class="text-lg sm:text-xl font-semibold text-gray-900 text-center mb-2">${title}</h3>
                        
                        <!-- Message -->
                        <p class="text-gray-600 text-center text-sm leading-relaxed mb-4 sm:mb-6 px-2">${message}</p>
                        
                        <!-- Buttons -->
                        <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3">
                            <button id="cancelBtn" class="w-full sm:flex-1 px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-medium transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-gray-300 order-2 sm:order-1">
                                Cancel
                            </button>
                            <button id="confirmBtn" class="w-full sm:flex-1 px-4 py-2.5 bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white rounded-xl font-medium transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-red-300 shadow-lg shadow-red-500/25 order-1 sm:order-2">
                                ${confirmText}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        
        // Add modal to body
        document.body.insertAdjacentHTML('beforeend', modalHTML);
        
        const modal = document.getElementById('deleteModal');
        const modalContent = modal.querySelector('div > div');
        const cancelBtn = document.getElementById('cancelBtn');
        const confirmBtn = document.getElementById('confirmBtn');
        
        // Animate in
        setTimeout(() => {
            modalContent.classList.remove('scale-95', 'opacity-0');
            modalContent.classList.add('scale-100', 'opacity-100');
        }, 10);
        
        // Focus cancel button
        setTimeout(() => cancelBtn.focus(), 100);
        
        // Event listeners
        cancelBtn.addEventListener('click', closeModal);
        confirmBtn.addEventListener('click', () => {
            closeModal();
            onConfirm();
        });
        
        // Close on backdrop click
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });
        
        // Close on escape
        document.addEventListener('keydown', handleEscape);
        
        function closeModal() {
            modalContent.classList.add('scale-95', 'opacity-0');
            modalContent.classList.remove('scale-100', 'opacity-100');
            setTimeout(() => {
                modal.remove();
                document.removeEventListener('keydown', handleEscape);
            }, 300);
        }
        
        function handleEscape(e) {
            if (e.key === 'Escape') closeModal();
        }
    }

    function deleteStudent(form, studentName) {
        showDeleteModal(
            'Delete Student?',
            `Are you sure you want to delete ${studentName}? This will permanently remove all their data including tasks, attendance, and reports.`,
            'Delete',
            () => form.submit()
        );
    }

    function deleteTask(form, taskTitle) {
        showDeleteModal(
            'Delete Task?',
            `Are you sure you want to delete "${taskTitle}"? This action cannot be undone.`,
            'Delete',
            () => form.submit()
        );
    }

    function deleteBehaviorReport(form) {
        showDeleteModal(
            'Delete Report?',
            'Are you sure you want to delete this behavior report? This action cannot be undone.',
            'Delete',
            () => form.submit()
        );
    }

    // Tab switching function
    function switchTab(tabName) {
        // Hide all tab contents
        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.remove('active');
        });
        
        // Remove active class from all tab buttons
        document.querySelectorAll('.tab-button').forEach(button => {
            button.classList.remove('active');
        });
        
        // Show selected tab content
        document.getElementById(tabName + '-content').classList.add('active');
        
        // Add active class to selected tab button
        document.getElementById(tabName + '-tab').classList.add('active');
    }
    </script>
</body>
</html>