<?php

use App\Http\Middleware\EnsureAdminActive;
use App\Http\Middleware\EnsureStudentActive;
use App\Http\Middleware\EnsureTeacherActive;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        channels: __DIR__.'/../routes/channels.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'student.active' => EnsureStudentActive::class,
            'teacher.active' => EnsureTeacherActive::class,
            'admin.active' => EnsureAdminActive::class,
        ]);

        $middleware->redirectGuestsTo(fn (Request $request) => match (true) {
            $request->is('admin*') => route('student.login'),
            $request->is('guru*') => route('student.login'),
            $request->is('siswa*') => route('student.login'),
            default => route('home'),
        });

        $middleware->validateCsrfTokens(except: [
            'api/student/*',
            'api/proctor/*',
            'api/admin/*',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
