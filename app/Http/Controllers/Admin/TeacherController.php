<?php

namespace App\Http\Controllers\Admin;

use App\Exports\TemplateExport;
use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use App\Services\TeacherImportService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $filters = [
            'search' => $request->string('search')->toString(),
            'status' => $request->string('status')->toString(),
        ];

        if (! in_array($filters['status'], ['aktif', 'nonaktif'], true)) {
            $filters['status'] = '';
        }

        $teachers = Teacher::query()
            ->when($filters['search'] !== '', function ($query) use ($filters) {
                $term = $filters['search'];
                $query->where(function ($query) use ($term) {
                    $query->where('nip', 'like', "%{$term}%")
                        ->orWhere('name', 'like', "%{$term}%")
                        ->orWhere('username', 'like', "%{$term}%");
                });
            })
            ->when($filters['status'] !== '', fn ($query) => $query->where('is_active', $filters['status'] === 'aktif'))
            ->orderBy('name')
            ->paginate(25)
            ->withQueryString();

        return view('admin.teachers.index', [
            'teachers' => $teachers,
            'subjects' => Subject::orderBy('name')->pluck('name'),
            'classes' => SchoolClass::orderBy('name')->pluck('name'),
            'filters' => $filters,
        ]);
    }

    public function create()
    {
        return $this->form(new Teacher);
    }

    public function store(Request $request)
    {
        $data = $this->validateTeacher($request);
        $data['homeroom_class'] = $request->input('homeroom_class') ?: null;
        Teacher::create($data);

        return redirect()->route('admin.teachers.index')->with('success', 'Guru berhasil ditambahkan.');
    }

    public function edit(Teacher $teacher)
    {
        return $this->form($teacher);
    }

    public function update(Request $request, Teacher $teacher)
    {
        $data = $this->validateTeacher($request, $teacher);
        $data['homeroom_class'] = $request->input('homeroom_class') ?: null;
        if (! filled($request->input('password'))) {
            unset($data['password']);
        }

        $teacher->update($data);

        return redirect()->route('admin.teachers.index')->with('success', 'Data guru diperbarui.');
    }

    public function supervision(Teacher $teacher)
    {
        return view('admin.teachers.supervision', [
            'teacher' => $teacher,
            'classes' => SchoolClass::orderBy('name')->pluck('name'),
            'subjects' => Subject::orderBy('name')->pluck('name'),
        ]);
    }

    public function updateSupervision(Request $request, Teacher $teacher)
    {
        $data = $request->validate([
            'supervision_classes' => ['array'],
            'supervision_classes.*' => ['exists:school_classes,name'],
            'supervision_subjects' => ['array'],
            'supervision_subjects.*' => [Rule::in(array_merge(['Semua Mapel'], Subject::pluck('name')->all()))],
            'allow_cross_subject_unlock' => ['boolean'],
        ]);

        $teacher->update([
            'supervision_classes' => $data['supervision_classes'] ?? [],
            'supervision_subjects' => $data['supervision_subjects'] ?? [],
            'allow_cross_subject_unlock' => $request->boolean('allow_cross_subject_unlock'),
        ]);

        return back()->with('success', 'Penugasan pengawasan diperbarui.');
    }

    public function toggle(Teacher $teacher)
    {
        $teacher->update(['is_active' => ! $teacher->is_active]);

        return back()->with('success', 'Status guru diubah.');
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->delete();

        return back()->with('success', 'Guru dihapus.');
    }

    public function importForm()
    {
        return view('admin.teachers.import');
    }

    public function parseImport(Request $request, TeacherImportService $service)
    {
        $request->validate(['file' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120']]);

        return view('admin.teachers.import-preview', $service->parse($request->file('file')));
    }

    public function commitImport(Request $request, TeacherImportService $service)
    {
        $rows = $request->input('rows', []);
        if (! is_array($rows) || $rows === []) {
            return back()->with('error', 'Tidak ada baris valid untuk disimpan.');
        }

        $count = $service->commit($rows);

        return redirect()->route('admin.teachers.index')->with('success', "Berhasil menyimpan {$count} guru.");
    }

    public function template()
    {
        return Excel::download(
            new TemplateExport(TeacherImportService::TEMPLATE_HEADERS),
            'template-guru.xlsx',
        );
    }

    protected function validateTeacher(Request $request, ?Teacher $teacher = null): array
    {
        $id = $teacher?->id;

        return $request->validate([
            'nip' => ['required', 'string', 'unique:teachers,nip'.($id ? ",{$id}" : '')],
            'name' => ['required', 'string', 'max:150'],
            'assigned_subject' => ['required', 'exists:subjects,name'],
            'homeroom_class' => ['nullable', 'exists:school_classes,name'],
            'username' => ['required', 'string', 'unique:teachers,username'.($id ? ",{$id}" : '')],
            'password' => [($id ? 'nullable' : 'required'), 'string', 'min:4'],
        ]);
    }

    protected function form(Teacher $teacher)
    {
        return view('admin.teachers.form', [
            'teacher' => $teacher,
            'subjects' => Subject::orderBy('name')->pluck('name'),
            'classes' => SchoolClass::orderBy('name')->pluck('name'),
        ]);
    }
}
