<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\ExamController as AdminExam;
use App\Http\Controllers\Admin\RecapController as AdminRecap;
use App\Http\Controllers\Admin\SchoolClassController as AdminSchoolClass;
use App\Http\Controllers\Admin\SessionController as AdminSession;
use App\Http\Controllers\Admin\SettingController as AdminSetting;
use App\Http\Controllers\Admin\StudentController as AdminStudent;
use App\Http\Controllers\Admin\SubjectController as AdminSubject;
use App\Http\Controllers\Admin\TeacherController as AdminTeacher;
use App\Http\Controllers\Admin\QuestionController as AdminQuestion;
use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\StudentAuthController;
use App\Http\Controllers\Auth\TeacherAuthController;
use App\Http\Controllers\Auth\UnifiedLoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Student\PortalController as StudentPortal;
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboard;
use App\Http\Controllers\Teacher\ExamController as TeacherExam;
use App\Http\Controllers\Teacher\ProctorController as TeacherProctor;
use App\Http\Controllers\Teacher\QuestionImportController as TeacherImport;
use App\Http\Controllers\Teacher\RecapController as TeacherRecap;
use App\Http\Controllers\Teacher\HomeroomController as TeacherHomeroom;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::view('/panduan/siswa', 'guides.student')->name('guides.student');
Route::view('/panduan/guru', 'guides.teacher')->name('guides.teacher');

