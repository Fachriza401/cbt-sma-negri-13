<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStudentActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $student = auth('student')->user();

        if (! $student || ! $student->is_active) {
            auth('student')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return $request->expectsJson()
                ? response()->json(['message' => 'Akun siswa tidak aktif.'], 403)
                : redirect()->route('student.login')->with('error', 'Akun siswa tidak aktif.');
        }

        return $next($request);
    }
}
