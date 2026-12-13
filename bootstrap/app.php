<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->redirectGuestsTo(fn (Request $request) => $request->routeIs(
            'dashboard',
            'employee.orders*',
            'owner.orders',
            'owner.transaksi.index',
            'employee.transaksi.index',
            'owner.transaksi.*',
            'employee.transaksi.*',
            'reports.*',
            'owner.barang.index',
            'employee.barang.index',
            'barang.*',
            'transaksi.*',
        ) ? route('employee.login') : route('store.account'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
