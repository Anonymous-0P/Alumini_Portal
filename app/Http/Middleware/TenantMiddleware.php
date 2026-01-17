<?php
namespace App\Http\Middleware;

use Closure;
use App\Models\Institution;

class TenantMiddleware
{
    public function handle($request, Closure $next)
    {
        // The current_institution binding is now handled in AppServiceProvider
        // This middleware just ensures it's available for the request
        $currentInstitutionId = app('current_institution');
        
        // Set the institution ID in the request for easy access
        $request->attributes->set('institution_id', $currentInstitutionId);
        
        return $next($request);
    }
}
