import { router } from '@inertiajs/react';
import { toast } from 'sonner';
import type { Toast } from '@/contracts/toast';
import { echo } from '@/echo';
import { buildSonnerAction } from '@/lib/toastAction';

type RawToastPayload = Partial<Toast> & {
    type?: 'success' | 'error' | 'warning' | 'info';
};

let lastSignature = '';
let lastTimestamp = 0;

/**
 * Normalize and display a toast payload coming from Inertia flash props or Reverb broadcasts.
 * Supports both Ugarit's `{ variant, title, message, actions }` contract and legacy `{ type, message }`.
 */
function showToastPayload(payload: RawToastPayload | null | undefined): void {
    if (!payload || (!payload.title && !payload.message)) {
        return;
    }

    const variant = payload.variant ?? payload.type ?? 'info';
    const title = payload.title ?? payload.message ?? '';
    const message = payload.title ? payload.message : undefined;
    const action = buildSonnerAction(payload.actions);

    // Deduplicate identical payloads arriving within a short window (e.g. flash + success events).
    const signature = `${variant}|${title}|${message ?? ''}|${action?.label ?? ''}`;
    const now = Date.now();
    if (signature === lastSignature && now - lastTimestamp < 500) {
        return;
    }
    lastSignature = signature;
    lastTimestamp = now;

    const options =
        message || action
            ? {
                  ...(message ? { description: message } : {}),
                  ...(action ? { action } : {}),
              }
            : undefined;

    switch (variant) {
        case 'success':
            toast.success(title, options);
            break;
        case 'error':
            toast.error(title, options);
            break;
        case 'warning':
            toast.warning(title, options);
            break;
        default:
            toast.info(title, options);
            break;
    }
}

let initialized = false;

/**
 * Subscribe once to Inertia flash toast payloads and Ugarit Reverb `toast` broadcast channel.
 */
export function initializeFlashToast(): void {
    if (typeof window === 'undefined' || initialized) {
        return;
    }

    initialized = true;

    router.on('success', (event) => {
        const flash = event.detail.page.props.flash as
            | { toast?: RawToastPayload | null }
            | undefined;
        if (flash?.toast) {
            showToastPayload(flash.toast);
        }
    });

    router.on('flash', (event) => {
        const flash = (event as CustomEvent).detail?.flash as
            | { toast?: RawToastPayload | null }
            | undefined;
        if (flash?.toast) {
            showToastPayload(flash.toast);
        }
    });

    const instance = echo();
    if (instance) {
        instance
            .channel('toast')
            .listen(
                '.ShowToast',
                (event: { toast?: RawToastPayload } & RawToastPayload) => {
                    showToastPayload(event?.toast ?? event);
                },
            );
    }
}
