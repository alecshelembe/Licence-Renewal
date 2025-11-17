<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class LoginController extends Controller
{
    // Show login form
    public function showLoginForm()
    {
        return view('login');
    }

    // Handle login submission
    public function login(Request $request)
{
    // Validate the incoming request data
    $request->validate([
        'email' => 'required|email',
        'password' => 'required|string',
    ]);

    // Get the user by email
    $user = User::where('email', $request->email)->first();

    // Debug: Ensure user exists
    if (!$user) {
        return back()->withErrors(['login_failed' => 'User not found.']);
    }

    // Debug: Ensure password matches
    if (!Hash::check($request->password, $user->password)) {
        return back()->withErrors(['login_failed' => 'Invalid password.']);
    }

    // Login the user
    Auth::login($user);

    // Debug: Check if the user is logged in successfully
    if (Auth::check()) {
        return redirect()->route('dashboard')->with('success', 'Logged in successfully!');
    }

    // If login fails
    return back()->withErrors(['login_failed' => 'Login failed.']);
}
 
}