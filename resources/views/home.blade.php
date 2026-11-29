<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $schoolName }} | Portal CBT</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/sman13-crest.jpeg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="home-background min-h-screen text-slate-800">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="SMAN 13 Medan, halaman utama">
                <img src="{{ asset('images/sman13-crest.jpeg') }}" alt="Logo SMAN 13 Medan" width="309" height="300" class="h-12 w-12 shrink-0 rounded-full border border-slate-200 bg-white object-contain p-0.5" onerror="this.onerror=null;this.src='{{ asset('images/school-1.svg') }}';">
                <span>
                    <span class="block text-sm font-bold tracking-wide text-slate-900">SMA NEGERI 13 MEDAN</span>
                    <span class="mt-0.5 block text-xs text-slate-500">Portal Ujian Berbasis Komputer</span>
                </span>
            </a>
            <div class="flex items-center justify-end">
                <img src="{{ asset('images/kemendikdasmen-wordmark.png') }}" alt="Kemendikdasmen, Tut Wuri Handayani" width="474" height="96" class="h-auto w-36 object-contain sm:w-48" onerror="this.onerror=null;this.src='{{ asset('images/kemendikdasmen.png') }}';">
            </div>
        </div>
    </header>

    <main>
        <section class="border-b border-sky-100 bg-white/70">
            <div class="mx-auto grid max-w-6xl gap-8 px-4 py-12 sm:py-16 md:grid-cols-[1fr_auto] md:items-center">
                <div>
                    <p class="text-sm font-semibold text-sky-700">Portal resmi ujian sekolah</p>
                    <h1 class="mt-3 max-w-2xl text-3xl font-bold tracking-tight text-slate-950 sm:text-5xl">{{ $schoolName }}</h1>
                    <p class="mt-4 max-w-xl text-base leading-7 text-slate-600">{{ $subtitle }}</p>
                </div>
                <a href="{{ route('student.login') }}" class="inline-flex min-h-12 items-center justify-center rounded-lg bg-sky-800 px-6 py-3 text-sm font-semibold text-white transition hover:bg-sky-900 focus:outline focus:outline-2 focus:outline-offset-2 focus:outline-sky-800">
                    Masuk ke Portal
                </a>
            </div>
        </section>

        @if ($portalLocked)
            <div class="mx-auto w-full max-w-6xl px-4 pt-6">
                <div class="rounded-lg border border-amber-300 bg-amber-50 px-4 py-3 text-amber-900" role="status">
                    <p class="font-semibold">Portal sedang dikunci</p>
                    <p class="mt-1 text-sm">{{ $lockMessage }}</p>
                </div>
            </div>
        @endif

        <section class="mx-auto w-full max-w-6xl px-4 py-12">
            <div class="grid gap-6 rounded-xl border border-sky-100 bg-white p-5 sm:p-7 md:grid-cols-[1fr_auto] md:items-center">
                <div>
                    <p class="text-sm font-semibold text-sky-800">Satu halaman masuk</p>
                    <h2 class="mt-1 text-2xl font-bold text-slate-950">Portal untuk siswa, guru, dan admin</h2>
                    <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-700">
                        Masuk dengan NISN, Username, atau NIP. Sistem akan mengarahkan Anda sesuai akun. Pembuatan akun siswa dan guru dikelola melalui panel Admin sekolah.
                    </p>
                </div>
                <a href="{{ route('student.login') }}" class="inline-flex min-h-11 items-center justify-center rounded-md border border-sky-800 px-4 text-sm font-semibold text-sky-900 transition hover:bg-sky-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-800">
                    Buka formulir masuk
                </a>
            </div>
        </section>

        <section class="mx-auto w-full max-w-6xl px-4 pb-12">
            <div class="mb-5">
                <p class="text-sm font-semibold text-sky-700">Dokumentasi sekolah</p>
                <h2 class="mt-1 text-2xl font-bold text-slate-950">Kegiatan SMAN 13 Medan</h2>
            </div>
            @if (count($slides) > 0)
                <div x-data="slideshow({{ count($slides) }})" class="overflow-hidden rounded-lg border border-slate-200 bg-white">
                    <div class="relative">
                        @foreach ($slides as $slide)
                            <figure class="relative" :class="index === {{ $loop->index }} ? 'block' : 'hidden'">
                                <img src="{{ $slide['image'] }}" alt="{{ $slide['title'] }}" width="1200" height="720" fetchpriority="{{ $loop->first ? 'high' : 'auto' }}" class="h-64 w-full bg-sky-50 object-cover sm:h-96" onerror="this.onerror=null;this.src='{{ asset('images/school-1.svg') }}';">
                                <figcaption class="border-t border-slate-200 px-4 py-3 sm:px-5">
                                    <h3 class="font-semibold text-slate-900">{{ $slide['title'] }}</h3>
                                    <p class="mt-1 text-sm text-slate-600">{{ $slide['caption'] }}</p>
                                </figcaption>
                            </figure>
                        @endforeach
                        @if (count($slides) > 1)
                            <button type="button" @click="index = (index - 1 + {{ count($slides) }}) % {{ count($slides) }}" aria-label="Foto sebelumnya" class="absolute left-3 top-1/2 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-800 transition hover:bg-sky-50">
                                <span aria-hidden="true">←</span>
                            </button>
                            <button type="button" @click="index = (index + 1) % {{ count($slides) }}" aria-label="Foto berikutnya" class="absolute right-3 top-1/2 flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-800 transition hover:bg-sky-50">
                                <span aria-hidden="true">→</span>
                            </button>
                        @endif
                    </div>
                    @if (count($slides) > 1)
                        <div class="flex flex-wrap items-center justify-center gap-1 border-t border-slate-100 px-4 py-2">
                            @foreach ($slides as $slide)
                                <button type="button" @click="go({{ $loop->index }})" aria-label="Tampilkan foto {{ $loop->iteration }}" :aria-current="index === {{ $loop->index }} ? 'true' : 'false'" class="flex h-11 w-11 items-center justify-center rounded-full hover:bg-sky-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-sky-600">
                                    <span :class="index === {{ $loop->index }} ? 'w-6 bg-sky-700' : 'w-2 bg-slate-300'" class="h-2 rounded-full transition-all"></span>
                                </button>
                            @endforeach
                            <button type="button" @click="togglePause()" :aria-pressed="paused" x-text="paused ? 'Lanjutkan foto' : 'Jeda foto'" class="min-h-11 rounded-md px-3 text-xs font-semibold text-slate-700 underline decoration-slate-300 underline-offset-4 hover:text-sky-700 focus-visible:outline focus-visible:outline-2 focus-visible:outline-sky-600"></button>
                        </div>
                    @endif
                </div>
            @else
                <div class="rounded-lg border border-slate-200 bg-slate-50 px-5 py-10 text-center text-sm text-slate-600">Belum ada foto kegiatan sekolah untuk ditampilkan.</div>
            @endif
        </section>

        <section class="mx-auto w-full max-w-6xl px-4 pb-14">
            <div class="mb-4">
                <p class="text-sm font-semibold text-sky-700">Jadwal ujian</p>
                <h2 class="mt-1 text-2xl font-bold text-slate-950">{{ $today->locale('id')->translatedFormat('l, d F Y') }}</h2>
            </div>
            @if ($exams->isEmpty())
                <div class="rounded-lg border border-slate-200 bg-slate-50 px-5 py-8 text-sm text-slate-600">Belum ada ujian yang dijadwalkan hari ini.</div>
            @else
                <div class="overflow-x-auto rounded-lg border border-slate-200 bg-white">
                    <table class="w-full min-w-[720px] text-left text-sm">
                        <thead class="bg-sky-50 text-xs uppercase tracking-wide text-slate-600">
                            <tr>
                                <th scope="col" class="px-4 py-3 font-semibold">No</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Ujian</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Mata pelajaran</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Kelas</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Durasi</th>
                                <th scope="col" class="px-4 py-3 font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($exams as $exam)
                                <tr>
                                    <td class="px-4 py-3 text-slate-500">{{ $exam->schedule_order }}</td>
                                    <td class="px-4 py-3 font-semibold text-slate-900">{{ $exam->title }}</td>
                                    <td class="px-4 py-3">{{ $exam->subject }}</td>
                                    <td class="px-4 py-3">{{ is_array($exam->target_classes) && count($exam->target_classes) > 0 ? implode(', ', $exam->target_classes) : 'Semua kelas' }}</td>
                                    <td class="px-4 py-3">{{ $exam->duration_minutes }} menit</td>
                                    <td class="px-4 py-3">{{ $exam->status?->label() ?? 'Tidak tersedia' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </main>

    <footer class="border-t border-slate-200 bg-slate-50">
        <div class="mx-auto flex max-w-6xl flex-col gap-1 px-4 py-6 text-xs text-slate-600 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ now()->year }} {{ $schoolName }}. Seluruh hak dilindungi.</p>
            <nav aria-label="Panduan ujian" class="flex flex-wrap gap-4">
                <a href="{{ route('guides.student') }}" class="min-h-11 content-center font-semibold text-sky-800 hover:underline">Langkah ujian siswa</a>
                <a href="{{ route('guides.teacher') }}" class="min-h-11 content-center font-semibold text-sky-800 hover:underline">Langkah portal guru</a>
            </nav>
        </div>
    </footer>
</body>
</html>
