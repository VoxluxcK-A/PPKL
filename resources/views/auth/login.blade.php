@extends('layouts.app')

@section('title', 'Login - PKL Monitoring')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-gray-50 to-gray-100 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <!-- Logo and Title -->
        <div class="text-center">
            <div class="w-16 h-16 bg-gradient-to-r from-teal-500 to-teal-600 rounded-2xl flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-graduation-cap text-white text-2xl"></i>
            </div>
            <h2 class="text-3xl font-bold text-gray-900">PKL Monitor</h2>
            <p class="mt-2 text-gray-600">Welcome back! Please sign in to continue</p>
        </div>
        
        <!-- Login Form -->
        <div class="bg-white/70 backdrop-blur-sm rounded-2xl border border-gray-200/50 shadow-xl p-8">
            <form class="space-y-6" method="POST" action="{{ route('login') }}">
                @csrf
                
                <div>
                    <label for="login" class="block text-sm font-medium text-gray-700 mb-2">Email or Student ID</label>
                    <div class="relative">
                        <input id="login" name="login" type="text" required 
                               class="form-input pl-12" 
                               placeholder="Enter your email or student ID" 
                               value="{{ old('login') }}">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-user text-gray-400"></i>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <div class="relative">
                        <input id="password" name="password" type="password" required 
                               class="form-input pl-12" 
                               placeholder="Enter your password">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl">
                        @foreach ($errors->all() as $error)
                            <p class="text-sm">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <button type="submit" class="btn btn-primary w-full justify-center py-3 text-base">
                    <i class="fas fa-sign-in-alt mr-2"></i>
                    Sign In
                </button>
            </form>
        </div>

        <!-- Demo Accounts -->
        <div class="bg-white/50 backdrop-blur-sm rounded-2xl border border-gray-200/50 p-6">
            <h3 class="text-sm font-semibold text-gray-800 mb-4 text-center">Demo Accounts</h3>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between items-center p-3 bg-blue-50 rounded-xl">
                    <div>
                        <p class="font-medium text-blue-900">Super Administrator</p>
                        <p class="text-blue-700">superadmin@pkl.com</p>
                    </div>
                    <span class="badge badge-info">superadmin123</span>
                </div>
                
                <div class="flex justify-between items-center p-3 bg-green-50 rounded-xl">
                    <div>
                        <p class="font-medium text-green-900">Administrator</p>
                        <p class="text-green-700">admin@pkl.com</p>
                    </div>
                    <span class="badge badge-success">admin123</span>
                </div>
                
                <div class="flex justify-between items-center p-3 bg-purple-50 rounded-xl">
                    <div>
                        <p class="font-medium text-purple-900">Student</p>
                        <p class="text-purple-700">2024001</p>
                    </div>
                    <span class="badge" style="background-color: rgb(147 51 234 / 0.1); color: rgb(147 51 234);">2024001</span>
                </div>
            </div>
            <p class="text-xs text-gray-500 text-center mt-4">
                Use these credentials to explore different user roles
            </p>
        </div>
    </div>
</div>
@endsection