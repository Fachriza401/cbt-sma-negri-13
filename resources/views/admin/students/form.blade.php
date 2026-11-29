@extends('layouts.dashboard')

@section('title', $student->exists ? 'Edit Siswa' : 'Tambah Siswa')

@section('content')
<div class="mx-auto max-w-3xl space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-bold text-slate-900">{{ $student->exists ? 'Edit Data Siswa' : 'Tambah Siswa Baru' }}</h2>
            <p class="text-sm text-slate-500">Lengkapi data siswa sesuai kartu pendaftaran.</p>
        </div>
        <a href="{{ route('admin.students.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Kembali</a>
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

    <form method="POST" action="{{ $student->exists ? route('admin.students.update', $student) : route('admin.students.store') }}" class="space-y-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        @csrf
        @if ($student->exists)
            @method('PUT')
        @endif

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="nisn" class="mb-1 block text-sm font-medium text-slate-700">NISN</label>
                <input type="text" id="nisn" name="nisn" value="{{ old('nisn', $student->nisn) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                @error('nisn') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="name" class="mb-1 block text-sm font-medium text-slate-700">Nama Lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name', $student->name) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                @error('name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="class_name" class="mb-1 block text-sm font-medium text-slate-700">Kelas</label>
                @if ($classes->isEmpty())
                    <p class="mb-1 text-xs text-amber-800">Belum ada data kelas. Tambahkan melalui menu <a class="font-semibold underline" href="{{ route('admin.classes.index') }}">Data Kelas</a>.</p>
                @endif
                <select id="class_name" name="class_name" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                    <option value="">Pilih kelas</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class }}" @selected(old('class_name', $student->class_name) === $class)>{{ $class }}</option>
                    @endforeach
                </select>
                @error('class_name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="room_name" class="mb-1 block text-sm font-medium text-slate-700">Ruang Ujian</label>
                <select id="room_name" name="room_name" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                    <option value="">Belum ditentukan</option>
                    @foreach ($rooms as $room)
                        <option value="{{ $room }}" @selected(old('room_name', $student->room_name) === $room)>{{ $room }}</option>
                    @endforeach
                </select>
                @error('room_name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="username" class="mb-1 block text-sm font-medium text-slate-700">Username Login</label>
                <input type="text" id="username" name="username" value="{{ old('username', $student->username) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                @error('username') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="mb-1 block text-sm font-medium text-slate-700">Password</label>
                <input type="text" id="password" name="password" value="{{ old('password') }}" placeholder="{{ $student->exists ? 'Kosongkan jika tidak diubah' : 'Minimal 4 karakter' }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                @error('password') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                @if ($student->exists)
                    <p class="mt-1 text-xs text-slate-500">Password juga dipakai sebagai password kartu login.</p>
                @endif
            </div>
        </div>

        <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
            <a href="{{ route('admin.students.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
            <button type="submit" class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">{{ $student->exists ? 'Simpan Perubahan' : 'Simpan Siswa' }}</button>
        </div>
    </form>
</div>
@endsection
