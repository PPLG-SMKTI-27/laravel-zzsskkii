<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAge
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, int $minimumAge = 18): Response
    {
        $age = $request->user()?->age ?? $request->input('age');

        if (! is_numeric($age) || (int) $age < $minimumAge) {
            abort(403, "Usia minimal {$minimumAge} tahun.");
        }

        return $next($request);
    }
}
