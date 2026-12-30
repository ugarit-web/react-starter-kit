import { Link, usePage } from '@inertiajs/react';
import { Boxes, ChevronLeft } from 'lucide-react';
import { panelArtifactsRegistry } from '@/apps/panel/registry';
import { Button } from '@/components/ui/button';
import { ScrollArea } from '@/components/ui/scroll-area';
import { useLocale } from '@/hooks/use-locale';
import { cn } from '@/lib/utils';
import { useModuleSidebarStore } from '@/stores/moduleSidebar';

/**
 * Collapsible modular artifact navigation sidebar powered by the panel registry
 * and Zustand `useModuleSidebarStore`.
 */
export function ArtifactSidebar() {
    const { t } = useLocale();
    const { url } = usePage();
    const open = useModuleSidebarStore((state) => state.open);
    const toggle = useModuleSidebarStore((state) => state.toggle);

    const groups = [
        { key: 'access_security', labelKey: 'navigation.groups.access_security', fallback: 'Access & Security' },
        { key: 'master_data', labelKey: 'navigation.groups.master_data', fallback: 'Master Data' },
        { key: 'operations', labelKey: 'navigation.groups.operations', fallback: 'Operations' },
        { key: 'catalog_assets', labelKey: 'navigation.groups.catalog_assets', fallback: 'Catalog & Assets' },
        { key: 'globalization', labelKey: 'navigation.groups.globalization', fallback: 'Globalization' },
        { key: 'system_settings', labelKey: 'navigation.groups.system_settings', fallback: 'System Settings' },
    ] as const;

    return (
        <aside
            className={cn(
                'hidden shrink-0 border-e border-border/60 bg-muted/20 transition-[width] duration-200 lg:flex lg:flex-col',
                open ? 'w-56' : 'w-14',
            )}
        >
            <div className="flex h-11 items-center justify-between border-b border-border/50 px-3">
                {open && (
                    <span className="text-xs font-semibold uppercase tracking-wide text-muted-foreground">
                        {t('pages.modules')}
                    </span>
                )}
                <Button
                    variant="ghost"
                    size="icon"
                    className="size-7"
                    onClick={() => toggle(false)}
                    aria-label="Toggle module sidebar"
                >
                    <ChevronLeft
                        className={cn(
                            'size-4 transition-transform rtl:rotate-180',
                            !open && 'rotate-180 rtl:rotate-0',
                        )}
                    />
                </Button>
            </div>

            <ScrollArea className="flex-1 py-2">
                <nav className="space-y-4 px-2">
                    {groups.map((group) => {
                        const items = panelArtifactsRegistry.filter(
                            (item) => item.group === group.key,
                        );
                        return (
                            <div key={group.key} className="space-y-1">
                                {open && (
                                    <p className="px-2 text-[11px] font-medium uppercase text-muted-foreground">
                                        {t(group.labelKey) !== group.labelKey
                                            ? t(group.labelKey)
                                            : group.fallback}
                                    </p>
                                )}
                                {items.map((item) => {
                                    const active = url.startsWith(
                                        item.routePrefix,
                                    );
                                    return (
                                        <Link
                                            key={item.slug}
                                            href={item.routePrefix}
                                            title={item.label}
                                            className={cn(
                                                'flex items-center gap-2 rounded-md px-2 py-1.5 text-sm transition-colors',
                                                active
                                                    ? 'bg-primary/10 font-medium text-primary'
                                                    : 'text-muted-foreground hover:bg-muted hover:text-foreground',
                                            )}
                                        >
                                            <Boxes className="size-4 shrink-0" />
                                            {open && (
                                                <span className="truncate">
                                                    {item.label}
                                                </span>
                                            )}
                                        </Link>
                                    );
                                })}
                            </div>
                        );
                    })}
                </nav>
            </ScrollArea>
        </aside>
    );
}
