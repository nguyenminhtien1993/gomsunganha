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
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Xử lý lỗi PostTooLargeException
        $exceptions->render(function (\Illuminate\Http\Exceptions\PostTooLargeException $e, \Illuminate\Http\Request $request) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Dung lượng file upload quá lớn. Vui lòng giảm kích thước file hoặc số lượng file.',
                    'max_size' => ini_get('post_max_size')
                ], 413);
            }

            return redirect()->back()
                ->withInput()
                ->with('error', 'Dung lượng file upload quá lớn (' . ini_get('post_max_size') . '). Vui lòng giảm kích thước file hoặc số lượng file.');
        });
    })->create();
