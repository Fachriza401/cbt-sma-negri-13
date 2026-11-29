<div id="subject-list" data-page="{{ $subjects->currentPage() }}" class="overflow-hidden rounded-lg border border-slate-200 bg-white">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-sky-50 text-xs font-semibold uppercase tracking-wide text-slate-600">
                <tr><th class="px-4 py-3">Mata Pelajaran</th><th class="px-4 py-3 text-right">Aksi</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($subjects as $subject)
                    <tr data-subject-id="{{ $subject->id }}">
                        <td class="break-words px-4 py-3 font-medium text-slate-900">{{ $subject->name }}</td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap justify-end gap-2">
                                <button
                                    type="button"
                                    data-subject-action="edit"
                                    data-id="{{ $subject->id }}"
                                    data-name="{{ $subject->name }}"
                                    data-url="{{ route('admin.subjects.update', $subject) }}"
                                    title="Edit"
                                    aria-label="Edit {{ $subject->name }}"
                                    class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-md border border-sky-200 text-sky-800 hover:bg-sky-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-sky-600"
                                >
                                    <span class="[&>svg]:h-5 [&>svg]:w-5"><x-icon name="edit" /></span>
                                    <span class="sr-only">Edit</span>
                                </button>
                                <button
                                    type="button"
                                    data-subject-action="delete"
                                    data-id="{{ $subject->id }}"
                                    data-name="{{ $subject->name }}"
                                    data-url="{{ route('admin.subjects.destroy', $subject) }}"
                                    title="Hapus"
                                    aria-label="Hapus {{ $subject->name }}"
                                    class="inline-flex min-h-11 min-w-11 items-center justify-center rounded-md border border-rose-200 text-rose-700 hover:bg-rose-50 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-rose-600"
                                >
                                    <span class="[&>svg]:h-5 [&>svg]:w-5"><x-icon name="trash" /></span>
                                    <span class="sr-only">Hapus</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="2" class="px-4 py-10 text-center text-sm text-slate-600">Belum ada mata pelajaran. Tambahkan mapel agar dapat dipilih pada guru dan paket ujian.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="border-t border-slate-100 px-4 py-3">{{ $subjects->links() }}</div>
</div>
