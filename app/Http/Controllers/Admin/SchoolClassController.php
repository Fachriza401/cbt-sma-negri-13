<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Teacher;
use App\Support\SchoolConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SchoolClassController extends Controller
{
    public function index()
    {
        return view('admin.classes.index', [
            'classes' => SchoolClass::orderBy('grade_level')->orderBy('name')->paginate(25),
            'grades' => SchoolConfig::GRADES,
        ]);
    }

    public function create()
    {
        return view('admin.classes.form', ['schoolClass' => new SchoolClass, 'grades' => SchoolConfig::GRADES]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:school_classes,name'],
            'grade_level' => ['required', Rule::in(SchoolConfig::GRADES)],
        ]);
        SchoolClass::create($data);

        return redirect()->route('admin.classes.index')->with('success', 'Kelas ditambahkan.');
    }

    public function edit(SchoolClass $schoolClass)
    {
        return view('admin.classes.form', ['schoolClass' => $schoolClass, 'grades' => SchoolConfig::GRADES]);
    }

    public function update(Request $request, SchoolClass $schoolClass)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('school_classes', 'name')->ignore($schoolClass->id)],
            'grade_level' => ['required', Rule::in(SchoolConfig::GRADES)],
        ]);
        $oldName = $schoolClass->name;
        $oldGrade = $schoolClass->grade_level;

        DB::transaction(function () use ($schoolClass, $oldName, $oldGrade, $data) {
            $schoolClass->update($data);

            Student::query()->where('class_name', $oldName)->update([
                'class_name' => $data['name'],
                'grade_band' => $data['grade_level'],
            ]);

            foreach (Teacher::query()->whereJsonContains('supervision_classes', $oldName)->get() as $teacher) {
                $teacher->update([
                    'supervision_classes' => collect($teacher->supervision_classes)
                        ->map(fn ($name) => $name === $oldName ? $data['name'] : $name)
                        ->all(),
                ]);
            }

            foreach (Exam::query()->whereJsonContains('target_classes', $oldName)->get() as $exam) {
                $exam->update([
                    'target_classes' => collect($exam->target_classes)
                        ->map(fn ($name) => $name === $oldName ? $data['name'] : $name)
                        ->all(),
                    'grade_level' => $exam->grade_level === $oldGrade ? $data['grade_level'] : $exam->grade_level,
                ]);
            }
        });

        return redirect()->route('admin.classes.index')->with('success', 'Data kelas diperbarui.');
    }

    public function destroy(SchoolClass $schoolClass)
    {
        $inUse = Student::query()->where('class_name', $schoolClass->name)->exists()
            || Teacher::query()->whereJsonContains('supervision_classes', $schoolClass->name)->exists()
            || Exam::query()->whereJsonContains('target_classes', $schoolClass->name)->exists();

        if ($inUse) {
            return back()->with('error', 'Kelas tidak dapat dihapus karena masih digunakan oleh siswa, paket ujian, atau penugasan guru.');
        }

        $schoolClass->delete();

        return redirect()->route('admin.classes.index')->with('success', 'Kelas dihapus.');
    }
}
