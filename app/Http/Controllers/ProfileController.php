<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Hash;

class ProfileController extends Controller
{
    // Show the edit profile view
    public function edit()
    {
        // Pass the current user data to the view
        return view('editprofile', [
            'user' => Auth::user()
        ]);
    }

    // Handle the profile update
    public function update(Request $request)
    {
        // Validate the incoming request
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'password' => 'nullable|string|min:8|confirmed', // Password is optional but should match confirmation
        ]);

        // Get the authenticated user
        $user = Auth::user();

        // Update user data
        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;

        // If a new password is provided, hash it and update it
        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        // Save the updated user data
$user->save();

// Redirect back with a success message
return redirect()->back()->with('success', 'Your profile has been updated successfully!');

    }
}
