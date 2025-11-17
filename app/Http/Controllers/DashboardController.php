<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // Show the dashboard view
    public function index()
    {
        $user = Auth::user();  // Get authenticated user
        return view('dashboard', compact('user'));  // Pass user data to the view
    }

    // Show the renew license view
    public function renewLicense()
    {
        return view('renew_license');  // Ensure the file is 'renew_license.blade.php' in resources/views
    }

    // Show the license history view with static data
    public function licenseHistory()
    {
        // Static data for license history
        $licenses = [
            [
                'renewal_date' => '2023-01-15',
                'vehicle_plate' => 'ABC123',
                'amount' => 'R 1500',
                'payment_method' => 'Credit Card',
            ],
            [
                'renewal_date' => '2022-06-05',
                'vehicle_plate' => 'XYZ456',
                'amount' => 'R 1200',
                'payment_method' => 'Debit Card',
            ],
        ];

        // Pass the data to the 'history' view
        return view('history', compact('licenses'));
    }

    // Show the edit profile view
    public function editProfile()
    {
        $user = Auth::user();  // Get the currently authenticated user
        return view('editprofile', compact('user'));  // Pass the user data to the 'editprofile' view
    }

    // Handle profile update
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        // Validate incoming data
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:15',
        ]);

        // Update the user's information
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        // Redirect to the profile editing page with a success message
        return redirect()->route('editprofile')->with('success', 'Profile updated successfully');
    }

    // Handle user logout
    public function logout()
    {
        // Perform logout logic
        auth()->logout();  // Assuming you're using Laravel's built-in Auth system
        return redirect()->route('login')->with('success', 'You have been logged out.');
    }
}
