@extends('layouts.dashboard')

@section('title', $subject->exists ? 'Edit Mata Pelajaran' : 'Tambah Mata Pelajaran')

@section('content')
<section class="mx-auto max-w-xl rounded-lg border border-slate-200 bg-white p-5">
    <div class="mb-5">
        <h2 class="text-lg font-bold text-slate-900">{{ $subject->exists ? 'Edit Mata Pelajaran' : 'Tambah Mata Pelajaran' }}</h2>
        <p class="mt-1 text-sm text-slate-600">Nama mapel harus unik dan akan muncul pada pilihan guru serta paket ujian.</p>
    </div>
    @if ($errors->any())
        <div role="alert" class="mb-4 rounded-md border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <ul class="list-disc space-y-1 pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif
    <form method="POST" action="{{ $subject->exists ? route('admin.subjects.update', $subject) : route('admin.subjects.store') }}" class="space-y-4">
        @csrf
        @if ($subject->exists) @method('PUT') @endif
        <div>
            <label for="name" class="mb-1 block text-sm font-semibold text-slate-700">Nama Mata Pelajaran</label>
            <input id="name" name="name" value="{{ old('name', $subject->name) }}" maxlength="100" required class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-sm focus:border-sky-600 focus:ring-2 focus:ring-sky-100">
            @error('name')<p class="mt-1 text-sm text-rose-700">{{ $message }}</p>@enderror
        </div>
        <div class="flex flex-wrap justify-end gap-2 border-t border-slate-100 pt-4">
            <a href="{{ route('admin.subjects.index') }}" class="inline-flex min-h-11 items-center rounded-md border border-slate-300 px-4 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
            <button type="submit" class="inline-flex min-h-11 items-center rounded-md bg-sky-700 px-4 text-sm font-semibold text-white hover:bg-sky-800">Simpan Mapel</button>
        </div>
    </form>
</section>
@endsection
