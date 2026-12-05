<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Session\TokenMismatchException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        $this->renderable(function (TokenMismatchException $e, $request) {
            if ($request->expectsJson()) return null;
            if ($request->is('logout')) {
                return redirect()->route('home')->with('success', 'You have been signed out.');
            }
            return redirect()->back()->withInput($request->except('password', 'password_confirmation'))
                ->with('error', 'Your session refreshed. Please submit again.');
        });

        $this->renderable(function (ThrottleRequestsException $e, $request) {
            if ($request->expectsJson()) return null;
            return redirect()->back()->withInput($request->except('password', 'password_confirmation'))
                ->with('error', 'Too many quick attempts. Please wait a few seconds and try again.');
        });
    }
}
