<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Renewal;

class LicenseController extends Controller
{
    /**
     * Show the license renewal page.
     */
    public function index()
    {
        return view('renew_license');
    }

    /**
     * Handle the submission and store license renewal in the database.
     */
    public function store(Request $request)
    {
        // Validate incoming data
        $validatedData = $request->validate([
            'vehicle' => 'required|string|max:255',
            'delivery_method' => 'required|string|in:collection,delivery',
            'collection_time' => 'nullable|date',
            'collection_location' => 'nullable|string|max:255',
            'delivery_address' => 'nullable|string|max:255',
        ]);

        // Save renewal record
        $renewal = new Renewal();
        $renewal->vehicle = $validatedData['vehicle'];
        $renewal->delivery_method = $validatedData['delivery_method'];
        $renewal->collection_time = $validatedData['collection_time'] ?? null;
        $renewal->collection_location = $validatedData['collection_location'] ?? null;
        $renewal->delivery_address = $validatedData['delivery_address'] ?? null;
        $renewal->save();

        // Redirect with success message
        return redirect()->route('renew_license')->with('success', 'License renewal completed successfully.');
    }

    /**
     * Optionally show a confirmation or final step.
     */
    public function completeRenewal()
    {
        return view('renewal.complete');
    }
}
