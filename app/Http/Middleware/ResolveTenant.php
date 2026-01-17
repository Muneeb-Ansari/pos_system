<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveTenant
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $tenantId = $request->header('X-Tenant-ID');

        if (!$tenantId) {
            return response()->json(['success' => false, 'message' => 'Tenant ID missing'], 400);
        }

        // Validate user belongs to tenant
        // if (auth()->check() && auth()->user()->tenant_id != $tenantId) {
        //     return response()->json(['success' => false, 'message' => 'Unauthorized tenant access'], 403);
        // }

        // Share tenant context globally
        app()->instance('currentTenantId', $tenantId);

        return $next($request);
    }
}
