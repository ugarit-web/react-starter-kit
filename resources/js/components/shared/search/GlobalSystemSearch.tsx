import { router } from '@inertiajs/react';
import {
    Globe,
    Languages,
    LayoutGrid,
    LogOut,
    Search,
    Settings,
} from 'lucide-react';
import { useEffect, useState } from 'react';
import { panelArtifactsRegistry } from '@/apps/panel/registry';
import {
    Command,
    CommandEmpty,
    CommandGroup,
    CommandInput,
    CommandItem,
    CommandList,
    CommandSeparator,
} from '@/components/ui/command';
import { Dialog, DialogContent, DialogTitle } from '@/components/ui/dialog';
import { useLocale } from '@/hooks/use-locale';

/**
 * Exact React counterpart of Vue's `AppSearch.vue`.
 * Features the pill trigger with `⌘K` kbd badge, global Cmd/Ctrl+K shortcut,
 * and Command palette with Pages + Artifacts + Actions.
 */
export function GlobalSystemSearch() {
    const { t, dir } = useLocale();
    const [open, setOpen] = useState(false);

    useEffect(() => {
        const handleKeyDown = (event: KeyboardEvent) => {
            if (event.key.toLowerCase() === 'k' && (event.metaKey || event.ctrlKey)) {
                event.preventDefault();
                setOpen((prev) => !prev);
            }
        };

        document.addEventListener('keydown', handleKeyDown);
        return () => document.removeEventListener('keydown', handleKeyDown);
    }, []);

    const navigate = (href: string) => {
        setOpen(false);
        router.get(href);
    };

    const pages = [
        { title: t('pages.dashboard') || 'Dashboard', href: '/panel', icon: LayoutGrid },
        { title: t('geography::country.plural_definite') || 'Countries', href: '/panel/artifact/geography/country', icon: Globe },
        { title: t('i18n::language.plural_definite') || 'Languages', href: '/panel/artifact/i18n/language', icon: Languages },
        { title: t('l10n::locale.plural_definite') || 'Locales', href: '/panel/artifact/l10n/locale', icon: Globe },
        ...panelArtifactsRegistry.map((a) => {
            const key = `${a.slug}::artifact.name`;
            const val = t(key);
            return {
                title: val !== key && val !== '' ? val : a.label,
                href: a.routePrefix,
                icon: Globe,
            };
        }),
    ];

    const handleLogout = () => {
        setOpen(false);
        router.post('/logout', {}, { onFinish: () => router.flushAll() });
    };

    return (
        <div>
            <button
                type="button"
                onClick={() => setOpen(true)}
                className="relative inline-flex h-9 w-44 cursor-pointer items-center justify-start rounded-soft border border-border/40 bg-muted/60 px-3 py-2 text-sm font-medium transition-colors hover:bg-muted md:w-64"
            >
                <Search className="me-2 size-4 shrink-0 opacity-50" />
                <span className="inline-flex text-xs font-normal text-muted-foreground md:text-sm">
                    {t('actions.search') || 'Search...'}
                </span>
                <kbd className="pointer-events-none absolute end-1.5 top-1.5 flex h-6 select-none items-center gap-1 rounded border bg-background px-1.5 font-mono text-[10px] font-medium opacity-100 shadow-xs">
                    <span>⌘</span>K
                </kbd>
            </button>

            <Dialog open={open} onOpenChange={setOpen}>
                <DialogContent dir={dir} className="overflow-hidden p-0 sm:max-w-lg">
                    <DialogTitle className="sr-only">
                        {t('actions.search') || 'Search'}
                    </DialogTitle>
                    <Command>
                        <CommandInput
                            placeholder={
                                t('actions.search') || 'Type a command or search...'
                            }
                        />
                        <CommandList>
                            <CommandEmpty>
                                {t('app.no_results') || 'No results found.'}
                            </CommandEmpty>
                            <CommandGroup heading={t('app.pages') || 'Pages'}>
                                {pages.map((item) => {
                                    const Icon = item.icon;
                                    return (
                                        <CommandItem
                                            key={item.href}
                                            value={`${item.title} ${item.href}`}
                                            onSelect={() => navigate(item.href)}
                                            className="cursor-pointer"
                                        >
                                            <Icon className="me-2 size-4 text-primary" />
                                            <span>{item.title}</span>
                                        </CommandItem>
                                    );
                                })}
                            </CommandGroup>
                            <CommandSeparator />
                            <CommandGroup heading={t('actions.label') || 'Actions'}>
                                <CommandItem
                                    onSelect={() => navigate('/settings/profile')}
                                    className="cursor-pointer"
                                >
                                    <Settings className="me-2 size-4" />
                                    <span>{t('pages.settings') || 'Settings'}</span>
                                </CommandItem>
                                <CommandItem
                                    onSelect={handleLogout}
                                    className="cursor-pointer"
                                >
                                    <LogOut className="me-2 size-4" />
                                    <span>{t('actions.auth.logout') || 'Log out'}</span>
                                </CommandItem>
                            </CommandGroup>
                        </CommandList>
                    </Command>
                </DialogContent>
            </Dialog>
        </div>
    );
}

export default GlobalSystemSearch;
