<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsTeacher
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(403, 'Unauthorized.');
        }

        $isTeacher = $user->role === 'teacher'
            || $user->is_teacher === true
            || $user->is_teacher === 1
            || $user->is_teacher === '1';

        if (! $isTeacher) {
            abort(403, 'Akses hanya untuk teacher.');
        }

        return $next($request);
    }
}
