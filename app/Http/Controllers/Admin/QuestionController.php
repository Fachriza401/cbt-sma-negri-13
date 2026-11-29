<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Question;

class QuestionController extends Controller
{
    public function index()
    {
        return view('admin.questions.index', [
            'questions' => Question::query()
                ->with('exam')
                ->orderBy('exam_id')
                ->orderBy('order_index')
                ->paginate(25),
        ]);
    }

    public function text()
    {
        return view('admin.questions.text-index', [
            'questions' => Question::query()
                ->with('exam')
                ->orderBy('exam_id')
                ->orderBy('order_index')
                ->paginate(25),
        ]);
    }
}
