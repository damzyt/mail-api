<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__.'/../routes/api.php',
        apiPrefix: '', 
    )
    ->withMiddleware(function (Middleware $middleware) {
        //
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // 1. Wymuszamy odpowiedź JSON dla każdego błędu w obrębie API
        $exceptions->shouldRenderJsonWhen(function (Request $request, $e) {
            return true;
        });

        // 2. Obsługa błędu 404 (Route not found)
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            return response()->json([
                'error' => 'Not Found',
                'message' => 'The requested endpoint does not exist.'
            ], 404);
        });

        // 3. Obsługa błędu 405 (Method Not Allowed)
        // Wyzwalane, gdy ktoś użyje np. GET zamiast POST na trasie v1/emails
        $exceptions->render(function (MethodNotAllowedHttpException $e, Request $request) {
            return response()->json([
                'error' => 'Method Not Allowed',
                'message' => 'The ' . $request->method() . ' method is not supported for this route. Only POST requests are allowed.'
            ], 405);
        });
    })->create();