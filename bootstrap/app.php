<?php

// V3.0.0 M5 — halaman error native SkillPath
require __DIR__.'/../app/support/sp_error_pages.php';

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            // XML sitemap hanya mencantumkan URL publik (HTTP 200 tanpa redirect login) agar SEO bersih di Search Console
            Illuminate\Support\Facades\Route::get('/sitemap.xml', function () {
                $pages = [
                    ['loc' => url('/'), 'priority' => '1.0', 'freq' => 'weekly'],
                ];
                $xml = '<?xml version="1.0" encoding="UTF-8"?>'.PHP_EOL
                    .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'.PHP_EOL;
                foreach ($pages as $pg) {
                    $xml .= '<url><loc>'.htmlspecialchars($pg['loc'], ENT_QUOTES, 'UTF-8').'</loc>'
                        .'<changefreq>'.$pg['freq'].'</changefreq><priority>'.$pg['priority'].'</priority></url>'.PHP_EOL;
                }
                $xml .= '</urlset>';
                return response($xml, 200)->header('Content-Type', 'application/xml');
            });

            // V3.2.2 — robots.txt dinamis agar Sitemap mengikuti APP_URL / domain produksi
            Illuminate\Support\Facades\Route::get('/robots.txt', function () {
                $txt = "User-agent: *\n"
                    ."Disallow: /admin\n"
                    ."Disallow: /login\n"
                    ."Disallow: /register\n"
                    ."Disallow: /assessment-take\n"
                    ."Disallow: /assessment-submit\n\n"
                    .'Sitemap: '.url('/sitemap.xml')."\n";
                return response($txt, 200)->header('Content-Type', 'text/plain; charset=UTF-8');
            });
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        $middleware->append(\App\Http\Middleware\SecurityHeaders::class);
        $middleware->alias([
            'is_admin' => \App\Http\Middleware\IsAdmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Render halaman error SkillPath khusus untuk request HTML (JSON/AJAX tetap menerima respons JSON)
        $exceptions->renderable(function (\Symfony\Component\HttpKernel\Exception\HttpExceptionInterface $e, \Illuminate\Http\Request $request) {
            if ($request->expectsJson() || $request->is('lesson/*/tutor')) {
                return null;
            }
            $code = $e->getStatusCode();
            if (! in_array($code, [400, 403, 404, 405, 419, 500, 503], true)) {
                return null;
            }
            return sp_error_response($code);
        });
    })->create();
