@extends('layouts.dashboard')

@section('title', 'Paket Ujian')

@section('content')
@php
    $statuses = ['draft' => 'Draft', 'active' => 'Aktif', 'archived' => 'Arsip'];
@endphp
<div class="space-y-4">
    <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="mb-4 flex justify-end">
            <button type="button" data-dialog-open="create-admin-exam-dialog" data-dialog-mode="create" class="inline-flex min-h-11 items-center gap-2 rounded-md bg-sky-700 px-4 text-sm font-semibold text-white hover:bg-sky-800"><x-icon name="plus" /> Buat Paket Ujian</button>
        </div>
        <form method="GET" action="{{ route('admin.exams.index') }}" class="grid gap-3 sm:grid-cols-3">
            <div>
                <label for="status" class="mb-1 block text-sm font-medium text-slate-700">Status</label>
                <select id="status" name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                    <option value="">Semua status</option>
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="search" class="mb-1 block text-sm font-medium text-slate-700">Pencarian</label>
                <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Judul atau token" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900">Terapkan</button>
                <a href="{{ route('admin.exams.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Reset</a>
            </div>
        </form>
    </section>

    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-4 py-3">
            <h2 class="font-bold text-slate-900">Daftar Paket Ujian</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1000px] border-collapse">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Token</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Judul</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Mapel</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Tingkat</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Jadwal</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Durasi</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($exams as $exam)
                        <tr>
                            <td class="px-3 py-2 font-mono text-sm font-semibold text-slate-900">{{ $exam->token }}</td>
                            <td class="px-3 py-2 text-sm font-medium text-slate-900">{{ $exam->title }}</td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $exam->subject }}</td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $exam->grade_level ?? '—' }}</td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $exam->scheduled_date?->format('Y-m-d') ?? '—' }} <span class="text-xs text-slate-500">#{{ $exam->schedule_order ?? '—' }}</span></td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $exam->duration_minutes }} menit</td>
                            <td class="px-3 py-2 text-sm">
                                <span class="inline-flex items-center gap-1 rounded-md px-2 py-1 text-xs font-semibold {{ $exam->isActive() ? 'bg-sky-50 text-sky-800' : ($exam->isDraft() ? 'bg-slate-100 text-slate-700' : 'bg-amber-50 text-amber-900') }}">
                                                    @if ($exam->isActive())<x-icon name="check" class="h-3.5 w-3.5" />@endif
                                                    {{ $exam->status->label() }}
                                                </span>
                            </td>
                            <td class="px-3 py-2 text-sm"><a href="{{ route('admin.exams.show', $exam) }}" class="inline-flex min-h-11 items-center gap-2 rounded-md border border-sky-200 px-3 font-semibold text-sky-800 hover:bg-sky-50"><x-icon name="eye" /> Detail</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-3 py-8 text-center text-sm text-slate-500">Belum ada paket ujian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-4 py-3">
            {{ $exams->links() }}
        </div>
    </section>

    <dialog id="create-admin-exam-dialog" aria-labelledby="create-admin-exam-title" data-create-dialog data-open-on-load="{{ $errors->any() && old('_modal_form') === 'admin_exam_create' ? 'true' : 'false' }}" class="admin-create-dialog w-[calc(100%-2rem)] max-w-4xl rounded-xl border border-slate-200 bg-white p-0 shadow-2xl">
        <form method="POST" action="{{ route('admin.exams.store') }}" class="space-y-4 p-5 sm:p-6">
            @csrf
            <input type="hidden" name="_modal_form" value="admin_exam_create">
            <header class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <h2 id="create-admin-exam-title" class="text-lg font-bold text-slate-900">Buat Paket Ujian</h2>
                    <p class="mt-1 text-sm text-slate-600">Token kosong akan dibuat otomatis oleh sistem.</p>
                </div>
            </header>
            @if ($errors->any() && old('_modal_form') === 'admin_exam_create')
                <div role="alert" class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <label for="token" class="mb-1 block text-sm font-medium text-slate-700">Token</label>
                    <input type="text" id="token" name="token" value="{{ old('token') }}" placeholder="Kosongkan untuk otomatis" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                    @error('token') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="title" class="mb-1 block text-sm font-medium text-slate-700">Judul Paket</label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                    @error('title') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="subject" class="mb-1 block text-sm font-medium text-slate-700">Mata Pelajaran</label>
                    @if ($subjects->isEmpty())
                        <p class="mb-1 text-xs text-amber-800">Tambahkan mapel melalui menu <a href="{{ route('admin.subjects.index') }}" class="font-semibold underline">Mata Pelajaran</a>.</p>
                    @endif
                    <select id="subject" name="subject" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                        <option value="">Pilih mapel</option>
                        @foreach ($subjects as $subject)
                            <option value="{{ $subject }}" @selected(old('subject') === $subject)>{{ $subject }}</option>
                        @endforeach
                    </select>
                    @error('subject') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="grade_level" class="mb-1 block text-sm font-medium text-slate-700">Tingkat</label>
                    <select id="grade_level" name="grade_level" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                        <option value="">Semua tingkat</option>
                        @foreach ($grades as $grade)
                            <option value="{{ $grade }}" @selected(old('grade_level') === $grade)>{{ $grade }}</option>
                        @endforeach
                    </select>
                    @error('grade_level') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="duration_minutes" class="mb-1 block text-sm font-medium text-slate-700">Durasi (menit)</label>
                    <input type="number" id="duration_minutes" name="duration_minutes" value="{{ old('duration_minutes', 90) }}" min="1" max="600" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                    @error('duration_minutes') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="max_violations" class="mb-1 block text-sm font-medium text-slate-700">Batas Pelanggaran</label>
                    <input type="number" id="max_violations" name="max_violations" value="3" min="3" max="3" readonly class="w-full rounded-lg border border-slate-300 bg-slate-50 px-3 py-2 text-sm text-slate-700">
                    <p class="mt-1 text-xs text-slate-500">Sistem mengunci otomatis pada pelanggaran ketiga.</p>
                    @error('max_violations') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="scheduled_date" class="mb-1 block text-sm font-medium text-slate-700">Tanggal Ujian</label>
                    <input type="date" id="scheduled_date" name="scheduled_date" value="{{ old('scheduled_date') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                    @error('scheduled_date') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="schedule_order" class="mb-1 block text-sm font-medium text-slate-700">Urutan Jadwal</label>
                    <input type="number" id="schedule_order" name="schedule_order" value="{{ old('schedule_order', 1) }}" min="1" max="20" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                    @error('schedule_order') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="proctor_name" class="mb-1 block text-sm font-medium text-slate-700">Nama Pengawas Ruang</label>
                    <input type="text" id="proctor_name" name="proctor_name" value="{{ old('proctor_name') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                    @error('proctor_name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="teacher_id" class="mb-1 block text-sm font-medium text-slate-700">Guru Pembuat Soal / Pengawas</label>
                    <select id="teacher_id" name="teacher_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                        <option value="">Pilih guru pembuat soal</option>
                        @foreach ($teachers as $teacher)
                            <option value="{{ $teacher->id }}" @selected((string) old('teacher_id') === (string) $teacher->id)>{{ $teacher->name }} — {{ $teacher->assigned_subject }}</option>
                        @endforeach
                    </select>
                    @error('teacher_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
            </div>
            <fieldset>
                <legend class="mb-2 text-sm font-medium text-slate-700">Kelas Target</legend>
                @if ($classes->isEmpty())
                    <p class="mb-2 text-sm text-amber-800">Belum ada data kelas. Tambahkan kelas di menu <a class="font-semibold underline" href="{{ route('admin.classes.index') }}">Data Kelas</a>.</p>
                @endif
                <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($classes as $class)
                        <label class="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700">
                            <input type="checkbox" name="target_classes[]" value="{{ $class }}" @checked(in_array($class, old('target_classes', []), true)) class="h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-500">
                            <span>{{ $class }}</span>
                        </label>
                    @endforeach
                </div>
                @error('target_classes') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </fieldset>
            <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
                <button type="button" data-dialog-close class="inline-flex min-h-11 items-center rounded-md border border-slate-300 px-4 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                <button type="submit" class="inline-flex min-h-11 items-center gap-2 rounded-md bg-sky-700 px-4 text-sm font-semibold text-white hover:bg-sky-800"><x-icon name="plus" /> Buat Paket</button>
            </div>
        </form>
    </dialog>
</div>
@endsection
