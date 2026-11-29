<div class="card-grid">
    @forelse ($students as $student)
        <article class="login-card bg-white text-slate-800">
            <div class="flex items-start justify-between gap-3 border-b border-slate-200 pb-2">
                <div class="flex min-w-0 items-center gap-2">
                    <img src="{{ asset('images/sman13-crest.jpeg') }}" alt="Logo SMAN 13 Medan" width="309" height="300" class="h-9 w-9 shrink-0 rounded-full border border-sky-100 object-contain p-0.5" onerror="this.onerror=null;this.src='{{ asset('images/school-1.svg') }}';">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-sky-800">SMA Negeri 13 Medan</p>
                        <p class="text-xs text-slate-500">Kartu Login Ujian CBT</p>
                    </div>
                </div>
                <span class="text-xs font-semibold text-slate-500">{{ $student->exam_card_number ?? '—' }}</span>
            </div>
            <div class="mt-3 flex items-start gap-3">
                @if ($student->photo_path)
                    <img src="{{ Storage::disk('public')->url($student->photo_path) }}" alt="Foto profil {{ $student->name }}" width="80" height="120" class="h-30 w-20 shrink-0 rounded-md border border-sky-100 bg-sky-50 object-cover" onerror="this.hidden=true;this.nextElementSibling.hidden=false;">
                @endif
                <div @if ($student->photo_path) hidden @endif class="flex h-30 w-20 shrink-0 items-center justify-center rounded-md border border-dashed border-sky-200 bg-sky-50 px-2 text-center text-xs text-slate-600">Foto belum tersedia</div>
                <dl class="grid min-w-0 flex-1 grid-cols-[68px_minmax(0,1fr)] gap-x-2 gap-y-1 text-xs sm:grid-cols-[76px_minmax(0,1fr)] sm:text-sm">
                    <dt class="text-slate-500">NISN</dt>
                    <dd class="break-words font-medium text-slate-900">{{ $student->nisn }}</dd>
                    <dt class="text-slate-500">Nama</dt>
                    <dd class="break-words font-semibold text-slate-900">{{ $student->name }}</dd>
                    <dt class="text-slate-500">Kelas</dt>
                    <dd class="break-words text-slate-700">{{ $student->class_name }}</dd>
                    <dt class="text-slate-500">Ruang</dt>
                    <dd class="break-words text-slate-700">{{ $student->room_name ?? '—' }}</dd>
                    <dt class="text-slate-500">No. Kartu</dt>
                    <dd class="break-words font-semibold text-slate-900">{{ $student->exam_card_number ?? '—' }}</dd>
                    <dt class="text-slate-500">Username</dt>
                    <dd class="break-words font-medium text-slate-900">{{ $student->username }}</dd>
                    <dt class="text-slate-500">Password</dt>
                    <dd class="break-words font-medium text-slate-900">{{ $student->card_password ?? $student->cardPassword() ?? '—' }}</dd>
                </dl>
            </div>
            <p class="mt-3 border-t border-slate-200 pt-2 text-xs text-slate-500">Login: {{ route('student.login') }}</p>
        </article>
    @empty
        <p class="col-span-2 py-8 text-center text-sm text-slate-500">Tidak ada siswa untuk ditampilkan.</p>
    @endforelse
</div>
