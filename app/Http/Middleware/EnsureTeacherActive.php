<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTeacherActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $teacher = auth('teacher')->user();

        if (! $teacher || ! $teacher->is_active) {
            auth('teacher')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return $request->expectsJson()
                ? response()->json(['message' => 'Akun guru tidak aktif.'], 403)
                : redirect()->route('student.login')->with('error', 'Akun guru tidak aktif.');
        }

        return $next($request);
    }
}
