import Alpine from 'alpinejs';

const GRACE_MS = 1800;
const DEBOUNCE_MS = 1200;

Alpine.data('examRoom', (initial) => ({
    state: initial,
    current: initial.current_index || 0,
    answers: { ...(initial.answers || {}) },
    flagged: [...(initial.flagged || [])],
    remaining: initial.remaining_seconds || 0,
    status: initial.status,
    statusLabel: initial.status_label,
    expiresAt: initial.expires_at,
    lockedAt: initial.locked_at,
    violationCount: initial.violation_count || 0,
    message: '',
    epochConflict: false,
    submitBlocked: false,
    flushing: false,
    showConfirm: false,
    showLightbox: false,
    graceUntil: 0,
    violationTimer: null,
    interval: null,
    queueCount: 0,

    init() {
        this.graceUntil = Date.now() + GRACE_MS;
        this.queueCount = this.queue().length;
        this.tick();
        this.interval = setInterval(() => this.tick(), 1000);
        setInterval(() => this.flush(), 5000);
        window.addEventListener('online', () => this.flush());
        window.addEventListener('cbt:kicked', () => {
            this.epochConflict = true;
            this.message = 'Sesi dibuka di perangkat lain. Jawaban Anda tetap tersimpan; silakan muat ulang.';
        });
        window.addEventListener('cbt:session-status', (e) => this.applyStatus(e.detail));
        this.installGuards();
    },

    destroy() {
        clearInterval(this.interval);
        clearTimeout(this.violationTimer);
    },

    get question() { return this.state.questions[this.current] ?? null; },
    get total() { return this.state.questions.length; },
    get timeText() {
        const s = Math.max(0, this.remaining);
        return `${String(Math.floor(s / 3600)).padStart(2, '0')}:${String(Math.floor((s % 3600) / 60)).padStart(2, '0')}:${String(s % 60).padStart(2, '0')}`;
    },
    get isLocked() { return this.status === 'locked'; },

    tick() {
        if (this.status === 'submitted') return;
        const reference = this.isLocked && this.lockedAt ? new Date(this.lockedAt).getTime() : Date.now();
        this.remaining = Math.max(0, Math.floor((new Date(this.expiresAt).getTime() - reference) / 1000));
        if (this.remaining <= 0 && !this.isLocked && this.status === 'active') {
            this.showConfirm = true;
        }
    },

    applyStatus(payload) {
        if (payload.session_id && payload.session_id !== this.state.session_id) return;
        this.status = payload.status || this.status;
        this.statusLabel = payload.status_label || this.statusLabel;
        if (payload.locked_at) this.lockedAt = payload.locked_at;
        if (payload.expires_at) this.expiresAt = payload.expires_at;
        if (this.status === 'locked') this.message = 'Sesi terkunci — timer dijeda. Menunggu Pengawas.';
        if (this.status === 'active') this.message = 'Sesi dibuka kunci. Waktu dilanjutkan.';
        this.tick();
    },

    queueKey() { return `cbt:queue:${this.state.session_id}`; },
    queue() {
        try { return JSON.parse(localStorage.getItem(this.queueKey()) || '[]'); } catch { return []; }
    },
    saveQueue(items) {
        localStorage.setItem(this.queueKey(), JSON.stringify(items));
        this.queueCount = items.length;
    },

    choose(option) {
        if (this.isLocked || this.epochConflict) return;
        const q = this.question;
        if (!q) return;
        this.answers[q.id] = option;
        const items = this.queue().filter((i) => !(i.question_id === q.id));
        items.push({ question_id: q.id, selected_option_id: option, queued_at: Date.now() });
        this.saveQueue(items);
        this.flush();
    },

    goTo(index) {
        if (index < 0 || index >= this.total) return;
        this.current = index;
        this.api('student/progress', { current_index: index }).catch(() => {});
    },

    toggleFlag() {
        const q = this.question;
        if (!q) return;
        this.flagged = this.flagged.includes(q.id) ? this.flagged.filter((i) => i !== q.id) : [...this.flagged, q.id];
        this.api('student/flag', { question_id: q.id }).catch(() => {});
    },

    async api(path, extra = {}) {
        const token = document.querySelector('meta[name="csrf-token"]')?.content;
        const response = await fetch(`/api/${path}`, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token || '' },
            body: JSON.stringify({
                session_id: this.state.session_id,
                session_epoch: this.state.session_epoch,
                ...extra,
            }),
        });

        if (response.status === 409) {
            const data = await response.json().catch(() => ({}));
            this.epochConflict = true;
            this.message = data.message || 'Sesi diperbarui di perangkat lain. Muat ulang halaman.';
            throw new Error(this.message);
        }

        const data = await response.json().catch(() => ({}));
        if (!response.ok) throw new Error(data.message || 'Permintaan gagal.');
        return data;
    },

    async flush() {
        if (this.flushing || this.epochConflict) return;
        this.flushing = true;
        let items = this.queue();

        while (items.length) {
            const item = items[0];
            try {
                await this.api('student/answer', {
                    question_id: item.question_id,
                    selected_option_id: item.selected_option_id,
                });
                items = items.slice(1);
                this.saveQueue(items);
            } catch {
                break;
            }
        }

        this.flushing = false;
    },

    async submit() {
        await this.flush();
        if (this.queue().length > 0) {
            this.submitBlocked = true;
            this.message = 'Sebagian jawaban belum terkirim. Silakan coba kirim ulang sebelum mengumpulkan.';
            return;
        }

        try {
            await this.api('student/submit', { pending_count: 0 });
            window.location.href = window.CBT_FINISH_URL || '/siswa';
        } catch (e) {
            this.message = e.message;
        }
    },

    async retry() {
        this.submitBlocked = false;
        this.message = '';
        await this.flush();
        if (this.queue().length === 0) this.submit();
    },

    async enterFullscreen() {
        try {
            if (document.documentElement.requestFullscreen && !document.fullscreenElement) {
                await document.documentElement.requestFullscreen();
            }
        } catch { /* browsers without fullscreen support are tolerated */ }
        this.graceUntil = Date.now() + GRACE_MS;
    },

    installGuards() {
        const report = (type, detail) => {
            if (Date.now() < this.graceUntil) return;
            clearTimeout(this.violationTimer);
            this.violationTimer = setTimeout(() => {
                if (this.status === 'submitted') return;
                this.api('student/violation', { type, detail, platform: this.state.device_platform || navigator.userAgent })
                    .then((data) => {
                        this.violationCount = data.violation_count;
                        this.applyStatus(data);
                    })
                    .catch(() => {});
            }, DEBOUNCE_MS);
        };

        document.addEventListener('visibilitychange', () => {
            if (document.hidden) { report('tab_switch', 'Pindah tab atau aplikasi'); this.graceUntil = Date.now() + GRACE_MS; }
        });
        window.addEventListener('blur', () => report('focus_lost', 'Fokus layar hilang'));
        document.addEventListener('fullscreenchange', () => {
            this.graceUntil = Date.now() + GRACE_MS;
            if (!document.fullscreenElement) report('fullscreen_exit', 'Keluar dari mode layar penuh');
        });
        document.addEventListener('contextmenu', (e) => { e.preventDefault(); report('context_menu', 'Klik kanan diblokir'); });
        ['copy', 'paste', 'cut'].forEach((type) => document.addEventListener(type, (e) => {
            e.preventDefault();
            report(`${type}_blocked`, `Aksi ${type} diblokir`);
        }));
        document.addEventListener('keydown', (e) => {
            const devtools = e.key === 'F12' || (e.ctrlKey && e.shiftKey && ['I', 'J', 'C'].includes(e.key.toUpperCase())) || (e.ctrlKey && e.key.toUpperCase() === 'U');
            if (devtools) { e.preventDefault(); report('devtools', 'Pintasan DevTools diblokir'); }
        });
    },
}));

