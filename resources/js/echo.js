import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

export function initializeEcho() {
    const key = import.meta.env.VITE_REVERB_APP_KEY;
    if (!key) return;

    const route = window.location.pathname;
    const isTeacherOrAdminPage = route.startsWith('/guru') || route.startsWith('/admin');
    const isTeacherOrAdminLogin = route === '/guru/login' || route === '/admin/login';
    const needsSessionUpdates = Boolean(window.CBT_STATE?.session_id || window.CBT_STATE?.exam_id);
    const needsProctorUpdates = isTeacherOrAdminPage && !isTeacherOrAdminLogin;

    if (!needsSessionUpdates && !needsProctorUpdates) return;

    window.Echo = new Echo({
        broadcaster: 'reverb',
        key,
        wsHost: import.meta.env.VITE_REVERB_HOST || window.location.hostname,
        wsPort: Number(import.meta.env.VITE_REVERB_PORT || 8080),
        wssPort: Number(import.meta.env.VITE_REVERB_PORT || 443),
        forceTLS: (import.meta.env.VITE_REVERB_SCHEME || 'http') === 'https',
        enabledTransports: ['ws', 'wss'],
        authEndpoint: '/broadcasting/auth',
    });

    if (window.CBT_STATE?.session_id) {
        window.Echo.private(`session.${window.CBT_STATE.session_id}`)
            .listen('.session:kicked', (payload) => {
                window.dispatchEvent(new CustomEvent('cbt:kicked', { detail: payload }));
            })
            .listen('.session:status', (payload) => {
                window.dispatchEvent(new CustomEvent('cbt:session-status', { detail: payload }));
            });
    }

    if (window.CBT_STATE?.exam_id) {
        window.Echo.private(`exam.${window.CBT_STATE.exam_id}`)
            .listen('.exam:announcement', (payload) => {
                window.dispatchEvent(new CustomEvent('cbt:announcement', { detail: payload }));
            });
    }

    if (needsProctorUpdates) {
        window.Echo.private('proctors')
            .listen('.violation:recorded', (payload) => {
                window.dispatchEvent(new CustomEvent('cbt:violation', { detail: payload }));
            })
            .listen('.session:status', (payload) => {
                window.dispatchEvent(new CustomEvent('cbt:session-status', { detail: payload }));
            });
    }
}
