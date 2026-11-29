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
<body class="relative min-h-screen bg-white text-slate-800 @yield('body-class')">
    @hasSection('background')
        @yield('background')
    @endif
    <header class="relative z-10 border-b border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-3">
            <a href="{{ route('home') }}" aria-label="SMA Negeri 13 Medan, kembali ke beranda" class="flex min-h-11 items-center gap-3 rounded-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-sky-600">
                <img src="{{ asset('images/sman13-crest.jpeg') }}" alt="Logo SMA Negeri 13 Medan" width="309" height="300" class="h-10 w-10 shrink-0 rounded-full border border-slate-200 bg-white object-contain p-0.5">
                <span>
                    <span class="block text-sm font-bold tracking-wide text-slate-900">SMA NEGERI 13 MEDAN</span>
                    @hasSection('brand-caption')
                        <span class="mt-0.5 block text-xs font-medium text-slate-600">@yield('brand-caption')</span>
                    @endif
                </span>
            </a>
            @hasSection('header-action')
            <div class="flex w-full flex-wrap items-center justify-end gap-2 sm:w-auto sm:gap-3">
                @yield('header-action')
            </div>
            @endif
        </div>
    </header>
    @if (app()->environment('demo'))
        <div role="status" class="mx-auto mt-4 w-[calc(100%-2rem)] max-w-6xl rounded-md border border-sky-300 bg-sky-50 px-4 py-3 text-sm font-semibold text-sky-900">MODE DEMO: data latihan, bukan data sekolah.</div>
    @endif

    <main class="relative z-10 mx-auto w-full px-4 @yield('main-class', 'flex min-h-[calc(100vh-116px)] max-w-md items-center py-8')">
        @if (session('success'))
            <div class="mb-4 rounded-lg border border-sky-200 bg-sky-50 px-4 py-3 text-sm text-sky-900 @yield('feedback-class')">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 @yield('feedback-class')">{{ session('error') }}</div>
        @endif
        @yield('content')
    </main>
    @hasSection('footer')
        @yield('footer')
    @else
        <footer class="relative z-10 border-t border-slate-200 bg-white/95">
            <div class="mx-auto max-w-6xl px-4 py-4 text-center text-xs text-slate-600">
                &copy; {{ now()->year }} SMA NEGERI 13 MEDAN
            </div>
        </footer>
    @endif
    @stack('scripts')
</body>
</html>
