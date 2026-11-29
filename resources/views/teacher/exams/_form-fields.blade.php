<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label for="token" class="mb-1 block text-sm font-medium text-slate-700">Token Ujian</label>
        <input type="text" id="token" name="token" data-record-field="token" value="{{ old('token', $exam->token) }}" maxlength="30" @required(! $exam->exists) @readonly($exam->exists) data-readonly-on-edit class="w-full rounded-lg border border-slate-300 px-3 py-2 font-mono text-sm uppercase tracking-wide focus:border-sky-600 focus:outline-none focus:ring-1 focus:ring-sky-200">
        <p class="mt-1 text-xs text-slate-500">{{ $exam->exists ? 'Token tidak dapat diubah setelah paket dibuat.' : 'Wajib diisi. Token dipakai siswa untuk bergabung.' }}</p>
        @error('token') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="title" class="mb-1 block text-sm font-medium text-slate-700">Judul Paket</label>
        <input type="text" id="title" name="title" data-record-field="title" value="{{ old('title', $exam->title) }}" maxlength="150" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-600 focus:outline-none focus:ring-1 focus:ring-sky-200">
        @error('title') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="subject" class="mb-1 block text-sm font-medium text-slate-700">Mata Pelajaran</label>
        @if ($subjects->isEmpty())
            <p class="mb-1 text-xs text-amber-800">Belum ada mata pelajaran. Hubungi Admin untuk menambahkan data mapel.</p>
        @endif
        <select id="subject" name="subject" data-record-field="subject" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-600 focus:outline-none focus:ring-1 focus:ring-sky-200">
            <option value="">Pilih mapel</option>
            @foreach ($subjects as $subject)
                <option value="{{ $subject }}" @selected(old('subject', $exam->subject) === $subject)>{{ $subject }}</option>
            @endforeach
        </select>
        @error('subject') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="grade_level" class="mb-1 block text-sm font-medium text-slate-700">Tingkat Kelas</label>
        <select id="grade_level" name="grade_level" data-record-field="grade_level" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-600 focus:outline-none focus:ring-1 focus:ring-sky-200">
            <option value="">Semua tingkat</option>
            @foreach ($grades as $grade)
                <option value="{{ $grade }}" @selected(old('grade_level', $exam->grade_level) === $grade)>{{ $grade }}</option>
            @endforeach
        </select>
        @error('grade_level') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="duration_minutes" class="mb-1 block text-sm font-medium text-slate-700">Durasi (menit)</label>
        <input type="number" id="duration_minutes" name="duration_minutes" data-record-field="duration_minutes" min="1" max="600" value="{{ old('duration_minutes', $exam->duration_minutes ?? 90) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-600 focus:outline-none focus:ring-1 focus:ring-sky-200">
        @error('duration_minutes') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="max_violations" class="mb-1 block text-sm font-medium text-slate-700">Batas Pelanggaran</label>
        <input type="number" id="max_violations" name="max_violations" data-record-field="max_violations" min="1" max="50" value="{{ old('max_violations', $exam->max_violations ?? 3) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-600 focus:outline-none focus:ring-1 focus:ring-sky-200">
        @error('max_violations') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="scheduled_date" class="mb-1 block text-sm font-medium text-slate-700">Tanggal Pelaksanaan</label>
        <input type="date" id="scheduled_date" name="scheduled_date" data-record-field="scheduled_date" value="{{ old('scheduled_date', $exam->scheduled_date?->format('Y-m-d')) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-600 focus:outline-none focus:ring-1 focus:ring-sky-200">
        @error('scheduled_date') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="schedule_order" class="mb-1 block text-sm font-medium text-slate-700">Urutan Jadwal</label>
        <input type="number" id="schedule_order" name="schedule_order" data-record-field="schedule_order" min="1" max="20" value="{{ old('schedule_order', $exam->schedule_order ?? 1) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-600 focus:outline-none focus:ring-1 focus:ring-sky-200">
        @error('schedule_order') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>
    <div class="sm:col-span-2">
        <label for="proctor_name" class="mb-1 block text-sm font-medium text-slate-700">Nama Pengawas</label>
        <input type="text" id="proctor_name" name="proctor_name" data-record-field="proctor_name" value="{{ old('proctor_name', $exam->proctor_name) }}" maxlength="150" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-600 focus:outline-none focus:ring-1 focus:ring-sky-200">
        @error('proctor_name') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>
</div>

<fieldset>
    <legend class="mb-2 text-sm font-medium text-slate-700">Kelas Target</legend>
    @if ($classes->isEmpty())
        <p class="mb-2 text-sm text-amber-800">Admin belum menambahkan data kelas. Hubungi admin sebelum membuat paket ujian.</p>
    @endif
    <div class="grid gap-2 sm:grid-cols-3">
        @foreach ($classes as $class)
            <label class="flex min-h-11 items-center gap-2 rounded-lg border border-slate-200 px-3 text-sm text-slate-700">
                <input type="checkbox" name="target_classes[]" value="{{ $class }}" data-record-field="target_classes" @checked(in_array($class, old('target_classes', $exam->target_classes ?? []), true)) class="h-4 w-4 rounded border-slate-300 text-sky-700 focus:ring-sky-500">
                <span>{{ $class }}</span>
            </label>
        @endforeach
    </div>
    <p class="mt-1 text-xs text-slate-500">Kosongkan untuk membuka paket ke semua kelas.</p>
    @error('target_classes') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    @error('target_classes.*') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
</fieldset>

<div class="grid gap-3 border-t border-slate-100 pt-4 sm:grid-cols-3">
    @foreach ([
        'shuffle_questions' => 'Acak urutan soal',
        'shuffle_options' => 'Acak opsi jawaban',
        'show_result_immediately' => 'Tampilkan nilai langsung',
    ] as $field => $label)
        <label class="flex min-h-11 items-start gap-2 rounded-lg border border-slate-200 px-3 py-2 text-sm text-slate-700">
            <input type="hidden" name="{{ $field }}" value="0">
            <input type="checkbox" name="{{ $field }}" value="1" data-record-field="{{ $field }}" @checked(old($field, $exam->{$field})) class="mt-1 h-4 w-4 rounded border-slate-300 text-sky-700 focus:ring-sky-500">
            {{ $label }}
        </label>
    @endforeach
</div>
