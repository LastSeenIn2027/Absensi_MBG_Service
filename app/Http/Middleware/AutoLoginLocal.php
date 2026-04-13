<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AutoLoginLocal
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
  public function handle(Request $request, Closure $next): Response
{
    // Hanya jalan kalau di local dan belum login
    if (app()->environment('local') && !auth()->check()) {
        $user = \App\Models\User::first();
        if ($user) {
            auth()->login($user);
        }
    }

    return $next($request);
}
}
