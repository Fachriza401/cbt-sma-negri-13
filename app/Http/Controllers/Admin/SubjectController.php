<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class SubjectController extends Controller
{
    public function index()
    {
        return view('admin.subjects.index', ['subjects' => $this->subjects()]);
    }

    public function create()
    {
        return view('admin.subjects.form', ['subject' => new Subject]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:100', 'unique:subjects,name']]);
        Subject::create($data);

        if ($request->expectsJson()) {
            return $this->listResponse('Mata pelajaran ditambahkan.');
        }

        return redirect()->route('admin.subjects.index')->with('success', 'Mata pelajaran ditambahkan.');
    }

    public function edit(Subject $subject)
    {
        return view('admin.subjects.form', compact('subject'));
    }

    public function update(Request $request, Subject $subject)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('subjects', 'name')->ignore($subject->id)],
        ]);
        $oldName = $subject->name;

        DB::transaction(function () use ($subject, $oldName, $data) {
            $subject->update($data);

            Teacher::query()->where('assigned_subject', $oldName)->update(['assigned_subject' => $data['name']]);
            Exam::query()->where('subject', $oldName)->update(['subject' => $data['name']]);

            foreach (Teacher::query()->whereJsonContains('supervision_subjects', $oldName)->get() as $teacher) {
                $teacher->update([
                    'supervision_subjects' => collect($teacher->supervision_subjects)
                        ->map(fn ($name) => $name === $oldName ? $data['name'] : $name)
                        ->all(),
                ]);
            }
        });

        if ($request->expectsJson()) {
            return $this->listResponse('Mata pelajaran diperbarui.');
        }

        return redirect()->route('admin.subjects.index')->with('success', 'Mata pelajaran diperbarui.');
    }

    public function destroy(Request $request, Subject $subject)
    {
        $inUse = Exam::query()->where('subject', $subject->name)->exists()
            || Teacher::query()->where('assigned_subject', $subject->name)->exists()
            || Teacher::query()->whereJsonContains('supervision_subjects', $subject->name)->exists();

        if ($inUse) {
            $message = 'Mapel tidak dapat dihapus karena masih digunakan oleh paket ujian atau penugasan guru.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 422);
            }

            return back()->with('error', $message);
        }

        $subject->delete();

        if ($request->expectsJson()) {
            return $this->listResponse('Mata pelajaran dihapus.');
        }

        return redirect()->route('admin.subjects.index')->with('success', 'Mata pelajaran dihapus.');
    }

    private function subjects()
    {
        return Subject::orderBy('name')->paginate(25)->withPath(route('admin.subjects.index'));
    }

    private function listResponse(string $message)
    {
        return response()->json([
            'message' => $message,
            'list' => view('admin.subjects.list', ['subjects' => $this->subjects()])->render(),
        ]);
    }
}
