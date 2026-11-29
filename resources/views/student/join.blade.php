@extends('layouts.student')

@section('title', 'Masuk Ujian')

@section('header-action')
    <a href="{{ route('student.dashboard') }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-600 transition hover:border-emerald-200 hover:text-emerald-700">Kembali</a>
@endsection

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="mb-5">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-sky-700">Persiapan Ujian</p>
            <h1 class="mt-2 text-3xl font-bold text-slate-950">Masuk Ruang Ujian</h1>
            <p class="mt-2 text-sm leading-6 text-slate-600">Pastikan identitas, paket, dan perangkat sudah benar sebelum mulai.</p>
        </div>

        @if ($errors->any())
            <div class="mt-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <p class="font-bold">Periksa kembali data Anda.</p>
                <ul class="mt-2 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($exam)
            <div class="mt-5 rounded-xl border border-sky-200 bg-sky-50 p-5">
                <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-700">Paket ditemukan</p>
                <h2 class="mt-1 text-lg font-bold text-slate-900">{{ $exam->title }}</h2>
                <p class="text-sm text-slate-600">{{ $exam->subject }}</p>

                <dl class="mt-4 grid grid-cols-2 gap-3 text-xs sm:grid-cols-4">
                    <div>
                        <dt class="text-slate-500">Durasi</dt>
                        <dd class="mt-0.5 font-bold text-slate-800">{{ $exam->duration_minutes }} menit</dd>
                    </div>
                    <div>
                        <dt class="text-slate-500">Jumlah soal</dt>
                        <dd class="mt-0.5 font-bold text-slate-800">{{ $exam->questions()->count() }} soal</dd>
                    </div>
                    <div class="col-span-2">
                        <dt class="text-slate-500">Kelas</dt>
                        <dd class="mt-0.5 font-bold text-slate-800">{{ filled($exam->target_classes) ? implode(', ', $exam->target_classes) : 'Semua kelas' }}</dd>
                    </div>
                </dl>
            </div>
        @endif

        <form method="POST" action="{{ route('student.join.post') }}" class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            @csrf

            <div>
                <label for="token" class="block text-sm font-semibold text-slate-700">Token ujian</label>
                <input type="text" id="token" name="token" value="{{ $token }}" @if ($token) readonly @endif autocomplete="off" placeholder="Masukkan token ujian" class="mt-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-center text-base font-bold uppercase tracking-widest text-slate-900 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100 readonly:bg-slate-50 readonly:text-slate-500">
            </div>

            <input type="hidden" name="device_id" id="device_id" value="">
            <input type="hidden" name="platform" id="platform" value="">

            <button type="submit" class="mt-5 w-full rounded-xl bg-emerald-700 px-5 py-3 text-sm font-bold text-white transition hover:bg-emerald-800 focus:outline-none focus:ring-2 focus:ring-emerald-200">
                Mulai Ujian
            </button>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            let deviceId = localStorage.getItem('cbt_device_id');

            if (!deviceId) {
                deviceId = 'xxxxxxxx-xxxx-4xxx-yxxx-xxxxxxxxxxxx'.replace(/[xy]/g, function (character) {
                    const random = Math.floor(Math.random() * 16);
                    const value = character === 'x' ? random : (random & 0x3) | 0x8;
                    return value.toString(16);
                });
                localStorage.setItem('cbt_device_id', deviceId);
            }

            document.getElementById('device_id').value = deviceId;

            const userAgent = navigator.userAgent || '';
            let platform = 'Desktop';

            if (/android/i.test(userAgent)) {
                platform = 'Android';
            } else if (/iphone|ipad|ipod/i.test(userAgent)) {
                platform = 'iOS';
            }

            document.getElementById('platform').value = platform;
        })();
    </script>
@endpush
