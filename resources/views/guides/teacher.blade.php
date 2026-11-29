<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panduan Portal Guru | SMAN 13 Medan</title>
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
        <p class="text-sm font-semibold text-sky-800">Panduan guru dan pengawas</p>
        <h1 class="mt-1 text-2xl font-bold text-slate-950 sm:text-3xl">Langkah menggunakan portal</h1>
        <ol class="mt-6 space-y-4">
            <li class="rounded-lg border border-slate-200 bg-white p-4"><h2 class="font-semibold text-slate-900">Masuk ke portal guru</h2><p class="mt-1 text-sm leading-6 text-slate-700">Gunakan Username atau NIP serta kata sandi akun yang terdaftar.</p></li>
            <li class="rounded-lg border border-slate-200 bg-white p-4"><h2 class="font-semibold text-slate-900">Buka Paket &amp; Soal</h2><p class="mt-1 text-sm leading-6 text-slate-700">Buat paket ujian menggunakan mata pelajaran dan kelas yang sudah disiapkan Admin.</p></li>
            <li class="rounded-lg border border-slate-200 bg-white p-4"><h2 class="font-semibold text-slate-900">Lengkapi soal dan jadwal</h2><p class="mt-1 text-sm leading-6 text-slate-700">Tambahkan soal melalui form atau impor, periksa paket, kemudian atur status dan jadwal sesuai arahan sekolah.</p></li>
            <li class="rounded-lg border border-slate-200 bg-white p-4"><h2 class="font-semibold text-slate-900">Awasi sesi</h2><p class="mt-1 text-sm leading-6 text-slate-700">Gunakan menu Pengawasan untuk memantau sesi dan melakukan tindakan yang sesuai kewenangan akun.</p></li>
        </ol>
    </main>
</body>
</html>
