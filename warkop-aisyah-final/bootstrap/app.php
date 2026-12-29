<?php

use App\Http\Middleware\RoleMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->trustProxies(at: '*');
        $middleware->alias(['role' => RoleMiddleware::class]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (PostTooLargeException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Ukuran berkas terlalu besar. Maksimal 2 MB.'], 413);
            }

            return back()
                ->withInput($request->except('password', '_token', 'image'))
                ->with('error', 'Ukuran gambar terlalu besar. Pilih foto maksimal 2 MB.');
        });

        $exceptions->render(function (HttpExceptionInterface $e, Request $request) {
            if ($e->getStatusCode() !== 419 || $request->expectsJson()) {
                return null;
            }

            $message = 'Sesi formulir telah diperbarui. Silakan kirim ulang.';

            if ($request->is('login')) {
                return redirect()->route('login')
                    ->withInput($request->except('password', '_token'))
                    ->withErrors(['email' => $message]);
            }

            return redirect()->back()
                ->withInput($request->except('password', '_token', 'image'))
                ->with('error', $message);
        });
    })->create();
