@extends('layouts.student')

@section('title', $state['exam_title'])

@section('content')
    <style>[x-cloak] { display: none !important; }</style>

    @push('scripts')
        <script>
            window.CBT_STATE = @json($state);
            window.CBT_FINISH_URL = @json(route('student.finish', $state['session_id']));
        </script>
    @endpush

    <section x-data="examRoom(window.CBT_STATE)" x-cloak class="pb-8">
        <header class="sticky top-0 z-30 -mx-4 border-b border-slate-200 bg-white/95 px-4 py-3 backdrop-blur sm:mx-0 sm:rounded-2xl sm:border sm:px-5">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="min-w-0">
                    <p class="truncate text-sm font-bold text-slate-900" x-text="state.exam_title"></p>
                    <p class="truncate text-xs text-slate-500">
                        <span x-text="state.student_name"></span> · <span x-text="state.student_class"></span>
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <div class="rounded-xl bg-slate-900 px-3 py-1.5 text-right text-white">
                        <span class="block text-[9px] font-semibold uppercase tracking-wider text-slate-300">Sisa waktu</span>
                        <span class="font-mono text-base font-bold tabular-nums" x-text="timeText"></span>
                    </div>
                    <button type="button" @click="enterFullscreen()" class="rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs font-bold text-emerald-700 transition hover:bg-emerald-100">
                        Masuk Layar Penuh
                    </button>
                </div>
            </div>

            <div class="mt-2 flex flex-wrap items-center gap-2 text-[11px]">
                <span class="rounded-full bg-slate-100 px-2.5 py-1 font-bold text-slate-700" x-text="statusLabel"></span>
                <span class="rounded-full bg-red-50 px-2.5 py-1 font-semibold text-red-700">Pelanggaran <span x-text="violationCount + '/' + state.max_violations"></span></span>
                <span class="rounded-full bg-amber-50 px-2.5 py-1 font-semibold text-amber-700">Antrean <span x-text="queueCount"></span></span>
            </div>
        </header>

        <div x-show="isLocked" x-cloak class="mt-4 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm font-semibold text-amber-800">
            Sesi terkunci otomatis atau oleh pengawas. Timer dijeda dan jawaban tetap tersimpan. Tunggu pengawas membuka kembali akses.
        </div>

        <div x-show="epochConflict || submitBlocked || message" x-cloak class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <p x-text="message || 'Terjadi masalah pada koneksi sesi.'"></p>
            <button type="button" @click="retry()" class="shrink-0 rounded-lg bg-red-600 px-3 py-1.5 text-xs font-bold text-white transition hover:bg-red-700">Coba lagi</button>
        </div>

        <div class="mt-5 grid gap-5 lg:grid-cols-[240px_minmax(0,1fr)]">
            <aside class="rounded-2xl border border-slate-200 bg-white p-4">
                <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500">Navigasi Soal</h2>
                <div class="mt-3 grid grid-cols-6 gap-2 sm:grid-cols-8 lg:grid-cols-5">
                    <template x-for="(q, i) in state.questions" :key="q.id">
                        <button type="button" @click="goTo(i)" :class="{
                            'border-emerald-500 bg-emerald-50 text-emerald-700': answers[q.id],
                            'border-amber-400 bg-amber-50 text-amber-700': flagged.includes(q.id),
                            'border-slate-900 bg-slate-900 text-white': current === i
                        }" class="flex h-9 items-center justify-center rounded-lg border border-slate-200 text-xs font-bold text-slate-600 transition hover:border-slate-400">
                            <span x-text="i + 1"></span>
                        </button>
                    </template>
                </div>
                <div class="mt-4 space-y-2 border-t border-slate-100 pt-3 text-[11px] text-slate-500">
                    <p class="flex items-center gap-2"><span class="h-3 w-3 rounded border border-emerald-500 bg-emerald-50"></span> Sudah dijawab</p>
                    <p class="flex items-center gap-2"><span class="h-3 w-3 rounded border border-amber-400 bg-amber-50"></span> Ragu-ragu</p>
                </div>
            </aside>

            <div>
                <div x-show="question" x-cloak>
                    <template x-if="question">
                        <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-700" x-text="question.topic"></p>
                                    <h2 class="mt-1 text-base font-bold text-slate-900">Soal <span x-text="current + 1"></span> dari <span x-text="total"></span></h2>
                                </div>
                                <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-bold text-slate-600">Bobot <span x-text="question.weight"></span></span>
                            </div>

                            <p class="mt-4 whitespace-pre-line text-sm leading-relaxed text-slate-800 sm:text-base" x-text="question.prompt"></p>

                            <template x-if="question.image_url">
                                <div x-data="zoomableImage(() => question.image_url, () => question.image_caption)" class="mt-5 overflow-hidden rounded-xl border border-slate-200">
                                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 bg-slate-50 px-3 py-2">
                                        <div class="flex items-center gap-1">
                                            <button type="button" @click="zoomOut()" class="h-8 w-8 rounded-lg bg-white text-lg font-bold text-slate-600 shadow-sm">−</button>
                                            <span class="w-12 text-center text-xs font-bold tabular-nums text-slate-700" x-text="scale + 'x'"></span>
                                            <button type="button" @click="zoomIn()" class="h-8 w-8 rounded-lg bg-white text-lg font-bold text-slate-600 shadow-sm">+</button>
                                            <button type="button" @click="reset()" class="ml-1 rounded-lg bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-600 shadow-sm">Reset</button>
                                        </div>
                                        <button type="button" @click="lightbox = true" class="rounded-lg bg-white px-2.5 py-1.5 text-xs font-bold text-emerald-700 shadow-sm">Perbesar</button>
                                    </div>

                                    <div class="relative max-h-96 select-none overflow-hidden bg-slate-50"
                                        :data-pan="canPan ? 'true' : 'false'"
                                        :class="canPan ? 'cursor-grab touch-none active:cursor-grabbing' : 'cursor-default'"
                                        @mousedown="startDrag($event)" @mousemove="drag($event)" @mouseup="endDrag()" @mouseleave="endDrag()"
                                        @touchstart.passive="startDrag($event)" @touchmove.prevent="drag($event)" @touchend="endDrag()">
                                        <img :src="src" :alt="caption || 'Gambar soal'" draggable="false" class="mx-auto max-h-96 w-auto origin-center object-contain" :style="{ transform: transform }">
                                    </div>

                                    <p x-show="caption" x-text="caption" class="border-t border-slate-100 px-3 py-2 text-xs italic text-slate-500"></p>

                                    <div x-show="lightbox" x-cloak class="fixed inset-0 z-50 flex flex-col items-center justify-center bg-black/85 p-4" @click.self="lightbox = false">
                                        <img :src="src" :alt="caption || 'Gambar soal'" class="max-h-[80vh] w-auto object-contain">
                                        <p x-show="caption" x-text="caption" class="mt-3 text-center text-sm text-slate-200"></p>
                                        <button type="button" @click="lightbox = false" class="mt-4 rounded-lg bg-white px-4 py-2 text-sm font-bold text-slate-800">Tutup</button>
                                    </div>
                                </div>
                            </template>

                            <div class="mt-5 space-y-2.5">
                                <template x-for="([key, text], optionIndex) in Object.entries(question.options)" :key="key">
                                    <label :class="answers[question.id] === key ? 'border-emerald-500 bg-emerald-50' : 'border-slate-200 bg-white hover:border-emerald-200'" class="flex cursor-pointer items-start gap-3 rounded-xl border p-3 transition sm:p-4">
                                        <input type="radio" :name="'answer-' + question.id" :value="key" :checked="answers[question.id] === key" @change="choose(key)" class="mt-0.5 h-4 w-4 shrink-0 accent-emerald-700">
                                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-xs font-bold text-slate-600" x-text="key"></span>
                                        <span class="text-sm leading-relaxed text-slate-800" x-text="text"></span>
                                    </label>
                                </template>
                            </div>

                            <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-4">
                                <button type="button" @click="toggleFlag()" :class="flagged.includes(question.id) ? 'border-amber-400 bg-amber-50 text-amber-700' : 'border-slate-200 text-slate-600'" class="rounded-xl border px-3 py-2 text-xs font-bold transition">
                                    <span x-text="flagged.includes(question.id) ? 'Hapus Ragu-ragu' : 'Tandai Ragu-ragu'"></span>
                                </button>

                                <div class="flex gap-2">
                                    <button type="button" @click="goTo(current - 1)" :disabled="current === 0" class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-bold text-slate-600 transition hover:border-slate-400 disabled:cursor-not-allowed disabled:opacity-40">Sebelumnya</button>
                                    <button type="button" @click="goTo(current + 1)" :disabled="current === total - 1" class="rounded-xl bg-slate-900 px-3 py-2 text-xs font-bold text-white transition hover:bg-slate-800 disabled:cursor-not-allowed disabled:opacity-40">Berikutnya</button>
                                </div>
                            </div>
                        </article>
                    </template>
                </div>

                <div class="mt-5 flex justify-end">
                    <button type="button" @click="showConfirm = true" class="rounded-xl bg-emerald-700 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-emerald-800">Kumpulkan</button>
                </div>
            </div>
        </div>

        <div x-show="showConfirm" x-cloak class="fixed inset-0 z-40 flex items-center justify-center bg-slate-900/60 p-4" @click.self="showConfirm = false">
            <div class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl">
                <h2 class="text-lg font-bold text-slate-900">Kumpulkan Jawaban?</h2>
                <p class="mt-2 text-sm text-slate-600">
                    Sudah <span class="font-bold text-emerald-700" x-text="Object.keys(answers).length"></span> dari
                    <span class="font-bold text-slate-900" x-text="total"></span> soal terjawab. Pastikan semua jawaban sudah sesuai sebelum dikumpulkan.
                </p>
                <div class="mt-5 flex justify-end gap-2">
                    <button type="button" @click="showConfirm = false" class="rounded-xl border border-slate-200 px-4 py-2 text-sm font-bold text-slate-600 transition hover:bg-slate-50">Batal</button>
                    <button type="button" @click="submit()" class="rounded-xl bg-emerald-700 px-4 py-2 text-sm font-bold text-white transition hover:bg-emerald-800">Ya, Kumpulkan</button>
                </div>
            </div>
        </div>
    </section>
@endsection
