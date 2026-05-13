<?php

namespace App\Http\Middleware;

use App\Models\Website;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMaintenanceMode
{
    public function handle(Request $request, Closure $next): Response
    {
        // Skip entirely before the installer has created the database tables
        if (! file_exists(storage_path('app/installed.lock'))) {
            return $next($request);
        }

        $website = Website::first();

        if (! $website || $website->status === 'active') {
            return $next($request);
        }

        // Logged-in admins can still view the public site during maintenance
        if ($request->user() && in_array($request->user()->role, ['super_admin', 'client_admin', 'content_editor', 'media_manager'])) {
            return $next($request);
        }

        return response()->view('public.maintenance', compact('website'), 503);
    }
}
