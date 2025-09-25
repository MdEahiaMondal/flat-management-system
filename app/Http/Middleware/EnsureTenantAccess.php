<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureTenantAccess
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        if ($user->hasRole('admin')) {
            return $next($request);
        }

        if ($user->hasRole('house_owner')) {
            $this->validateHouseOwnerAccess($request, $user);
        }

        if ($user->hasRole('tenant')) {
            $this->validateTenantAccess($request, $user);
        }

        return $next($request);
    }

    private function validateHouseOwnerAccess(Request $request, $user)
    {
        $routeName = $request->route()->getName();

        if (str_contains($routeName, 'building')) {
            $buildingId = $request->route('building');
            if ($buildingId && !$user->buildings()->where('id', $buildingId)->exists()) {
                abort(403, 'Unauthorized access to building');
            }
        }
    }

    private function validateTenantAccess(Request $request, $user)
    {
        if (!$user->tenantProfile) {
            abort(403, 'Tenant profile not found');
        }
    }
}
