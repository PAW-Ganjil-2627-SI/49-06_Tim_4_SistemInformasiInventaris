<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
<<<<<<< HEAD
<<<<<<< HEAD
=======
        api: __DIR__.'/../routes/api.php',
>>>>>>> f4a4ab2 (Update tampilan dashboard, rak, auth, dan background gudang)
=======
        api: __DIR__.'/../routes/api.php',
>>>>>>> f4a4ab2 (Update tampilan dashboard, rak, auth, dan background gudang)
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
<<<<<<< HEAD
<<<<<<< HEAD
        //
=======
=======
>>>>>>> f4a4ab2 (Update tampilan dashboard, rak, auth, dan background gudang)
        // Mengecualikan rute login/register dari proteksi CSRF sementara agar tidak 419
        $middleware->validateCsrfTokens(except: [
            'login',
            'register',
        ]);

        // Tambahkan alias middleware untuk role (Admin & Staff)
        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
        ]);
<<<<<<< HEAD
>>>>>>> f4a4ab2 (Update tampilan dashboard, rak, auth, dan background gudang)
=======
>>>>>>> f4a4ab2 (Update tampilan dashboard, rak, auth, dan background gudang)
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
