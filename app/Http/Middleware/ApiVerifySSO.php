<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ApiVerifySSO
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $secretKeyFromApi = $request->header('Secret-Key');
        $expectedKey = env('SSO_SECRET');

        if (!$secretKeyFromApi || $secretKeyFromApi !== $expectedKey) {
            return response()->json([
                'status' => false,
                'message' => "You are not authorized.",
            ], 401);
        }

        return $next($request);
    }

}
