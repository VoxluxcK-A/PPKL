<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Student;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $login = $request->input('login');
        $password = $request->input('password');

        // Try to login with email first
        $user = User::where('email', $login)->first();
        
        // If not found by email, try to find student by NIS
        if (!$user) {
            $student = Student::where('nis', $login)->first();
            if ($student) {
                $user = User::where('email', $student->email)->first();
            }
        }

        if ($user && Hash::check($password, $user->password) && $user->is_active) {
            Auth::login($user);
            
            // Redirect based on role
            if ($user->isSuperAdmin()) {
                return redirect()->route('dashboard.super-admin');
            } elseif ($user->isAdmin()) {
                return redirect()->route('dashboard.admin');
            } else {
                return redirect()->route('dashboard.student');
            }
        }

        return back()->withErrors([
            'login' => 'Login credentials are incorrect or account is inactive.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login');
    }
}