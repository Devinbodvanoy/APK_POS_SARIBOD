<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\Access\AuthorizationException;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {

        // Tangani error 403 (Unauthorized) agar tidak pindah halaman,
        // cukup redirect kembali dengan pesan error berbahasa Indonesia
        // untuk ditampilkan sebagai popup SweetAlert di halaman yang sama.
        $exceptions->render(function (AuthorizationException $e, $request) {
            if (! $request->expectsJson()) {
                return redirect()->back()->with(
                    'error',
                    'Anda tidak memiliki izin untuk melakukan aksi ini.'
                );
            }
        });

        $exceptions->render(function (HttpException $e, $request) {
            if ($e->getStatusCode() === 403 && ! $request->expectsJson()) {
                return redirect()->back()->with(
                    'error',
                    'Anda tidak memiliki izin untuk melakukan aksi ini.'
                );
            }
        });

    })->create();