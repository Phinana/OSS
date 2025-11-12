<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        /*
        |--------------------------------------------------------------------------
        | MIDDLEWARE ALIAS REGISTER
        |--------------------------------------------------------------------------
        |
        | Di Laravel 11 tidak ada lagi app/Http/Kernel.php,
        | sehingga semua alias middleware didaftarkan di sini.
        |
        */

        $middleware->alias([

            // ✅ Middleware role-based (admin/vendor/customer)
            'role' => \App\Http\Middleware\RoleMiddleware::class,

            // ✅ Middleware: vendor wajib punya toko sebelum upload produk
            'vendor.store' => \App\Http\Middleware\EnsureVendorHasStore::class,

            // ✅ Jika nanti membuat middleware tambahan, taruh di sini:
            // 'admin.only' => \App\Http\Middleware\AdminOnly::class,
            // 'verified'   => \App\Http\Middleware\EnsureEmailVerified::class,

        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();
