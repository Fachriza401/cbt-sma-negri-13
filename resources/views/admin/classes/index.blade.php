@extends('layouts.dashboard')

@section('title', 'Data Kelas')

@section('content')
<div class="space-y-4">
    <section class="flex flex-wrap items-center justify-between gap-3 rounded-lg border border-sky-100 bg-white p-4">
        <div>
            <h2 class="font-bold text-slate-900">Data Kelas</h2>
            <p class="mt-1 text-sm text-slate-600">Kelas digunakan pada data siswa, penugasan pengawas, dan paket ujian.</p>
        </div>
        <button type="button" data-dialog-open="create-class-dialog" data-dialog-mode="create" class="inline-flex min-h-11 items-center gap-2 rounded-md bg-sky-700 px-4 text-sm font-semibold text-white hover:bg-sky-800">
            <x-icon name="plus" /> Tambah Kelas
        </button>
    </section>
    <dialog id="create-class-dialog" aria-labelledby="create-class-title" data-create-dialog data-open-on-load="{{ $errors->any() && old('_modal_form') === 'class' ? 'true' : 'false' }}" data-create-title="Tambah Kelas" data-edit-title="Edit Kelas" data-create-submit="Simpan Kelas" data-edit-submit="Simpan Perubahan" class="admin-create-dialog w-[calc(100%-2rem)] max-w-xl rounded-xl border border-slate-200 bg-white p-0 shadow-2xl">
        <form method="POST" action="{{ old('_editing_id') ? route('admin.classes.update', old('_editing_id')) : route('admin.classes.store') }}" data-record-form data-create-action="{{ route('admin.classes.store') }}" class="space-y-4 p-5 sm:p-6">
            @csrf
            <input type="hidden" name="_method" value="{{ old('_editing_id') ? 'PUT' : '' }}" data-method-override>
            <input type="hidden" name="_editing_id" value="{{ old('_editing_id') }}">
            <input type="hidden" name="_modal_form" value="class">
            <header class="flex items-start justify-between gap-4">
                <div>
                    <h2 id="create-class-title" data-form-title class="text-lg font-bold text-slate-900">{{ old('_editing_id') ? 'Edit Kelas' : 'Tambah Kelas' }}</h2>
                    <p class="mt-1 text-sm text-slate-600">Nama kelas dan tingkat akan tersedia sebagai pilihan untuk data siswa dan ujian.</p>
                </div>
            </header>

            @if ($errors->any() && old('_modal_form') === 'class')
                <div role="alert" class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    <p class="font-semibold">Periksa kembali data kelas.</p>
                    <ul class="mt-2 list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div>
                <label for="create-class-name" class="mb-1 block text-sm font-semibold text-slate-700">Nama Kelas</label>
                <input id="create-class-name" name="name" data-record-field="name" value="{{ old('name') }}" maxlength="100" required autofocus class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-sm focus:border-sky-600 focus:ring-2 focus:ring-sky-100">
                @error('name') <p class="mt-1 text-sm text-rose-700">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="create-class-grade" class="mb-1 block text-sm font-semibold text-slate-700">Tingkat</label>
                <select id="create-class-grade" name="grade_level" data-record-field="grade_level" required class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-sm focus:border-sky-600 focus:ring-2 focus:ring-sky-100">
                    <option value="">Pilih tingkat</option>
                    @foreach ($grades as $grade)
                        <option value="{{ $grade }}" @selected(old('grade_level') === $grade)>{{ $grade }}</option>
                    @endforeach
                </select>
                @error('grade_level') <p class="mt-1 text-sm text-rose-700">{{ $message }}</p> @enderror
            </div>

            <footer class="flex justify-end gap-2 border-t border-slate-100 pt-4">
                <button type="button" data-dialog-close class="inline-flex min-h-11 items-center rounded-md border border-slate-300 px-4 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                <button type="submit" data-form-submit class="inline-flex min-h-11 items-center rounded-md bg-sky-700 px-4 text-sm font-semibold text-white hover:bg-sky-800">{{ old('_editing_id') ? 'Simpan Perubahan' : 'Simpan Kelas' }}</button>
            </footer>
        </form>
    </dialog>
    <section class="overflow-hidden rounded-lg border border-slate-200 bg-white">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-sky-50 text-xs font-semibold uppercase tracking-wide text-slate-600">
                    <tr><th class="px-4 py-3">Tingkat</th><th class="px-4 py-3">Nama Kelas</th><th class="px-4 py-3">Aksi</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($classes as $schoolClass)
                        <tr>
                            <td class="whitespace-nowrap px-4 py-3 text-slate-700">{{ $schoolClass->grade_level }}</td>
                            <td class="break-words px-4 py-3 font-medium text-slate-900">{{ $schoolClass->name }}</td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap gap-2">
                                    <button type="button" data-dialog-open="create-class-dialog" data-dialog-mode="edit" data-action="{{ route('admin.classes.update', $schoolClass) }}" data-record-id="{{ $schoolClass->id }}" data-name="{{ $schoolClass->name }}" data-grade-level="{{ $schoolClass->grade_level }}" aria-label="Edit kelas {{ $schoolClass->name }}" class="inline-flex min-h-11 items-center gap-2 rounded-md border border-sky-200 px-3 text-sm font-semibold text-sky-800 hover:bg-sky-50"><x-icon name="edit" /> Edit</button>
                                    <form method="POST" action="{{ route('admin.classes.destroy', $schoolClass) }}" onsubmit="return confirm('Hapus kelas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex min-h-11 items-center gap-2 rounded-md border border-rose-200 px-3 text-sm font-semibold text-rose-700 hover:bg-rose-50"><x-icon name="trash" /> Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-4 py-10 text-center text-sm text-slate-600">Belum ada kelas. Tambahkan kelas agar dapat digunakan pada siswa, guru, dan paket ujian.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-4 py-3">{{ $classes->links() }}</div>
    </section>
</div>
@endsection
