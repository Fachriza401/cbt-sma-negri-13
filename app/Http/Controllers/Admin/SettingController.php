<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        return view('admin.settings.index', ['settings' => Setting::all()]);
    }

    public function update(Request $request)
    {
        $keys = array_keys(Setting::DEFAULTS);
        $data = $request->validate([
            'school_name' => ['required', 'string', 'max:150'],
            'portal_subtitle' => ['required', 'string', 'max:200'],
            'portal_lock_message' => ['required', 'string', 'max:300'],
            'default_max_violations' => ['required', 'integer', 'min:1', 'max:50'],
        ]);

        foreach ($keys as $key) {
            if ($key === 'latest_broadcast') {
                continue;
            }

            Setting::set($key, in_array($key, ['portal_locked', 'allow_student_registration', 'allow_teacher_registration', 'allow_student_exam_login', 'allow_teacher_login'], true)
                ? $request->boolean($key)
                : ($key === 'default_max_violations' ? (int) $data[$key] : $data[$key]));
        }

        return back()->with('success', 'Pengaturan sistem disimpan.');
    }
}
