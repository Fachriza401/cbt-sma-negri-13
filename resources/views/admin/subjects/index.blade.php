@extends('layouts.dashboard')

@section('title', 'Mata Pelajaran')

@section('content')
<div class="space-y-4"
     x-data="subjectManager()"
     data-store-url="{{ route('admin.subjects.store') }}"
     @click="handleAction($event)"
     @keydown.escape.window="closeOverlays()">
    <section class="flex flex-wrap items-center justify-between gap-3 rounded-lg border border-slate-200 bg-white p-4">
        <div>
            <h2 class="font-bold text-slate-900">Data Mata Pelajaran</h2>
            <p class="mt-1 text-sm text-slate-600">Daftar ini digunakan pada akun guru dan paket ujian. Tambah, edit, dan hapus dilakukan langsung di halaman ini.</p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <button type="button" @click="openCreate()" class="inline-flex min-h-11 items-center gap-2 rounded-md bg-sky-700 px-4 text-sm font-semibold text-white hover:bg-sky-800 active:bg-sky-900 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600">
                <span class="[&>svg]:h-5 [&>svg]:w-5"><x-icon name="plus" /></span>
                Tambah Mata Pelajaran
            </button>
        </div>
    </section>

    <div x-show="message" x-text="message" role="status" aria-live="polite" style="display:none"
         :class="messageType === 'error' ? 'rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800' : 'rounded-lg border border-sky-200 bg-sky-50 px-4 py-3 text-sm font-medium text-sky-900'"
         x-transition:enter="transition duration-150 ease-out" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"></div>

    @include('admin.subjects.list', ['subjects' => $subjects])

    <div x-show="formOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display:none"
         x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition duration-150 ease-in" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <button type="button" @click="closeForm()" aria-label="Tutup formulir" class="absolute inset-0 h-full w-full cursor-default bg-slate-950/60"></button>
        <section role="dialog" aria-modal="true" aria-labelledby="subject-modal-title" class="relative max-h-[calc(100vh-2rem)] w-full max-w-md overflow-y-auto rounded-xl border border-slate-200 bg-white p-5 shadow-xl"
                 x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="translate-y-3 opacity-0 scale-[0.98]" x-transition:enter-end="translate-y-0 opacity-100 scale-100"
                 x-transition:leave="transition duration-150 ease-in" x-transition:leave-start="translate-y-0 opacity-100 scale-100" x-transition:leave-end="translate-y-2 opacity-0 scale-[0.98]">
            <div class="mb-4 flex items-start justify-between gap-3">
                <div>
                    <h2 id="subject-modal-title" x-text="editing ? 'Edit Mata Pelajaran' : 'Tambah Mata Pelajaran'" class="text-lg font-bold text-slate-900"></h2>
                    <p class="mt-1 text-sm text-slate-600">Nama mapel harus unik dan langsung muncul pada daftar.</p>
                </div>
            </div>
            <form @submit.prevent="save()" class="space-y-4">
                @include('admin.subjects.fields', ['inputRef' => 'modalName'])
                <div class="flex flex-wrap justify-end gap-2 border-t border-slate-100 pt-4">
                    <button type="button" @click="closeForm()" class="inline-flex min-h-11 items-center rounded-md border border-slate-300 px-4 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" :disabled="saving" class="inline-flex min-h-11 items-center rounded-md bg-sky-700 px-4 text-sm font-semibold text-white hover:bg-sky-800 disabled:cursor-not-allowed disabled:bg-sky-400">
                        <span x-show="!saving" x-text="editing ? 'Simpan Perubahan' : 'Simpan Mata Pelajaran'"></span>
                        <span x-show="saving" style="display:none">Menyimpan...</span>
                    </button>
                </div>
            </form>
        </section>
    </div>

    <div x-show="deleteTarget !== null" class="fixed inset-0 z-[60] flex items-center justify-center p-4" style="display:none"
         x-transition:enter="transition duration-150 ease-out" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
         x-transition:leave="transition duration-150 ease-in" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <button type="button" @click="deleteTarget = null" aria-label="Batalkan penghapusan" class="absolute inset-0 h-full w-full cursor-default bg-slate-950/60"></button>
        <section role="alertdialog" aria-modal="true" aria-labelledby="subject-delete-title" aria-describedby="subject-delete-description" class="relative w-full max-w-sm rounded-xl border border-slate-200 bg-white p-5 shadow-xl"
                 x-transition:enter="transition duration-200 ease-out" x-transition:enter-start="translate-y-3 opacity-0 scale-[0.98]" x-transition:enter-end="translate-y-0 opacity-100 scale-100"
                 x-transition:leave="transition duration-150 ease-in" x-transition:leave-start="translate-y-0 opacity-100 scale-100" x-transition:leave-end="translate-y-2 opacity-0 scale-[0.98]">
            <h2 id="subject-delete-title" class="text-base font-bold text-slate-900">Hapus Mata Pelajaran</h2>
            <p id="subject-delete-description" class="mt-2 text-sm leading-6 text-slate-700">Yakin ingin menghapus <strong x-text="deleteTarget?.name" class="font-bold text-slate-950"></strong>? Tindakan ini tidak dapat dibatalkan.</p>
            <div class="mt-5 flex flex-wrap justify-end gap-2 border-t border-slate-100 pt-4">
                <button type="button" @click="deleteTarget = null" class="inline-flex min-h-11 items-center rounded-md border border-slate-300 px-4 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                <button type="button" @click="confirmDelete()" :disabled="deleting" class="inline-flex min-h-11 items-center rounded-md bg-rose-700 px-4 text-sm font-semibold text-white hover:bg-rose-800 disabled:cursor-not-allowed disabled:bg-rose-400">
                    <span x-show="!deleting">Ya, Hapus</span>
                    <span x-show="deleting" style="display:none">Menghapus...</span>
                </button>
            </div>
        </section>
    </div>
</div>
@endsection
