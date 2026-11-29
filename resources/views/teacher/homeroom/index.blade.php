@extends('layouts.dashboard')

@section('title', 'Wali Kelas')

@section('content')
<div class="space-y-4">
    <section class="flex flex-wrap items-start justify-between gap-3 rounded-xl border border-sky-200 bg-white p-5 shadow-sm">
        <div>
            <p class="text-xs font-bold uppercase tracking-wide text-sky-800">Tugas Wali Kelas</p>
            <h2 class="mt-1 text-lg font-bold text-slate-900">Kelas {{ $teacher->homeroom_class }}</h2>
            <p class="mt-1 text-sm text-slate-600">Kelola data siswa kelas Anda dan buka rekap nilai dari kelas ini.</p>
        </div>
        <button type="button" onclick="document.getElementById('add-homeroom-student').showModal()" class="inline-flex min-h-11 items-center rounded-md bg-sky-700 px-4 text-sm font-bold text-white hover:bg-sky-800">Tambah Siswa</button>
    </section>

    <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
        <form method="GET" action="{{ route('teacher.homeroom.index') }}" class="flex flex-wrap items-end gap-2">
            <div class="min-w-60 flex-1">
                <label for="search" class="mb-1 block text-sm font-semibold text-slate-700">Cari siswa</label>
                <input id="search" type="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Nama, NISN, atau username" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm focus:border-sky-600 focus:outline-none focus:ring-2 focus:ring-sky-100">
            </div>
            <button type="submit" class="inline-flex min-h-11 items-center rounded-md bg-slate-900 px-4 text-sm font-bold text-white hover:bg-slate-800">Cari</button>
        </form>
    </section>

    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] border-collapse">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Nama</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">NISN</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Username</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Ruang / Nomor</th>
                        <th class="px-3 py-3 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($students as $student)
                        <tr>
                            <td class="px-3 py-3 text-sm font-bold text-slate-900">{{ $student->name }}</td>
                            <td class="px-3 py-3 text-sm text-slate-700">{{ $student->nisn }}</td>
                            <td class="px-3 py-3 text-sm text-slate-700">{{ $student->username }}</td>
                            <td class="px-3 py-3 text-sm text-slate-700">{{ $student->room_name ?? 'Belum dipilih' }} @if ($student->seat_number) · {{ $student->seat_number }} @endif</td>
                            <td class="px-3 py-3">
                                <details class="relative">
                                    <summary class="min-h-11 cursor-pointer list-none rounded-md border border-slate-300 px-3 py-2 text-sm font-bold text-slate-700 hover:bg-slate-50">Edit</summary>
                                    <form method="POST" action="{{ route('teacher.homeroom.students.update', $student) }}" class="mt-2 grid min-w-72 gap-2 rounded-lg border border-slate-200 bg-white p-3 shadow-lg">
                                        @csrf
                                        @method('PUT')
                                        <label class="text-xs font-semibold text-slate-700" for="name-{{ $student->id }}">Nama
                                            <input id="name-{{ $student->id }}" name="name" value="{{ $student->name }}" required class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
                                        </label>
                                        <label class="text-xs font-semibold text-slate-700" for="nisn-{{ $student->id }}">NISN
                                            <input id="nisn-{{ $student->id }}" name="nisn" value="{{ $student->nisn }}" required class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
                                        </label>
                                        <label class="text-xs font-semibold text-slate-700" for="username-{{ $student->id }}">Username
                                            <input id="username-{{ $student->id }}" name="username" value="{{ $student->username }}" required class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
                                        </label>
                                        <label class="text-xs font-semibold text-slate-700" for="password-{{ $student->id }}">Password baru
                                            <input id="password-{{ $student->id }}" name="password" type="password" placeholder="Kosongkan jika tidak diubah" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
                                        </label>
                                        <label class="text-xs font-semibold text-slate-700" for="room-{{ $student->id }}">Ruangan
                                            <select id="room-{{ $student->id }}" name="room_name" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
                                                <option value="">Belum dipilih</option>
                                                @foreach ($rooms as $room)
                                                    <option value="{{ $room }}" @selected($student->room_name === $room)>{{ $room }}</option>
                                                @endforeach
                                            </select>
                                        </label>
                                        <button type="submit" class="min-h-11 rounded-md bg-sky-700 px-3 text-sm font-bold text-white">Simpan</button>
                                    </form>
                                </details>
                                <form method="POST" action="{{ route('teacher.homeroom.students.destroy', $student) }}" class="mt-2" onsubmit="return confirm('Hapus siswa ini dari kelas?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="min-h-11 rounded-md border border-rose-200 px-3 text-sm font-bold text-rose-700 hover:bg-rose-50">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-3 py-10 text-center text-sm text-slate-500">Belum ada siswa di kelas wali Anda.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-4 py-3">{{ $students->links() }}</div>
    </section>
</div>

<dialog id="add-homeroom-student" aria-labelledby="add-homeroom-student-title" class="w-[calc(100%-2rem)] max-w-xl rounded-xl border border-slate-200 bg-white p-0 shadow-2xl">
    <form method="POST" action="{{ route('teacher.homeroom.students.store') }}" class="space-y-4 p-5">
        @csrf
        <header>
            <h2 id="add-homeroom-student-title" class="text-lg font-bold text-slate-900">Tambah Siswa</h2>
            <p class="text-sm text-slate-600">Siswa akan otomatis masuk ke kelas {{ $teacher->homeroom_class }}.</p>
        </header>
        <div class="grid gap-3 sm:grid-cols-2">
            <label class="text-sm font-semibold text-slate-700" for="new-name">Nama
                <input id="new-name" name="name" required class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">
            </label>
            <label class="text-sm font-semibold text-slate-700" for="new-nisn">NISN
                <input id="new-nisn" name="nisn" required class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">
            </label>
            <label class="text-sm font-semibold text-slate-700" for="new-username">Username
                <input id="new-username" name="username" required class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">
            </label>
            <label class="text-sm font-semibold text-slate-700" for="new-password">Password
                <input id="new-password" name="password" type="password" required minlength="4" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">
            </label>
            <label class="text-sm font-semibold text-slate-700 sm:col-span-2" for="new-room">Ruangan
                <select id="new-room" name="room_name" class="mt-1 w-full rounded-md border border-slate-300 px-3 py-2">
                    <option value="">Belum dipilih</option>
                    @foreach ($rooms as $room)
                        <option value="{{ $room }}">{{ $room }}</option>
                    @endforeach
                </select>
            </label>
        </div>
        <footer class="flex justify-end gap-2 border-t border-slate-100 pt-4">
            <button type="button" onclick="this.closest('dialog').close()" class="min-h-11 rounded-md border border-slate-300 px-4 text-sm font-bold text-slate-700">Batal</button>
            <button type="submit" class="min-h-11 rounded-md bg-sky-700 px-4 text-sm font-bold text-white">Simpan Siswa</button>
        </footer>
    </form>
</dialog>
@endsection
