<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MaintenanceModeMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $enabled = Setting::where('key','maintenance_mode')->value('value') === '1';
        if ($enabled && ! $request->user()?->hasRole('administrator')) {
            if (! $request->is('login','logout','up','robots.txt','sitemap.xml')) {
                return response()->view('maintenance', [], 503);
            }
        }
        return $next($request);
    }
}
