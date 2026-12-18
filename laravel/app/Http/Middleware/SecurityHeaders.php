<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    // Admin (Filament/Livewire/Alpine) butuh inline script, jadi CSP ketat hanya untuk situs publik.
    private const PUBLIC_CSP = "default-src 'self'; script-src 'self'; style-src 'self' https://fonts.googleapis.com; "
        ."font-src https://fonts.gstatic.com; img-src 'self' data: https:; object-src 'none'; base-uri 'self'; "
        ."form-action 'self'; frame-ancestors 'self'";

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->add([
            'X-Frame-Options' => 'SAMEORIGIN',
            'X-Content-Type-Options' => 'nosniff',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Permissions-Policy' => 'camera=(), microphone=(), geolocation=()',
        ]);

        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000');
        }

        if (! $request->is('admin', 'admin/*', 'livewire*', 'livewire-*')) {
            $response->headers->set('Content-Security-Policy', self::PUBLIC_CSP);
        }

        return $response;
    }
}
