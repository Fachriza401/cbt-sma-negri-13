@extends('layouts.dashboard')

@section('title', 'Impor Soal')

@section('content')
<div class="mx-auto max-w-3xl space-y-4">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-xs font-medium uppercase tracking-wide text-emerald-700">{{ $exam->title }}</p>
            <h2 class="text-lg font-bold text-slate-900">Impor Soal dari Berkas</h2>
            <p class="text-sm text-slate-500">Unggah berkas, periksa hasilnya, lalu simpan soal yang valid ke paket draft.</p>
        </div>
        <a href="{{ route('teacher.exams.questions', $exam) }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Kembali</a>
    </div>

    @if (! $exam->isDraft())
        <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-medium text-amber-800">Paket aktif/arsip tidak dapat menerima soal baru.</div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <ul class="list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('teacher.import.parse', $exam) }}" enctype="multipart/form-data" class="space-y-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        @csrf
        <div>
            <label for="file" class="mb-1 block text-sm font-medium text-slate-700">Berkas Soal</label>
            <input type="file" id="file" name="file" accept=".xlsx,.xls,.csv,.docx" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
            <p class="mt-1 text-xs text-slate-500">Format yang diterima: xlsx, xls, csv, docx. Maksimal 5 MB.</p>
            @error('file') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
        </div>
        <div class="flex justify-end border-t border-slate-100 pt-4">
            <button type="submit" class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">Unggah & Periksa</button>
        </div>
    </form>

    <section class="space-y-3 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <h3 class="font-bold text-slate-900">Contoh Format Berkas</h3>
        <div>
            <p class="mb-1 text-sm font-semibold text-slate-700">Excel / CSV — baris pertama adalah header</p>
            <pre class="overflow-x-auto rounded-lg bg-slate-50 p-3 text-xs leading-relaxed text-slate-700">Topik | Pertanyaan | Opsi A | Opsi B | Opsi C | Opsi D | Opsi E | Kunci Jawaban | Bobot | Pembahasan
Perkalian | Berapa 6 × 7? | 40 | 42 | 44 | 48 |  | B | 1 | 6 × 7 = 42</pre>
        </div>
        <div>
            <p class="mb-1 text-sm font-semibold text-slate-700">Word — setiap soal diawali penanda</p>
            <pre class="overflow-x-auto rounded-lg bg-slate-50 p-3 text-xs leading-relaxed text-slate-700">Soal 1:
Topik: Perkalian
Berapa 6 × 7?
A) 40
B) 42
C) 44
D) 48
Kunci: B
Bobot: 1
Pembahasan: 6 × 7 = 42</pre>
        </div>
        <p class="text-xs text-slate-500">Opsi E dan pembahasan boleh kosong. Kunci jawaban harus sama dengan salah satu opsi yang diisi.</p>
    </section>
</div>
@endsection
