import type { ReactNode } from 'react';
import { cn } from '@/lib/utils';

export interface WebContentProps {
    variant?: 'header' | 'sidebar';
    className?: string;
    children: ReactNode;
}

/**
 * Centered main content container mirroring Vue's `components/web/Content.vue`.
 */
export function WebContent({ className, children }: WebContentProps) {
    return (
        <main
            className={cn(
                'mx-auto flex w-full max-w-6xl flex-1 flex-col px-4 py-8 sm:px-6 md:py-12 lg:px-8',
                className,
            )}
        >
            {children}
        </main>
    );
}
