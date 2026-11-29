<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Teacher;
use App\Support\Setting;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Admin::updateOrCreate(
            ['username' => 'admin'],
            ['name' => 'Admin Utama', 'email' => 'admin@sman13medan.sch.id', 'password' => 'admin123', 'is_active' => true],
        );

        Teacher::updateOrCreate(
            ['username' => 'guru1'],
            [
                'nip' => '1985010123456789',
                'name' => 'Akun Guru Contoh',
                'password' => 'guru123',
                'assigned_subject' => null,
                'supervision_classes' => [],
                'supervision_subjects' => [],
                'allow_cross_subject_unlock' => false,
                'is_active' => true,
            ],
        );

        Setting::set('school_name', 'SMA Negeri 13 Medan');
        Setting::set('portal_subtitle', 'Sistem Computer Based Test Anti-Curang');
        Setting::set('portal_locked', false);
        Setting::set('portal_lock_message', 'Portal ujian sedang ditutup sementara.');
        Setting::set('allow_student_registration', false);
        Setting::set('allow_teacher_registration', false);
        Setting::set('allow_student_exam_login', true);
        Setting::set('allow_teacher_login', true);
        Setting::set('default_max_violations', 3);
    }
}
