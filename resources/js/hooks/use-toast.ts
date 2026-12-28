import { toast as sonnerToast } from 'sonner';
import type { Toast } from '@/contracts/toast';
import { buildSonnerAction } from '@/lib/toastAction';
import { useToastStore } from '@/stores/toast';

/**
 * Dispatch a toast notification through both Sonner and Ugarit's Zustand toast store,
 * preserving interactive action buttons via `buildSonnerAction`.
 */
export function useToast() {
    const add = useToastStore((state) => state.add);
    const remove = useToastStore((state) => state.remove);

    const notify = (payload: Toast) => {
        add(payload);

        const action = buildSonnerAction(payload.actions);
        const options = {
            description: payload.message,
            ...(action ? { action } : {}),
        };

        switch (payload.variant) {
            case 'success':
                sonnerToast.success(payload.title, options);
                break;
            case 'error':
                sonnerToast.error(payload.title, options);
                break;
            case 'warning':
                sonnerToast.warning(payload.title, options);
                break;
            default:
                sonnerToast.info(payload.title, options);
                break;
        }
    };

    return {
        notify,
        remove,
        success: (title: string, message = '') =>
            notify({ title, message, variant: 'success' }),
        error: (title: string, message = '') =>
            notify({ title, message, variant: 'error' }),
        warning: (title: string, message = '') =>
            notify({ title, message, variant: 'warning' }),
        info: (title: string, message = '') =>
            notify({ title, message, variant: 'info' }),
    };
}
