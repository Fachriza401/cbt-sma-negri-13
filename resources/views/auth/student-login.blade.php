@extends('layouts.auth')

@section('title', 'Masuk Portal CBT')
@section('body-class', 'portal-login')
@section('brand-caption', 'SMAN 13 Medan CBT — Portal Terpadu')
@section('main-class', 'max-w-xl py-8 sm:py-10')

@section('content')
    <div class="w-full">
        <section aria-labelledby="portal-login-title" class="portal-login-form rounded-xl border border-slate-200 bg-white p-5 sm:p-7 lg:p-8">
            <header class="mb-6">
                <p class="text-sm font-bold text-blue-900">Satu formulir untuk seluruh akun</p>
                <h1 id="portal-login-title" class="mt-1 text-2xl font-bold tracking-tight text-slate-950">Masuk ke Portal CBT</h1>
                <p class="mt-2 max-w-xl text-sm leading-6 text-slate-600">Masukkan identitas dan kata sandi terdaftar. Portal akan membuka halaman sesuai peran akun Anda.</p>
            </header>

            @if ($errors->any())
                <div role="alert" aria-live="polite" class="mb-5 rounded-lg border border-rose-300 bg-rose-50 px-4 py-3 text-sm text-rose-900">
                    <p class="font-semibold">Periksa kembali data yang Anda masukkan.</p>
                    <ul class="mt-2 list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="portal-login-form" method="POST" action="{{ route('student.login.post') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="identity" class="block text-sm font-semibold text-slate-800">NISN / NIP / Username</label>
                    <div class="portal-login-input-wrap mt-2">
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="portal-login-input-icon">
                            <circle cx="12" cy="8" r="3.25" />
                            <path d="M5.5 19c.6-3.1 2.8-4.75 6.5-4.75s5.9 1.65 6.5 4.75" />
                        </svg>
                        <input
                            id="identity"
                            name="identity"
                            type="text"
                            value="{{ old('identity') }}"
                            placeholder="Masukkan NISN, NIP, atau Username"
                            autocomplete="username"
                            required
                            autofocus
                            @if ($errors->has('identity')) aria-invalid="true" aria-describedby="identity-error" @endif
                            class="portal-login-input w-full rounded-md border border-slate-300 bg-white py-3 pl-11 pr-3 text-base text-slate-950 transition placeholder:text-slate-500 @error('identity') border-rose-500 @enderror"
                        >
                    </div>
                    @error('identity')
                        <p id="identity-error" class="mt-1.5 text-sm text-rose-800">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-800">Kata sandi</label>
                    <div class="portal-login-input-wrap mt-2">
                        <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="portal-login-input-icon">
                            <rect x="5" y="10.5" width="14" height="9.5" rx="2" />
                            <path d="M8 10.5V7.5a4 4 0 0 1 8 0v3" />
                        </svg>
                        <input
                            id="password"
                            name="password"
                            type="password"
                            placeholder="Masukkan kata sandi"
                            autocomplete="current-password"
                            required
                            @if ($errors->has('password')) aria-invalid="true" aria-describedby="password-error" @endif
                            class="portal-login-input w-full rounded-md border border-slate-300 bg-white py-3 pl-11 pr-12 text-base text-slate-950 transition placeholder:text-slate-500 @error('password') border-rose-500 @enderror"
                        >
                        <button
                            id="toggle-password"
                            type="button"
                            aria-label="Tampilkan kata sandi"
                            aria-controls="password"
                            aria-pressed="false"
                            class="portal-login-password-toggle rounded-md text-slate-600 transition hover:bg-slate-100 hover:text-slate-950 focus-visible:outline-none"
                        >
                            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" class="portal-login-eye">
                                <path d="M2.5 12s3.25-6 9.5-6 9.5 6 9.5 6-3.25 6-9.5 6-9.5-6-9.5-6Z" />
                                <circle cx="12" cy="12" r="2.5" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p id="password-error" class="mt-1.5 text-sm text-rose-800">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-wrap items-center justify-between gap-x-4 gap-y-2 pt-1">
                    <label for="remember" class="flex min-h-11 items-center gap-2 text-sm font-medium text-slate-700">
                        <input id="remember" type="checkbox" name="remember" value="1" class="portal-login-remember" @checked(old('remember'))>
                        Ingat saya
                    </label>
                </div>

                <button id="portal-login-submit" type="submit" class="portal-login-submit inline-flex min-h-[52px] w-full items-center justify-center rounded-md px-5 text-base font-bold transition focus-visible:outline-none">
                    <span id="portal-login-submit-text">Masuk</span>
                </button>
                <p id="portal-login-status" class="sr-only" aria-live="polite"></p>
            </form>
        </section>
    </div>
@endsection

@section('footer')
    <footer class="portal-login-footer relative z-10 mt-auto">
        <div class="mx-auto flex max-w-6xl flex-col gap-3 px-4 py-5 text-center sm:flex-row sm:items-center sm:justify-between sm:text-left">
            <p class="text-sm">Versi pengembangan website ujian</p>
            <p class="text-xs text-slate-200">&copy; {{ now()->year }} SMA NEGERI 13 MEDAN</p>
        </div>
    </footer>
@endsection

@push('scripts')
    <script>
        const passwordInput = document.getElementById('password');
        const passwordToggle = document.getElementById('toggle-password');
        const loginForm = document.getElementById('portal-login-form');
        const loginSubmit = document.getElementById('portal-login-submit');
        const loginSubmitText = document.getElementById('portal-login-submit-text');
        const loginStatus = document.getElementById('portal-login-status');

        passwordToggle.addEventListener('click', () => {
            const passwordIsVisible = passwordInput.type === 'text';
            passwordInput.type = passwordIsVisible ? 'password' : 'text';
            passwordToggle.setAttribute('aria-pressed', String(!passwordIsVisible));
            passwordToggle.setAttribute('aria-label', passwordIsVisible ? 'Tampilkan kata sandi' : 'Sembunyikan kata sandi');
        });

        loginForm.addEventListener('submit', () => {
            loginSubmit.disabled = true;
            loginSubmit.setAttribute('aria-busy', 'true');
            loginSubmitText.textContent = 'Sedang masuk...';
            loginStatus.textContent = 'Memeriksa akun Anda.';
        });

        window.addEventListener('pageshow', () => {
            loginSubmit.disabled = false;
            loginSubmit.removeAttribute('aria-busy');
            loginSubmitText.textContent = 'Masuk';
            loginStatus.textContent = '';
        });
    </script>
@endpush
