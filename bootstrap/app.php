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
    )
    ->withMiddleware(function (Middleware $middleware): void {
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
