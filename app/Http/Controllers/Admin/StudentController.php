<?php

namespace App\Http\Controllers\Admin;

use App\Exports\TemplateExport;
use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Services\StudentImportService;
use App\Support\SchoolConfig;
use App\Support\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $students = Student::query()
            ->when($request->string('search')->toString(), fn ($q, $term) => $q
                ->where('name', 'like', "%{$term}%")
                ->orWhere('nisn', 'like', "%{$term}%")
                ->orWhere('username', 'like', "%{$term}%"))
            ->when($request->string('grade')->toString(), fn ($q, $grade) => $q->where('grade_band', $grade))
            ->when($request->string('class')->toString(), fn ($q, $class) => $q->where('class_name', $class))
            ->when($request->string('room')->toString(), fn ($q, $room) => $q->where('room_name', $room))
            ->orderBy('class_name')
            ->orderBy('name')
            ->paginate(25)
            ->withQueryString();

        return view('admin.students.index', [
            'students' => $students,
            'grades' => SchoolConfig::GRADES,
            'classes' => SchoolClass::orderBy('name')->pluck('name'),
            'rooms' => SchoolConfig::ROOMS,
            'filters' => $request->only(['search', 'grade', 'class', 'room']),
        ]);
    }

    public function create()
    {
        return $this->form(new Student);
    }

    public function store(Request $request)
    {
        $data = $this->validateStudent($request);
        $data['grade_band'] = SchoolClass::where('name', $data['class_name'])->value('grade_level');
        $data['exam_card_number'] = 'SMAN13-'.strtoupper(Str::random(8));
        $data['seat_number'] = str_pad((string) ((int) Student::query()->where('room_name', $data['room_name'])->max('seat_number') + 1), 2, '0', STR_PAD_LEFT);

        $student = new Student($data);
        $student->setCardPassword($request->input('password'));
        $student->save();

        return redirect()->route('admin.students.index')->with('success', 'Siswa berhasil ditambahkan.');
    }

    public function edit(Student $student)
    {
        return $this->form($student);
    }

    public function update(Request $request, Student $student)
    {
        $data = $this->validateStudent($request, $student);
        $plain = $request->input('password');
        $data['grade_band'] = SchoolClass::where('name', $data['class_name'])->value('grade_level');

        if (! filled($plain)) {
            unset($data['password']);
        }

        $student->update($data);

        if (filled($plain)) {
            $student->setCardPassword($plain);
            $student->save();
        }

        return redirect()->route('admin.students.index')->with('success', 'Data siswa diperbarui.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return back()->with('success', 'Siswa dihapus.');
    }

    public function importForm()
    {
        return view('admin.students.import');
    }

    public function parseImport(Request $request, StudentImportService $service)
    {
        $request->validate(['file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120']]);
        $result = $service->parse($request->file('file'));

        return view('admin.students.import-preview', $result);
    }

    public function commitImport(Request $request, StudentImportService $service)
    {
        $rows = $request->input('rows', []);
        if (! is_array($rows) || $rows === []) {
            return back()->with('error', 'Tidak ada baris valid untuk disimpan.');
        }

        $count = $service->commit($rows);

        return redirect()->route('admin.students.index')
            ->with('success', "Berhasil menyimpan {$count} siswa dalam satu transaksi.");
    }

    public function template()
    {
        return Excel::download(
            new TemplateExport(StudentImportService::TEMPLATE_HEADERS),
            'template-siswa.xlsx',
        );
    }

    public function printCards(Request $request)
    {
        $query = $this->cardQuery($request);

        $students = (clone $query)->get();
        $cards = (clone $query)->paginate(48)->withQueryString();

        if ($request->boolean('pdf')) {
            $pdf = Pdf::loadView('admin.students.cards', [
                'students' => $students,
                'schoolName' => Setting::get('school_name'),
                'loginUrl' => route('student.login'),
            ])->setPaper('a4', 'portrait');

            return $pdf->download('kartu-login-siswa.pdf');
        }

        return view('admin.students.print-cards', [
            'cards' => $cards,
            'students' => $students,
            'classes' => SchoolClass::orderBy('name')->pluck('name'),
            'grades' => SchoolConfig::GRADES,
            'filters' => $request->only(['student_id', 'class', 'grade']),
        ]);
    }

    public function cardPrintPopup(Request $request)
    {
        return view('admin.students.cards-popup', [
            'students' => (clone $this->cardQuery($request))->get(),
            'classes' => SchoolClass::orderBy('name')->pluck('name'),
            'grades' => SchoolConfig::GRADES,
            'filters' => $request->only(['student_id', 'class', 'grade']),
        ]);
    }

    private function cardQuery(Request $request)
    {
        return Student::query()
            ->when($request->input('student_id'), fn ($q, $id) => $q->where('id', $id))
            ->when($request->string('class')->toString(), fn ($q, $class) => $q->where('class_name', $class))
            ->when($request->string('grade')->toString(), fn ($q, $grade) => $q->where('grade_band', $grade))
            ->orderBy('class_name')
            ->orderBy('name');
    }
  
    protected function validateStudent(Request $request, ?Student $student = null): array
    {
        $id = $student?->id;

        return $request->validate([
            'nisn' => ['required', 'string', 'unique:students,nisn'.($id ? ",{$id}" : '')],
            'name' => ['required', 'string', 'max:150'],
            'class_name' => ['required', 'exists:school_classes,name'],
            'username' => ['required', 'string', 'unique:students,username'.($id ? ",{$id}" : '')],
            'password' => [($id ? 'nullable' : 'required'), 'string', 'min:4'],
            'room_name' => ['nullable', 'in:'.implode(',', SchoolConfig::ROOMS)],
        ]);
    }

    protected function form(Student $student)
    {
        return view('admin.students.form', [
            'student' => $student,
            'classes' => SchoolClass::orderBy('name')->pluck('name'),
            'rooms' => SchoolConfig::ROOMS,
        ]);
    }
}
