<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckInstalled
{
    public function handle(Request $request, Closure $next): Response
    {
        $installed    = file_exists(storage_path('app/installed.lock'));
        $path         = $request->path();
        $onInstaller  = $path === 'install' || str_starts_with($path, 'install/');

        if (! $installed) {
            // Only the installer itself and the health check are accessible before install
            if (! $onInstaller && $path !== 'up') {
                return redirect('/install');
            }
        } elseif ($onInstaller && $path !== 'install/complete') {
            // Already installed — block re-running the wizard (allow complete page briefly)
            return redirect()->route('login');
        }

        return $next($request);
    }
}
