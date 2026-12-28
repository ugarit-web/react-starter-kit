import { useFontPreset } from '@/hooks/use-font-preset';
import { useLocale } from '@/hooks/use-locale';
import { cn } from '@/lib/utils';

/**
 * Segmented tabs control for choosing the active Ugarit font preset.
 */
export function FontPresetTabs({ className }: { className?: string }) {
    const { fontPreset, updateFontPreset, fontPresetOptions } = useFontPreset();
    const { t } = useLocale();

    return (
        <div
            className={cn(
                'inline-flex flex-wrap gap-1 rounded-lg bg-muted p-1',
                className,
            )}
        >
            {fontPresetOptions.map((option) => (
                <button
                    key={option.value}
                    type="button"
                    onClick={() => updateFontPreset(option.value)}
                    className={cn(
                        'rounded-md px-3 py-1.5 text-sm transition-colors',
                        fontPreset === option.value
                            ? 'bg-background font-medium text-foreground shadow-xs'
                            : 'text-muted-foreground hover:bg-background/60 hover:text-foreground',
                    )}
                >
                    {t(option.labelKey)}
                </button>
            ))}
        </div>
    );
}

export default FontPresetTabs;
