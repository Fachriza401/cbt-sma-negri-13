<?php

namespace App\Http\Controllers\Concerns;

use App\Exports\RecapExport;
use App\Models\Exam;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Services\RecapService;
use App\Support\SchoolConfig;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

trait HasRecap
{
    protected function recapData(Request $request, ?Builder $base = null): array
    {
        $service = app(RecapService::class);
        $filters = $request->only(['grade', 'class', 'room', 'exam_id', 'search']);
        $query = $base ?? $service->query($filters);

        return [
            'sessions' => (clone $query)->paginate(25)->withQueryString(),
            'stats' => $service->stats($query),
            'filters' => $filters,
            'exams' => Exam::orderBy('title')->get(),
            'grades' => SchoolConfig::GRADES,
            'classes' => SchoolClass::orderBy('name')->pluck('name'),
            'rooms' => Student::query()
                ->whereNotNull('room_name')
                ->where('room_name', '<>', '')
                ->distinct()
                ->orderBy('room_name')
                ->pluck('room_name'),
            'query' => $query,
            'service' => $service,
        ];
    }

    protected function exportRecap(Request $request, ?Builder $base = null): BinaryFileResponse
    {
        $service = app(RecapService::class);
        $query = $base ?? $service->query($request->only(['grade', 'class', 'room', 'exam_id', 'search']));

        return Excel::download(new RecapExport($query, $service), 'rekap-nilai-'.now()->format('Ymd-His').'.xlsx');
    }
}
