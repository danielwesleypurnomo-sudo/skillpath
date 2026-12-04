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
            // V3.1 M13 — XML sitemap untuk search engines (Week 13)
            Illuminate\Support\Facades\Route::get('/sitemap.xml', function () {
                $pages = [];
                foreach ([['/', '1.0', 'weekly'], ['/professions', '0.9', 'weekly'], ['/learning', '0.8', 'weekly'], ['/methodology', '0.6', 'monthly'], ['/help', '0.5', 'monthly']] as $pg) {
                    $pages[] = ['loc' => url($pg[0]), 'priority' => $pg[1], 'freq' => $pg[2]];
                }
                $professions = Illuminate\Support\Facades\DB::table('professions as p')
                    ->join('assessment_professions as ap', function ($j) {
                        $j->on('ap.profession_id', '=', 'p.profession_id')->where('ap.is_active', 1);
                    })
                    ->select('p.profession_id')->get();
                foreach ($professions as $pr) {
                    $pages[] = ['loc' => url('/professions?id='.$pr->profession_id), 'priority' => '0.8', 'freq' => 'monthly'];
                }
                foreach (Illuminate\Support\Facades\DB::table('assessment_lessons')->get(['lesson_code']) as $l) {
                    $pages[] = ['loc' => url('/lesson/'.rawurlencode($l->lesson_code)), 'priority' => '0.7', 'freq' => 'monthly'];
                }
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
        $middleware->alias([
            'is_admin' => \App\Http\Middleware\IsAdmin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // V3.0.0 M5 — render halaman error native SkillPath (porting error_pages.php V2.6.6)
        foreach ([400, 403, 404, 405, 419, 500, 503] as $code) {
            $exceptions->renderable(function (\Symfony\Component\HttpKernel\Exception\HttpException $e, $request) use ($code) {
                if ($e->getStatusCode() !== $code) return null;
                sp_render_error_page($code);
            });
        }
    })->create();
