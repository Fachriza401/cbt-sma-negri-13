@extends('layouts.dashboard')

@section('title', 'Sesi Ujian')

@section('content')
@php
    $statuses = ['active' => 'Aktif', 'locked' => 'Terkunci', 'submitted' => 'Selesai'];
    $severities = ['info' => 'Info', 'warning' => 'Peringatan', 'danger' => 'Bahaya'];
@endphp
<div class="space-y-4">
    <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <h2 class="font-bold text-slate-900">Filter Sesi</h2>
        <form method="GET" action="{{ route('admin.sessions.index') }}" class="mt-3 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <label for="status" class="mb-1 block text-sm font-medium text-slate-700">Status</label>
                <select id="status" name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                    <option value="">Semua status</option>
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="filter_class" class="mb-1 block text-sm font-medium text-slate-700">Kelas</label>
                <select id="filter_class" name="class" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                    <option value="">Semua kelas</option>
                    @foreach ($classes as $class)
                        <option value="{{ $class }}" @selected(request('class') === $class)>{{ $class }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="exam_id" class="mb-1 block text-sm font-medium text-slate-700">Paket Ujian</label>
                <select id="exam_id" name="exam_id" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                    <option value="">Semua paket</option>
                    @foreach ($exams as $exam)
                        <option value="{{ $exam->id }}" @selected((string) request('exam_id') === (string) $exam->id)>{{ $exam->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900">Terapkan</button>
                <a href="{{ route('admin.sessions.index') }}" class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Reset</a>
            </div>
        </form>
    </section>

    @if ($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
            <ul class="list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid gap-4 lg:grid-cols-2">
        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="font-bold text-slate-900">Buat Sesi Massal</h2>
            <p class="text-xs text-slate-500">Sesi dibuat untuk seluruh siswa pada kelas yang dipilih.</p>
            <form method="POST" action="{{ route('admin.sessions.bulk') }}" class="mt-4 space-y-3">
                @csrf
                <div>
                    <label for="bulk_exam" class="mb-1 block text-sm font-medium text-slate-700">Paket Ujian</label>
                    <select id="bulk_exam" name="exam_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                        <option value="">Pilih paket</option>
                        @foreach ($exams as $exam)
                            <option value="{{ $exam->id }}" @selected((string) old('exam_id') === (string) $exam->id)>{{ $exam->title }}</option>
                        @endforeach
                    </select>
                    @error('exam_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="bulk_class" class="mb-1 block text-sm font-medium text-slate-700">Kelas</label>
                    @if ($classes->isEmpty())
                        <p class="mb-1 text-xs text-amber-800">Tambahkan kelas di menu <a href="{{ route('admin.classes.index') }}" class="font-semibold underline">Data Kelas</a>.</p>
                    @endif
                    <select id="bulk_class" name="class_name" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                        <option value="">Pilih kelas</option>
                        @foreach ($classes as $class)
                            <option value="{{ $class }}" @selected(old('class_name') === $class)>{{ $class }}</option>
                        @endforeach
                    </select>
                    @error('class_name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="w-full rounded-lg bg-emerald-700 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-800">Buat Sesi</button>
            </form>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="font-bold text-slate-900">Siaran Pengumuman</h2>
            <p class="text-xs text-slate-500">Pengumuman dikirim secara langsung ke siswa pada paket ujian tertentu.</p>
            <form method="POST" action="{{ route('admin.broadcast') }}" class="mt-4 space-y-3">
                @csrf
                <div class="grid gap-3 sm:grid-cols-2">
                    <div>
                        <label for="broadcast_exam" class="mb-1 block text-sm font-medium text-slate-700">Paket Ujian</label>
                        <select id="broadcast_exam" name="exam_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                            <option value="">Pilih paket</option>
                            @foreach ($exams as $exam)
                                <option value="{{ $exam->id }}" @selected((string) old('exam_id') === (string) $exam->id)>{{ $exam->title }}</option>
                            @endforeach
                        </select>
                        @error('exam_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="severity" class="mb-1 block text-sm font-medium text-slate-700">Tingkat</label>
                        <select id="severity" name="severity" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                            @foreach ($severities as $value => $label)
                                <option value="{{ $value }}" @selected(old('severity', 'info') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('severity') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div>
                    <label for="title" class="mb-1 block text-sm font-medium text-slate-700">Judul</label>
                    <input type="text" id="title" name="title" value="{{ old('title') }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                    @error('title') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="message" class="mb-1 block text-sm font-medium text-slate-700">Pesan</label>
                    <textarea id="message" name="message" rows="3" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">{{ old('message') }}</textarea>
                    @error('message') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="w-full rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-900">Kirim Siaran</button>
            </form>
        </section>
    </div>

    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-4 py-3">
            <h2 class="font-bold text-slate-900">Daftar Sesi</h2>
        </div>
        <div class="hidden overflow-x-auto md:block">
            <table class="w-full min-w-[1000px] border-collapse">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Siswa</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Paket</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Mulai</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Berakhir</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Nilai</th>
                        <th class="px-3 py-2 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($sessions as $session)
                        <tr>
                            <td class="px-3 py-2 text-sm">
                                <p class="font-medium text-slate-900">{{ $session->student?->name ?? 'Siswa tidak ditemukan' }}</p>
                                <p class="text-xs text-slate-500">{{ $session->student?->class_name ?? '—' }} · {{ $session->student?->room_name ?? '—' }}</p>
                            </td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $session->exam?->title ?? '—' }}</td>
                            <td class="px-3 py-2 text-sm">
                                <span class="rounded-full px-2 py-1 text-xs font-semibold {{ $session->isActive() ? 'bg-emerald-50 text-emerald-700' : ($session->isLocked() ? 'bg-amber-50 text-amber-700' : 'bg-slate-100 text-slate-700') }}">{{ $session->status->label() }}</span>
                                @if ($session->lock_reason)
                                    <p class="mt-1 text-xs text-slate-500">{{ $session->lock_reason }}</p>
                                @endif
                            </td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $session->started_at?->format('d M H:i') ?? '—' }}</td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $session->expires_at?->format('d M H:i') ?? '—' }}</td>
                            <td class="px-3 py-2 text-sm text-slate-700">{{ $session->score ?? '—' }}</td>
                            <td class="px-3 py-2 text-sm">
                                <div class="flex flex-wrap items-center gap-3">
                                    @if ($session->isActive())
                                        <form method="POST" action="{{ route('admin.sessions.lock', $session) }}">
                                            @csrf
                                            <button type="submit" class="font-semibold text-amber-700 hover:underline">Kunci</button>
                                        </form>
                                    @endif
                                    @if ($session->isLocked())
                                        <form method="POST" action="{{ route('admin.sessions.unlock', $session) }}">
                                            @csrf
                                            <button type="submit" class="font-semibold text-emerald-700 hover:underline">Buka</button>
                                        </form>
                                    @endif
                                    @unless ($session->isSubmitted())
                                        <form method="POST" action="{{ route('admin.sessions.submit', $session) }}" onsubmit="return confirm('Paksa sesi ini selesai dan nilai jawabannya?')">
                                            @csrf
                                            <button type="submit" class="font-semibold text-rose-700 hover:underline">Paksa Selesai</button>
                                        </form>
                                    @endunless
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-3 py-8 text-center text-sm text-slate-500">Belum ada sesi ujian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="space-y-3 p-3 md:hidden">
            @forelse ($sessions as $session)
                <article class="min-w-0 rounded-lg border border-slate-200 p-4">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <div class="min-w-0">
                            <h3 class="break-words font-semibold text-slate-900">{{ $session->student?->name ?? 'Siswa tidak ditemukan' }}</h3>
                            <p class="mt-1 break-words text-xs text-slate-600">{{ $session->student?->class_name ?? '—' }} · {{ $session->student?->room_name ?? '—' }}</p>
                        </div>
                        <span class="shrink-0 rounded-md px-2 py-1 text-xs font-semibold {{ $session->isActive() ? 'bg-sky-50 text-sky-800' : ($session->isLocked() ? 'bg-amber-50 text-amber-900' : 'bg-slate-100 text-slate-700') }}">{{ $session->status->label() }}</span>
                    </div>
                    <p class="mt-3 break-words text-sm font-medium text-slate-800">{{ $session->exam?->title ?? '—' }}</p>
                    @if ($session->lock_reason)<p class="mt-1 break-words text-xs text-slate-600">{{ $session->lock_reason }}</p>@endif
                    <dl class="mt-3 grid grid-cols-2 gap-3 text-xs">
                        <div><dt class="text-slate-500">Mulai</dt><dd class="mt-1 text-slate-800">{{ $session->started_at?->format('d M H:i') ?? '—' }}</dd></div>
                        <div><dt class="text-slate-500">Berakhir</dt><dd class="mt-1 text-slate-800">{{ $session->expires_at?->format('d M H:i') ?? '—' }}</dd></div>
                        <div><dt class="text-slate-500">Nilai</dt><dd class="mt-1 font-semibold text-slate-900">{{ $session->score ?? '—' }}</dd></div>
                    </dl>
                    <div class="mt-4 flex flex-wrap gap-2 border-t border-slate-100 pt-3">
                        @if ($session->isActive())
                            <form method="POST" action="{{ route('admin.sessions.lock', $session) }}">@csrf<button type="submit" class="min-h-11 rounded-md border border-amber-200 px-3 text-sm font-semibold text-amber-900 hover:bg-amber-50">Kunci</button></form>
                        @endif
                        @if ($session->isLocked())
                            <form method="POST" action="{{ route('admin.sessions.unlock', $session) }}">@csrf<button type="submit" class="min-h-11 rounded-md border border-sky-200 px-3 text-sm font-semibold text-sky-800 hover:bg-sky-50">Buka</button></form>
                        @endif
                        @unless ($session->isSubmitted())
                            <form method="POST" action="{{ route('admin.sessions.submit', $session) }}" onsubmit="return confirm('Paksa sesi ini selesai dan nilai jawabannya?')">@csrf<button type="submit" class="min-h-11 rounded-md border border-rose-200 px-3 text-sm font-semibold text-rose-700 hover:bg-rose-50">Paksa Selesai</button></form>
                        @endunless
                    </div>
                </article>
            @empty
                <p class="px-2 py-8 text-center text-sm text-slate-600">Belum ada sesi ujian.</p>
            @endforelse
        </div>
        <div class="border-t border-slate-100 px-4 py-3">
            {{ $sessions->links() }}
        </div>
    </section>
</div>
@endsection
