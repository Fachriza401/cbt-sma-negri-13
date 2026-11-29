@extends('layouts.dashboard')

@section('title', 'Data Siswa')

@section('content')
<div class="space-y-4">
    <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-bold text-slate-900">Filter Siswa</h2>
                <p class="text-xs text-slate-500">Cari siswa berdasarkan nama, NISN, username, kelas, atau ruang.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="button" data-dialog-open="create-student-dialog" data-dialog-mode="create" class="inline-flex min-h-11 items-center gap-2 rounded-md bg-sky-700 px-4 text-sm font-semibold text-white hover:bg-sky-800"><x-icon name="plus" /> Tambah Siswa</button>
                <a href="{{ route('admin.students.import') }}" class="inline-flex min-h-11 items-center gap-2 rounded-md border border-slate-300 px-4 text-sm font-semibold text-slate-700 hover:bg-slate-50"><x-icon name="upload" /> Impor Siswa</a>
                <a href="{{ route('admin.students.template') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Template Excel</a>
            </div>
        </div>

        <form method="GET" action="{{ route('admin.students.index') }}" class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
            <div>
                <label for="search" class="mb-1 block text-sm font-medium text-slate-700">Pencarian</label>
                <input type="text" id="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Nama, NISN, username" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
            </div>
            <div>
                <label for="grade" class="mb-1 block text-sm font-medium text-slate-700">Tingkat</label>
                <select id="grade" name="grade" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                    <option value="">Semua tingkat</option>
                    @foreach ($grades as $grade)
                        <option value="{{ $grade }}" @selected(($filters['grade'] ?? '') === $grade)>{{ $grade }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="class" class="mb-1 block text-sm font-medium text-slate-700">Kelas</label>
                <select id="class" name="class" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                    <option value="">Semua kelas</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class }}" @selected(($filters['class'] ?? '') === $class)>{{ $class }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="room" class="mb-1 block text-sm font-medium text-slate-700">Ruang</label>
                <select id="room" name="room" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                    <option value="">Semua ruang</option>
                    @foreach ($rooms as $room)
                        <option value="{{ $room }}" @selected(($filters['room'] ?? '') === $room)>{{ $room }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900">Terapkan</button>
                <a href="{{ route('admin.students.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Reset</a>
            </div>
        </form>
    </section>

    <dialog id="create-student-dialog" aria-labelledby="create-student-title" data-create-dialog data-open-on-load="{{ $errors->any() && old('_modal_form') === 'student' ? 'true' : 'false' }}" data-create-title="Tambah Siswa" data-edit-title="Edit Data Siswa" data-create-submit="Simpan Siswa" data-edit-submit="Simpan Perubahan" class="admin-create-dialog w-[calc(100%-2rem)] max-w-2xl rounded-xl border border-slate-200 bg-white p-0 shadow-2xl">
        <form method="POST" action="{{ old('_editing_id') ? route('admin.students.update', old('_editing_id')) : route('admin.students.store') }}" data-record-form data-create-action="{{ route('admin.students.store') }}" class="space-y-4 p-5 sm:p-6">
            @csrf
            <input type="hidden" name="_method" value="{{ old('_editing_id') ? 'PUT' : '' }}" data-method-override>
            <input type="hidden" name="_editing_id" value="{{ old('_editing_id') }}">
            <input type="hidden" name="_modal_form" value="student">
            <header class="flex items-start justify-between gap-4">
                <div>
                    <h2 id="create-student-title" data-form-title class="text-lg font-bold text-slate-900">{{ old('_editing_id') ? 'Edit Data Siswa' : 'Tambah Siswa' }}</h2>
                    <p class="mt-1 text-sm text-slate-600">Isi data akun siswa. Kolom bertanda wajib diisi harus dilengkapi.</p>
                </div>
            </header>

            @if ($errors->any() && old('_modal_form') === 'student')
                <div role="alert" class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    <p class="font-semibold">Periksa kembali data siswa.</p>
                    <ul class="mt-2 list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="create-student-nisn" class="mb-1 block text-sm font-medium text-slate-700">NISN</label>
                    <input id="create-student-nisn" name="nisn" data-record-field="nisn" value="{{ old('nisn') }}" required autocomplete="off" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-600 focus:ring-1 focus:ring-sky-200">
                    @error('nisn') <p class="mt-1 text-xs text-rose-700">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="create-student-name" class="mb-1 block text-sm font-medium text-slate-700">Nama Lengkap</label>
                    <input id="create-student-name" name="name" data-record-field="name" value="{{ old('name') }}" required autocomplete="name" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-600 focus:ring-1 focus:ring-sky-200">
                    @error('name') <p class="mt-1 text-xs text-rose-700">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="create-student-class" class="mb-1 block text-sm font-medium text-slate-700">Kelas</label>
                    <select id="create-student-class" name="class_name" data-record-field="class_name" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-600 focus:ring-1 focus:ring-sky-200">
                        <option value="">Pilih kelas</option>
                        @foreach ($classes as $class)
                            <option value="{{ $class }}" @selected(old('class_name') === $class)>{{ $class }}</option>
                        @endforeach
                    </select>
                    @if ($classes->isEmpty())
                        <p class="mt-1 text-xs text-amber-800">Tambahkan kelas terlebih dahulu melalui <a href="{{ route('admin.classes.index') }}" class="font-semibold underline">Data Kelas</a>.</p>
                    @endif
                    @error('class_name') <p class="mt-1 text-xs text-rose-700">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="create-student-room" class="mb-1 block text-sm font-medium text-slate-700">Ruang Ujian</label>
                    <select id="create-student-room" name="room_name" data-record-field="room_name" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-600 focus:ring-1 focus:ring-sky-200">
                        <option value="">Belum ditentukan</option>
                        @foreach ($rooms as $room)
                            <option value="{{ $room }}" @selected(old('room_name') === $room)>{{ $room }}</option>
                        @endforeach
                    </select>
                    @error('room_name') <p class="mt-1 text-xs text-rose-700">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="create-student-username" class="mb-1 block text-sm font-medium text-slate-700">Username Login</label>
                    <input id="create-student-username" name="username" data-record-field="username" value="{{ old('username') }}" required autocomplete="username" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-600 focus:ring-1 focus:ring-sky-200">
                    @error('username') <p class="mt-1 text-xs text-rose-700">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="create-student-password" class="mb-1 block text-sm font-medium text-slate-700">Password</label>
                    <input id="create-student-password" type="password" name="password" data-edit-optional required minlength="4" autocomplete="new-password" placeholder="Minimal 4 karakter" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-600 focus:ring-1 focus:ring-sky-200">
                    @error('password') <p class="mt-1 text-xs text-rose-700">{{ $message }}</p> @enderror
                </div>
            </div>

            <footer class="flex justify-end gap-2 border-t border-slate-100 pt-4">
                <button type="button" data-dialog-close class="inline-flex min-h-11 items-center rounded-md border border-slate-300 px-4 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                <button type="submit" data-form-submit class="inline-flex min-h-11 items-center rounded-md bg-sky-700 px-4 text-sm font-semibold text-white hover:bg-sky-800">{{ old('_editing_id') ? 'Simpan Perubahan' : 'Simpan Siswa' }}</button>
            </footer>
        </form>
    </dialog>

    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="hidden overflow-x-auto md:block">
            <table class="w-full min-w-[1000px] border-collapse">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">NISN</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Nama</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Kelas</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Ruang</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Username</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">No. Kartu</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Kursi</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($students as $student)
                        <tr>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $student->nisn }}</td>
                            <td class="px-3 py-2 text-sm font-medium text-slate-900">{{ $student->name }}</td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $student->class_name }}</td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $student->room_name ?? '—' }}</td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $student->username }}</td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $student->exam_card_number ?? '—' }}</td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $student->seat_number ?? '—' }}</td>
                            <td class="px-3 py-2 text-sm">
                                <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $student->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">{{ $student->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                            </td>
                            <td class="px-3 py-2 text-sm">
                                <div class="flex items-center gap-2">
                                    <button type="button" data-dialog-open="create-student-dialog" data-dialog-mode="edit" data-action="{{ route('admin.students.update', $student) }}" data-record-id="{{ $student->id }}" data-nisn="{{ $student->nisn }}" data-name="{{ $student->name }}" data-class-name="{{ $student->class_name }}" data-room-name="{{ $student->room_name }}" data-username="{{ $student->username }}" aria-label="Edit {{ $student->name }}" class="inline-flex min-h-11 items-center gap-2 rounded-md border border-sky-200 px-3 font-semibold text-sky-800 hover:bg-sky-50"><x-icon name="edit" /> Edit</button>
                                    <form method="POST" action="{{ route('admin.students.destroy', $student) }}" onsubmit="return confirm('Hapus siswa ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex min-h-11 items-center gap-2 rounded-md border border-rose-200 px-3 font-semibold text-rose-700 hover:bg-rose-50"><x-icon name="trash" /> Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-3 py-8 text-center text-sm text-slate-500">Tidak ada siswa yang cocok dengan filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="space-y-3 p-3 md:hidden">
            @forelse ($students as $student)
                <article class="min-w-0 rounded-lg border border-slate-200 p-4">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div class="min-w-0">
                            <h3 class="break-words font-semibold text-slate-900">{{ $student->name }}</h3>
                            <p class="mt-1 break-all text-xs text-slate-600">NISN {{ $student->nisn }} · {{ $student->username }}</p>
                        </div>
                        <span class="shrink-0 rounded-md px-2 py-1 text-xs font-semibold {{ $student->is_active ? 'bg-sky-50 text-sky-800' : 'bg-rose-50 text-rose-700' }}">{{ $student->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                    </div>
                    <dl class="mt-3 grid grid-cols-2 gap-3 text-sm">
                        <div><dt class="text-xs text-slate-500">Kelas</dt><dd class="break-words font-medium text-slate-800">{{ $student->class_name }}</dd></div>
                        <div><dt class="text-xs text-slate-500">Ruang / Kursi</dt><dd class="break-words text-slate-800">{{ $student->room_name ?? '—' }} / {{ $student->seat_number ?? '—' }}</dd></div>
                        <div class="col-span-2 min-w-0"><dt class="text-xs text-slate-500">Nomor Kartu</dt><dd class="break-all text-slate-800">{{ $student->exam_card_number ?? '—' }}</dd></div>
                    </dl>
                    <div class="mt-4 flex flex-wrap gap-2 border-t border-slate-100 pt-3">
                        <button type="button" data-dialog-open="create-student-dialog" data-dialog-mode="edit" data-action="{{ route('admin.students.update', $student) }}" data-record-id="{{ $student->id }}" data-nisn="{{ $student->nisn }}" data-name="{{ $student->name }}" data-class-name="{{ $student->class_name }}" data-room-name="{{ $student->room_name }}" data-username="{{ $student->username }}" aria-label="Edit {{ $student->name }}" class="inline-flex min-h-11 items-center gap-2 rounded-md border border-sky-200 px-3 text-sm font-semibold text-sky-800 hover:bg-sky-50"><x-icon name="edit" /> Edit</button>
                        <form method="POST" action="{{ route('admin.students.destroy', $student) }}" onsubmit="return confirm('Hapus siswa ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex min-h-11 items-center gap-2 rounded-md border border-rose-200 px-3 text-sm font-semibold text-rose-700 hover:bg-rose-50"><x-icon name="trash" /> Hapus</button>
                        </form>
                    </div>
                </article>
            @empty
                <p class="px-2 py-8 text-center text-sm text-slate-600">Tidak ada siswa yang cocok dengan filter.</p>
            @endforelse
        </div>
        <div class="border-t border-slate-100 px-4 py-3">
            {{ $students->links() }}
        </div>
    </section>
</div>
@endsection
