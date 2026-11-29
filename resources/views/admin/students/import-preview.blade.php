@extends('layouts.dashboard')

@section('title', 'Pratinjau Impor Siswa')

@section('content')
<div class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Hasil Pemeriksaan Impor Siswa</h2>
            <p class="text-sm text-slate-500">Pastikan data valid sebelum disimpan. Baris bermasalah tidak akan disimpan.</p>
        </div>
        <a href="{{ route('admin.students.import') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Unggah Ulang</a>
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
            <table class="w-full min-w-[900px] border-collapse">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">No</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">NISN</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Nama</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Kelas</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Username</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Password</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Ruang</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($valid ?? [] as $index => $row)
                        <tr>
                            <td class="px-3 py-2 text-sm text-slate-500">{{ $index + 1 }}</td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $row['nisn'] }}</td>
                            <td class="px-3 py-2 text-sm font-medium text-slate-900">{{ $row['name'] }}</td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $row['class_name'] }}</td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $row['username'] }}</td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $row['password'] }}</td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $row['room_name'] ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-3 py-6 text-center text-sm text-slate-500">Tidak ada baris valid.</td>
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

    <form method="POST" action="{{ route('admin.students.import.commit') }}" class="flex items-center justify-end gap-2 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        @csrf
        @foreach ($valid ?? [] as $index => $row)
            <input type="hidden" name="rows[{{ $index }}][nisn]" value="{{ $row['nisn'] }}">
            <input type="hidden" name="rows[{{ $index }}][name]" value="{{ $row['name'] }}">
            <input type="hidden" name="rows[{{ $index }}][class_name]" value="{{ $row['class_name'] }}">
            <input type="hidden" name="rows[{{ $index }}][grade_band]" value="{{ $row['grade_band'] }}">
            <input type="hidden" name="rows[{{ $index }}][username]" value="{{ $row['username'] }}">
            <input type="hidden" name="rows[{{ $index }}][password]" value="{{ $row['password'] }}">
            <input type="hidden" name="rows[{{ $index }}][room_name]" value="{{ $row['room_name'] }}">
        @endforeach
        <a href="{{ route('admin.students.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
        <button type="submit" class="rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800 disabled:opacity-50" @disabled(empty($valid))>Simpan {{ count($valid ?? []) }} Siswa</button>
    </form>
</div>
@endsection
