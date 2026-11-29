@extends('layouts.dashboard')

@section('title', 'Impor Siswa')

@section('content')
<div class="mx-auto max-w-2xl space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Impor Data Siswa</h2>
            <p class="text-sm text-slate-500">Unggah berkas Excel atau CSV, periksa hasilnya, lalu simpan data yang valid.</p>
        </div>
        <a href="{{ route('admin.students.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Kembali</a>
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

    <form method="POST" action="{{ route('admin.students.import.parse') }}" enctype="multipart/form-data" class="space-y-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        @csrf
        <div>
            <label for="file" class="mb-1 block text-sm font-medium text-slate-700">Berkas Siswa</label>
            <input type="file" id="file" name="file" accept=".xlsx,.xls,.csv" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
            <p class="mt-1 text-xs text-slate-500">Format yang diterima: xlsx, xls, csv. Maksimal 5 MB.</p>
            @error('file') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>
        <div class="flex flex-wrap items-center justify-between gap-2 border-t border-slate-100 pt-4">
            <a href="{{ route('admin.students.template') }}" class="text-sm font-semibold text-emerald-700 hover:underline">Unduh Template Excel</a>
            <button type="submit" class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">Unggah & Periksa</button>
        </div>
    </form>
</div>
@endsection
