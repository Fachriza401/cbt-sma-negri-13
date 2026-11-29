import Alpine from 'alpinejs';

window.addEventListener('cbt:toast', (event) => {
    window.dispatchEvent(new CustomEvent('notify', { detail: event.detail }));
});

Alpine.data('slideshow', (count = 3) => ({
    index: 0,
    timer: null,
    paused: false,
    init() {
        this.paused = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (!this.paused) this.start();
    },
    destroy() { clearInterval(this.timer); },
    go(i) { this.index = i; },
    start() {
        this.timer = setInterval(() => { this.index = (this.index + 1) % count; }, 5000);
    },
    togglePause() {
        this.paused = !this.paused;
        clearInterval(this.timer);
        if (!this.paused) this.start();
    },
}));

Alpine.data('adminShell', () => ({
    drawer: false,
    printOpen: false,
    printSrc: '',
    printHandler: null,
    sidebarCollapsed: false,

    init() {
        this.printHandler = (event) => this.openCardPrint(event.detail ?? {});
        window.addEventListener('cbt:open-card-print', this.printHandler);
        this.sidebarCollapsed = window.localStorage.getItem('cbt-admin-sidebar-collapsed') === 'true';
    },

    destroy() {
        window.removeEventListener('cbt:open-card-print', this.printHandler);
    },

    toggleSidebar() {
        this.sidebarCollapsed = !this.sidebarCollapsed;
        window.localStorage.setItem('cbt-admin-sidebar-collapsed', String(this.sidebarCollapsed));
    },

    openCardPrint(filters = {}) {
        const params = new URLSearchParams();
        if (filters.class) params.set('class', filters.class);
        if (filters.grade) params.set('grade', filters.grade);
        const query = params.toString();
        this.printSrc = this.$root.dataset.cardPrintUrl + (query ? '?' + query : '');
        this.printOpen = true;
    },

    printCards() {
        const frame = this.$refs.cardPrintFrame;
        if (!frame?.contentWindow) return;
        frame.contentWindow.focus();
        frame.contentWindow.print();
    },
}));

Alpine.data('subjectManager', () => ({
    formOpen: false,
    editing: null,
    editUrl: '',
    name: '',
    errors: '',
    saving: false,
    deleteTarget: null,
    deleting: false,
    message: '',
    messageType: 'success',
    messageTimer: null,
    storeUrl: '',
    csrf: '',

    init() {
        this.storeUrl = this.$root.dataset.storeUrl ?? '';
        this.csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';
    },

    destroy() {
        clearTimeout(this.messageTimer);
    },

    handleAction(event) {
        const target = event.target instanceof Element ? event.target : null;
        const button = target?.closest('[data-subject-action]');
        if (!button || !this.$root.contains(button)) return;

        if (button.dataset.subjectAction === 'edit') this.openEdit(button.dataset);
        if (button.dataset.subjectAction === 'delete') this.askDelete(button.dataset);
    },

    openCreate() {
        this.editing = null;
        this.editUrl = '';
        this.name = '';
        this.errors = '';
        this.formOpen = true;
        this.focusName();
    },

    openEdit(data) {
        this.editing = { id: data.id, name: data.name };
        this.editUrl = data.url ?? '';
        this.name = data.name ?? '';
        this.errors = '';
        this.formOpen = true;
        this.focusName();
    },

    closeForm() {
        this.formOpen = false;
        this.editing = null;
        this.editUrl = '';
        this.name = '';
        this.errors = '';
    },

    closeOverlays() {
        if (this.deleteTarget !== null) {
            this.deleteTarget = null;
            return;
        }
        if (this.formOpen) this.closeForm();
    },

    focusName() {
        this.$nextTick(() => {
            this.$refs.modalName?.focus();
        });
    },

    withPage(url) {
        try {
            const parsed = new URL(url, window.location.origin);
            const page = document.getElementById('subject-list')?.dataset.page ?? '1';
            parsed.searchParams.set('page', page);
            return parsed.pathname + parsed.search;
        } catch (error) {
            return url;
        }
    },

    requestHeaders() {
        return {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': this.csrf,
        };
    },

    async readJson(response) {
        try {
            return await response.json();
        } catch (error) {
            return {};
        }
    },

    notify(message, type = 'success') {
        this.message = message;
        this.messageType = type;
        clearTimeout(this.messageTimer);
        this.messageTimer = setTimeout(() => { this.message = ''; }, 5000);
    },

    applyList(html) {
        const list = document.getElementById('subject-list');
        if (list && html) list.outerHTML = html;
    },

    async save() {
        if (this.saving) return;

        this.saving = true;
        this.errors = '';
        const url = this.withPage(this.editing ? this.editUrl : this.storeUrl);
        const method = this.editing ? 'PUT' : 'POST';

        try {
            const response = await fetch(url, {
                method,
                headers: this.requestHeaders(),
                body: JSON.stringify({ name: this.name.trim() }),
            });
            const data = await this.readJson(response);

            if (!response.ok) {
                if (response.status === 422 && data.errors?.name?.[0]) {
                    this.errors = data.errors.name[0];
                } else {
                    this.notify(data.message ?? 'Mata pelajaran gagal disimpan.', 'error');
                }
                return;
            }

            this.applyList(data.list);
            this.closeForm();
            this.notify(data.message ?? 'Mata pelajaran disimpan.');
        } catch (error) {
            this.notify('Koneksi gagal. Coba lagi.', 'error');
        } finally {
            this.saving = false;
        }
    },

    askDelete(data) {
        this.deleteTarget = { id: data.id, name: data.name, url: data.url };
    },

    async confirmDelete() {
        if (this.deleting || !this.deleteTarget) return;

        this.deleting = true;
        const target = this.deleteTarget;

        try {
            const response = await fetch(this.withPage(target.url), {
                method: 'DELETE',
                headers: this.requestHeaders(),
            });
            const data = await this.readJson(response);

            if (!response.ok) {
                this.notify(data.message ?? 'Mata pelajaran gagal dihapus.', 'error');
                return;
            }

            this.deleteTarget = null;
            this.applyList(data.list);
            this.notify(data.message ?? 'Mata pelajaran dihapus.');
        } catch (error) {
            this.notify('Koneksi gagal. Coba lagi.', 'error');
        } finally {
            this.deleting = false;
        }
    },
}));

Alpine.data('cbtNotifications', () => ({
    items: [],
    init() {
        window.addEventListener('cbt:session-status', (e) => this.push(e.detail.title ?? 'Status sesi diperbarui', e.detail.message ?? e.detail.status_label, e.detail.status === 'locked' ? 'danger' : 'info'));
        window.addEventListener('cbt:violation', (e) => this.push('Pelanggaran tercatat', `${e.detail.student_name}: ${e.detail.type}`, 'danger'));
        window.addEventListener('cbt:announcement', (e) => this.push(e.detail.title, e.detail.message, e.detail.severity));
    },
    push(title, message, severity = 'info') {
        this.items.unshift({ title, message, severity, id: Date.now() + Math.random() });
        this.items = this.items.slice(0, 8);
    },
    dismiss(id) { this.items = this.items.filter((i) => i.id !== id); },
}));
