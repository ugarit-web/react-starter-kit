import { Toaster as Sonner, type ToasterProps } from 'sonner';
import { useAppearance } from '@/hooks/use-appearance';
import { useTranslation } from '@/lib/i18n';

/**
 * Global Sonner toast container matching Vue's `Sonner.vue` (RTL-aware position & theme).
 * Uses `useTranslation()` directly because `<Toaster />` is mounted outside Inertia's `<Page>`
 * context inside `withApp()` during SSR and CSR.
 */
function Toaster({ ...props }: ToasterProps) {
    const { appearance } = useAppearance();
    const { isRtl, dir } = useTranslation();

    return (
        <Sonner
            theme={appearance}
            dir={dir}
            className="toaster group"
            position={isRtl ? 'bottom-left' : 'bottom-right'}
            style={
                {
                    '--normal-bg': 'var(--popover)',
                    '--normal-text': 'var(--popover-foreground)',
                    '--normal-border': 'var(--border)',
                    '--border-radius': 'var(--radius-soft)',
                } as React.CSSProperties
            }
            {...props}
        />
    );
}

export { Toaster };
