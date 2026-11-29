@extends('layouts.dashboard')

@section('title', 'Data Guru / Pengawas')

@section('content')
<div class="space-y-4">
    <section class="rounded-xl border border-slate-200 bg-white p-4">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-bold text-slate-900">Daftar Guru dan Pengawas</h2>
                <p class="text-xs text-slate-500">Kelola akun guru, mata pelajaran, dan penugasan pengawasan ujian.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="button" data-dialog-open="create-teacher-dialog" data-dialog-mode="create" class="inline-flex min-h-11 items-center gap-2 rounded-md bg-sky-700 px-4 text-sm font-semibold text-white hover:bg-sky-800"><x-icon name="plus" /> Tambah Guru</button>
                <a href="{{ route('admin.teachers.import') }}" class="inline-flex min-h-11 items-center gap-2 rounded-md border border-slate-300 px-4 text-sm font-semibold text-slate-700 hover:bg-slate-50"><x-icon name="upload" /> Impor Guru</a>
                <a href="{{ route('admin.teachers.template') }}" class="inline-flex min-h-11 items-center rounded-md border border-slate-300 px-4 text-sm font-semibold text-slate-700 hover:bg-slate-50">Template Excel</a>
            </div>
        </div>

        <dialog id="create-teacher-dialog" aria-labelledby="create-teacher-title" data-create-dialog data-open-on-load="{{ $errors->any() && old('_modal_form') === 'teacher' ? 'true' : 'false' }}" data-create-title="Tambah Guru" data-edit-title="Edit Data Guru" data-create-submit="Simpan Guru" data-edit-submit="Simpan Perubahan" class="admin-create-dialog w-[calc(100%-2rem)] max-w-2xl rounded-xl border border-slate-200 bg-white p-0 shadow-2xl">
            <form method="POST" action="{{ old('_editing_id') ? route('admin.teachers.update', old('_editing_id')) : route('admin.teachers.store') }}" data-record-form data-create-action="{{ route('admin.teachers.store') }}" class="space-y-4 p-5 sm:p-6">
                @csrf
                <input type="hidden" name="_method" value="{{ old('_editing_id') ? 'PUT' : '' }}" data-method-override>
                <input type="hidden" name="_editing_id" value="{{ old('_editing_id') }}">
                <input type="hidden" name="_modal_form" value="teacher">
                <header class="flex items-start justify-between gap-4">
                    <div>
                        <h2 id="create-teacher-title" data-form-title class="text-lg font-bold text-slate-900">{{ old('_editing_id') ? 'Edit Data Guru' : 'Tambah Guru' }}</h2>
                        <p class="mt-1 text-sm text-slate-600">Isi data akun guru untuk login dan penugasan ujian.</p>
                    </div>
                </header>

                @if ($errors->any() && old('_modal_form') === 'teacher')
                    <div role="alert" class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                        <p class="font-semibold">Periksa kembali data guru.</p>
                        <ul class="mt-2 list-inside list-disc space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="create-teacher-nip" class="mb-1 block text-sm font-medium text-slate-700">NIP</label>
                        <input id="create-teacher-nip" name="nip" data-record-field="nip" value="{{ old('nip') }}" required autocomplete="off" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-600 focus:ring-1 focus:ring-sky-200">
                        @error('nip') <p class="mt-1 text-xs text-rose-700">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="create-teacher-name" class="mb-1 block text-sm font-medium text-slate-700">Nama Lengkap</label>
                        <input id="create-teacher-name" name="name" data-record-field="name" value="{{ old('name') }}" required autocomplete="name" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-600 focus:ring-1 focus:ring-sky-200">
                        @error('name') <p class="mt-1 text-xs text-rose-700">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="create-teacher-subject" class="mb-1 block text-sm font-medium text-slate-700">Mata Pelajaran</label>
                        <select id="create-teacher-subject" name="assigned_subject" data-record-field="assigned_subject" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-600 focus:ring-1 focus:ring-sky-200">
                            <option value="">Pilih mata pelajaran</option>
                            @foreach ($subjects as $subject)
                                <option value="{{ $subject }}" @selected(old('assigned_subject') === $subject)>{{ $subject }}</option>
                            @endforeach
                        </select>
                        @if ($subjects->isEmpty())
                            <p class="mt-1 text-xs text-amber-800">Tambahkan mata pelajaran terlebih dahulu melalui <a href="{{ route('admin.subjects.index') }}" class="font-semibold underline">Mata Pelajaran</a>.</p>
                        @endif
                        @error('assigned_subject') <p class="mt-1 text-xs text-rose-700">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="create-teacher-username" class="mb-1 block text-sm font-medium text-slate-700">Username Login</label>
                        <input id="create-teacher-username" name="username" data-record-field="username" value="{{ old('username') }}" required autocomplete="username" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-600 focus:ring-1 focus:ring-sky-200">
                        @error('username') <p class="mt-1 text-xs text-rose-700">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="create-teacher-password" class="mb-1 block text-sm font-medium text-slate-700">Password</label>
                        <div class="relative">
                            <input id="create-teacher-password" type="password" name="password" data-password-input data-edit-optional required minlength="4" autocomplete="new-password" placeholder="Minimal 4 karakter" class="w-full rounded-lg border border-slate-300 px-3 py-2 pr-12 text-sm focus:border-sky-600 focus:ring-1 focus:ring-sky-200">
                            <button type="button" data-password-toggle aria-label="Tampilkan kata sandi" aria-controls="create-teacher-password" aria-pressed="false" class="absolute inset-y-0 right-0 inline-flex min-h-11 min-w-11 items-center justify-center rounded-md text-slate-600 transition hover:bg-slate-100 hover:text-slate-950 focus-visible:outline focus-visible:outline-2 focus-visible:outline-sky-600">
                                <svg data-password-eye aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5 stroke-current" stroke-width="1.8">
                                    <path d="M2.5 12s3.25-6 9.5-6 9.5 6 9.5 6-3.25 6-9.5 6-9.5-6-9.5-6Z" />
                                    <circle cx="12" cy="12" r="2.5" />
                                </svg>
                                <svg data-password-eye-off aria-hidden="true" hidden viewBox="0 0 24 24" fill="none" class="h-5 w-5 stroke-current" stroke-width="1.8">
                                    <path d="m3 3 18 18" />
                                    <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8" />
                                    <path d="M9.9 5.2A10.9 10.9 0 0 1 12 5c6.3 0 9.5 7 9.5 7a14.6 14.6 0 0 1-3.2 4.1" />
                                    <path d="M6.6 6.6C4 8.3 2.5 12 2.5 12a14 14 0 0 0 9.5 7c1.4 0 2.7-.3 3.8-.8" />
                                </svg>
                            </button>
                        </div>
                        @error('password') <p class="mt-1 text-xs text-rose-700">{{ $message }}</p> @enderror
                    </div>
                </div>

                <footer class="flex justify-end gap-2 border-t border-slate-100 pt-4">
                    <button type="button" data-dialog-close class="inline-flex min-h-11 items-center rounded-md border border-slate-300 px-4 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" data-form-submit class="inline-flex min-h-11 items-center rounded-md bg-sky-700 px-4 text-sm font-semibold text-white hover:bg-sky-800">{{ old('_editing_id') ? 'Simpan Perubahan' : 'Simpan Guru' }}</button>
                </footer>
            </form>
        </dialog>

        <dialog id="edit-teacher-supervision-dialog" aria-labelledby="edit-teacher-supervision-title" data-create-dialog data-open-on-load="{{ $errors->any() && old('_modal_form') === 'teacher_supervision' ? 'true' : 'false' }}" data-create-title="Penugasan Pengawasan" data-edit-title="Penugasan Pengawasan" data-create-submit="Simpan Penugasan" data-edit-submit="Simpan Penugasan" class="admin-create-dialog w-[calc(100%-2rem)] max-w-2xl rounded-xl border border-slate-200 bg-white p-0 shadow-2xl">
            <form method="POST" action="{{ old('_editing_id') ? route('admin.teachers.supervision.update', old('_editing_id')) : route('admin.teachers.index') }}" data-record-form data-create-action="{{ route('admin.teachers.index') }}" class="max-h-[calc(100vh-2rem)] space-y-4 overflow-y-auto p-5 sm:p-6">
                @csrf
                <input type="hidden" name="_method" value="{{ old('_editing_id') ? 'PUT' : '' }}" data-method-override>
                <input type="hidden" name="_editing_id" value="{{ old('_editing_id') }}">
                <input type="hidden" name="_modal_form" value="teacher_supervision">
                <header>
                    <h2 id="edit-teacher-supervision-title" data-form-title class="text-lg font-bold text-slate-900">Penugasan Pengawasan</h2>
                    <p class="mt-1 text-sm text-slate-600">Pilih kelas dan mata pelajaran yang dapat diawasi oleh guru.</p>
                </header>
                @if ($errors->any() && old('_modal_form') === 'teacher_supervision')
                    <div role="alert" class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                        <ul class="list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <fieldset>
                    <legend class="text-sm font-semibold text-slate-900">Kelas yang Diawasi</legend>
                    <div class="mt-3 grid gap-2 sm:grid-cols-2">
                        @foreach ($classes as $class)
                            <label class="flex min-h-11 items-center gap-2 rounded-lg border border-slate-200 px-3 text-sm text-slate-700">
                                <input type="checkbox" name="supervision_classes[]" value="{{ $class }}" data-record-field="supervision_classes" @checked(in_array($class, old('supervision_classes', []), true)) class="h-4 w-4 rounded border-slate-300 text-sky-700 focus:ring-sky-500">
                                <span>{{ $class }}</span>
                            </label>
                        @endforeach
                    </div>
                    @if ($classes->isEmpty())
                        <p class="mt-2 text-xs text-amber-800">Belum ada kelas. Tambahkan melalui menu <a href="{{ route('admin.classes.index') }}" class="font-semibold underline">Kelas</a>.</p>
                    @endif
                    @error('supervision_classes') <p class="mt-1 text-xs text-rose-700">{{ $message }}</p> @enderror
                </fieldset>
                <fieldset class="border-t border-slate-100 pt-4">
                    <legend class="text-sm font-semibold text-slate-900">Mata Pelajaran yang Diawasi</legend>
                    <div class="mt-3 grid gap-2 sm:grid-cols-2">
                        @foreach (array_merge(['Semua Mapel'], $subjects->all()) as $subject)
                            <label class="flex min-h-11 items-center gap-2 rounded-lg border border-slate-200 px-3 text-sm text-slate-700">
                                <input type="checkbox" name="supervision_subjects[]" value="{{ $subject }}" data-record-field="supervision_subjects" @checked(in_array($subject, old('supervision_subjects', []), true)) class="h-4 w-4 rounded border-slate-300 text-sky-700 focus:ring-sky-500">
                                <span>{{ $subject }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('supervision_subjects') <p class="mt-1 text-xs text-rose-700">{{ $message }}</p> @enderror
                </fieldset>
                <label class="flex min-h-11 items-start gap-3 rounded-lg border border-amber-200 bg-amber-50 px-3 py-3 text-sm text-amber-900">
                    <input type="checkbox" name="allow_cross_subject_unlock" value="1" data-record-field="allow_cross_subject_unlock" @checked((bool) old('allow_cross_subject_unlock')) class="mt-1 h-4 w-4 rounded border-slate-300 text-sky-700 focus:ring-sky-500">
                    <span><span class="block font-semibold">Izinkan buka kunci lintas mapel</span><span class="block text-xs">Guru tetap wajib mengawasi kelas siswa.</span></span>
                </label>
                <footer class="flex justify-end gap-2 border-t border-slate-100 pt-4">
                    <button type="button" data-dialog-close class="inline-flex min-h-11 items-center rounded-md border border-slate-300 px-4 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" data-form-submit class="inline-flex min-h-11 items-center rounded-md bg-sky-700 px-4 text-sm font-semibold text-white hover:bg-sky-800">Simpan Penugasan</button>
                </footer>
            </form>
        </dialog>

        <form method="GET" action="{{ route('admin.teachers.index') }}" class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-[minmax(0,1fr)_12rem_auto]">
            <div class="min-w-0">
                <label for="teacher-search" class="mb-1 block text-sm font-medium text-slate-700">Pencarian</label>
                <input type="search" id="teacher-search" name="search" value="{{ $filters['search'] }}" placeholder="Cari NIP, nama, atau username" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 outline-none transition focus:border-sky-600 focus:ring-1 focus:ring-sky-200">
            </div>
            <div class="min-w-0">
                <label for="teacher-status" class="mb-1 block text-sm font-medium text-slate-700">Status</label>
                <select id="teacher-status" name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 outline-none transition focus:border-sky-600 focus:ring-1 focus:ring-sky-200">
                    <option value="" @selected($filters['status'] === '')>Semua</option>
                    <option value="aktif" @selected($filters['status'] === 'aktif')>Aktif</option>
                    <option value="nonaktif" @selected($filters['status'] === 'nonaktif')>Nonaktif</option>
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="min-h-11 rounded-lg bg-slate-800 px-4 text-sm font-semibold text-white hover:bg-slate-900">Terapkan</button>
                <a href="{{ route('admin.teachers.index') }}" class="inline-flex min-h-11 items-center rounded-lg border border-slate-300 px-4 text-sm font-semibold text-slate-700 hover:bg-slate-50">Reset</a>
            </div>
        </form>
        <p class="mt-2 text-xs text-slate-500">Menampilkan {{ $teachers->count() }} dari {{ $teachers->total() }} guru.</p>
    </section>

    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white">
        <div class="hidden md:block">
            <table class="w-full table-fixed border-collapse">
                <colgroup>
                    <col class="w-[13%]">
                    <col class="w-[19%]">
                    <col class="w-[14%]">
                    <col class="w-[14%]">
                    <col class="w-[17%]">
                    <col class="w-[23%]">
                </colgroup>
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-3 py-2.5 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">NIP</th>
                        <th class="px-3 py-2.5 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Nama</th>
                        <th class="px-3 py-2.5 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Mapel</th>
                        <th class="px-3 py-2.5 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Username</th>
                        <th class="px-3 py-2.5 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status Pengawas</th>
                        <th class="px-3 py-2.5 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($teachers as $teacher)
                        <tr class="align-top">
                            <td class="min-w-0 px-3 py-3 text-sm text-slate-700"><span class="block break-words">{{ $teacher->nip }}</span></td>
                            <td class="min-w-0 px-3 py-3 text-sm font-semibold text-slate-900"><span class="block break-words">{{ $teacher->name }}</span></td>
                            <td class="min-w-0 px-3 py-3 text-sm text-slate-700"><span class="block break-words">{{ $teacher->assigned_subject ?: '—' }}</span></td>
                            <td class="min-w-0 px-3 py-3 text-sm text-slate-700"><span class="block break-words">{{ $teacher->username }}</span></td>
                            <td class="min-w-0 px-3 py-3 text-sm">
                                <span class="inline-flex rounded-full px-2 py-1 text-xs font-semibold {{ $teacher->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">{{ $teacher->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                <span class="mt-1 block text-xs leading-5 text-slate-500">{{ count($teacher->supervision_classes ?? []) }} kelas · {{ count($teacher->supervision_subjects ?? []) }} mapel</span>
                                @if ($teacher->allow_cross_subject_unlock)
                                    <span class="mt-1 inline-block rounded-full bg-amber-50 px-2 py-1 text-xs font-semibold text-amber-800">Buka kunci lintas mapel</span>
                                @endif
                            </td>
                            <td class="min-w-0 px-3 py-3">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <button type="button" data-dialog-open="create-teacher-dialog" data-dialog-mode="edit" data-action="{{ route('admin.teachers.update', $teacher) }}" data-record-id="{{ $teacher->id }}" data-nip="{{ $teacher->nip }}" data-name="{{ $teacher->name }}" data-assigned-subject="{{ $teacher->assigned_subject }}" data-username="{{ $teacher->username }}" aria-label="Edit {{ $teacher->name }}" class="inline-flex min-h-11 shrink-0 items-center gap-1.5 whitespace-nowrap rounded-md border border-sky-200 px-2 text-xs font-semibold text-sky-800 hover:bg-sky-50"><x-icon name="edit" class="h-3.5 w-3.5" /> Edit</button>
                                    <button type="button" data-dialog-open="edit-teacher-supervision-dialog" data-dialog-mode="edit" data-action="{{ route('admin.teachers.supervision.update', $teacher) }}" data-record-id="{{ $teacher->id }}" data-supervision-classes="{{ json_encode($teacher->supervision_classes ?? []) }}" data-supervision-subjects="{{ json_encode($teacher->supervision_subjects ?? []) }}" data-allow-cross-subject-unlock="{{ $teacher->allow_cross_subject_unlock ? '1' : '0' }}" aria-label="Pengawasan {{ $teacher->name }}" class="inline-flex min-h-11 shrink-0 items-center gap-1.5 whitespace-nowrap rounded-md border border-sky-200 px-2 text-xs font-semibold text-sky-800 hover:bg-sky-50"><x-icon name="eye" class="h-3.5 w-3.5" /> Pengawasan</button>
                                    <form method="POST" action="{{ route('admin.teachers.toggle', $teacher) }}" class="shrink-0">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="inline-flex items-center whitespace-nowrap rounded-md border border-amber-200 px-2 text-xs font-semibold text-amber-800 hover:bg-amber-50">{{ $teacher->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.teachers.destroy', $teacher) }}" onsubmit="return confirm('Hapus guru ini?')" class="shrink-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-md border border-rose-200 px-2 text-xs font-semibold text-rose-700 hover:bg-rose-50"><x-icon name="trash" class="h-3.5 w-3.5" /> Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-3 py-8 text-center text-sm text-slate-500">Belum ada guru yang cocok dengan pencarian ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="space-y-3 p-3 md:hidden">
            @forelse ($teachers as $teacher)
                <article class="min-w-0 rounded-lg border border-slate-200 p-4">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div class="min-w-0">
                            <h3 class="break-words font-semibold text-slate-900">{{ $teacher->name }}</h3>
                            <p class="mt-1 break-all text-xs text-slate-600">NIP {{ $teacher->nip }} · {{ $teacher->username }}</p>
                        </div>
                        <span class="shrink-0 rounded-md px-2 py-1 text-xs font-semibold {{ $teacher->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">{{ $teacher->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                    </div>
                    <dl class="mt-3 grid grid-cols-2 gap-3 text-sm">
                        <div class="min-w-0"><dt class="text-xs text-slate-500">Mata Pelajaran</dt><dd class="break-words font-medium text-slate-800">{{ $teacher->assigned_subject ?: 'Belum ditentukan' }}</dd></div>
                        <div class="min-w-0"><dt class="text-xs text-slate-500">Penugasan</dt><dd class="break-words text-slate-800">{{ count($teacher->supervision_classes ?? []) }} kelas · {{ count($teacher->supervision_subjects ?? []) }} mapel</dd></div>
                    </dl>
                    @if ($teacher->allow_cross_subject_unlock)
                        <p class="mt-3 inline-flex rounded-md bg-amber-50 px-2 py-1 text-xs font-semibold text-amber-900">Buka kunci lintas mapel</p>
                    @endif
                    <div class="mt-4 flex flex-wrap gap-2 border-t border-slate-100 pt-3">
                        <button type="button" data-dialog-open="create-teacher-dialog" data-dialog-mode="edit" data-action="{{ route('admin.teachers.update', $teacher) }}" data-record-id="{{ $teacher->id }}" data-nip="{{ $teacher->nip }}" data-name="{{ $teacher->name }}" data-assigned-subject="{{ $teacher->assigned_subject }}" data-username="{{ $teacher->username }}" aria-label="Edit {{ $teacher->name }}" class="inline-flex min-h-11 items-center gap-2 rounded-md border border-sky-200 px-3 text-sm font-semibold text-sky-800 hover:bg-sky-50"><x-icon name="edit" /> Edit</button>
                        <button type="button" data-dialog-open="edit-teacher-supervision-dialog" data-dialog-mode="edit" data-action="{{ route('admin.teachers.supervision.update', $teacher) }}" data-record-id="{{ $teacher->id }}" data-supervision-classes="{{ json_encode($teacher->supervision_classes ?? []) }}" data-supervision-subjects="{{ json_encode($teacher->supervision_subjects ?? []) }}" data-allow-cross-subject-unlock="{{ $teacher->allow_cross_subject_unlock ? '1' : '0' }}" aria-label="Pengawasan {{ $teacher->name }}" class="inline-flex min-h-11 items-center gap-2 rounded-md border border-sky-200 px-3 text-sm font-semibold text-sky-800 hover:bg-sky-50"><x-icon name="eye" /> Pengawasan</button>
                        <form method="POST" action="{{ route('admin.teachers.toggle', $teacher) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="inline-flex min-h-11 items-center rounded-md border border-amber-200 px-3 text-sm font-semibold text-amber-800 hover:bg-amber-50">{{ $teacher->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                        </form>
                        <form method="POST" action="{{ route('admin.teachers.destroy', $teacher) }}" onsubmit="return confirm('Hapus guru ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex min-h-11 items-center gap-2 rounded-md border border-rose-200 px-3 text-sm font-semibold text-rose-700 hover:bg-rose-50"><x-icon name="trash" /> Hapus</button>
                        </form>
                    </div>
                </article>
            @empty
                <p class="px-2 py-8 text-center text-sm text-slate-600">Belum ada guru yang cocok dengan pencarian ini.</p>
            @endforelse
        </div>
        <div class="border-t border-slate-100 px-4 py-3">
            {{ $teachers->links() }}
        </div>
    </section>
</div>
@endsection
