@extends('layouts.dashboard')

@section('title', $teacher->exists ? 'Edit Guru' : 'Tambah Guru')

@section('content')
<div class="mx-auto max-w-3xl space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-bold text-slate-900">{{ $teacher->exists ? 'Edit Data Guru' : 'Tambah Guru Baru' }}</h2>
            <p class="text-sm text-slate-500">Data akun guru dipakai untuk login dan pengawasan ujian.</p>
        </div>
        <a href="{{ route('admin.teachers.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Kembali</a>
    </div>

    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <p class="font-semibold">Periksa kembali input berikut:</p>
            <ul class="mt-2 list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ $teacher->exists ? route('admin.teachers.update', $teacher) : route('admin.teachers.store') }}" class="space-y-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        @csrf
        @if ($teacher->exists)
            @method('PUT')
        @endif

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="nip" class="mb-1 block text-sm font-medium text-slate-700">NIP</label>
                <input type="text" id="nip" name="nip" value="{{ old('nip', $teacher->nip) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                @error('nip') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="name" class="mb-1 block text-sm font-medium text-slate-700">Nama Lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name', $teacher->name) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="assigned_subject" class="mb-1 block text-sm font-medium text-slate-700">Mata Pelajaran</label>
                @if ($subjects->isEmpty())
                    <p class="mb-1 text-xs text-amber-800">Belum ada mapel. Tambahkan melalui menu <a class="font-semibold underline" href="{{ route('admin.subjects.index') }}">Mata Pelajaran</a>.</p>
                @endif
                <select id="assigned_subject" name="assigned_subject" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                    <option value="">Pilih mapel</option>
                    @foreach ($subjects as $subject)
                        <option value="{{ $subject }}" @selected(old('assigned_subject', $teacher->assigned_subject) === $subject)>{{ $subject }}</option>
                    @endforeach
                </select>
                @error('assigned_subject') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="homeroom_class" class="mb-1 block text-sm font-medium text-slate-700">Kelas Wali Kelas</label>
                <select id="homeroom_class" name="homeroom_class" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-600 focus:outline-none focus:ring-2 focus:ring-sky-100">
                    <option value="">Tidak ditugaskan sebagai wali kelas</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class }}" @selected(old('homeroom_class', $teacher->homeroom_class) === $class)>{{ $class }}</option>
                    @endforeach
                </select>
                @error('homeroom_class') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="username" class="mb-1 block text-sm font-medium text-slate-700">Username Login</label>
                <input type="text" id="username" name="username" value="{{ old('username', $teacher->username) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                @error('username') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div class="sm:col-span-2">
                <label for="password" class="mb-1 block text-sm font-medium text-slate-700">Password</label>
                <div class="relative">
                    <input type="password" id="password" name="password" data-password-input value="{{ old('password') }}" autocomplete="new-password" placeholder="{{ $teacher->exists ? 'Kosongkan jika tidak diubah' : 'Minimal 4 karakter' }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 pr-12 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                    <button type="button" data-password-toggle aria-label="Tampilkan kata sandi" aria-controls="password" aria-pressed="false" class="absolute inset-y-0 right-0 inline-flex min-h-11 min-w-11 items-center justify-center rounded-md text-slate-600 transition hover:bg-slate-100 hover:text-slate-950 focus-visible:outline focus-visible:outline-2 focus-visible:outline-emerald-600">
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
                @error('password') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
            <a href="{{ route('admin.teachers.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
            <button type="submit" class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">{{ $teacher->exists ? 'Simpan Perubahan' : 'Simpan Guru' }}</button>
        </div>
    </form>
</div>
@endsection
