<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class EnsureDatabaseReady
{
    /**
     * Vercel /tmp is empty on a cold start, so rebuild SQLite once per instance.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (env('DB_CONNECTION') === 'sqlite' && ! Schema::hasTable('users')) {
            Artisan::call('migrate', ['--force' => true, '--seed' => true]);
        }

        return $next($request);
    }
}
