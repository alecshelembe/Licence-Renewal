<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SupportController extends Controller
{
    // Show the support form
    public function showSupportForm()
    {
        return view('support');
    }

    // Handle support form submission
    public function handleSupportSubmission(Request $request)
    {
        // Validate the incoming request data
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string|max:1000',
        ]);

        // Here you can handle the form submission:
        // - Save to database (optional)
        // - Send an email to support (optional)

        // Flash success message to session
        return redirect()->route('support.form')->with('success', 'Your support message has been submitted successfully!');
    }
}
