<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Support\Setting;
use Illuminate\Support\Carbon;

class HomeController extends Controller
{
    public function index()
    {
        $today = Carbon::today('Asia/Jakarta');
        $isWeekday = $today->isWeekday();

        $exams = $isWeekday
            ? Exam::query()
                ->where('scheduled_date', $today->toDateString())
                ->whereIn('status', ['active', 'draft'])
                ->orderBy('schedule_order')
                ->with('questions')
                ->get()
            : collect();

        return view('home', [
            'schoolName' => Setting::get('school_name'),
            'subtitle' => Setting::get('portal_subtitle'),
            'portalLocked' => (bool) Setting::get('portal_locked', false),
            'lockMessage' => Setting::get('portal_lock_message'),
            'exams' => $exams,
            'today' => $today,
            'slides' => [
                ['image' => asset('images/school-paskibra.png'), 'title' => 'Kegiatan Paskibra', 'caption' => 'Dokumentasi kegiatan siswa SMAN 13 Medan.'],
                ['image' => asset('images/school-prestasi.jpg'), 'title' => 'Siswa Berprestasi', 'caption' => 'Prestasi siswa yang dimuat pada situs resmi sekolah.'],
                ['image' => asset('images/school-graduation.jpg'), 'title' => 'Pelepasan Siswa', 'caption' => 'Dokumentasi kegiatan sekolah dari situs resmi SMAN 13 Medan.'],
            ],
        ]);
    }
}
