@extends('layouts.dashboard')

@section('title', 'Pratinjau Impor Guru')

@section('content')
<div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Hasil Pemeriksaan Impor Guru</h2>
            <p class="text-sm text-slate-500">Periksa data sebelum disimpan. Baris bermasalah tidak akan disimpan.</p>
        </div>
        <a href="{{ route('admin.teachers.import') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Unggah Ulang</a>
    </div>

    <div class="grid grid-cols-3 gap-3">
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-500">Total Baris</p>
            <p class="mt-1 text-2xl font-bold text-slate-900">{{ $total ?? 0 }}</p>
        </div>
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-emerald-700">Valid</p>
            <p class="mt-1 text-2xl font-bold text-emerald-900">{{ count($valid ?? []) }}</p>
        </div>
        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-rose-700">Bermasalah</p>
            <p class="mt-1 text-2xl font-bold text-rose-900">{{ count($errors ?? []) }}</p>
        </div>
    </div>

    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-4 py-3">
            <h3 class="font-bold text-slate-900">Baris Valid</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1000px] border-collapse">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">No</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">NIP</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Nama</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Mapel</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Username</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Kelas Ngawas</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Mapel Ngawas</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Lintas Mapel</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($valid ?? [] as $index => $row)
                        <tr>
                            <td class="px-3 py-2 text-sm text-slate-500">{{ $index + 1 }}</td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $row['nip'] }}</td>
                            <td class="px-3 py-2 text-sm font-medium text-slate-900">{{ $row['name'] }}</td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $row['assigned_subject'] }}</td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $row['username'] }}</td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ implode(', ', $row['supervision_classes'] ?? []) ?: '—' }}</td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ implode(', ', $row['supervision_subjects'] ?? []) ?: '—' }}</td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $row['allow_cross_subject_unlock'] ? 'Ya' : 'Tidak' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-3 py-6 text-center text-sm text-slate-500">Tidak ada baris valid.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-4 py-3">
            <h3 class="font-bold text-slate-900">Baris Bermasalah</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] border-collapse">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Baris</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Data</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Masalah</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($errors ?? [] as $issue)
                        <tr>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $issue['line'] }}</td>
                            <td class="px-3 py-2 text-xs text-slate-500">{{ json_encode($issue['data'] ?? [], JSON_UNESCAPED_UNICODE) }}</td>
                            <td class="px-3 py-2 text-sm text-rose-700">{{ implode(', ', $issue['errors'] ?? []) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-3 py-6 text-center text-sm text-emerald-700">Semua baris valid.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <form method="POST" action="{{ route('admin.teachers.import.commit') }}" class="flex items-center justify-end gap-2 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        @csrf
        @foreach ($valid ?? [] as $index => $row)
            <input type="hidden" name="rows[{{ $index }}][nip]" value="{{ $row['nip'] }}">
            <input type="hidden" name="rows[{{ $index }}][name]" value="{{ $row['name'] }}">
            <input type="hidden" name="rows[{{ $index }}][assigned_subject]" value="{{ $row['assigned_subject'] }}">
            <input type="hidden" name="rows[{{ $index }}][username]" value="{{ $row['username'] }}">
            <input type="hidden" name="rows[{{ $index }}][password]" value="{{ $row['password'] }}">
            <input type="hidden" name="rows[{{ $index }}][allow_cross_subject_unlock]" value="{{ $row['allow_cross_subject_unlock'] ? 1 : 0 }}">
            @forelse ($row['supervision_classes'] ?? [] as $classIndex => $class)
                <input type="hidden" name="rows[{{ $index }}][supervision_classes][{{ $classIndex }}]" value="{{ $class }}">
            @empty
                <input type="hidden" name="rows[{{ $index }}][supervision_classes][0]" value="">
            @endforelse
            @forelse ($row['supervision_subjects'] ?? [] as $subjectIndex => $item)
                <input type="hidden" name="rows[{{ $index }}][supervision_subjects][{{ $subjectIndex }}]" value="{{ $item }}">
            @empty
                <input type="hidden" name="rows[{{ $index }}][supervision_subjects][0]" value="">
            @endforelse
        @endforeach
        <a href="{{ route('admin.teachers.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
        <button type="submit" class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800 disabled:opacity-50" @disabled(empty($valid))>Simpan {{ count($valid ?? []) }} Guru</button>
    </form>
</div>
@endsection
