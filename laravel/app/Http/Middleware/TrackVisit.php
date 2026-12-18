<?php

namespace App\Http\Middleware;

use App\Models\PageView;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Statistik kunjungan tanpa cookie: tanpa IP atau identitas tersimpan, hanya hash yang berganti tiap hari. */
class TrackVisit
{
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        $ua = (string) $request->userAgent();

        if (! $request->isMethod('GET') || $response->getStatusCode() !== 200 || $request->header('DNT') === '1'
            || $ua === '' || preg_match('/bot|crawl|spider|slurp|preview|headless|monitor/i', $ua)) {
            return;
        }

        $from = parse_url((string) $request->headers->get('referer'), PHP_URL_HOST) ?: null;

        PageView::create([
            'path' => '/'.ltrim($request->path(), '/'),
            'referrer' => $from === $request->getHost() ? null : $from,
            'device' => preg_match('/mobile|android|iphone|ipad/i', $ua) ? 'mobile' : 'desktop',
            'visitor' => hash('sha256', $request->ip().'|'.$ua.'|'.now()->toDateString().'|'.config('app.key')),
        ]);
    }
}
