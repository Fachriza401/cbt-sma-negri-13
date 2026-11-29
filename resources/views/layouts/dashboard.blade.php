<?php

use Illuminate\Support\Facades\Auth;

$portal = request()->is('admin*') ? 'admin' : 'teacher';
$user = $portal === 'admin' ? Auth::guard('admin')->user() : Auth::guard('teacher')->user();
$navGroups = $portal === 'admin' ? [
    ['label' => null, 'items' => [
        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'icon' => 'home'],
    ]],
    ['label' => 'DATA', 'items' => [
        ['label' => 'Data Master', 'icon' => 'database', 'active' => 'admin.settings.*|admin.teachers.*|admin.subjects.*|admin.classes.*|admin.students.*', 'children' => [
            ['label' => 'Profil & Pengaturan', 'route' => 'admin.settings.index', 'active' => 'admin.settings.*', 'icon' => 'settings'],
            ['label' => 'Data Guru', 'route' => 'admin.teachers.index', 'active' => 'admin.teachers.*', 'icon' => 'teachers'],
            ['label' => 'Mata Pelajaran', 'route' => 'admin.subjects.index', 'active' => 'admin.subjects.*', 'icon' => 'subjects'],
            ['label' => 'Data Kelas', 'route' => 'admin.classes.index', 'active' => 'admin.classes.*', 'icon' => 'classes'],
            ['label' => 'Data Siswa', 'route' => 'admin.students.index', 'active' => 'admin.students.*', 'icon' => 'students'],
            ['label' => 'Atur Kartu Ujian', 'route' => 'admin.students.cards', 'active' => 'admin.students.cards', 'icon' => 'printer'],
        ]],
    ]],
    ['label' => 'UJIAN', 'items' => [
        ['label' => 'Jenis Ujian', 'route' => 'admin.exams.index', 'active' => 'admin.exams.*', 'icon' => 'exams'],
        ['label' => 'Data Soal', 'route' => 'admin.questions.index', 'active' => 'admin.questions.index', 'icon' => 'subjects'],
        ['label' => 'Teks Soal', 'route' => 'admin.questions.text', 'active' => 'admin.questions.text', 'icon' => 'draft'],
        ['label' => 'Daftar Ujian', 'route' => 'admin.sessions.index', 'active' => 'admin.sessions.*', 'icon' => 'sessions'],
        ['label' => 'Hasil Ujian', 'route' => 'admin.recap.index', 'active' => 'admin.recap.*', 'icon' => 'recap'],
    ]],
] : [
    ['label' => null, 'items' => [
        ['label' => 'Home', 'route' => 'teacher.dashboard', 'active' => 'teacher.dashboard', 'icon' => 'home'],
    ]],
    ['label' => 'UJIAN', 'items' => [
        ['label' => 'Jenis Ujian', 'route' => 'teacher.exams.index', 'active' => 'teacher.exams.*', 'icon' => 'exams'],
        ['label' => 'Data Soal', 'route' => 'teacher.questions.bank', 'active' => 'teacher.questions.bank', 'icon' => 'subjects'],
        ['label' => 'Teks Soal', 'route' => 'teacher.questions.text', 'active' => 'teacher.questions.text', 'icon' => 'draft'],
        ['label' => 'Daftar Ujian', 'route' => 'teacher.proctor.overview', 'active' => 'teacher.proctor.*', 'icon' => 'sessions'],
        ['label' => 'Hasil Ujian', 'route' => 'teacher.recap.index', 'active' => 'teacher.recap.*', 'icon' => 'recap'],
    ]],
    ['label' => 'TUGAS', 'items' => [
        ['label' => 'Wali Kelas', 'route' => 'teacher.homeroom.index', 'active' => 'teacher.homeroom.*', 'icon' => 'students'],
    ]],
];
$logoutRoute = $portal === 'admin' ? 'admin.logout' : 'teacher.logout';
$roleLabel = $portal === 'admin' ? 'Admin Utama' : 'Guru / Pengawas';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | SMAN 13 Medan CBT</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/sman13-crest.jpeg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="dashboard-background min-h-screen text-slate-800 antialiased">
<div class="flex min-h-screen" x-data="adminShell()" data-card-print-url="{{ route('admin.students.cards.popup') }}" @keydown.escape.window="drawer = false; printOpen = false">
    <aside class="admin-sidebar hidden shrink-0 border-r border-slate-200 bg-white text-slate-800 lg:block" :class="sidebarCollapsed ? 'w-20' : 'w-64'">
        <div class="admin-sidebar-scroll sticky top-0 h-screen overflow-y-auto p-4">
            <div class="mb-3 flex items-center gap-3 rounded-lg border border-sky-100 bg-sky-50 p-3" :class="sidebarCollapsed ? 'justify-center px-1' : ''">
                <img src="{{ asset('images/sman13-crest.jpeg') }}" alt="Logo SMAN 13 Medan" width="309" height="300" class="h-10 w-10 shrink-0 rounded-full border border-sky-100 bg-white object-contain p-0.5" onerror="this.onerror=null;this.src='{{ asset('images/school-1.svg') }}';">
                <div x-show="!sidebarCollapsed" x-cloak class="min-w-0">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-600">SMA Negeri 13 Medan</p>
                    <p class="mt-1 text-sm font-bold text-slate-900">{{ $portal === 'admin' ? 'Portal Admin' : 'Portal Guru' }}</p>
                </div>
            </div>
            <button type="button" @click="toggleSidebar()" :aria-expanded="(!sidebarCollapsed).toString()" :aria-label="sidebarCollapsed ? 'Lebarkan menu samping' : 'Ciutkan menu samping'" :title="sidebarCollapsed ? 'Lebarkan menu samping' : 'Ciutkan menu samping'" class="mb-4 hidden min-h-11 w-full items-center justify-center rounded-md border border-sky-200 text-sm font-semibold text-slate-700 hover:bg-sky-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-sky-600 lg:flex">
                <span aria-hidden="true" x-text="sidebarCollapsed ? '›' : '‹'"></span>
            </button>
            <nav aria-label="Navigasi utama" class="space-y-4">
                @foreach ($navGroups as $group)
                    @if ($group['label'])
                        <p x-show="!sidebarCollapsed" x-cloak class="px-3 pt-1 text-[11px] font-bold tracking-wider text-sky-800">{{ $group['label'] }}</p>
                    @endif
                    <div class="space-y-1">
                        @foreach ($group['items'] as $item)
                            @if (isset($item['children']))
                                <details @if (collect($item['children'])->contains(fn ($child) => request()->routeIs($child['active']))) open @endif class="group">
                                    <summary aria-label="{{ $item['label'] }}" title="{{ $item['label'] }}" @class(['flex min-h-11 cursor-pointer list-none items-center gap-2 rounded-md border px-3 text-sm font-semibold transition-colors marker:hidden', 'border-sky-200 bg-sky-50 text-sky-900' => collect($item['children'])->contains(fn ($child) => request()->routeIs($child['active'])), 'border-transparent text-slate-700 hover:border-sky-100 hover:bg-sky-50' => ! collect($item['children'])->contains(fn ($child) => request()->routeIs($child['active']))]) :class="sidebarCollapsed ? 'justify-center px-2' : ''">
                                        <span class="[&>svg]:h-5 [&>svg]:w-5" aria-hidden="true"><x-icon name="{{ $item['icon'] }}" /></span>
                                        <span x-show="!sidebarCollapsed" x-cloak class="flex-1">{{ $item['label'] }}</span>
                                        <span x-show="!sidebarCollapsed" x-cloak aria-hidden="true" class="text-slate-400">⌄</span>
                                    </summary>
                                    <div class="ml-3 mt-1 space-y-1 border-l border-slate-200 pl-2">
                                        @foreach ($item['children'] as $child)
                                            <a href="{{ route($child['route']) }}" aria-label="{{ $child['label'] }}" title="{{ $child['label'] }}" @if (request()->routeIs($child['active'])) aria-current="page" @endif @class(['flex min-h-11 items-center gap-2 rounded-md border px-3 text-sm font-medium transition-colors', 'border-sky-200 bg-sky-50 text-sky-900' => request()->routeIs($child['active']), 'border-transparent text-slate-700 hover:border-sky-100 hover:bg-sky-50' => ! request()->routeIs($child['active'])]) :class="sidebarCollapsed ? 'justify-center px-2' : ''">
                                                <span class="[&>svg]:h-5 [&>svg]:w-5" aria-hidden="true"><x-icon name="{{ $child['icon'] }}" /></span>
                                                <span x-show="!sidebarCollapsed" x-cloak>{{ $child['label'] }}</span>
                                            </a>
                                        @endforeach
                                    </div>
                                </details>
                            @else
                                <a href="{{ route($item['route']) }}" aria-label="{{ $item['label'] }}" title="{{ $item['label'] }}" @if (request()->routeIs($item['active'])) aria-current="page" @endif @class(['flex min-h-11 items-center gap-2 rounded-md border px-3 text-sm font-medium transition-colors', 'border-sky-200 bg-sky-50 text-sky-900' => request()->routeIs($item['active']), 'border-transparent text-slate-700 hover:border-sky-100 hover:bg-sky-50' => ! request()->routeIs($item['active'])]) :class="sidebarCollapsed ? 'justify-center px-2' : ''">
                                    <span class="[&>svg]:h-5 [&>svg]:w-5" aria-hidden="true"><x-icon name="{{ $item['icon'] }}" /></span>
                                    <span x-show="!sidebarCollapsed" x-cloak>{{ $item['label'] }}</span>
                                </a>
                            @endif
                        @endforeach
                    </div>
                @endforeach
            </nav>
        </div>
    </aside>

    <main class="admin-dashboard-main min-w-0 flex-1">
        <header class="sticky top-0 z-20 flex flex-wrap items-center justify-between gap-y-2 border-b border-slate-200 bg-white/95 px-4 py-3 backdrop-blur">
            <div class="flex items-center gap-3">
                <button type="button" aria-label="Buka navigasi" class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-md border border-sky-200 text-sky-800 hover:bg-sky-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-sky-600 lg:hidden" @click="drawer = true" :aria-expanded="drawer.toString()" aria-controls="mobile-navigation">
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="h-5 w-5" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16" /></svg>
                </button>
                <div class="flex items-center gap-2">
                    <img src="{{ asset('images/sman13-crest.jpeg') }}" alt="Logo SMAN 13 Medan" width="309" height="300" class="h-9 w-9 shrink-0 rounded-full border border-sky-100 bg-white object-contain p-0.5 lg:hidden" onerror="this.onerror=null;this.src='{{ asset('images/school-1.svg') }}';">
                    <div class="min-w-0">
                        <p class="text-xs font-medium uppercase tracking-wide text-sky-800">SMA Negeri 13 Medan CBT</p>
                        <h1 class="text-lg font-bold text-slate-900">@yield('title', 'Dashboard')</h1>
                    </div>
                </div>
            </div>
            @hasSection('header-action')
                <div class="order-3 w-full lg:order-none lg:w-auto">
                    @yield('header-action')
                </div>
            @endif
            <div class="relative" x-data="{ accountOpen: false }" @keydown.escape.window="accountOpen = false" @click.outside="accountOpen = false">
                <button type="button" @click="accountOpen = !accountOpen" :aria-expanded="accountOpen.toString()" aria-haspopup="menu" aria-controls="account-menu" class="inline-flex min-h-11 items-center gap-2 rounded-md border border-slate-200 bg-white px-2 pr-2.5 text-sm font-semibold text-slate-800 transition hover:bg-slate-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-sky-600">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-sky-50 text-sky-800"><x-icon name="user" class="h-4 w-4" /></span>
                    <span class="hidden max-w-40 truncate sm:block">{{ $portal === 'admin' ? $roleLabel : ($user?->name ?? $roleLabel) }}</span>
                    <span class="inline-flex transition-transform text-slate-500" x-bind:class="accountOpen ? 'rotate-180' : ''"><x-icon name="chevron-down" class="h-4 w-4" /></span>
                </button>
                <div id="account-menu" role="menu" x-show="accountOpen" x-cloak x-transition:enter="transition duration-150 ease-out" x-transition:enter-start="opacity-0 -translate-y-1" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition duration-100 ease-in" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-1" class="absolute right-0 z-30 mt-2 w-64 rounded-lg border border-slate-200 bg-white p-2 shadow-lg">
                    <div class="border-b border-slate-100 px-2 pb-3 pt-1">
                        <p class="truncate text-sm font-bold text-slate-900">{{ $user?->name ?? $roleLabel }}</p>
                        @if ($user?->email)
                            <p class="mt-0.5 truncate text-xs text-slate-500">{{ $user->email }}</p>
                        @endif
                        @if (strcasecmp((string) $user?->name, $roleLabel) !== 0)
                            <p class="mt-0.5 text-xs font-semibold text-sky-800">{{ $roleLabel }}</p>
                        @endif
                    </div>
                    @if ($portal === 'admin')
                        <a href="{{ route('admin.settings.index') }}" role="menuitem" class="mt-1 flex min-h-11 items-center gap-2 rounded-md px-2 text-sm font-medium text-slate-700 hover:bg-slate-50"><x-icon name="settings" /> Pengaturan</a>
                    @endif
                    <form method="POST" action="{{ route($logoutRoute) }}" class="mt-1 border-t border-slate-100 pt-1">
                        @csrf
                        <button type="submit" role="menuitem" class="flex min-h-11 w-full items-center gap-2 rounded-md px-2 text-sm font-semibold text-rose-700 hover:bg-rose-50"><x-icon name="logout" /> Keluar</button>
                    </form>
                </div>
            </div>
        </header>

        <div class="mx-auto max-w-7xl space-y-4 p-4 sm:p-5 lg:p-6">
            @if (app()->environment('demo'))
                <div role="status" class="rounded-md border border-sky-300 bg-sky-50 px-4 py-3 text-sm font-semibold text-sky-900">MODE DEMO: data latihan, bukan data sekolah.</div>
            @endif
            @if (session('success'))
                <div class="rounded-lg border border-sky-200 bg-sky-50 px-4 py-3 text-sm font-medium text-sky-900">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-800">{{ session('error') }}</div>
            @endif
            @yield('content')
        </div>
    </main>

    <div class="fixed inset-0 z-40 lg:hidden" x-show="drawer" x-transition:enter="transition-opacity duration-200 ease-out motion-reduce:transition-none" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-opacity duration-200 ease-in motion-reduce:transition-none" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" style="display:none">
        <button type="button" class="absolute inset-0 h-full w-full cursor-pointer bg-slate-900/40" @click="drawer = false" aria-label="Tutup menu"></button>
        <aside id="mobile-navigation" x-show="drawer" class="admin-sidebar-scroll absolute left-0 top-0 h-full w-[min(18rem,88vw)] overflow-y-auto border-r border-sky-100 bg-white p-4 shadow-lg" x-transition:enter="transition transform duration-200 motion-reduce:transition-none" x-transition:enter-end="translate-x-0" x-transition:enter-start="-translate-x-full" x-transition:leave="transition transform duration-200 motion-reduce:transition-none" x-transition:leave-end="-translate-x-full" style="display:none" aria-label="Navigasi utama">
            <div class="mb-4 flex items-center gap-2">
                <div class="flex items-center gap-2">
                    <img src="{{ asset('images/sman13-crest.jpeg') }}" alt="Logo SMAN 13 Medan" width="309" height="300" class="h-9 w-9 rounded-full border border-sky-100 object-contain p-0.5" onerror="this.onerror=null;this.src='{{ asset('images/school-1.svg') }}';">
                    <p class="font-bold text-slate-900">Menu {{ $portal === 'admin' ? 'Admin' : 'Guru' }}</p>
                </div>
            </div>
            <nav aria-label="Navigasi utama" class="space-y-4">
                @foreach ($navGroups as $group)
                    @if ($group['label'])
                        <p class="px-3 pt-1 text-[11px] font-bold tracking-wider text-slate-500">{{ $group['label'] }}</p>
                    @endif
                    <div class="space-y-1">
                        @foreach ($group['items'] as $item)
                            @if (isset($item['children']))
                                <details @if (collect($item['children'])->contains(fn ($child) => request()->routeIs($child['active']))) open @endif class="group">
                                    <summary @class(['flex min-h-11 cursor-pointer list-none items-center gap-2 rounded-md border px-3 text-sm font-semibold marker:hidden', 'border-sky-200 bg-sky-50 text-sky-900' => collect($item['children'])->contains(fn ($child) => request()->routeIs($child['active'])), 'border-transparent text-slate-700 hover:border-sky-100 hover:bg-sky-50' => ! collect($item['children'])->contains(fn ($child) => request()->routeIs($child['active']))])>
                                        <span class="[&>svg]:h-5 [&>svg]:w-5" aria-hidden="true"><x-icon name="{{ $item['icon'] }}" /></span>
                                        <span class="flex-1">{{ $item['label'] }}</span>
                                        <span aria-hidden="true" class="text-slate-500">⌄</span>
                                    </summary>
                                    <div class="ml-3 mt-1 space-y-1 border-l border-slate-200 pl-2">
                                        @foreach ($item['children'] as $child)
                                            <a href="{{ route($child['route']) }}" @if (request()->routeIs($child['active'])) aria-current="page" @endif @class(['flex min-h-11 items-center gap-2 rounded-md border px-3 text-sm font-medium transition-colors', 'border-sky-200 bg-sky-50 text-sky-900' => request()->routeIs($child['active']), 'border-transparent text-slate-700 hover:border-sky-100 hover:bg-sky-50' => ! request()->routeIs($child['active'])]) @click="drawer = false">
                                                <span class="[&>svg]:h-5 [&>svg]:w-5" aria-hidden="true"><x-icon name="{{ $child['icon'] }}" /></span>
                                                <span>{{ $child['label'] }}</span>
                                            </a>
                                        @endforeach
                                    </div>
                                </details>
                            @else
                                <a href="{{ route($item['route']) }}" @if (request()->routeIs($item['active'])) aria-current="page" @endif @class(['flex min-h-11 items-center gap-2 rounded-md border px-3 text-sm font-medium transition-colors', 'border-sky-200 bg-sky-50 text-sky-900' => request()->routeIs($item['active']), 'border-transparent text-slate-700 hover:border-sky-100 hover:bg-sky-50' => ! request()->routeIs($item['active'])]) @click="drawer = false">
                                    <span class="[&>svg]:h-5 [&>svg]:w-5" aria-hidden="true"><x-icon name="{{ $item['icon'] }}" /></span>
                                    <span>{{ $item['label'] }}</span>
                                </a>
                            @endif
                        @endforeach
                    </div>
                @endforeach
            </nav>
        </aside>
    </div>

    <div class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-6" x-show="printOpen" style="display:none" x-cloak>
        <button type="button" class="absolute inset-0 h-full w-full cursor-default bg-slate-900/50" @click="printOpen = false" aria-label="Tutup cetak kartu"></button>
        <section role="dialog" aria-modal="true" aria-labelledby="card-print-title" class="relative flex h-[min(88vh,60rem)] w-full max-w-5xl flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xl">
            <header class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-200 px-4 py-3">
                <div>
                    <h2 id="card-print-title" class="font-bold text-slate-900">Cetak Kartu Login Siswa</h2>
                    <p class="text-xs text-slate-500">Atur filter di dalam pratinjau, lalu tekan Cetak.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <button type="button" @click="printCards()" class="inline-flex min-h-11 items-center gap-2 rounded-lg bg-sky-700 px-4 text-sm font-semibold text-white hover:bg-sky-800"><x-icon name="printer" /> Cetak</button>
                    <button type="button" @click="printOpen = false" class="min-h-11 rounded-lg border border-slate-300 px-4 text-sm font-semibold text-slate-700 hover:bg-slate-50">Tutup</button>
                </div>
            </header>
            <iframe x-ref="cardPrintFrame" :src="printSrc || 'about:blank'" title="Pratinjau kartu login siswa" class="min-h-0 w-full flex-1 border-0 bg-white"></iframe>
        </section>
    </div>
</div>
@stack('scripts')
</body>
</html>
