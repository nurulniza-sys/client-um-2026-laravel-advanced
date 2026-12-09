<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UseUserTenant
{
    public function handle(Request $request, Closure $next): Response
    {
        Tenant::forgetCurrent();

        $user = $request->user() ?? $request->user('sanctum');
        $user?->loadMissing('tenant');
        $user?->tenant?->makeCurrent();

        return $next($request);
    }
}
