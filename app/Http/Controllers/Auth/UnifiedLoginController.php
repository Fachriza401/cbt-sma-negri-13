<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Student;
use App\Models\Teacher;
use App\Support\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UnifiedLoginController extends Controller
{
    public function showLogin()
    {
        return view('auth.student-login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'identity' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'identity.required' => 'NISN, Username, atau NIP wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $identity = $credentials['identity'];
        $accounts = [
            [
                'guard' => 'student',
                'account' => Student::query()
                    ->where('username', $identity)
                    ->orWhere('nisn', $identity)
                    ->first(),
            ],
            [
                'guard' => 'teacher',
                'account' => Teacher::query()
                    ->where('username', $identity)
                    ->orWhere('nip', $identity)
                    ->first(),
            ],
            [
                'guard' => 'admin',
                'account' => Admin::query()->where('username', $identity)->first(),
            ],
        ];

        $matches = collect($accounts)->filter(
            fn (array $candidate): bool => $candidate['account']
                && Hash::check($credentials['password'], $candidate['account']->password)
        );

        if ($matches->count() !== 1) {
            throw ValidationException::withMessages([
                'identity' => 'NISN, Username, NIP, atau kata sandi tidak sesuai.',
            ]);
        }

        $match = $matches->first();
        $guard = $match['guard'];
        $account = $match['account'];

        if (! $account->is_active) {
            throw ValidationException::withMessages([
                'identity' => 'Akun belum aktif. Hubungi administrator sekolah.',
            ]);
        }

        if ($guard === 'student' && Setting::get('portal_locked', false)) {
            throw ValidationException::withMessages([
                'identity' => Setting::get('portal_lock_message', 'Portal ujian sedang dikunci.'),
            ]);
        }

        if ($guard === 'teacher' && ! Setting::get('allow_teacher_login', true)) {
            throw ValidationException::withMessages([
                'identity' => 'Login guru sedang dinonaktifkan oleh Admin.',
            ]);
        }

        foreach (['student', 'teacher', 'admin'] as $existingGuard) {
            Auth::guard($existingGuard)->logout();
        }

        Auth::guard($guard)->login($account, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->route(match ($guard) {
            'student' => 'student.dashboard',
            'teacher' => 'teacher.dashboard',
            'admin' => 'admin.dashboard',
        });
    }
}
