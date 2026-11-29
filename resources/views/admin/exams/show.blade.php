@extends('layouts.dashboard')

@section('title', 'Detail Paket Ujian')

@section('content')
@php
    $teachers = \App\Models\Teacher::where('is_active', true)->orderBy('name')->get();
    $statuses = ['draft' => 'Draft', 'active' => 'Aktif', 'archived' => 'Arsip'];
@endphp
<div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-bold text-slate-900">{{ $exam->title }}</h2>
            <p class="text-sm text-slate-500">Token: <span class="font-mono font-semibold text-slate-900">{{ $exam->token }}</span> · {{ $exam->subject }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.exams.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Kembali</a>
            @if ($exam->isDraft())
                <form method="POST" action="{{ route('admin.exams.destroy', $exam) }}" onsubmit="return confirm('Hapus paket ujian ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-100">Hapus Paket</button>
                </form>
            @endif
        </div>
    </div>

    <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <div class="flex items-center justify-between">
            <h3 class="font-bold text-slate-900">Informasi Paket</h3>
            <div class="flex items-center gap-2">
                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $exam->isActive() ? 'bg-emerald-50 text-emerald-700' : ($exam->isDraft() ? 'bg-slate-100 text-slate-700' : 'bg-amber-50 text-amber-700') }}">{{ $exam->status->label() }}</span>
                <button type="button" data-dialog-open="edit-admin-exam-dialog" data-dialog-mode="create" class="inline-flex min-h-11 items-center gap-2 rounded-md border border-sky-200 px-3 text-sm font-semibold text-sky-800 hover:bg-sky-50"><x-icon name="edit" /> Edit Paket</button>
            </div>
        </div>
        <dl class="mt-4 grid gap-x-4 gap-y-2 text-sm sm:grid-cols-2 lg:grid-cols-3">
            <div><dt class="text-xs uppercase tracking-wide text-slate-500">Mata Pelajaran</dt><dd class="font-medium text-slate-900">{{ $exam->subject }}</dd></div>
            <div><dt class="text-xs uppercase tracking-wide text-slate-500">Tingkat</dt><dd class="font-medium text-slate-900">{{ $exam->grade_level ?? 'Semua tingkat' }}</dd></div>
            <div><dt class="text-xs uppercase tracking-wide text-slate-500">Kelas Target</dt><dd class="font-medium text-slate-900">{{ implode(', ', $exam->target_classes ?? []) ?: 'Semua kelas' }}</dd></div>
            <div><dt class="text-xs uppercase tracking-wide text-slate-500">Durasi</dt><dd class="font-medium text-slate-900">{{ $exam->duration_minutes }} menit</dd></div>
            <div><dt class="text-xs uppercase tracking-wide text-slate-500">Batas Pelanggaran</dt><dd class="font-medium text-slate-900">{{ $exam->max_violations }}</dd></div>
            <div><dt class="text-xs uppercase tracking-wide text-slate-500">Jumlah Soal</dt><dd class="font-medium text-slate-900">{{ $exam->questions->count() }} soal · bobot {{ $exam->totalWeight() }}</dd></div>
            <div><dt class="text-xs uppercase tracking-wide text-slate-500">Tanggal Ujian</dt><dd class="font-medium text-slate-900">{{ $exam->scheduled_date?->format('Y-m-d') ?? 'Belum dijadwalkan' }}</dd></div>
            <div><dt class="text-xs uppercase tracking-wide text-slate-500">Urutan</dt><dd class="font-medium text-slate-900">{{ $exam->schedule_order ?? '—' }}</dd></div>
            <div><dt class="text-xs uppercase tracking-wide text-slate-500">Pengawas</dt><dd class="font-medium text-slate-900">{{ $exam->proctor_name ?? '—' }}</dd></div>
            <div><dt class="text-xs uppercase tracking-wide text-slate-500">Guru Pengampu</dt><dd class="font-medium text-slate-900">{{ $exam->teacher?->name ?? '—' }}</dd></div>
        </dl>
    </section>

    <div class="grid gap-4 lg:grid-cols-3">
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-2">
            <h3 class="font-bold text-slate-900">Soal Ujian</h3>
            <div class="mt-3 overflow-x-auto">
                <table class="w-full border-collapse">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">No</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Topik</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Pertanyaan</th>
                            <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Bobot</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($exam->questions as $question)
                            <tr>
                                <td class="px-3 py-2 text-sm text-slate-500">{{ $question->order_index }}</td>
                                <td class="px-3 py-2 text-sm text-slate-700">{{ $question->subject_topic ?? '—' }}</td>
                                <td class="px-3 py-2 text-sm text-slate-700">{{ \Illuminate\Support\Str::limit(strip_tags($question->prompt), 90) }}</td>
                                <td class="px-3 py-2 text-sm text-slate-700">{{ $question->weight }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-3 py-6 text-center text-sm text-slate-500">Belum ada soal pada paket ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <h3 class="font-bold text-slate-900">Sesi Terbaru</h3>
            <div class="mt-3 space-y-2">
                @forelse ($sessions as $session)
                    <div class="rounded-lg border border-slate-200 px-3 py-2 text-sm">
                        <p class="font-semibold text-slate-900">{{ $session->student?->name ?? 'Siswa tidak ditemukan' }}</p>
                        <p class="text-xs text-slate-500">{{ $session->student?->class_name ?? '—' }} · {{ $session->status->label() }}</p>
                        <p class="text-xs text-slate-600">Nilai: {{ $session->score ?? '—' }} · {{ $session->submitted_at?->format('d M H:i') ?? 'Belum dikumpulkan' }}</p>
                    </div>
                @empty
                    <p class="text-sm text-slate-500">Belum ada sesi untuk paket ini.</p>
                @endforelse
            </div>
        </section>
    </div>

    <dialog id="edit-admin-exam-dialog" aria-labelledby="edit-admin-exam-title" data-create-dialog data-open-on-load="{{ $errors->any() && old('_modal_form') === 'admin_exam_edit' ? 'true' : 'false' }}" class="admin-create-dialog w-[calc(100%-2rem)] max-w-4xl rounded-xl border border-slate-200 bg-white p-0 shadow-2xl">
            <form method="POST" action="{{ route('admin.exams.update', $exam) }}" class="max-h-[calc(100vh-2rem)] space-y-4 overflow-y-auto p-5 sm:p-6">
                @csrf
                @method('PUT')
                <input type="hidden" name="_modal_form" value="admin_exam_edit">
                <header class="flex items-start justify-between gap-4">
                    <div>
                        <h2 id="edit-admin-exam-title" class="text-lg font-bold text-slate-900">Edit Paket Ujian</h2>
                        <p class="mt-1 text-sm text-slate-600">{{ $exam->title }}</p>
                    </div>
                </header>
                @if ($errors->any() && old('_modal_form') === 'admin_exam_edit')
                    <div role="alert" class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                        <ul class="list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="edit_title" class="mb-1 block text-sm font-medium text-slate-700">Judul Paket</label>
                        <input type="text" id="edit_title" name="title" value="{{ old('title', $exam->title) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                        @error('title') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="edit_subject" class="mb-1 block text-sm font-medium text-slate-700">Mata Pelajaran</label>
                        <select id="edit_subject" name="subject" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                            <option value="">Pilih mapel</option>
                            @foreach ($subjects as $subject)
                                <option value="{{ $subject }}" @selected(old('subject', $exam->subject) === $subject)>{{ $subject }}</option>
                            @endforeach
                        </select>
                        @error('subject') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="edit_grade_level" class="mb-1 block text-sm font-medium text-slate-700">Tingkat</label>
                        <select id="edit_grade_level" name="grade_level" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                            <option value="">Semua tingkat</option>
                            @foreach ($grades as $grade)
                                <option value="{{ $grade }}" @selected(old('grade_level', $exam->grade_level) === $grade)>{{ $grade }}</option>
                            @endforeach
                        </select>
                        @error('grade_level') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <fieldset class="sm:col-span-2">
                        <legend class="mb-2 text-sm font-medium text-slate-700">Kelas Target</legend>
                        @if ($classes->isEmpty())
                            <p class="mb-2 text-sm text-amber-800">Belum ada data kelas. Tambahkan kelas di menu <a class="font-semibold underline" href="{{ route('admin.classes.index') }}">Data Kelas</a>.</p>
                        @endif
                        <div class="grid gap-2 sm:grid-cols-2">
                            @foreach ($classes as $class)
                                <label class="flex min-h-11 items-center gap-2 rounded-md border border-slate-200 px-3 text-sm text-slate-700">
                                    <input type="checkbox" name="target_classes[]" value="{{ $class }}" @checked(in_array($class, old('target_classes', $exam->target_classes ?? []), true)) class="h-4 w-4 rounded border-slate-300 text-sky-700 focus:ring-sky-600">
                                    <span>{{ $class }}</span>
                                </label>
                            @endforeach
                        </div>
                        <p class="mt-1 text-xs text-slate-600">Kosongkan pilihan untuk membuka paket bagi semua kelas.</p>
                        @error('target_classes')<p class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
                    </fieldset>
                    <div>
                        <label for="edit_duration" class="mb-1 block text-sm font-medium text-slate-700">Durasi (menit)</label>
                        <input type="number" id="edit_duration" name="duration_minutes" value="{{ old('duration_minutes', $exam->duration_minutes) }}" min="1" max="600" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                        @error('duration_minutes') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="edit_violations" class="mb-1 block text-sm font-medium text-slate-700">Batas Pelanggaran</label>
                        <input type="number" id="edit_violations" name="max_violations" value="3" min="3" max="3" readonly class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                        @error('max_violations') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="edit_proctor" class="mb-1 block text-sm font-medium text-slate-700">Nama Pengawas</label>
                        <input type="text" id="edit_proctor" name="proctor_name" value="{{ old('proctor_name', $exam->proctor_name) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                        @error('proctor_name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="edit_teacher" class="mb-1 block text-sm font-medium text-slate-700">Guru Pengampu</label>
                        <select id="edit_teacher" name="teacher_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                            <option value="">Pilih guru pembuat soal</option>
                            @foreach ($teachers as $teacher)
                                <option value="{{ $teacher->id }}" @selected((string) old('teacher_id', $exam->teacher_id) === (string) $teacher->id)>{{ $teacher->name }} — {{ $teacher->assigned_subject }}</option>
                            @endforeach
                        </select>
                        @error('teacher_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div class="grid gap-2 sm:grid-cols-3">
                    <label class="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700">
                        <input type="checkbox" name="shuffle_questions" value="1" @checked(old('shuffle_questions', $exam->shuffle_questions)) class="h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-500">
                        <span>Acak soal</span>
                    </label>
                    <label class="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700">
                        <input type="checkbox" name="shuffle_options" value="1" @checked(old('shuffle_options', $exam->shuffle_options)) class="h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-500">
                        <span>Acak pilihan</span>
                    </label>
                    <label class="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700">
                        <input type="checkbox" name="show_result_immediately" value="1" @checked(old('show_result_immediately', $exam->show_result_immediately)) class="h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-500">
                        <span>Tampilkan nilai</span>
                    </label>
                </div>
                <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
                    <button type="button" data-dialog-close class="inline-flex min-h-11 items-center rounded-md border border-slate-300 px-4 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">Simpan Perubahan</button>
                </div>
            </form>
    </dialog>

    <div class="grid gap-4 lg:grid-cols-3">
        <div class="space-y-4">
            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="font-bold text-slate-900">Jadwal Ujian</h3>
                    <button type="button" data-dialog-open="edit-admin-exam-schedule" data-dialog-mode="create" class="inline-flex min-h-11 items-center rounded-md border border-sky-200 px-3 text-sm font-semibold text-sky-800 hover:bg-sky-50">Ubah Jadwal</button>
                </div>
                <p class="mt-2 text-sm text-slate-600">{{ $exam->scheduled_date?->format('Y-m-d') ?? 'Belum dijadwalkan' }} · Urutan {{ $exam->schedule_order ?? '—' }}</p>
                <dialog id="edit-admin-exam-schedule" aria-labelledby="edit-admin-exam-schedule-title" data-create-dialog data-open-on-load="{{ $errors->any() && old('_modal_form') === 'admin_exam_schedule' ? 'true' : 'false' }}" class="admin-create-dialog w-[calc(100%-2rem)] max-w-lg rounded-xl border border-slate-200 bg-white p-0 shadow-2xl">
                <form method="POST" action="{{ route('admin.exams.schedule', $exam) }}" class="space-y-3 p-5 sm:p-6">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="_modal_form" value="admin_exam_schedule">
                    <h2 id="edit-admin-exam-schedule-title" class="text-lg font-bold text-slate-900">Ubah Jadwal Ujian</h2>
                    @if ($errors->any() && old('_modal_form') === 'admin_exam_schedule')
                        <div role="alert" class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                            <ul class="list-disc space-y-1 pl-5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div>
                        <label for="scheduled_date" class="mb-1 block text-sm font-medium text-slate-700">Tanggal</label>
                        <input type="date" id="scheduled_date" name="scheduled_date" value="{{ old('scheduled_date', $exam->scheduled_date?->format('Y-m-d')) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                        @error('scheduled_date') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="schedule_order" class="mb-1 block text-sm font-medium text-slate-700">Urutan</label>
                        <input type="number" id="schedule_order" name="schedule_order" value="{{ old('schedule_order', $exam->schedule_order ?? 1) }}" min="1" max="20" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                        @error('schedule_order') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
                        <button type="button" data-dialog-close class="inline-flex min-h-11 items-center rounded-md border border-slate-300 px-4 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                        <button type="submit" class="inline-flex min-h-11 items-center rounded-md bg-sky-700 px-4 text-sm font-semibold text-white hover:bg-sky-800">Simpan Jadwal</button>
                    </div>
                </form>
                </dialog>
            </section>

            <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="font-bold text-slate-900">Status Paket</h3>
                <form method="POST" action="{{ route('admin.exams.status', $exam) }}" class="mt-4 space-y-3">
                    @csrf
                    @method('PATCH')
                    <div>
                        <label for="status" class="mb-1 block text-sm font-medium text-slate-700">Status</label>
                        <select id="status" name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                            @foreach ($statuses as $value => $label)
                                <option value="{{ $value }}" @selected(old('status', $exam->status->value) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('status') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="w-full rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">Ubah Status</button>
                </form>
            </section>
        </div>
    </div>
</div>
@endsection
