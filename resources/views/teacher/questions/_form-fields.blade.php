<div>
    <label for="subject_topic" class="mb-1 block text-sm font-medium text-slate-700">Topik / Sub Materi</label>
    <input type="text" id="subject_topic" name="subject_topic" data-record-field="subject_topic" value="{{ old('subject_topic', $question->subject_topic) }}" maxlength="120" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-600 focus:outline-none focus:ring-1 focus:ring-sky-200">
    @error('subject_topic') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
</div>

<div>
    <label for="prompt" class="mb-1 block text-sm font-medium text-slate-700">Pertanyaan</label>
    <textarea id="prompt" name="prompt" data-record-field="prompt" rows="5" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-600 focus:outline-none focus:ring-1 focus:ring-sky-200">{{ old('prompt', $question->prompt) }}</textarea>
    @error('prompt') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
</div>

<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label for="image_caption" class="mb-1 block text-sm font-medium text-slate-700">Keterangan Gambar</label>
        <input type="text" id="image_caption" name="image_caption" data-record-field="image_caption" value="{{ old('image_caption', $question->image_caption) }}" maxlength="200" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-600 focus:outline-none focus:ring-1 focus:ring-sky-200">
        @error('image_caption') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="image" class="mb-1 block text-sm font-medium text-slate-700">Gambar Soal</label>
        <input type="file" id="image" name="image" accept="image/*" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-600 focus:outline-none focus:ring-1 focus:ring-sky-200">
        <p class="mt-1 text-xs text-slate-500">Opsional, maksimal 2 MB. Unggah file baru untuk mengganti gambar.</p>
        @error('image') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>
</div>

<div data-question-image-preview @if (! $question->image_path) hidden @endif class="rounded-lg border border-slate-200 bg-slate-50 p-3">
    <p class="mb-2 text-xs font-semibold text-slate-600">Gambar saat ini</p>
    <img data-question-image src="{{ $question->image_path ? Storage::disk('public')->url($question->image_path) : '' }}" alt="{{ $question->image_caption ?: 'Gambar soal saat ini' }}" width="640" height="400" class="h-auto max-h-64 max-w-full rounded-lg border border-slate-200 object-contain">
</div>

<fieldset class="border-t border-slate-100 pt-4">
    <legend class="mb-2 text-sm font-medium text-slate-700">Opsi Jawaban</legend>
    <div class="grid gap-3 sm:grid-cols-2">
        @foreach (['A', 'B', 'C', 'D', 'E'] as $label)
            <div>
                <label for="option_{{ $label }}" class="mb-1 block text-sm font-medium text-slate-700">Opsi {{ $label }}{{ $label === 'E' ? ' (opsional)' : '' }}</label>
                <input type="text" id="option_{{ $label }}" name="options[{{ $label }}]" data-record-field="options.{{ $label }}" value="{{ old('options.'.$label, $question->options[$label] ?? '') }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-600 focus:outline-none focus:ring-1 focus:ring-sky-200">
                @error('options.'.$label) <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
            </div>
        @endforeach
    </div>
    @error('options') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
</fieldset>

<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label for="correct_option_id" class="mb-1 block text-sm font-medium text-slate-700">Kunci Jawaban</label>
        <select id="correct_option_id" name="correct_option_id" data-record-field="correct_option_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-600 focus:outline-none focus:ring-1 focus:ring-sky-200">
            <option value="">Pilih kunci</option>
            @foreach (['A', 'B', 'C', 'D', 'E'] as $label)
                <option value="{{ $label }}" @selected(old('correct_option_id', $question->correct_option_id) === $label)>{{ $label }}</option>
            @endforeach
        </select>
        @error('correct_option_id') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="weight" class="mb-1 block text-sm font-medium text-slate-700">Bobot</label>
        <input type="number" id="weight" name="weight" data-record-field="weight" min="1" value="{{ old('weight', $question->weight ?? 1) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-600 focus:outline-none focus:ring-1 focus:ring-sky-200">
        @error('weight') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
    </div>
</div>

<div>
    <label for="explanation" class="mb-1 block text-sm font-medium text-slate-700">Pembahasan</label>
    <textarea id="explanation" name="explanation" data-record-field="explanation" rows="4" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-600 focus:outline-none focus:ring-1 focus:ring-sky-200">{{ old('explanation', $question->explanation) }}</textarea>
    @error('explanation') <p class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
</div>
