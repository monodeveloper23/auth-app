<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfLoggedIn
{
    // if already logged in send back home.
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()) {
            return redirect()->route('home');
        }

        return $next($request);
    }
}
