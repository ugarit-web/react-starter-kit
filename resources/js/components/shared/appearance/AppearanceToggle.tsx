import { Moon, Sun } from 'lucide-react';
import { useEffect, useState } from 'react';
import { Button } from '@/components/ui/button';
import { useAppearance } from '@/hooks/use-appearance';
import { useLocale } from '@/hooks/use-locale';
import { cn } from '@/lib/utils';

/**
 * Exact React counterpart of Vue's `AppearanceToggle.vue`.
 * Single-click toggle with animated Sun/Moon rotation & scale transition.
 * Defers resolved theme state until after mount so initial client render matches SSR HTML.
 */
export function AppearanceToggle() {
    const { appearance, resolvedAppearance, updateAppearance } = useAppearance();
    const { t } = useLocale();
    const [mounted, setMounted] = useState(false);

    useEffect(() => {
        setMounted(true);
    }, []);

    const isDark =
        mounted && (resolvedAppearance === 'dark' || appearance === 'dark');

    const toggleAppearance = () => {
        updateAppearance(isDark ? 'light' : 'dark');
    };

    return (
        <Button
            variant="ghost"
            size="icon"
            className="size-9 rounded-md border border-border/50 text-foreground hover:bg-muted/80"
            onClick={toggleAppearance}
            aria-label={t('i18n::appearance.attributes.theme')}
        >
            <div className="relative flex size-full items-center justify-center">
                <Sun
                    className={cn(
                        'size-[1.2rem] transition-all duration-300',
                        !isDark
                            ? 'rotate-0 scale-100 opacity-100'
                            : 'absolute rotate-90 scale-0 opacity-0',
                    )}
                />
                <Moon
                    className={cn(
                        'size-[1.2rem] transition-all duration-300',
                        isDark
                            ? 'rotate-0 scale-100 opacity-100'
                            : 'absolute rotate-90 scale-0 opacity-0',
                    )}
                />
            </div>
            <span className="sr-only">
                {t('i18n::appearance.attributes.theme')}
            </span>
        </Button>
    );
}
