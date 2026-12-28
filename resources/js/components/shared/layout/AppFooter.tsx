import { Link, usePage } from '@inertiajs/react';
import { useLocale } from '@/hooks/use-locale';

/**
 * Exact React counterpart of Vue's `AppFooter.vue`.
 * Displays bold green ecosystem slug + monospace version badge + localized policy links.
 */
export function AppFooter() {
    const page = usePage<{ version?: string | number }>();
    const { t } = useLocale();

    const ecosystemName = t('app.slug') || 'Ugarit';
    const version = page.props.version ? String(page.props.version) : '';

    const policyLinks = [
        { id: 'privacy', labelKey: 'app.privacy_policy', href: '#' },
        { id: 'terms', labelKey: 'app.terms_and_conditions', href: '#' },
    ];

    return (
        <footer className="w-full border-t border-border/40 bg-background/80 px-6 py-4 text-foreground backdrop-blur-sm">
            <div className="flex flex-col items-center justify-between gap-4 md:flex-row">
                <span className="flex items-center gap-2 text-xs font-medium text-foreground/90">
                    <span className="font-bold text-primary">
                        {ecosystemName}
                    </span>
                    {version && (
                        <span className="rounded-subtle bg-primary/10 px-1.5 py-0.5 font-mono text-[10px] text-primary">
                            v{version}
                        </span>
                    )}
                </span>

                <nav
                    aria-label={t('app.footer_navigation')}
                    className="md:ms-auto"
                >
                    <ul className="flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-xs font-medium text-muted-foreground">
                        {policyLinks.map((link) => (
                            <li key={link.id}>
                                <Link
                                    href={link.href}
                                    className="transition-colors hover:text-primary"
                                >
                                    {t(link.labelKey)}
                                </Link>
                            </li>
                        ))}
                    </ul>
                </nav>
            </div>
        </footer>
    );
}

export default AppFooter;
