<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panduan Ujian Siswa | SMAN 13 Medan</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/sman13-crest.jpeg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="home-background min-h-screen text-slate-800">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-3xl items-center justify-between gap-3 px-4 py-3">
            <a href="{{ route('home') }}" class="flex min-h-11 items-center gap-3" aria-label="SMAN 13 Medan, halaman utama">
                <img src="{{ asset('images/sman13-crest.jpeg') }}" alt="Logo SMAN 13 Medan" width="309" height="300" class="h-10 w-10 rounded-full border border-slate-200 object-contain p-0.5" onerror="this.onerror=null;this.src='{{ asset('images/school-1.svg') }}';">
                <span class="font-bold text-slate-900">SMAN 13 Medan CBT</span>
            </a>
            <a href="{{ route('student.login') }}" class="inline-flex min-h-11 items-center rounded-md bg-sky-700 px-4 text-sm font-semibold text-white hover:bg-sky-800">Masuk ke Portal</a>
        </div>
    </header>
    <main class="mx-auto max-w-3xl px-4 py-8 sm:py-12">
        <p class="text-sm font-semibold text-sky-800">Panduan siswa</p>
        <h1 class="mt-1 text-2xl font-bold text-slate-950 sm:text-3xl">Langkah mengikuti ujian</h1>
        <ol class="mt-6 space-y-4">
            <li class="rounded-lg border border-slate-200 bg-white p-4"><h2 class="font-semibold text-slate-900">Masuk ke portal</h2><p class="mt-1 text-sm leading-6 text-slate-700">Gunakan Username atau NISN dan kata sandi yang diberikan sekolah.</p></li>
            <li class="rounded-lg border border-slate-200 bg-white p-4"><h2 class="font-semibold text-slate-900">Pilih paket ujian</h2><p class="mt-1 text-sm leading-6 text-slate-700">Pada dashboard siswa, pilih paket yang sesuai jadwal lalu tekan “Masuk Ujian”.</p></li>
            <li class="rounded-lg border border-slate-200 bg-white p-4"><h2 class="font-semibold text-slate-900">Masukkan token</h2><p class="mt-1 text-sm leading-6 text-slate-700">Periksa informasi paket, masukkan token dari pengawas, lalu pilih “Mulai Ujian”.</p></li>
            <li class="rounded-lg border border-slate-200 bg-white p-4"><h2 class="font-semibold text-slate-900">Kerjakan dan kumpulkan</h2><p class="mt-1 text-sm leading-6 text-slate-700">Jawab soal dan gunakan tombol kumpulkan pada ruang ujian saat selesai. Tetap di halaman ujian selama sesi berlangsung.</p></li>
        </ol>
    </main>
</body>
</html>
