<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Tenant;

class IdentifyTenantByDomain
{
    public function handle(Request $request, Closure $next)
    {
        $domain = $request->getHost(); 

        $tenant = Tenant::where('domain', $domain)->first();

        if (!$tenant) {
            abort(404, 'Tenant not found.');
        }

        app()->instance('currentTenant', $tenant);

        return $next($request);
    }
}

