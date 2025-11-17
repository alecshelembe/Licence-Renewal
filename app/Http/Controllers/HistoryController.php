<?php

namespace App\Http\Controllers;

//use Illuminate\Http\Request;

class HistoryController extends Controller
{
    /**
     * Display the user's renewal history.
     *
     * @return \Illuminate\View\View
     */
    public function showHistory()
    {
        // Static data for now
        $renewalHistory = [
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

        // Return the correct view
        return view('history', compact('renewalHistory'));
    }
}
