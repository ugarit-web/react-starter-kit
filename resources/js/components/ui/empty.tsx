import { Inbox } from 'lucide-react';
import type { ReactNode } from 'react';
import { cn } from '@/lib/utils';

interface EmptyProps {
    title: string;
    description?: string;
    icon?: ReactNode;
    action?: ReactNode;
    className?: string;
}

/**
 * Reusable empty-state display component for tables and dashboards.
 */
export function Empty({
    title,
    description,
    icon,
    action,
    className,
}: EmptyProps) {
    return (
        <div
            className={cn(
                'flex flex-col items-center justify-center rounded-lg border border-dashed px-6 py-12 text-center',
                className,
            )}
        >
            <div className="mb-3 flex size-10 items-center justify-center rounded-full bg-muted text-muted-foreground">
                {icon ?? <Inbox className="size-5" />}
            </div>
            <h3 className="text-sm font-medium">{title}</h3>
            {description && (
                <p className="mt-1 max-w-sm text-xs text-muted-foreground">
                    {description}
                </p>
            )}
            {action && <div className="mt-4">{action}</div>}
        </div>
    );
}
