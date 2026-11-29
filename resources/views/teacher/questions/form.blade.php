@extends('layouts.dashboard')

@section('title', $question->exists ? 'Edit Soal' : 'Tambah Soal')

@section('content')
<div class="mx-auto max-w-4xl space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-xs font-medium uppercase tracking-wide text-sky-700">{{ $exam->title }}</p>
            <h2 class="text-lg font-bold text-slate-900">{{ $question->exists ? 'Edit Soal' : 'Tambah Soal Baru' }}</h2>
            <p class="text-sm text-slate-600">Soal dapat diubah hanya saat paket berstatus draft.</p>
        </div>
        <a href="{{ route('teacher.exams.questions', $exam) }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Kembali</a>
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

    <form method="POST" action="{{ $question->exists ? route('teacher.questions.update', [$exam, $question]) : route('teacher.questions.store', $exam) }}" enctype="multipart/form-data" class="space-y-5 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        @csrf
        @if ($question->exists)
            @method('PUT')
        @endif
        @include('teacher.questions._form-fields')
        <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
            <a href="{{ route('teacher.exams.questions', $exam) }}" class="inline-flex min-h-11 items-center rounded-lg border border-slate-300 px-4 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
            <button type="submit" class="inline-flex min-h-11 items-center rounded-lg bg-sky-700 px-4 text-sm font-semibold text-white hover:bg-sky-800">{{ $question->exists ? 'Simpan Perubahan' : 'Simpan Soal' }}</button>
        </div>
    </form>
</div>
@endsection
