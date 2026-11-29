@extends('layouts.dashboard')

@section('title', 'Pengaturan Sistem')

@section('content')
<div class="mx-auto max-w-4xl space-y-4">
    <div>
        <h2 class="text-lg font-bold text-slate-900">Pengaturan Sistem</h2>
        <p class="text-sm text-slate-500">Atur identitas sekolah, pesan portal, dan akses login pengguna.</p>
        <button type="button" data-dialog-open="edit-admin-settings" data-dialog-mode="create" class="mt-3 inline-flex min-h-11 items-center rounded-md bg-sky-700 px-4 text-sm font-semibold text-white hover:bg-sky-800">Ubah Pengaturan</button>
    </div>

    @if (! empty($settings['latest_broadcast']))
        <section class="rounded-xl border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-900">
            <p class="font-semibold">Siaran Terakhir: {{ $settings['latest_broadcast']['title'] ?? '—' }}</p>
            <p class="mt-1">{{ $settings['latest_broadcast']['message'] ?? '' }}</p>
            <p class="mt-1 text-xs">Tingkat: {{ $settings['latest_broadcast']['severity'] ?? '—' }}</p>
        </section>
    @endif

    <dialog id="edit-admin-settings" aria-labelledby="edit-admin-settings-title" data-create-dialog data-open-on-load="{{ $errors->any() && old('_modal_form') === 'admin_settings' ? 'true' : 'false' }}" class="admin-create-dialog w-[calc(100%-2rem)] max-w-3xl rounded-xl border border-slate-200 bg-white p-0 shadow-2xl">
    <form method="POST" action="{{ route('admin.settings.update') }}" class="max-h-[calc(100vh-2rem)] space-y-4 overflow-y-auto p-5 sm:p-6">
        @csrf
        @method('PUT')
        <input type="hidden" name="_modal_form" value="admin_settings">
        <header class="flex items-start justify-between gap-4">
            <div>
                <h2 id="edit-admin-settings-title" class="text-lg font-bold text-slate-900">Ubah Pengaturan Sistem</h2>
                <p class="mt-1 text-sm text-slate-600">Perubahan berlaku untuk portal dan akses pengguna.</p>
            </div>
        </header>
        @if ($errors->any() && old('_modal_form') === 'admin_settings')
            <div role="alert" class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="space-y-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <h3 class="font-bold text-slate-900">Identitas & Pesan Portal</h3>
            <div>
                <label for="school_name" class="mb-1 block text-sm font-medium text-slate-700">Nama Sekolah</label>
                <input type="text" id="school_name" name="school_name" value="{{ old('school_name', $settings['school_name'] ?? '') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                @error('school_name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="portal_subtitle" class="mb-1 block text-sm font-medium text-slate-700">Subtitle Portal</label>
                <input type="text" id="portal_subtitle" name="portal_subtitle" value="{{ old('portal_subtitle', $settings['portal_subtitle'] ?? '') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                @error('portal_subtitle') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="portal_lock_message" class="mb-1 block text-sm font-medium text-slate-700">Pesan Saat Portal Dikunci</label>
                <textarea id="portal_lock_message" name="portal_lock_message" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">{{ old('portal_lock_message', $settings['portal_lock_message'] ?? '') }}</textarea>
                @error('portal_lock_message') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
            <div class="sm:max-w-xs">
                <label for="default_max_violations" class="mb-1 block text-sm font-medium text-slate-700">Batas Pelanggaran Default</label>
                <input type="number" id="default_max_violations" name="default_max_violations" value="{{ old('default_max_violations', $settings['default_max_violations'] ?? 3) }}" min="1" max="50" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-emerald-500 focus:outline-none focus:ring-1 focus:ring-emerald-500">
                @error('default_max_violations') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        </section>

        <section class="space-y-3 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <h3 class="font-bold text-slate-900">Akses & Penguncian</h3>
            @foreach ([
                'portal_locked' => 'Kunci portal ujian',
                'allow_student_registration' => 'Izinkan pendaftaran siswa',
                'allow_teacher_registration' => 'Izinkan pendaftaran guru',
                'allow_student_exam_login' => 'Izinkan siswa login ujian',
                'allow_teacher_login' => 'Izinkan guru login',
            ] as $key => $label)
                <label class="flex items-center gap-3 rounded-lg border border-slate-200 px-3 py-3 text-sm text-slate-700">
                    <input type="checkbox" name="{{ $key }}" value="1" @checked((bool) old($key, $settings[$key] ?? false)) class="h-4 w-4 rounded border-slate-300 text-emerald-700 focus:ring-emerald-500">
                    <span>{{ $label }}</span>
                </label>
            @endforeach
        </section>

        <div class="flex justify-end gap-2 border-t border-slate-100 pt-4">
            <button type="button" data-dialog-close class="inline-flex min-h-11 items-center rounded-md border border-slate-300 px-4 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
            <button type="submit" class="inline-flex min-h-11 items-center rounded-md bg-sky-700 px-4 text-sm font-semibold text-white hover:bg-sky-800">Simpan Pengaturan</button>
        </div>
    </form>
    </dialog>
</div>
@endsection
