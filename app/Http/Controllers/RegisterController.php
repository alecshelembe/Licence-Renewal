<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;



class RegisterController extends Controller
{
    public function showRegisterForm()
    {
        return view('register');
    }

    public function create(Request $request)
    {
        // Validate the request data
        $validatedData = $request->validate([
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:2|confirmed',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone_number' => 'required|string',

        ]);

        // Create new user
        $user = User::create([
            'username' => Str::slug($validatedData['first_name'], '_') . rand(1000, 9999), // Generate a unique username
            'password' => Hash::make($validatedData['password']),
            'first_name' => $validatedData['first_name'],
            'last_name' => $validatedData['last_name'],
            'phone_number' => $validatedData['phone_number'],
            'email' => $validatedData['email'],
            'phoneNumber' => $validatedData['phone_number'] ?? null,
            'userRole' => $validatedData['user_role'] ?? 'user',
            'isActive' => true,
        ]);

        Auth::login($user);

        // Redirect to the dashboard
        return view('dashboard', compact('user')); // Pass the user to the view

    }
}
