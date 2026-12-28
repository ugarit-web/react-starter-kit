import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

declare global {
    interface Window {
        Pusher: typeof Pusher;
        Echo: Echo<'reverb'>;
    }
}

if (typeof window !== 'undefined') {
    window.Pusher = Pusher;
}

/**
 * Initialize Laravel Echo configured for Ugarit Reverb WebSockets.
 * Returns null during SSR or when VITE_REVERB_APP_KEY is not configured.
 *
 * @returns The active Echo instance or null.
 */
export function initializeEcho(): Echo<'reverb'> | null {
    if (typeof window === 'undefined') {
        return null;
    }

    if (window.Echo) {
        return window.Echo;
    }

    const appKey = import.meta.env.VITE_REVERB_APP_KEY;
    if (!appKey) {
        return null;
    }

    const host = import.meta.env.VITE_REVERB_HOST ?? window.location.hostname;
    const port = Number(import.meta.env.VITE_REVERB_PORT ?? 8080);
    const scheme = import.meta.env.VITE_REVERB_SCHEME ?? 'http';

    window.Echo = new Echo({
        broadcaster: 'reverb',
        key: appKey,
        wsHost: host,
        wsPort: port,
        wssPort: port,
        forceTLS: scheme === 'https',
        enabledTransports: ['ws', 'wss'],
    });

    return window.Echo;
}

/**
 * Retrieve the active Echo instance, initializing it lazily if needed.
 *
 * @returns The active Echo instance or null.
 */
export function echo(): Echo<'reverb'> | null {
    if (typeof window === 'undefined') {
        return null;
    }

    return window.Echo ?? initializeEcho();
}

export default initializeEcho;
