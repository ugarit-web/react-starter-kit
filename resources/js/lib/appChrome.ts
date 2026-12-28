import { cn } from '@/lib/utils';

/** Summary strips, footer bar, and other secondary chrome surfaces. */
export const appChromeSurfaceClass = 'rounded-card bg-primary/5';

/** Shared chrome control surface (height/width set per context). */
export const appChromeControlStyles = cn(
    'rounded-md border-0 bg-primary/5 text-foreground shadow-none',
    'transition-colors hover:bg-primary/10',
    'focus-visible:ring-1 focus-visible:ring-primary/20 focus-visible:outline-none',
);

/** Square icon-only controls (footer social, etc.). */
export const appChromeIconControlClass = cn(
    appChromeControlStyles,
    'inline-flex size-9 shrink-0 items-center justify-center',
);

/** Icon controls on `appChromeSurfaceClass` backgrounds. */
export const appChromeSurfaceControlClass = cn(
    'inline-flex size-9 shrink-0 items-center justify-center rounded-md border-0 bg-background/80 text-muted-foreground shadow-none',
    'transition-colors hover:bg-background hover:text-foreground',
    'focus-visible:ring-1 focus-visible:ring-primary/20 focus-visible:outline-none',
    'dark:bg-background/60 dark:hover:bg-background',
);

export const appChromeLinkClass = cn(
    'text-sm text-neutral-600 transition-colors hover:text-neutral-800',
    'dark:text-neutral-300 dark:hover:text-neutral-100',
);

export const appChromeMutedTextClass = 'text-sm text-muted-foreground';
