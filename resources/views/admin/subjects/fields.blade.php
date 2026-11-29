<div>
    <label for="subject-name-{{ $inputRef }}" class="mb-1 block text-sm font-semibold text-slate-800">Nama Mata Pelajaran</label>
    <input
        id="subject-name-{{ $inputRef }}"
        x-ref="{{ $inputRef }}"
        x-model="name"
        type="text"
        maxlength="100"
        required
        autocomplete="off"
        placeholder="Contoh: Matematika"
        @input="errors = ''"
        :class="errors ? 'border-rose-500 focus:border-rose-600 focus:ring-rose-100' : 'border-slate-300 focus:border-sky-600 focus:ring-sky-100'"
        class="w-full rounded-md border bg-white px-3 py-2.5 text-sm text-slate-900 transition focus:ring-2 focus:outline-none"
    >
    <p x-show="errors" x-text="errors" role="alert" class="mt-1 text-sm text-rose-700" style="display:none"></p>
</div>
