<?php
// V3.0.0 M0 — middleware role admin (menggantikan require_admin() V2.6.6)
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()) {
            return redirect()->route('login');
        }
        if ($request->user()->role !== 'admin') {
            // perilaku identik dengan require_admin() V2.6.6: redirect + flash, bukan 403
            return redirect()->route('dashboard')->with('danger', 'Halaman tersebut hanya dapat diakses administrator.');
        }
        return $next($request);
    }
}
