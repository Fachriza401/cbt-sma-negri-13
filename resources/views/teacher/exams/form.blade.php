@extends('layouts.dashboard')

@section('title', $exam->exists ? 'Edit Paket Ujian' : 'Buat Paket Ujian')

@section('content')
<div class="mx-auto max-w-4xl space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-bold text-slate-900">{{ $exam->exists ? 'Edit Paket Ujian' : 'Buat Paket Ujian Baru' }}</h2>
            <p class="text-sm text-slate-500">Lengkapi pengaturan paket sebelum menambahkan soal.</p>
        </div>
        <a href="{{ route('teacher.exams.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Kembali</a>
    </div>

    @if ($errors->any())
        <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <p class="font-semibold">Periksa kembali input berikut:</p>
            <ul class="mt-2 list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ $exam->exists ? route('teacher.exams.update', $exam) : route('teacher.exams.store') }}" class="space-y-5 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        @csrf
        @if ($exam->exists)
            @method('PUT')
        @endif
        @include('teacher.exams._form-fields')
        <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
            <a href="{{ route('teacher.exams.index') }}" class="inline-flex min-h-11 items-center rounded-lg border border-slate-300 px-4 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
            <button type="submit" class="inline-flex min-h-11 items-center rounded-lg bg-sky-700 px-4 text-sm font-semibold text-white hover:bg-sky-800">{{ $exam->exists ? 'Simpan Perubahan' : 'Simpan Paket' }}</button>
        </div>
    </form>
</div>
@endsection
