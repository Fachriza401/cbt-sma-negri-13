@extends('layouts.dashboard')

@section('title', 'Paket & Soal')

@section('content')
<div class="space-y-4">
    <section class="rounded-xl border border-sky-200 bg-white p-5 shadow-sm">
        <p class="text-xs font-bold uppercase tracking-wide text-sky-800">Penugasan Admin</p>
        <h2 class="mt-1 text-lg font-bold text-slate-900">Paket yang harus dilengkapi soal</h2>
        <p class="mt-1 max-w-3xl text-sm leading-6 text-slate-600">Judul, jadwal, kelas, token, pengawas, dan status paket ditentukan oleh Admin. Guru hanya menambah, mengubah, menghapus, atau mengimpor soal pada paket draft yang ditugaskan kepada Anda.</p>
    </section>

    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] border-collapse">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Paket Ujian</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Mapel</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Kelas Target</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Jadwal</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Soal</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($exams as $exam)
                        <tr>
                            <td class="px-3 py-3 text-sm">
                                <p class="font-bold text-slate-900">{{ $exam->title }}</p>
                                <p class="mt-1 font-mono text-xs font-semibold tracking-wide text-slate-500">{{ $exam->token }}</p>
                            </td>
                            <td class="px-3 py-3 text-sm text-slate-700">{{ $exam->subject }}</td>
                            <td class="px-3 py-3 text-sm text-slate-700">{{ filled($exam->target_classes) ? implode(', ', $exam->target_classes) : 'Semua kelas' }}</td>
                            <td class="px-3 py-3 text-sm text-slate-700">{{ $exam->scheduled_date?->format('d M Y') ?? 'Belum dijadwalkan' }}</td>
                            <td class="px-3 py-3 text-sm text-slate-700">{{ $exam->questions()->count() }} soal</td>
                            <td class="px-3 py-3 text-sm">
                                <span class="rounded-md px-2 py-1 text-xs font-bold {{ $exam->isActive() ? 'bg-emerald-50 text-emerald-800' : ($exam->isDraft() ? 'bg-sky-50 text-sky-800' : 'bg-slate-100 text-slate-700') }}">{{ $exam->status?->label() ?? 'Tidak tersedia' }}</span>
                            </td>
                            <td class="px-3 py-3">
                                <a href="{{ route('teacher.exams.questions', $exam) }}" class="inline-flex min-h-11 items-center rounded-md border border-sky-300 px-3 text-sm font-bold text-sky-800 hover:bg-sky-50">{{ $exam->isDraft() ? 'Kelola Soal' : 'Lihat Soal' }}</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-3 py-10 text-center text-sm text-slate-500">Belum ada paket ujian yang ditugaskan kepada Anda oleh Admin.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-4 py-3">{{ $exams->links() }}</div>
    </section>
</div>
@endsection
