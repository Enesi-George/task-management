<?php

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (Throwable $e, Request $request) {

            if ($e instanceof ModelNotFoundException || $e instanceof NotFoundHttpException) {
                logger($e);

                return redirect()->back()
                    ->withErrors(['error' => 'Resource not found.'])
                    ->withInput();
            }

            if ($e instanceof ValidationException) {
                logger($e);
                return redirect()->back()->withErrors($e->validator)->withInput();
            }
            return null;
        });
    })->create();
