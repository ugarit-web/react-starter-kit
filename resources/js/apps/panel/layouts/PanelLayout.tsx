import { Link, router, usePage } from '@inertiajs/react';
import { LayoutGrid, LogOut } from 'lucide-react';
import type { ReactNode } from 'react';
import { NavDrilldown } from '@/apps/panel/components/navigation/NavDrilldown';
import AppLogo from '@/components/app-logo';
import { Breadcrumbs } from '@/components/breadcrumbs';
import { PanelNavUser } from '@/components/panel-nav-user';
import { AppearanceToggle } from '@/components/shared/appearance/AppearanceToggle';
import { AppFooter } from '@/components/shared/layout/AppFooter';
import { LanguageToggle } from '@/components/shared/locale/LanguageToggle';
import { GlobalSystemSearch } from '@/components/shared/search/GlobalSystemSearch';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarInset,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
    SidebarProvider,
    SidebarTrigger,
} from '@/components/ui/sidebar';
import { useLocale } from '@/hooks/use-locale';
import { useNotifierListener } from '@/listeners/useNotifierListener';
import { cn } from '@/lib/utils';
import { dashboard } from '@/routes';
import type { BreadcrumbItem } from '@/types';

interface PanelLayoutProps {
    children: ReactNode;
    breadcrumbs?: BreadcrumbItem[];
}

/**
 * Exact React counterpart of Vue's `PanelSidebarLayout.vue` + `AppSidebar.vue` + `AppSidebarHeader.vue`.
 * Integrates the 3-level hierarchical `NavDrilldown` inside `Sidebar collapsible="icon" variant="inset"`.
 */
export default function PanelLayout({
    children,
    breadcrumbs = [],
}: PanelLayoutProps) {
    const { dir, isRtl, t } = useLocale();
    const { props } = usePage<{ sidebarOpen?: boolean }>();
    const defaultOpen = props.sidebarOpen ?? true;

    useNotifierListener();

    const coreItems = [
        {
            title: t('pages.dashboard'),
            href: dashboard().url,
            icon: LayoutGrid,
            ignoreNested: true,
        },
    ];

    const handleLogout = () => {
        router.flushAll();
    };

    return (
        <div dir={dir} className="h-svh max-h-svh w-full overflow-hidden">
            <SidebarProvider
                defaultOpen={defaultOpen}
                className="h-svh max-h-svh overflow-hidden"
            >
                <Sidebar
                    side={isRtl ? 'right' : 'left'}
                    collapsible="icon"
                    variant="inset"
                    className="overflow-x-hidden"
                >
                    <SidebarHeader className="overflow-x-hidden">
                        <SidebarMenu>
                            <SidebarMenuItem>
                                <SidebarMenuButton size="lg" asChild>
                                    <Link href={dashboard()}>
                                        <AppLogo />
                                    </Link>
                                </SidebarMenuButton>
                            </SidebarMenuItem>
                        </SidebarMenu>
                    </SidebarHeader>

                    <SidebarContent className="space-y-2 overflow-x-hidden py-2">
                        <NavDrilldown pinned={coreItems} />
                    </SidebarContent>

                    <SidebarFooter className="border-sidebar-border/40 overflow-x-hidden border-t">
                        <SidebarMenu>
                            <SidebarMenuItem>
                                <SidebarMenuButton
                                    asChild
                                    tooltip={t('actions.auth.logout')}
                                >
                                    <Link
                                        href="/logout"
                                        method="post"
                                        as="button"
                                        className="w-full"
                                        data-test="sidebar-logout-button"
                                        onClick={handleLogout}
                                    >
                                        <LogOut />
                                        <span>{t('actions.auth.logout')}</span>
                                    </Link>
                                </SidebarMenuButton>
                            </SidebarMenuItem>
                        </SidebarMenu>
                    </SidebarFooter>
                </Sidebar>

                <SidebarInset className="flex h-svh max-h-svh min-h-0 w-full flex-col overflow-hidden md:h-[calc(100svh-1rem)] md:max-h-[calc(100svh-1rem)]">
                    {/* Sticky Header matching Vue AppSidebarHeader.vue */}
                    <div className="bg-background/95 sticky top-0 z-20 shrink-0 backdrop-blur-sm">
                        <header
                            className={cn(
                                'text-foreground flex h-16 items-center justify-between gap-4 px-6 transition-[width,height] ease-linear group-has-data-[collapsible=icon]/sidebar-wrapper:h-12 md:px-4',
                                breadcrumbs.length > 0
                                    ? 'border-b-0'
                                    : 'border-border/40 border-b',
                            )}
                        >
                            <div className="flex min-w-0 items-center gap-3">
                                <SidebarTrigger className="text-foreground hover:bg-muted -ms-1" />
                                <GlobalSystemSearch />
                            </div>
                            <div className="flex items-center gap-2 md:gap-3">
                                <LanguageToggle />
                                <AppearanceToggle />
                                <PanelNavUser />
                            </div>
                        </header>

                        {breadcrumbs.length > 0 && (
                            <div className="border-border/40 flex h-10 items-center border-y px-6 md:px-4">
                                <Breadcrumbs breadcrumbs={breadcrumbs} />
                            </div>
                        )}
                    </div>

                    <main className="min-h-0 flex-1 overflow-y-auto overscroll-y-contain p-4 md:p-6">
                        {children}
                    </main>

                    <div className="shrink-0">
                        <AppFooter />
                    </div>
                </SidebarInset>
            </SidebarProvider>
        </div>
    );
}
