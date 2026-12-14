<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureIsFaculty
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Faculty OR Admin can pass
        if (!$user || (!$user->isAdmin() && !$user->isFaculty())) {
            return response()->json([
                'success' => false,
                'message' => 'Faculty or administrator access required.',
            ], 403);
        }

        return $next($request);
    }
}