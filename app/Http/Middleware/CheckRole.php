<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/*
|--------------------------------------------------------------------------
| Middleware: CheckRole
|--------------------------------------------------------------------------
| Cara pakai di routes/web.php:
|
|   Route::middleware(['auth', 'role:admin'])->group(function () {
|       // route yang cuma boleh diakses admin
|   });
|
| Bisa juga multi-role: 'role:admin,user' kalau suatu saat perlu.
|
| Cara daftarkan alias "role" (pilih SATU sesuai versi Laravel kamu):
|
| >> Laravel 11 (bootstrap/app.php):
|
|    ->withMiddleware(function (Middleware $middleware) {
|        $middleware->alias([
|            'role' => \App\Http\Middleware\CheckRole::class,
|        ]);
|    })
|
| >> Laravel 10 ke bawah (app/Http/Kernel.php), tambahkan di dalam
|    array $middlewareAliases (atau $routeMiddleware kalau versi lama):
|
|    'role' => \App\Http\Middleware\CheckRole::class,
|--------------------------------------------------------------------------
*/

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! in_array($user->role, $roles, true)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
}