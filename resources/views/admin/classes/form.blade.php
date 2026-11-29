@extends('layouts.dashboard')

@section('title', $schoolClass->exists ? 'Edit Kelas' : 'Tambah Kelas')

@section('content')
<section class="mx-auto max-w-xl rounded-lg border border-slate-200 bg-white p-5">
    <div class="mb-5">
        <h2 class="text-lg font-bold text-slate-900">{{ $schoolClass->exists ? 'Edit Kelas' : 'Tambah Kelas' }}</h2>
        <p class="mt-1 text-sm text-slate-600">Nama kelas dan tingkat dipakai sebagai pilihan pada data siswa dan ujian.</p>
    </div>
    @if ($errors->any())
        <div role="alert" class="mb-4 rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <ul class="list-disc space-y-1 pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    <form method="POST" action="{{ $schoolClass->exists ? route('admin.classes.update', $schoolClass) : route('admin.classes.store') }}" class="space-y-4">
        @csrf
        @if ($schoolClass->exists) @method('PUT') @endif
        <div>
            <label for="name" class="mb-1 block text-sm font-semibold text-slate-700">Nama Kelas</label>
            <input id="name" name="name" value="{{ old('name', $schoolClass->name) }}" maxlength="100" required class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-sm focus:border-sky-600 focus:ring-2 focus:ring-sky-100">
            @error('name')<p class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="grade_level" class="mb-1 block text-sm font-semibold text-slate-700">Tingkat</label>
            <select id="grade_level" name="grade_level" required class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-sm focus:border-sky-600 focus:ring-2 focus:ring-sky-100">
                <option value="">Pilih tingkat</option>
                @foreach ($grades as $grade)
                    <option value="{{ $grade }}" @selected(old('grade_level', $schoolClass->grade_level) === $grade)>{{ $grade }}</option>
                @endforeach
            </select>
            @error('grade_level')<p class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
        </div>
        <div class="flex flex-wrap justify-end gap-2 border-t border-slate-100 pt-4">
            <a href="{{ route('admin.classes.index') }}" class="inline-flex min-h-11 items-center rounded-md border border-slate-300 px-4 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
            <button type="submit" class="inline-flex min-h-11 items-center rounded-md bg-sky-700 px-4 text-sm font-semibold text-white hover:bg-sky-800">Simpan Kelas</button>
        </div>
    </form>
</section>
@endsection
