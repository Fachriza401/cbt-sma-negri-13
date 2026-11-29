<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Concerns\HasRecap;
use App\Http\Controllers\Controller;
use App\Services\RecapService;
use Illuminate\Http\Request;

class RecapController extends Controller
{
    use HasRecap;

    protected function scopedBase()
    {
        $teacher = auth('teacher')->user();
        $classes = $teacher->supervision_classes ?? [];
        if ($teacher->homeroom_class) {
            $classes = array_values(array_unique([...$classes, $teacher->homeroom_class]));
        }

        return app(RecapService::class)
            ->query()
            ->whereIn('students.class_name', $classes);
    }

    public function index(Request $request)
    {
        $data = $this->recapData($request, $this->scopedBase());
        $teacher = auth('teacher')->user();
        $classes = $teacher->supervision_classes ?? [];
        if ($teacher->homeroom_class) {
            $classes = array_values(array_unique([...$classes, $teacher->homeroom_class]));
        }
        $data['query'] = app(RecapService::class)->query($request->only(['grade', 'class', 'room', 'exam_id', 'search']))
            ->whereIn('students.class_name', $classes);

        return view('teacher.recap.index', $data);
    }

    public function export(Request $request)
    {
        return $this->exportRecap($request, $this->scopedBase());
    }
}
