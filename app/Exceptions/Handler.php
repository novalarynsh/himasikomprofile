<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Throwable;

class Handler extends ExceptionHandler
{
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            if (isset($_ENV['VERCEL']) || getenv('VERCEL')) {
                error_log(sprintf(
                    '[PROFILE_ERROR] %s: %s in %s:%d',
                    get_class($e),
                    $e->getMessage(),
                    $e->getFile(),
                    $e->getLine()
                ));
            }
        });
    }

    public function render($request, Throwable $e)
    {
        // Return JSON for API requests
        if ($request->is('api/*') || $request->wantsJson()) {
            if ($e instanceof \Illuminate\Validation\ValidationException) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $e->errors(),
                ], 422);
            }

            if ($e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
                return response()->json(['success' => false, 'message' => 'Resource not found'], 404);
            }

            if ($e instanceof HttpException) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], $e->getStatusCode());
            }

            return response()->json(['success' => false, 'message' => 'Server error'], 500);
        }

        return parent::render($request, $e);
    }
}