Alpine.data('zoomableImage', (imageSource, imageCaption = '') => ({
    get src() { return typeof imageSource === 'function' ? imageSource() : imageSource; },
    get caption() { return typeof imageCaption === 'function' ? imageCaption() : imageCaption; },
    scale: 1,
    levels: [1, 1.5, 2, 3],
    x: 0,
    y: 0,
    dragging: false,
    startX: 0,
    startY: 0,
    lightbox: false,
    get transform() { return `translate(${this.x}px, ${this.y}px) scale(${this.scale})`; },
    get canPan() { return this.scale > 1; },
    zoomIn() {
        const i = this.levels.indexOf(this.scale);
        this.setScale(this.levels[Math.min(i + 1, this.levels.length - 1)]);
    },
    zoomOut() {
        const i = this.levels.indexOf(this.scale);
        this.setScale(this.levels[Math.max(i - 1, 0)]);
    },
    setScale(value) {
        this.scale = value;
        if (value === 1) { this.x = 0; this.y = 0; }
    },
    reset() { this.setScale(1); this.lightbox = false; },
    startDrag(e) {
        if (!this.canPan) return;
        this.dragging = true;
        const point = e.touches?.[0] || e;
        this.startX = point.clientX - this.x;
        this.startY = point.clientY - this.y;
    },
    drag(e) {
        if (!this.dragging) return;
        const point = e.touches?.[0] || e;
        this.x = point.clientX - this.startX;
        this.y = point.clientY - this.startY;
    },
    endDrag() { this.dragging = false; },
}));
