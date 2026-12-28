import type { ReactNode } from 'react';
import { useLocale } from '@/hooks/use-locale';
import { useFlashListener } from '@/listeners/useFlashListener';
import { useNotifierListener } from '@/listeners/useNotifierListener';
import { cn } from '@/lib/utils';

export interface WebShellProps {
    variant?: 'header' | 'sidebar';
    className?: string;
    children: ReactNode;
}

/**
 * Root shell wrapper for the public Web surface mirroring Vue's `components/web/Shell.vue`.
 * Subscribes to flash & Reverb listeners and sets RTL/LTR direction.
 */
export function WebShell({ className, children }: WebShellProps) {
    const { dir } = useLocale();
    useFlashListener();
    useNotifierListener();

    return (
        <div
            dir={dir}
            className={cn(
                'flex min-h-svh flex-col bg-background text-foreground',
                className,
            )}
        >
            {children}
        </div>
    );
}