Route::prefix('siswa')->name('student.')->group(function () {
    Route::get('/login', [UnifiedLoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [UnifiedLoginController::class, 'login'])->name('login.post');
    Route::post('/logout', [StudentAuthController::class, 'logout'])->name('logout');

    Route::middleware(['auth:student', 'student.active'])->group(function () {
        Route::get('/', [StudentPortal::class, 'dashboard'])->name('dashboard');
        Route::get('/join', [StudentPortal::class, 'joinForm'])->name('join');
        Route::post('/join', [StudentPortal::class, 'join'])->name('join.post');
        Route::get('/ruang/{session}', [StudentPortal::class, 'room'])->name('room');
        Route::get('/selesai/{session}', [StudentPortal::class, 'finish'])->name('finish');
    });
});

Route::prefix('guru')->name('teacher.')->group(function () {
    Route::get('/login', fn () => redirect()->route('student.login'))->name('login');
    Route::post('/logout', [TeacherAuthController::class, 'logout'])->name('logout');

    Route::middleware(['auth:teacher', 'teacher.active'])->group(function () {
        Route::get('/', [TeacherDashboard::class, 'index'])->name('dashboard');

        Route::get('/ujian', [TeacherExam::class, 'index'])->name('exams.index');
        Route::get('/ujian/buat', [TeacherExam::class, 'create'])->name('exams.create');
        Route::post('/ujian', [TeacherExam::class, 'store'])->name('exams.store');
        Route::get('/ujian/{exam}/edit', [TeacherExam::class, 'edit'])->name('exams.edit');
        Route::put('/ujian/{exam}', [TeacherExam::class, 'update'])->name('exams.update');
        Route::patch('/ujian/{exam}/status', [TeacherExam::class, 'status'])->name('exams.status');

        Route::get('/ujian/{exam}/soal', [TeacherExam::class, 'questions'])->name('exams.questions');
        Route::get('/data-soal', [TeacherExam::class, 'questionBank'])->name('questions.bank');
        Route::get('/teks-soal', [TeacherExam::class, 'textQuestions'])->name('questions.text');
        Route::get('/ujian/{exam}/soal/buat', [TeacherExam::class, 'createQuestion'])->name('questions.create');
        Route::post('/ujian/{exam}/soal', [TeacherExam::class, 'storeQuestion'])->name('questions.store');
        Route::post('/ujian/{exam}/soal/massal', [TeacherExam::class, 'bulkQuestions'])->name('questions.bulk');
        Route::get('/ujian/{exam}/soal/{question}/edit', [TeacherExam::class, 'editQuestion'])->name('questions.edit');
        Route::put('/ujian/{exam}/soal/{question}', [TeacherExam::class, 'updateQuestion'])->name('questions.update');
        Route::delete('/ujian/{exam}/soal/{question}', [TeacherExam::class, 'destroyQuestion'])->name('questions.destroy');

        Route::get('/ujian/{exam}/impor', [TeacherImport::class, 'form'])->name('import.form');
        Route::post('/ujian/{exam}/impor/parse', [TeacherImport::class, 'parse'])->name('import.parse');

        Route::get('/pengawasan', [TeacherProctor::class, 'overview'])->name('proctor.overview');
        Route::post('/pengawasan/{session}/kunci', [TeacherProctor::class, 'lock'])->name('proctor.lock');
        Route::post('/pengawasan/{session}/buka', [TeacherProctor::class, 'unlock'])->name('proctor.unlock');
        Route::post('/pengawasan/{session}/selesai', [TeacherProctor::class, 'forceSubmit'])->name('proctor.submit');

        Route::get('/rekap', [TeacherRecap::class, 'index'])->name('recap.index');
        Route::get('/rekap/ekspor', [TeacherRecap::class, 'export'])->name('recap.export');
        Route::get('/wali-kelas', [TeacherHomeroom::class, 'index'])->name('homeroom.index');
        Route::post('/wali-kelas/siswa', [TeacherHomeroom::class, 'store'])->name('homeroom.students.store');
        Route::put('/wali-kelas/siswa/{student}', [TeacherHomeroom::class, 'update'])->name('homeroom.students.update');
        Route::delete('/wali-kelas/siswa/{student}', [TeacherHomeroom::class, 'destroy'])->name('homeroom.students.destroy');
    });
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', fn () => redirect()->route('student.login'))->name('login');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware(['auth:admin', 'admin.active'])->group(function () {
        Route::get('/', [AdminDashboard::class, 'index'])->name('dashboard');

        Route::get('/siswa', [AdminStudent::class, 'index'])->name('students.index');
        Route::get('/siswa/buat', [AdminStudent::class, 'create'])->name('students.create');
        Route::post('/siswa', [AdminStudent::class, 'store'])->name('students.store');
        Route::get('/siswa/impor', [AdminStudent::class, 'importForm'])->name('students.import');
        Route::post('/siswa/impor/parse', [AdminStudent::class, 'parseImport'])->name('students.import.parse');
        Route::post('/siswa/impor/simpan', [AdminStudent::class, 'commitImport'])->name('students.import.commit');
        Route::get('/siswa/template', [AdminStudent::class, 'template'])->name('students.template');
        Route::get('/siswa/kartu', [AdminStudent::class, 'printCards'])->name('students.cards');
        Route::get('/siswa/kartu/popup', [AdminStudent::class, 'cardPrintPopup'])->name('students.cards.popup');
        Route::get('/siswa/{student}/edit', [AdminStudent::class, 'edit'])->name('students.edit');
        Route::put('/siswa/{student}', [AdminStudent::class, 'update'])->name('students.update');
        Route::delete('/siswa/{student}', [AdminStudent::class, 'destroy'])->name('students.destroy');

        Route::get('/guru', [AdminTeacher::class, 'index'])->name('teachers.index');
        Route::get('/guru/buat', [AdminTeacher::class, 'create'])->name('teachers.create');
        Route::post('/guru', [AdminTeacher::class, 'store'])->name('teachers.store');
        Route::get('/guru/impor', [AdminTeacher::class, 'importForm'])->name('teachers.import');
        Route::post('/guru/impor/parse', [AdminTeacher::class, 'parseImport'])->name('teachers.import.parse');
        Route::post('/guru/impor/simpan', [AdminTeacher::class, 'commitImport'])->name('teachers.import.commit');
        Route::get('/guru/template', [AdminTeacher::class, 'template'])->name('teachers.template');
        Route::get('/guru/{teacher}/edit', [AdminTeacher::class, 'edit'])->name('teachers.edit');
        Route::put('/guru/{teacher}', [AdminTeacher::class, 'update'])->name('teachers.update');
        Route::get('/guru/{teacher}/pengawasan', [AdminTeacher::class, 'supervision'])->name('teachers.supervision');
        Route::put('/guru/{teacher}/pengawasan', [AdminTeacher::class, 'updateSupervision'])->name('teachers.supervision.update');
        Route::patch('/guru/{teacher}/toggle', [AdminTeacher::class, 'toggle'])->name('teachers.toggle');
        Route::delete('/guru/{teacher}', [AdminTeacher::class, 'destroy'])->name('teachers.destroy');

        Route::get('/mapel', [AdminSubject::class, 'index'])->name('subjects.index');
        Route::get('/mapel/buat', [AdminSubject::class, 'create'])->name('subjects.create');
        Route::post('/mapel', [AdminSubject::class, 'store'])->name('subjects.store');
        Route::get('/mapel/{subject}/edit', [AdminSubject::class, 'edit'])->name('subjects.edit');
        Route::put('/mapel/{subject}', [AdminSubject::class, 'update'])->name('subjects.update');
        Route::delete('/mapel/{subject}', [AdminSubject::class, 'destroy'])->name('subjects.destroy');

        Route::get('/kelas', [AdminSchoolClass::class, 'index'])->name('classes.index');
        Route::get('/kelas/buat', [AdminSchoolClass::class, 'create'])->name('classes.create');
        Route::post('/kelas', [AdminSchoolClass::class, 'store'])->name('classes.store');
        Route::get('/kelas/{schoolClass}/edit', [AdminSchoolClass::class, 'edit'])->name('classes.edit');
        Route::put('/kelas/{schoolClass}', [AdminSchoolClass::class, 'update'])->name('classes.update');
        Route::delete('/kelas/{schoolClass}', [AdminSchoolClass::class, 'destroy'])->name('classes.destroy');

        Route::get('/ujian', [AdminExam::class, 'index'])->name('exams.index');
        Route::get('/data-soal', [AdminQuestion::class, 'index'])->name('questions.index');
        Route::get('/teks-soal', [AdminQuestion::class, 'text'])->name('questions.text');
        Route::post('/ujian', [AdminExam::class, 'store'])->name('exams.store');
        Route::get('/ujian/{exam}', [AdminExam::class, 'show'])->name('exams.show');
        Route::put('/ujian/{exam}', [AdminExam::class, 'update'])->name('exams.update');
        Route::patch('/ujian/{exam}/jadwal', [AdminExam::class, 'schedule'])->name('exams.schedule');
        Route::patch('/ujian/{exam}/status', [AdminExam::class, 'status'])->name('exams.status');
        Route::delete('/ujian/{exam}', [AdminExam::class, 'destroy'])->name('exams.destroy');

        Route::get('/sesi', [AdminSession::class, 'index'])->name('sessions.index');
        Route::post('/sesi/massal', [AdminSession::class, 'bulk'])->name('sessions.bulk');
        Route::post('/sesi/{session}/kunci', [AdminSession::class, 'lock'])->name('sessions.lock');
        Route::post('/sesi/{session}/buka', [AdminSession::class, 'unlock'])->name('sessions.unlock');
        Route::post('/sesi/{session}/selesai', [AdminSession::class, 'forceSubmit'])->name('sessions.submit');
        Route::post('/siaran', [AdminSession::class, 'broadcast'])->name('broadcast');

        Route::get('/rekap', [AdminRecap::class, 'index'])->name('recap.index');
        Route::get('/rekap/ekspor', [AdminRecap::class, 'export'])->name('recap.export');

        Route::get('/pengaturan', [AdminSetting::class, 'index'])->name('settings.index');
        Route::put('/pengaturan', [AdminSetting::class, 'update'])->name('settings.update');
    });
});
