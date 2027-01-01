import * as LabelPrimitive from '@radix-ui/react-label';
import * as React from 'react';

import { cn } from '@/lib/utils';

type LabelProps = React.ComponentProps<typeof LabelPrimitive.Root> & {
    required?: boolean;
};

/**
 * Reusable form label primitive with built-in required field indicator.
 * Renders a red asterisk next to the label text whenever `required` is true.
 */
function Label({ className, children, required, ...props }: LabelProps) {
    return (
        <LabelPrimitive.Root
            data-slot="label"
            className={cn(
                'flex items-center gap-1 text-sm leading-none font-medium select-none group-data-[disabled=true]:pointer-events-none group-data-[disabled=true]:opacity-50 peer-disabled:cursor-not-allowed peer-disabled:opacity-50',
                className,
            )}
            {...props}
        >
            {children}
            {required && (
                <span className="text-destructive" aria-hidden="true">
                    *
                </span>
            )}
        </LabelPrimitive.Root>
    );
}

export { Label };
