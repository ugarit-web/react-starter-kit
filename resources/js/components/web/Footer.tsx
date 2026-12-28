import { Link, usePage } from '@inertiajs/react';
import AppLogoIcon from '@/components/app-logo-icon';
import { useLocale } from '@/hooks/use-locale';

/**
 * Minimal localized footer mirroring Vue's `components/web/Footer.vue`.
 */
export function WebFooter() {
    const page = usePage<{ auth?: { user?: unknown } }>();
    const user = page.props.auth?.user ?? null;
    const { locale, isRtl, t } = useLocale();

    const localeCode = locale || 'ar';
    const homeHref = `/${localeCode}`;
    const loginHref = `/${localeCode}/login`;
    const registerHref = `/${localeCode}/register`;

    return (
        <footer className="mt-auto w-full border-t border-border/70 bg-card">
            <div className="mx-auto flex max-w-6xl flex-col gap-6 px-4 py-8 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
                {/* Brand & Attribution */}
                <div className="flex flex-col gap-2">
                    <Link
                        href={homeHref}
                        className="inline-flex w-fit items-center gap-2.5 text-foreground"
                    >
                        <AppLogoIcon className="size-7 text-primary" />
                        <span className="text-sm font-bold text-foreground">
                            {isRtl ? 'منظومة أوغاريت' : 'Ugarit Ecosystem'}
                        </span>
                    </Link>
                    <p className="text-xs text-muted-foreground">
                        {isRtl
                            ? '© 2026 أوغاريت — إطار عمل عربي مستقل لتطوير تطبيقات الويب.'
                            : '© 2026 Ugarit — An independent web application ecosystem.'}
                    </p>
                </div>

                {/* Minimal localized links */}
                <nav className="flex flex-wrap items-center gap-5 text-sm font-medium text-muted-foreground">
                    <Link
                        href={`${homeHref}#pillars`}
                        className="transition-colors hover:text-primary"
                    >
                        {isRtl ? 'الركائز' : 'Pillars'}
                    </Link>
                    <Link
                        href={`${homeHref}#architecture`}
                        className="transition-colors hover:text-primary"
                    >
                        {isRtl ? 'المعمارية' : 'Architecture'}
                    </Link>
                    {user ? (
                        <Link
                            href="/panel"
                            className="transition-colors hover:text-primary"
                        >
                            {t('pages.dashboard')}
                        </Link>
                    ) : (
                        <>
                            <Link
                                href={loginHref}
                                className="transition-colors hover:text-primary"
                            >
                                {isRtl ? 'دخول' : 'Log in'}
                            </Link>
                            <Link
                                href={registerHref}
                                className="text-primary transition-colors hover:text-primary/80"
                            >
                                {isRtl ? 'ابدأ الآن' : 'Get started'}
                            </Link>
                        </>
                    )}
                </nav>
            </div>
        </footer>
    );
}
