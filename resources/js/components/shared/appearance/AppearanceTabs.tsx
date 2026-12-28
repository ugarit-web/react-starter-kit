import { Monitor, Moon, Sun } from 'lucide-react';
import { useAppearance, type Appearance } from '@/hooks/use-appearance';
import { useLocale } from '@/hooks/use-locale';
import { cn } from '@/lib/utils';

/**
 * Segmented tabs control for switching between light, dark, and system appearance modes.
 */
export function AppearanceTabs({ className }: { className?: string }) {
    const { appearance, updateAppearance } = useAppearance();
    const { t } = useLocale();

    const tabs: Array<{ value: Appearance; label: string; Icon: typeof Sun }> = [
        { value: 'light', label: t('appearance.light'), Icon: Sun },
        { value: 'dark', label: t('appearance.dark'), Icon: Moon },
        { value: 'system', label: t('appearance.system'), Icon: Monitor },
    ];

    return (
        <div
            className={cn(
                'inline-flex gap-1 rounded-lg bg-muted p-1',
                className,
            )}
        >
            {tabs.map(({ value, label, Icon }) => (
                <button
                    key={value}
                    type="button"
                    onClick={() => updateAppearance(value)}
                    className={cn(
                        'flex items-center rounded-md px-3.5 py-1.5 text-sm transition-colors',
                        appearance === value
                            ? 'bg-background text-foreground shadow-xs'
                            : 'text-muted-foreground hover:bg-background/60 hover:text-foreground',
                    )}
                >
                    <Icon className="-ms-1 me-1.5 size-4" />
                    <span>{label}</span>
                </button>
            ))}
        </div>
    );
}

export default AppearanceTabs;
