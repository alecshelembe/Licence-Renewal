<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StandardBankController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you register API routes for your application.
| 
| These routes are loaded by the RouteServiceProvider within a group
| assigned the "api" middleware group.
|
| ➡️ Key Routes:
| - /api/user             → Returns the authenticated user (via Sanctum).
| - /api/standardbank/quote → Proxy for Standard Bank License Renewal (Mock or Live).
|
*/

// ✅ Default route for getting authenticated user info (protected by Sanctum)
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// ✅ Proxy route: Frontend sends to this route, Laravel proxies to Standard Bank
Route::post('/standardbank/quote', [StandardBankController::class, 'quote']);
