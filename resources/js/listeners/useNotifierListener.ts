import { useEffect } from 'react';
import type { Toast } from '@/contracts/toast';
import { echo } from '@/echo';
import { useToast } from '@/hooks/use-toast';

/**
 * React hook subscribing to Ugarit Reverb broadcast channels (`toast`, `notifications`).
 */
export function useNotifierListener(): void {
    const toast = useToast();

    useEffect(() => {
        const instance = echo();
        if (!instance) {
            return;
        }

        const toastChannel = instance.channel('toast');
        toastChannel.listen('.ShowToast', (payload: Toast) => {
            toast.notify(payload);
        });

        const notificationsChannel = instance.channel('notifications');
        notificationsChannel.listen('.ShowToast', (payload: Toast) => {
            toast.notify(payload);
        });

        return () => {
            toastChannel.stopListening('.ShowToast');
            notificationsChannel.stopListening('.ShowToast');
        };
    }, [toast]);
}
