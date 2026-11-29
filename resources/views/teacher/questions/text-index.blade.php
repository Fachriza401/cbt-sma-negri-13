@extends('layouts.dashboard')

@section('title', 'Teks Soal')

@section('content')
<section class="overflow-hidden rounded-xl border border-slate-200 bg-white">
    <div class="border-b border-slate-100 px-4 py-4">
        <h2 class="font-bold text-slate-900">Teks Soal dari Paket Penugasan</h2>
        <p class="mt-1 text-sm text-slate-600">Tinjau teks pertanyaan dan buka paketnya untuk mengedit soal draft.</p>
    </div>
    <div class="divide-y divide-slate-100">
        @forelse ($questions as $question)
            <article class="flex flex-wrap items-start justify-between gap-3 p-4">
                <div class="min-w-0 flex-1">
                    <p class="text-xs font-semibold text-sky-800">{{ $question->exam?->title }} · {{ $question->subject_topic ?: 'Tanpa topik' }}</p>
                    <p class="mt-2 whitespace-pre-line break-words text-sm leading-6 text-slate-800">{{ $question->prompt }}</p>
                    <p class="mt-2 text-xs text-slate-500">{{ count($question->options ?? []) }} pilihan · Bobot {{ $question->weight }}</p>
                </div>
                @if ($question->exam)
                    <a href="{{ route('teacher.exams.questions', $question->exam) }}" class="inline-flex min-h-11 shrink-0 items-center rounded-md border border-slate-300 px-3 text-sm font-semibold text-slate-700 hover:bg-slate-50">Buka Paket</a>
                @endif
            </article>
        @empty
            <p class="px-4 py-10 text-center text-sm text-slate-500">Belum ada teks soal pada paket yang ditugaskan.</p>
        @endforelse
    </div>
    <div class="border-t border-slate-100 px-4 py-3">{{ $questions->links() }}</div>
</section>
@endsection
