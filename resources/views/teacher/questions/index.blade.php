@extends('layouts.dashboard')

@section('title', 'Kelola Soal')

@section('content')
<div class="space-y-4">
    <section class="flex flex-wrap items-start justify-between gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <div>
            <p class="text-xs font-medium uppercase tracking-wide text-emerald-700">{{ $exam->subject }} · Token {{ $exam->token }}</p>
            <h2 class="text-lg font-bold text-slate-900">{{ $exam->title }}</h2>
            <p class="mt-1 text-sm text-slate-500">{{ $questions->count() }} soal · Total bobot {{ $questions->sum('weight') }} · Status {{ $exam->status?->label() ?? '—' }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('teacher.exams.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Kembali</a>
            @if ($exam->isDraft())
                <a href="{{ route('teacher.import.form', $exam) }}" class="rounded-lg border border-sky-300 px-4 py-2 text-sm font-semibold text-sky-700 hover:bg-sky-50">Impor Excel/Word</a>
                <button type="button" data-dialog-open="create-teacher-question-dialog" data-dialog-mode="create" class="inline-flex min-h-11 items-center rounded-md bg-sky-700 px-4 text-sm font-semibold text-white hover:bg-sky-800">Tambah Soal</button>
            @endif
        </div>
    </section>

    @if (! $exam->isDraft())
        <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-medium text-amber-800">Paket aktif/arsip terkunci. Soal hanya dapat diubah saat paket berstatus draft.</div>
    @endif

    @if ($exam->isDraft())
        <dialog id="create-teacher-question-dialog" aria-labelledby="create-teacher-question-title" data-create-dialog data-open-on-load="{{ $errors->any() && old('_modal_form') === 'teacher_question' ? 'true' : 'false' }}" data-create-title="Tambah Soal" data-edit-title="Edit Soal" data-create-submit="Simpan Soal" data-edit-submit="Simpan Perubahan" class="admin-create-dialog w-[calc(100%-2rem)] max-w-4xl rounded-xl border border-slate-200 bg-white p-0 shadow-2xl">
            <form method="POST" action="{{ old('_editing_id') ? route('teacher.questions.update', [$exam, old('_editing_id')]) : route('teacher.questions.store', $exam) }}" enctype="multipart/form-data" data-record-form data-create-action="{{ route('teacher.questions.store', $exam) }}" class="max-h-[calc(100vh-2rem)] space-y-5 overflow-y-auto p-5 sm:p-6">
                @csrf
                <input type="hidden" name="_method" value="{{ old('_editing_id') ? 'PUT' : '' }}" data-method-override>
                <input type="hidden" name="_editing_id" value="{{ old('_editing_id') }}">
                <input type="hidden" name="_modal_form" value="teacher_question">
                <header>
                    <h2 id="create-teacher-question-title" data-form-title class="text-lg font-bold text-slate-900">Tambah Soal</h2>
                    <p class="mt-1 text-sm text-slate-600">{{ $exam->title }}</p>
                </header>
                @if ($errors->any() && old('_modal_form') === 'teacher_question')
                    <div role="alert" class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                        <ul class="list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                @include('teacher.questions._form-fields', ['question' => $newQuestion])
                <footer class="flex justify-end gap-2 border-t border-slate-100 pt-4">
                    <button type="button" data-dialog-close class="inline-flex min-h-11 items-center rounded-md border border-slate-300 px-4 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" data-form-submit class="inline-flex min-h-11 items-center rounded-md bg-sky-700 px-4 text-sm font-semibold text-white hover:bg-sky-800">Simpan Soal</button>
                </footer>
            </form>
        </dialog>
    @endif

    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] border-collapse">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">No</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Topik</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Pertanyaan</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Opsi</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Kunci</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Bobot</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($questions as $question)
                        <tr>
                            <td class="px-3 py-2 text-sm text-slate-500">{{ $question->order_index }}</td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $question->subject_topic ?? '—' }}</td>
                            <td class="px-3 py-2 text-sm text-slate-900">
                                <p>{{ \Illuminate\Support\Str::limit($question->prompt, 90) }}</p>
                                @if ($question->image_path)
                                    <p class="mt-1 text-xs text-sky-700">Ada gambar lampiran</p>
                                @endif
                            </td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ count($question->options ?? []) }} opsi</td>
                            <td class="px-3 py-2 text-sm font-semibold text-emerald-700">{{ $question->correct_option_id ?? '—' }}</td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $question->weight }}</td>
                            <td class="px-3 py-2 text-sm">
                                @if ($exam->isDraft())
                                    <div class="flex items-center gap-3">
                                        <button type="button" data-dialog-open="create-teacher-question-dialog" data-dialog-mode="edit" data-action="{{ route('teacher.questions.update', [$exam, $question]) }}" data-record-id="{{ $question->id }}" data-subject-topic="{{ $question->subject_topic }}" data-prompt="{{ $question->prompt }}" data-image-caption="{{ $question->image_caption }}" data-options="{{ json_encode($question->options ?? []) }}" data-correct-option-id="{{ $question->correct_option_id }}" data-weight="{{ $question->weight }}" data-explanation="{{ $question->explanation }}" data-image-url="{{ $question->image_path ? Storage::disk('public')->url($question->image_path) : '' }}" aria-label="Edit soal {{ $question->order_index }}" class="min-h-11 font-semibold text-sky-800 hover:underline">Edit</button>
                                        <form method="POST" action="{{ route('teacher.questions.destroy', [$exam, $question]) }}" onsubmit="return confirm('Hapus soal ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="font-semibold text-rose-700 hover:underline">Hapus</button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-xs text-slate-400">Terkunci</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-3 py-8 text-center text-sm text-slate-500">Belum ada soal pada paket ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
