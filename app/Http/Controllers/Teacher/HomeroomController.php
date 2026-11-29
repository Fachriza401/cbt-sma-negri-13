<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Support\SchoolConfig;
use App\Support\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class HomeroomController extends Controller
{
    public function index(Request $request)
    {
        $teacher = auth('teacher')->user();
        abort_unless($teacher->homeroom_class, 403, 'Anda belum ditugaskan sebagai wali kelas oleh Admin.');

        $students = Student::query()
            ->where('class_name', $teacher->homeroom_class)
            ->when($request->string('search')->toString(), fn ($q, $term) => $q
                ->where(fn ($inner) => $inner
                    ->where('name', 'like', "%{$term}%")
                    ->orWhere('nisn', 'like', "%{$term}%")
                    ->orWhere('username', 'like', "%{$term}%")))
            ->orderBy('name')
            ->paginate(25)
            ->withQueryString();

        return view('teacher.homeroom.index', [
            'teacher' => $teacher,
            'students' => $students,
            'filters' => $request->only(['search']),
            'rooms' => SchoolConfig::ROOMS,
        ]);
    }

    public function store(Request $request)
    {
        $teacher = auth('teacher')->user();
        abort_unless($teacher->homeroom_class, 403);

        $data = $this->validateStudent($request);
        $data['class_name'] = $teacher->homeroom_class;
        $data['grade_band'] = SchoolClass::where('name', $data['class_name'])->value('grade_level');
        $data['exam_card_number'] = 'SMAN13-'.strtoupper(Str::random(8));
        $data['seat_number'] = str_pad((string) ((int) Student::query()->where('room_name', $data['room_name'])->max('seat_number') + 1), 2, '0', STR_PAD_LEFT);

        $student = new Student($data);
        $student->setCardPassword($request->input('password'));
        $student->save();

        return back()->with('success', 'Siswa berhasil ditambahkan ke kelas wali Anda.');
    }

    public function update(Request $request, Student $student)
    {
        $teacher = auth('teacher')->user();
        abort_unless($teacher->homeroom_class && $student->class_name === $teacher->homeroom_class, 403);

        $data = $this->validateStudent($request, $student);
        $data['class_name'] = $teacher->homeroom_class;
        $data['grade_band'] = SchoolClass::where('name', $data['class_name'])->value('grade_level');

        if (! filled($request->input('password'))) {
            unset($data['password']);
        }

        $student->update($data);
        if (filled($request->input('password'))) {
            $student->setCardPassword($request->input('password'));
            $student->save();
        }

        return back()->with('success', 'Data siswa diperbarui.');
    }

    public function destroy(Student $student)
    {
        $teacher = auth('teacher')->user();
        abort_unless($teacher->homeroom_class && $student->class_name === $teacher->homeroom_class, 403);
        $student->delete();

        return back()->with('success', 'Siswa dihapus dari kelas wali Anda.');
    }

    protected function validateStudent(Request $request, ?Student $student = null): array
    {
        $id = $student?->id;

        return $request->validate([
            'nisn' => ['required', 'string', 'unique:students,nisn'.($id ? ",{$id}" : '')],
            'name' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'unique:students,username'.($id ? ",{$id}" : '')],
            'password' => [($id ? 'nullable' : 'required'), 'string', 'min:4'],
            'room_name' => ['nullable', 'in:'.implode(',', SchoolConfig::ROOMS)],
        ]);
    }
}
