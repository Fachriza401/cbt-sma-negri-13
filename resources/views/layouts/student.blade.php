<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') | SMAN 13 Medan CBT</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/sman13-crest.jpeg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-white text-slate-800">
    <header class="border-b border-slate-200 bg-white">
        <div class="mx-auto flex w-full max-w-5xl flex-wrap items-center justify-between gap-3 px-4 py-3">
            <a href="{{ route('student.dashboard') }}" class="flex min-h-11 items-center gap-3" aria-label="Portal siswa SMAN 13 Medan">
                <img src="{{ asset('images/sman13-crest.jpeg') }}" alt="Logo SMAN 13 Medan" width="309" height="300" class="h-10 w-10 shrink-0 rounded-full border border-slate-200 bg-white object-contain p-0.5" onerror="this.onerror=null;this.src='{{ asset('images/school-1.svg') }}';">
                <span class="text-sm font-bold text-slate-900">SMAN 13 Medan CBT</span>
            </a>
            <div class="flex flex-wrap items-center gap-3">
                @yield('header-action')
            </div>
        </div>
    </header>
    <main class="mx-auto w-full max-w-5xl flex-1 px-4 py-6">
        @if (app()->environment('demo'))
            <div role="status" class="mb-4 rounded-md border border-sky-300 bg-sky-50 px-4 py-3 text-sm font-semibold text-sky-900">MODE DEMO: data latihan, bukan data sekolah.</div>
        @endif
        @if (session('success'))
            <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
    <footer class="border-t border-slate-200 bg-slate-50">
        <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-2 px-4 py-4 text-xs text-slate-600">
            <span>&copy; {{ now()->year }} SMA Negeri 13 Medan</span>
        </div>
    </footer>
    @stack('scripts')
</body>
</html>
