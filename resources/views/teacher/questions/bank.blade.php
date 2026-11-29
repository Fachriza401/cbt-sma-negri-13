@extends('layouts.dashboard')

@section('title', 'Data Soal')

@section('content')
<div class="space-y-4">
    <section class="rounded-xl border border-sky-200 bg-white p-5">
        <p class="text-xs font-bold uppercase tracking-wide text-sky-800">Soal yang ditugaskan Admin</p>
        <h2 class="mt-1 text-lg font-bold text-slate-900">Pilih paket untuk mengelola soal</h2>
        <p class="mt-1 text-sm text-slate-600">Di sini guru hanya dapat mengelola soal dari paket yang ditugaskan kepadanya.</p>
    </section>

    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] border-collapse">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Paket</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Mata Pelajaran</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Jumlah Soal</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($exams as $exam)
                        <tr>
                            <td class="px-3 py-3 text-sm font-bold text-slate-900">{{ $exam->title }}</td>
                            <td class="px-3 py-3 text-sm text-slate-700">{{ $exam->subject }}</td>
                            <td class="px-3 py-3 text-sm text-slate-700">{{ $exam->questions_count }}</td>
                            <td class="px-3 py-3 text-sm text-slate-700">{{ $exam->status?->label() ?? 'Tidak tersedia' }}</td>
                            <td class="px-3 py-3">
                                <a href="{{ route('teacher.exams.questions', $exam) }}" class="inline-flex min-h-11 items-center rounded-md border border-sky-300 px-3 text-sm font-semibold text-sky-800 hover:bg-sky-50">{{ $exam->isDraft() ? 'Kelola Soal' : 'Lihat Soal' }}</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-3 py-10 text-center text-sm text-slate-500">Belum ada paket soal yang ditugaskan oleh Admin.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-4 py-3">{{ $exams->links() }}</div>
    </section>
</div>
@endsection
