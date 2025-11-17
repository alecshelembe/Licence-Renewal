<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function trackOrder()
    {
        // Your logic for tracking order
        return view('trackorder');  // Change 'trackorder' to your view name
    }
}
