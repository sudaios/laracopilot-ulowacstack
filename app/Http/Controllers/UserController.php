<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Anime;
use App\Models\Watchlist;

class UserController extends Controller
{
    public function loginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            
            // Update last activity
            Auth::user()->update(['last_activity' => now()]);
            
            return redirect()->intended('/');
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function registerForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed'
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'last_activity' => now()
        ]);

        Auth::login($user);

        return redirect('/')->with('success', 'Account created successfully!');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/');
    }

    public function profile()
    {
        $user = Auth::user();
        $watchlist = $user->watchlists()->with('anime')->get();
        $continueWatching = $user->watchProgress()
            ->with(['episode.anime'])
            ->where('completed', false)
            ->latest('updated_at')
            ->take(10)
            ->get();

        return view('user.profile', compact('user', 'watchlist', 'continueWatching'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'profile_image' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('profile_image')) {
            $validated['profile_image'] = $request->file('profile_image')->store('profiles', 'public');
        }

        $user->update($validated);

        return back()->with('success', 'Profile updated successfully!');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed'
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect']);
        }

        $user->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Password changed successfully!');
    }

    public function toggleTheme(Request $request)
    {
        $user = Auth::user();
        $theme = $user->theme === 'light' ? 'dark' : 'light';
        
        $user->update(['theme' => $theme]);

        return response()->json(['theme' => $theme]);
    }

    public function addToWatchlist(Anime $anime)
    {
        $user = Auth::user();
        
        $user->watchlists()->firstOrCreate(['anime_id' => $anime->id]);

        return response()->json(['success' => true, 'message' => 'Added to watchlist!']);
    }

    public function removeFromWatchlist(Anime $anime)
    {
        $user = Auth::user();
        
        $user->watchlists()->where('anime_id', $anime->id)->delete();

        return response()->json(['success' => true, 'message' => 'Removed from watchlist!']);
    }
}