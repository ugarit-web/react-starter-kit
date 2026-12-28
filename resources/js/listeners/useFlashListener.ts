import { router } from '@inertiajs/react';
import { useEffect } from 'react';
import type { Toast } from '@/contracts/toast';
import { useToast } from '@/hooks/use-toast';

/**
 * React hook listening to Inertia page navigations for server-side flash toast payloads.
 */
export function useFlashListener(): void {
    const toast = useToast();

    useEffect(() => {
        return router.on('success', (event) => {
            const flash = event.detail.page.props.flash as
                | { toast?: Toast | null }
                | undefined;

            if (flash?.toast) {
                toast.notify(flash.toast);
            }
        });
    }, [toast]);
}
