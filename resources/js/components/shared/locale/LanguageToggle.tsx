import { usePage } from '@inertiajs/react';
import { Check, Languages } from 'lucide-react';
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { useLocale } from '@/hooks/use-locale';

interface FullLocaleItem {
    code: string;
    name?: string;
    native_name?: string;
    language?: { native_name?: string; name?: string; dir?: 'rtl' | 'ltr' };
    country?: { native_name?: string; name?: string };
}

/**
 * Exact React counterpart of Vue's `LanguageToggle.vue`.
 * Displays icon + native language name + country name, with dropdown showing code & active checkmark.
 */
export function LanguageToggle() {
    const page = usePage<{
        locale?: FullLocaleItem | null;
        locales?: FullLocaleItem[];
    }>();
    const { setLocale } = useLocale();

    const currentLocale = page.props.locale ?? null;
    const rawLocales = Array.isArray(page.props.locales)
        ? page.props.locales
        : [];
    const locales: FullLocaleItem[] =
        rawLocales.length > 0
            ? rawLocales
            : [
                  {
                      code: 'ar',
                      language: { native_name: 'العربية', dir: 'rtl' },
                  },
                  {
                      code: 'en',
                      language: { native_name: 'English', dir: 'ltr' },
                  },
              ];

    const activeLocale =
        locales.find((item) => item?.code === currentLocale?.code) ??
        locales[0] ??
        currentLocale;

    return (
        <DropdownMenu>
            <DropdownMenuTrigger asChild>
                <Button
                    variant="ghost"
                    className="h-9 gap-2 border border-border/50 px-3 hover:bg-muted/80"
                >
                    <Languages className="size-[1.1rem]" />
                    <span className="text-sm font-medium">
                        {activeLocale?.language?.native_name ||
                            activeLocale?.native_name ||
                            activeLocale?.code ||
                            'العربية'}
                        {activeLocale?.country?.native_name && (
                            <span className="ms-1 text-xs opacity-75">
                                ({activeLocale.country.native_name})
                            </span>
                        )}
                    </span>
                </Button>
            </DropdownMenuTrigger>
            <DropdownMenuContent align="end" className="min-w-44">
                {locales.map((item) => (
                    <DropdownMenuItem
                        key={item.code}
                        onClick={() => {
                            void setLocale(item.code);
                        }}
                        className="flex cursor-pointer items-center justify-between py-2"
                    >
                        <div className="flex flex-col text-start">
                            <span className="text-sm font-medium">
                                {item.language?.native_name ||
                                    item.native_name ||
                                    item.name ||
                                    item.code}
                                {item.country?.native_name && (
                                    <span className="ms-1 text-xs opacity-70">
                                        ({item.country.native_name})
                                    </span>
                                )}
                            </span>
                            <span className="text-[10px] uppercase text-muted-foreground">
                                {item.code}
                            </span>
                        </div>
                        {item.code === activeLocale?.code && (
                            <Check className="size-4 text-primary" />
                        )}
                    </DropdownMenuItem>
                ))}
            </DropdownMenuContent>
        </DropdownMenu>
    );
}
