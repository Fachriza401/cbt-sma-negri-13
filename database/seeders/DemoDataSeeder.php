<?php

namespace Database\Seeders;

use App\Enums\ExamStatus;
use App\Enums\SessionStatus;
use App\Models\Admin;
use App\Models\Exam;
use App\Models\ExamSession;
use App\Models\Question;
use App\Models\RealtimeNotification;
use App\Models\SchoolClass;
use App\Models\SessionAnswer;
use App\Models\SessionViolation;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Support\Setting;
use App\Support\SchoolConfig;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;
use RuntimeException;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $database = (string) config('database.connections.sqlite.database');
        if (! app()->environment('demo') || ! str_contains(strtolower($database), 'demo')) {
            throw new RuntimeException('DemoDataSeeder hanya boleh dijalankan pada APP_ENV=demo dengan database SQLite bernama demo.');
        }

        $password = 'Demo12345';
        $classDefinitions = [
            ['name' => 'X Demo 1', 'grade_level' => 'X'],
            ['name' => 'XI Demo 1', 'grade_level' => 'XI'],
            ['name' => 'XII Demo 1', 'grade_level' => 'XII'],
        ];

        foreach ($classDefinitions as $definition) {
            SchoolClass::updateOrCreate(['name' => $definition['name']], $definition);
        }

        foreach (['Matematika', 'Bahasa Indonesia', 'IPA', 'Bahasa Inggris'] as $subject) {
            Subject::firstOrCreate(['name' => $subject]);
        }

        Admin::updateOrCreate(
            ['username' => 'demo-admin'],
            [
                'name' => 'DEMO Admin',
                'email' => 'demo-admin@example.test',
                'password' => $password,
                'is_active' => true,
            ],
        );

        $mathTeacher = Teacher::updateOrCreate(
            ['username' => 'demo-guru'],
            [
                'nip' => '9999999001',
                'name' => 'DEMO Guru Matematika',
                'password' => $password,
                'assigned_subject' => 'Matematika',
                'supervision_classes' => ['X Demo 1', 'XI Demo 1', 'XII Demo 1'],
                'supervision_subjects' => ['Matematika'],
                'allow_cross_subject_unlock' => false,
                'is_active' => true,
            ],
        );

        $languageTeacher = Teacher::updateOrCreate(
            ['username' => 'demo-pengawas'],
            [
                'nip' => '9999999002',
                'name' => 'DEMO Guru dan Pengawas',
                'password' => $password,
                'assigned_subject' => 'Bahasa Indonesia',
                'supervision_classes' => ['X Demo 1', 'XI Demo 1'],
                'supervision_subjects' => ['Semua Mapel'],
                'allow_cross_subject_unlock' => true,
                'is_active' => true,
            ],
        );

        $students = [];
        for ($number = 1; $number <= 9; $number++) {
            $classIndex = intdiv($number - 1, 3);
            $class = $classDefinitions[$classIndex];
            $username = sprintf('demo-siswa%02d', $number);

            $students[$username] = Student::updateOrCreate(
                ['username' => $username],
                [
                    'nisn' => sprintf('999999%04d', $number),
                    'password' => $password,
                    'name' => sprintf('DEMO Siswa %02d', $number),
                    'class_name' => $class['name'],
                    'grade_band' => $class['grade_level'],
                    'exam_card_number' => sprintf('DEMO-CARD-%04d', $number),
                    'room_name' => SchoolConfig::ROOMS[($number - 1) % 2],
                    'seat_number' => sprintf('%02d', $number),
                    'is_active' => true,
                ],
            );
        }

        $firstSchoolDay = today();
        while ($firstSchoolDay->isWeekend()) {
            $firstSchoolDay->addDay();
        }
        $secondSchoolDay = $firstSchoolDay->copy()->addWeekday();
        $thirdSchoolDay = $secondSchoolDay->copy()->addWeekday();

        $examDefinitions = [
            [
                'token' => 'DEMOMTK1',
                'title' => 'DEMO - Matematika Dasar',
                'subject' => 'Matematika',
                'grade_level' => 'X',
                'target_classes' => ['X Demo 1'],
                'duration_minutes' => 30,
                'status' => ExamStatus::Active,
                'scheduled_date' => $firstSchoolDay,
                'schedule_order' => 1,
                'teacher_id' => $mathTeacher->id,
                'questions' => [
                    ['prompt' => 'DEMO: Berapakah hasil 2 + 2?', 'options' => ['A' => '3', 'B' => '4', 'C' => '5', 'D' => '6'], 'correct' => 'B'],
                    ['prompt' => 'DEMO: Jika x + 3 = 7, berapakah nilai x?', 'options' => ['A' => '3', 'B' => '4', 'C' => '5', 'D' => '7'], 'correct' => 'B'],
                    ['prompt' => 'DEMO: Berapakah hasil 5 x 3?', 'options' => ['A' => '8', 'B' => '10', 'C' => '15', 'D' => '20'], 'correct' => 'C'],
                    ['prompt' => 'DEMO: Berapakah hasil 20 dibagi 4?', 'options' => ['A' => '5', 'B' => '8', 'C' => '12', 'D' => '16'], 'correct' => 'A'],
                    ['prompt' => 'DEMO: Manakah bilangan prima terkecil?', 'options' => ['A' => '1', 'B' => '2', 'C' => '3', 'D' => '4'], 'correct' => 'B'],
                    ['prompt' => 'DEMO: Jika 3x = 21, berapakah nilai x?', 'options' => ['A' => '5', 'B' => '7', 'C' => '9', 'D' => '24'], 'correct' => 'B'],
                    ['prompt' => 'DEMO: Sederhanakan bentuk 2a + 3a.', 'options' => ['A' => '5', 'B' => '5a', 'C' => '6a', 'D' => 'a'], 'correct' => 'B'],
                    [
                        'prompt' => 'DEMO: Perhatikan ilustrasi segitiga. Jika alasnya 8 cm dan tingginya 5 cm, berapakah luasnya?',
                        'options' => ['A' => '13 cm2', 'B' => '20 cm2', 'C' => '26 cm2', 'D' => '40 cm2'],
                        'correct' => 'B',
                        'image_path' => 'demo-questions/triangle-area.svg',
                        'image_caption' => 'Ilustrasi segitiga dengan alas 8 cm dan tinggi 5 cm.',
                    ],
                    [
                        'prompt' => 'DEMO: Perhatikan ilustrasi persegi panjang. Berapakah kelilingnya?',
                        'options' => ['A' => '11 cm', 'B' => '22 cm', 'C' => '28 cm', 'D' => '35 cm'],
                        'correct' => 'B',
                        'image_path' => 'demo-questions/rectangle-perimeter.svg',
                        'image_caption' => 'Ilustrasi persegi panjang dengan panjang 7 cm dan lebar 4 cm.',
                    ],
                    [
                        'prompt' => 'DEMO: Pada garis bilangan berikut, angka berapakah yang ditunjukkan titik P?',
                        'options' => ['A' => '4', 'B' => '5', 'C' => '6', 'D' => '8'],
                        'correct' => 'C',
                        'image_path' => 'demo-questions/number-line.svg',
                        'image_caption' => 'Garis bilangan dari 0 sampai 10 dengan titik P pada posisi 6.',
                    ],
                ],
            ],
            [
                'token' => 'DEMOBIND1',
                'title' => 'DEMO - Bahasa Indonesia',
                'subject' => 'Bahasa Indonesia',
                'grade_level' => 'XI',
                'target_classes' => ['XI Demo 1'],
                'duration_minutes' => 45,
                'status' => ExamStatus::Draft,
                'scheduled_date' => $secondSchoolDay,
                'schedule_order' => 1,
                'teacher_id' => $languageTeacher->id,
                'questions' => [
                    ['prompt' => 'DEMO: Pilih kata baku yang tepat.', 'options' => ['A' => 'Aktivitas', 'B' => 'Aktifitas', 'C' => 'Aktipitas', 'D' => 'Aktifitaz'], 'correct' => 'A'],
                    ['prompt' => 'DEMO: Apa gagasan utama dalam sebuah paragraf?', 'options' => ['A' => 'Ide pokok', 'B' => 'Kalimat penutup', 'C' => 'Contoh tambahan', 'D' => 'Kata penghubung'], 'correct' => 'A'],
                    ['prompt' => 'DEMO: Tanda baca apa yang mengakhiri kalimat tanya?', 'options' => ['A' => 'Titik', 'B' => 'Koma', 'C' => 'Tanda tanya', 'D' => 'Titik koma'], 'correct' => 'C'],
                ],
            ],
            [
                'token' => 'DEMOIPA1',
                'title' => 'DEMO - IPA dan Hasil Latihan',
                'subject' => 'IPA',
                'grade_level' => 'XI',
                'target_classes' => ['XI Demo 1'],
                'duration_minutes' => 30,
                'status' => ExamStatus::Archived,
                'scheduled_date' => $firstSchoolDay->copy()->subWeekday(),
                'schedule_order' => 3,
                'teacher_id' => $languageTeacher->id,
                'questions' => [
                    ['prompt' => 'DEMO: Planet yang menjadi tempat tinggal manusia adalah?', 'options' => ['A' => 'Mars', 'B' => 'Bumi', 'C' => 'Venus', 'D' => 'Jupiter'], 'correct' => 'B'],
                    ['prompt' => 'DEMO: Air berubah menjadi uap melalui proses apa?', 'options' => ['A' => 'Membeku', 'B' => 'Mengembun', 'C' => 'Menguap', 'D' => 'Mencair'], 'correct' => 'C'],
                    ['prompt' => 'DEMO: Organ yang memompa darah adalah?', 'options' => ['A' => 'Paru-paru', 'B' => 'Ginjal', 'C' => 'Jantung', 'D' => 'Lambung'], 'correct' => 'C'],
                ],
            ],
            [
                'token' => 'DEMOING1',
                'title' => 'DEMO - Bahasa Inggris',
                'subject' => 'Bahasa Inggris',
                'grade_level' => 'XII',
                'target_classes' => ['XII Demo 1'],
                'duration_minutes' => 45,
                'status' => ExamStatus::Draft,
                'scheduled_date' => $thirdSchoolDay,
                'schedule_order' => 1,
                'teacher_id' => $languageTeacher->id,
                'questions' => [
                    ['prompt' => 'DEMO: Choose the correct greeting for the morning.', 'options' => ['A' => 'Good night', 'B' => 'Good morning', 'C' => 'Good evening', 'D' => 'Good bye'], 'correct' => 'B'],
                    ['prompt' => 'DEMO: What is the past form of "go"?', 'options' => ['A' => 'Goed', 'B' => 'Going', 'C' => 'Went', 'D' => 'Goes'], 'correct' => 'C'],
                    ['prompt' => 'DEMO: Choose the correct sentence.', 'options' => ['A' => 'She study every day.', 'B' => 'She studies every day.', 'C' => 'She studying every day.', 'D' => 'She studied every day tomorrow.'], 'correct' => 'B'],
                ],
            ],
        ];

        $exams = [];
        $questions = [];

        foreach ($examDefinitions as $definition) {
            $exam = Exam::updateOrCreate(
                ['token' => $definition['token']],
                [
                    'title' => $definition['title'],
                    'subject' => $definition['subject'],
                    'grade_level' => $definition['grade_level'],
                    'target_classes' => $definition['target_classes'],
                    'duration_minutes' => $definition['duration_minutes'],
                    'max_violations' => 3,
                    'status' => $definition['status'],
                    'scheduled_date' => $definition['scheduled_date'],
                    'schedule_order' => $definition['schedule_order'],
                    'proctor_name' => 'DEMO Pengawas',
                    'teacher_id' => $definition['teacher_id'],
                    'shuffle_questions' => false,
                    'shuffle_options' => false,
                    'show_result_immediately' => true,
                ],
            );

            $exams[$definition['token']] = $exam;
            $questions[$definition['token']] = collect();

            foreach ($definition['questions'] as $index => $question) {
                $questions[$definition['token']]->push(Question::updateOrCreate(
                    ['exam_id' => $exam->id, 'order_index' => $index + 1],
                    [
                        'subject_topic' => 'DEMO',
                        'prompt' => $question['prompt'],
                        'image_path' => $question['image_path'] ?? null,
                        'image_caption' => $question['image_caption'] ?? null,
                        'options' => $question['options'],
                        'correct_option_id' => $question['correct'],
                        'weight' => 1,
                        'explanation' => 'DEMO: Pembahasan latihan untuk menguji alur ujian.',
                        'order_index' => $index + 1,
                    ],
                ));
            }
        }

        $activeExam = $exams['DEMOMTK1'];
        $activeQuestions = $questions['DEMOMTK1'];
        $archivedExam = $exams['DEMOIPA1'];
        $archivedQuestions = $questions['DEMOIPA1'];

        $this->makeSession(
            $activeExam,
            $students['demo-siswa02'],
            $activeQuestions,
            [
                'status' => SessionStatus::Active,
                'started_at' => now()->subMinutes(12),
                'expires_at' => now()->addMinutes(18),
                'last_heartbeat_at' => now()->subSeconds(20),
                'is_connected' => true,
                'current_question_index' => 1,
            ],
        );

        $lockedSession = $this->makeSession(
            $activeExam,
            $students['demo-siswa03'],
            $activeQuestions,
            [
                'status' => SessionStatus::Locked,
                'started_at' => now()->subMinutes(18),
                'expires_at' => now()->addMinutes(12),
                'locked_at' => now()->subMinutes(3),
                'lock_reason' => 'DEMO: Simulasi peserta berpindah tab.',
                'is_connected' => false,
                'current_question_index' => 2,
            ],
        );

        $submittedSession = $this->makeSession(
            $archivedExam,
            $students['demo-siswa04'],
            $archivedQuestions,
            [
                'status' => SessionStatus::Submitted,
                'started_at' => now()->subDays(2)->setTime(9, 0),
                'expires_at' => now()->subDays(2)->setTime(9, 30),
                'submitted_at' => now()->subDays(2)->setTime(9, 20),
                'is_connected' => false,
                'score' => 100,
                'correct_count' => $archivedQuestions->count(),
                'current_question_index' => $archivedQuestions->count(),
            ],
        );

        foreach ($archivedQuestions as $question) {
            SessionAnswer::updateOrCreate(
                ['exam_session_id' => $submittedSession->id, 'question_id' => $question->id],
                [
                    'selected_option_id' => $question->correct_option_id,
                    'answered_at' => $submittedSession->submitted_at,
                ],
            );
        }

        $lowerScoreSession = $this->makeSession(
            $archivedExam,
            $students['demo-siswa05'],
            $archivedQuestions,
            [
                'status' => SessionStatus::Submitted,
                'started_at' => now()->subDays(2)->setTime(9, 0),
                'expires_at' => now()->subDays(2)->setTime(9, 30),
                'submitted_at' => now()->subDays(2)->setTime(9, 25),
                'is_connected' => false,
                'score' => 67,
                'correct_count' => 2,
                'current_question_index' => $archivedQuestions->count(),
            ],
        );

        foreach ($archivedQuestions as $index => $question) {
            $selectedOption = $question->correct_option_id;
            if ($index === $archivedQuestions->count() - 1) {
                $selectedOption = collect(array_keys($question->options))
                    ->first(fn (string $option) => $option !== $question->correct_option_id);
            }

            SessionAnswer::updateOrCreate(
                ['exam_session_id' => $lowerScoreSession->id, 'question_id' => $question->id],
                [
                    'selected_option_id' => $selectedOption,
                    'answered_at' => $lowerScoreSession->submitted_at,
                ],
            );
        }

        SessionViolation::firstOrCreate(
            ['exam_session_id' => $lockedSession->id, 'type' => 'tab_switch'],
            [
                'detail' => 'DEMO: Simulasi satu kali berpindah tab.',
                'device_platform' => 'Desktop',
                'occurred_at' => now()->subMinutes(3),
            ],
        );

        RealtimeNotification::updateOrCreate(
            ['title' => 'DEMO: Sesi peserta terkunci'],
            [
                'category' => 'session_locked',
                'severity' => 'warning',
                'message' => 'DEMO: Notifikasi latihan untuk mencoba halaman pengawasan.',
                'exam_session_id' => $lockedSession->id,
                'exam_id' => $activeExam->id,
                'student_name' => $students['demo-siswa03']->name,
                'class_name' => $students['demo-siswa03']->class_name,
                'is_read' => false,
            ],
        );

        Setting::set('school_name', 'SMA Negeri 13 Medan');
        Setting::set('portal_subtitle', 'MODE DEMO: data latihan, bukan data sekolah');
        Setting::set('portal_locked', false);
        Setting::set('allow_student_exam_login', true);
        Setting::set('allow_teacher_login', true);
    }

    private function makeSession(Exam $exam, Student $student, Collection $questions, array $attributes): ExamSession
    {
        $optionOrders = $questions
            ->mapWithKeys(fn (Question $question) => [$question->id => array_keys($question->options)])
            ->all();

        return ExamSession::updateOrCreate(
            ['exam_id' => $exam->id, 'student_id' => $student->id],
            array_merge([
                'status' => SessionStatus::Active,
                'session_epoch' => 1,
                'question_order' => $questions->pluck('id')->all(),
                'option_orders' => $optionOrders,
                'flagged_question_ids' => [],
                'current_question_index' => 0,
                'started_at' => now(),
                'expires_at' => now()->addMinutes($exam->duration_minutes),
                'is_connected' => false,
                'total_questions' => $questions->count(),
            ], $attributes),
        );
    }
}
