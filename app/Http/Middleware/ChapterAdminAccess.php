<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ChapterAdminAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        
        // Super admins have access to everything
        if ($user && $user->isSuperAdmin()) {
            return $next($request);
        }
        
        // Chapter admins must have an assigned city
        if ($user && $user->isChapterAdmin()) {
            if (!$user->assigned_city) {
                abort(403, 'Chapter admin must have an assigned city.');
            }
            
            // Store the assigned city in the request for easy access
            $request->merge(['chapter_admin_city' => $user->assigned_city]);
        }
        
        return $next($request);
    }
}
