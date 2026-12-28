import { useLocale } from '@/hooks/use-locale';
import { cn } from '@/lib/utils';

/**
 * Segmented tabs control for switching between available application locales.
 */
export function LanguageTabs({ className }: { className?: string }) {
    const { locale, locales, setLocale } = useLocale();

    const options =
        locales.length > 0
            ? locales
            : [
                  { code: 'ar', name: 'Arabic', native_name: 'العربية' },
                  { code: 'en', name: 'English', native_name: 'English' },
              ];

    return (
        <div
            className={cn(
                'inline-flex flex-wrap gap-1 rounded-lg bg-muted p-1',
                className,
            )}
        >
            {options.map((item) => {
                const code = item.code.split('-')[0].toLowerCase();
                const active = locale === code;

                return (
                    <button
                        key={item.code}
                        type="button"
                        onClick={() => {
                            void setLocale(item.code);
                        }}
                        className={cn(
                            'rounded-md px-3.5 py-1.5 text-sm transition-colors',
                            active
                                ? 'bg-background font-medium text-foreground shadow-xs'
                                : 'text-muted-foreground hover:bg-background/60 hover:text-foreground',
                        )}
                    >
                        {item.native_name ?? item.name ?? item.code}
                    </button>
                );
            })}
        </div>
    );
}

export default LanguageTabs;
