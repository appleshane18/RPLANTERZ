<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (! app()->runningInConsole()) {
            $request = request();
            $forwardedHost = $request->header('X-Forwarded-Host');
            $host = trim(explode(',', (string) ($forwardedHost ?: $request->getHost()))[0]);
            $protoHeader = strtolower((string) ($request->header('X-Forwarded-Proto') ?: $request->getScheme()));
            $scheme = str_contains($protoHeader, 'https') ? 'https' : 'http';

            // Keep login/logout/nav links on the live host (LAN IP or HTTPS tunnel),
            // not stuck on APP_URL=http://localhost:8000.
            if ($host !== '') {
                $root = $scheme.'://'.$host;

                // Only append artisan serve port for direct LAN/localhost access.
                // Never append it for Cloudflare/ngrok forwarded hosts.
                if (! $forwardedHost && ! str_contains($host, ':')) {
                    $port = (int) $request->getPort();
                    if ($port && ! in_array($port, [80, 443], true)) {
                        $root .= ':'.$port;
                    }
                }

                URL::forceRootUrl($root);
                URL::forceScheme($scheme);
            }

            // HTTPS tunnels need Secure session cookies or re-login silently fails.
            if ($scheme === 'https') {
                config(['session.secure' => true]);
            }
        }

        // Prefer root-relative Vite asset paths (/build/...) so phone tunnels don't break.
        if (method_exists(Vite::class, 'createAssetPathsUsing')) {
            Vite::createAssetPathsUsing(function (string $path, ?bool $secure = null) {
                return '/'.ltrim($path, '/');
            });
        }
    }
}
