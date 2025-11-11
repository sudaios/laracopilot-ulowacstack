<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        
        return view('admin.login');
    }
    
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6'
        ], [
            'email.required' => 'Email address is required',
            'email.email' => 'Please enter a valid email address',
            'password.required' => 'Password is required',
            'password.min' => 'Password must be at least 6 characters'
        ]);
        
        $credentials = $request->only('email', 'password');
        
        // Static admin credentials
        $adminUsers = [
            [
                'email' => 'admin@animestream.com',
                'password' => 'admin123',
                'name' => 'Super Admin',
                'role' => 'admin'
            ],
            [
                'email' => 'manager@animestream.com',
                'password' => 'manager123',
                'name' => 'Content Manager',
                'role' => 'manager'
            ],
            [
                'email' => 'moderator@animestream.com',
                'password' => 'moderator123',
                'name' => 'Content Moderator',
                'role' => 'moderator'
            ]
        ];
        
        foreach ($adminUsers as $user) {
            if ($user['email'] === $credentials['email'] && $user['password'] === $credentials['password']) {
                session([
                    'admin_logged_in' => true,
                    'admin_user' => $user
                ]);
                
                return redirect()->route('admin.dashboard')->with('success', 'Welcome back, ' . $user['name'] . '!');
            }
        }
        
        return back()->withErrors([
            'email' => 'Invalid credentials. Please check your email and password.'
        ])->withInput($request->only('email'));
    }
    
    public function logout(Request $request)
    {
        session()->forget(['admin_logged_in', 'admin_user']);
        session()->flush();
        
        return redirect()->route('admin.login')->with('success', 'You have been logged out successfully.');
    }
}