<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Tenant;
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
        if (!Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();
        $tenant = $this->resolveTenant($request);

        if (!$tenant) {
            return response()->json([
                'message' => 'Tenant not found or access denied'
            ], 422);
        }

        // Check if user has access to this tenant
        if (!$user->tenants()->where('tenant_id', $tenant->id)->exists()) {
            return response()->json([
                'message' => 'Access denied to this tenant'
            ], 403);
        }

        // Set current tenant for the user
        if ($user->current_tenant_id !== $tenant->id) {
            $user->switchTenant($tenant);
        }

        // Set tenant in request for easy access
        $request->attributes->set('tenant', $tenant);

        return $next($request);
    }

    /**
     * Resolve tenant from request
     */
    private function resolveTenant(Request $request): ?Tenant
    {
        // Try to get tenant from subdomain first
        $tenant = $this->resolveFromSubdomain($request);
        
        if ($tenant) {
            return $tenant;
        }

        // Fallback to X-Tenant header
        $tenant = $this->resolveFromHeader($request);
        
        if ($tenant) {
            return $tenant;
        }

        // If no tenant found and user has a current tenant, use that
        $user = Auth::user();
        if ($user && $user->current_tenant_id) {
            return Tenant::find($user->current_tenant_id);
        }

        return null;
    }

    /**
     * Resolve tenant from subdomain
     */
    private function resolveFromSubdomain(Request $request): ?Tenant
    {
        $host = $request->getHost();
        $parts = explode('.', $host);
        
        // Check if it's a subdomain (e.g., company.app.local)
        if (count($parts) >= 3) {
            $subdomain = $parts[0];
            
            // Skip common subdomains
            if (!in_array($subdomain, ['www', 'api', 'admin', 'app'])) {
                return Tenant::where('slug', $subdomain)->first();
            }
        }

        return null;
    }

    /**
     * Resolve tenant from X-Tenant header
     */
    private function resolveFromHeader(Request $request): ?Tenant
    {
        $tenantSlug = $request->header('X-Tenant');
        
        if ($tenantSlug) {
            return Tenant::where('slug', $tenantSlug)->first();
        }

        return null;
    }
}
