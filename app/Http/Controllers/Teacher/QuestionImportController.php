<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use App\Services\QuestionImportService;
use Illuminate\Http\Request;

class QuestionImportController extends Controller
{
    public function form(Exam $exam)
    {
        abort_unless($exam->teacher_id === auth('teacher')->id(), 403);

        return view('teacher.import.form', ['exam' => $exam]);
    }

    public function parse(Request $request, Exam $exam, QuestionImportService $service)
    {
        abort_unless($exam->teacher_id === auth('teacher')->id(), 403);

        if (! $exam->isDraft()) {
            return back()->with('error', 'Paket aktif/arsip tidak dapat menerima soal baru.');
        }

        $request->validate([
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv,docx', 'max:5120'],
        ]);

        $result = $service->parse($request->file('file'));

        return view('teacher.import.preview', [
            'exam' => $exam,
            'items' => $result['items'],
            'source' => $result['source'],
        ]);
    }
}
