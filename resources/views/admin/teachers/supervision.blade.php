@extends('layouts.dashboard')

@section('title', 'Pengawasan Guru')

@section('content')
@php
    $selectedClasses = old('supervision_classes', $teacher->supervision_classes ?? []);
    $selectedSubjects = old('supervision_subjects', $teacher->supervision_subjects ?? []);
@endphp
<div class="mx-auto max-w-3xl space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Penugasan Pengawasan</h2>
            <p class="text-sm text-slate-500">{{ $teacher->name }} — {{ $teacher->assigned_subject }}</p>
        </div>
        <a href="{{ route('admin.teachers.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Kembali</a>
    </div>

    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <ul class="list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.teachers.supervision.update', $teacher) }}" class="space-y-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        @csrf
        @method('PUT')

        <fieldset>
            <legend class="text-sm font-semibold text-slate-900">Kelas yang Diawasi</legend>
            <p class="text-xs text-slate-500">Pilih kelas yang boleh dibuka kunci oleh guru ini.</p>
            @if ($classes->isEmpty())
                <p class="mt-2 text-xs text-amber-800">Belum ada kelas. Tambahkan data kelas melalui menu <a class="font-semibold underline" href="{{ route('admin.classes.index') }}">Kelas</a>.</p>
            @endif
            <div class="mt-3 grid gap-2 sm:grid-cols-2">
                @foreach ($classes as $class)
                    <label class="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700">
                        <input type="checkbox" name="supervision_classes[]" value="{{ $class }}" @checked(in_array($class, $selectedClasses ?? [], true)) class="h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-500">
                        <span>{{ $class }}</span>
                    </label>
                @endforeach
            </div>
            @error('supervision_classes') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </fieldset>

        <fieldset class="border-t border-slate-100 pt-4">
            <legend class="text-sm font-semibold text-slate-900">Mata Pelajaran yang Diawasi</legend>
            <p class="text-xs text-slate-500">Gunakan "Semua Mapel" untuk mengizinkan semua paket ujian.</p>
            <div class="mt-3 grid gap-2 sm:grid-cols-2">
                @foreach (array_merge(['Semua Mapel'], $subjects->all()) as $subject)
                    <label class="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700">
                        <input type="checkbox" name="supervision_subjects[]" value="{{ $subject }}" @checked(in_array($subject, $selectedSubjects ?? [], true)) class="h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-500">
                        <span>{{ $subject }}</span>
                    </label>
                @endforeach
            </div>
            @error('supervision_subjects') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </fieldset>

        <div class="border-t border-slate-100 pt-4">
            <label class="flex items-start gap-3 rounded-lg border border-amber-200 bg-amber-50 px-3 py-3 text-sm text-amber-900">
                <input type="checkbox" name="allow_cross_subject_unlock" value="1" @checked((bool) old('allow_cross_subject_unlock', $teacher->allow_cross_subject_unlock)) class="mt-1 h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-500">
                <span>
                    <span class="block font-semibold">Izinkan buka kunci lintas mapel</span>
                    <span class="block text-xs">Guru tetap wajib mengawasi kelas siswa, tetapi tidak dibatasi oleh mapel paket ujian.</span>
                </span>
            </label>
            @error('allow_cross_subject_unlock') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
            <a href="{{ route('admin.teachers.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
            <button type="submit" class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">Simpan Penugasan</button>
        </div>
    </form>
</div>
@endsection
