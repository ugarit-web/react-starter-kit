import { Link, usePage } from '@inertiajs/react';
import type { ReactNode } from 'react';
import Heading from '@/components/shared/typography/Heading';
import { Button } from '@/components/ui/button';
import { Separator } from '@/components/ui/separator';
import { useLocale } from '@/hooks/use-locale';
import { cn } from '@/lib/utils';

interface PanelSettingsLayoutProps {
    children: ReactNode;
}

/**
 * Settings sub-layout mirroring Vue's `apps/panel/layouts/PanelSettingsLayout.vue`.
 */
export default function PanelSettingsLayout({
    children,
}: PanelSettingsLayoutProps) {
    const { url } = usePage();
    const { t } = useLocale();

    const sidebarNavItems = [
        { title: 'Profile', href: '/settings/profile' },
        { title: 'Security', href: '/settings/security' },
        { title: 'Appearance', href: '/settings/appearance' },
        { title: t('i18n::locale.settings.nav'), href: '/settings/locale' },
    ];

    return (
        <div>
            <Heading
                title="Settings"
                description="Manage your profile and account settings"
            />

            <div className="flex flex-col lg:flex-row lg:gap-12">
                <aside className="w-full max-w-xl lg:w-48">
                    <nav
                        className="flex flex-col gap-x-0 space-y-1"
                        aria-label="Settings"
                    >
                        {sidebarNavItems.map((item) => {
                            const active = url.startsWith(item.href);

                            return (
                                <Button
                                    key={item.href}
                                    variant="ghost"
                                    className={cn(
                                        'w-full justify-start',
                                        active && 'bg-muted',
                                    )}
                                    asChild
                                >
                                    <Link href={item.href}>{item.title}</Link>
                                </Button>
                            );
                        })}
                    </nav>
                </aside>

                <Separator className="my-6 lg:hidden" />

                <div className="flex-1 md:max-w-2xl">
                    <section className="max-w-xl space-y-12">
                        {children}
                    </section>
                </div>
            </div>
        </div>
    );
}
