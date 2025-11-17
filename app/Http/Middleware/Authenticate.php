<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return string|null
     */
    protected function redirectTo(Request $request): ?string
    {
        // If the request expects a JSON response, don't redirect
        if ($request->expectsJson()) {
            return null;
        }

        // If the user is authenticated, check their role for custom redirection
        if ($user = $request->user()) {
            // Redirect users to different pages based on their role
            return $user->is_admin ? route('dashboard') : route('dashboard');
        }

        // If not authenticated, redirect to login
        return route('login');
    }

    /**
     * Exclude certain routes from the authentication check.
     *
     * @var array
     */
    protected $except = [
        'login', 'register', 'password/reset', // Add more routes to exclude as needed
    ];
}
