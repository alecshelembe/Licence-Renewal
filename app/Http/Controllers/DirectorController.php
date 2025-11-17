<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DirectorController extends Controller
{
    public function homesite()
    {
        return view('homesite'); // Ensure you have a homesite.blade.php file in resources/views
    }
}
