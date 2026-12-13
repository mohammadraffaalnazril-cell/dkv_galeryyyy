<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class EnsureDatabaseReady
{
    protected static bool $verified = false;

    /**
     * Vercel /tmp is empty on a cold start, so rebuild SQLite once per instance.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $needsCheck = app()->runningUnitTests() || ! self::$verified;

        if ($needsCheck && config('database.default') === 'sqlite') {
            if (! Schema::hasTable('users') || ! Schema::hasTable('works') || ! Schema::hasTable('cache')) {
                Artisan::call('migrate', ['--force' => true, '--seed' => true]);
            }
            self::$verified = true;
        }

        return $next($request);
    }
}
