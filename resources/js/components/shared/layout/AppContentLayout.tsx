import type { ReactNode } from 'react';
import { cn } from '@/lib/utils';

interface AppContentLayoutProps {
    children: ReactNode;
    className?: string;
}

/**
 * Standard padded content container shared across Panel and Web surfaces.
 */
export function AppContentLayout({
    children,
    className,
}: AppContentLayoutProps) {
    return (
        <div
            className={cn(
                'mx-auto flex w-full max-w-7xl flex-1 flex-col gap-6 p-4 sm:p-6',
                className,
            )}
        >
            {children}
        </div>
    );
}

export default AppContentLayout;
