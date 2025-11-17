<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomesiteController extends Controller
{
    public function index()
    {
        return view('homesite'); // Ensure homesite.blade.php exists in resources/views/
    }
}
