import { Link, usePage } from '@inertiajs/react';
import type { ReactNode } from 'react';
import LogoIcon from '@/components/shared/brand/LogoIcon';
import { useLocale } from '@/hooks/use-locale';

interface AuthSimpleLayoutProps {
    title?: string;
    description?: string;
    children: ReactNode;
}

/**
 * Simple centered authentication layout mirroring Vue's `AuthSimpleLayout.vue`.
 */
export default function AuthSimpleLayout({
    title = '',
    description = '',
    children,
}: AuthSimpleLayoutProps) {
    const page = usePage<{ locale?: { code?: string } | null }>();
    const { dir } = useLocale();
    const localeCode = page.props.locale?.code || '';
    const homeHref = localeCode ? `/${localeCode}` : '/';

    return (
        <div
            dir={dir}
            className="flex min-h-svh flex-col items-center justify-center gap-6 bg-background p-6 md:p-10"
        >
            <div className="w-full max-w-sm">
                <div className="flex flex-col gap-8">
                    <div className="flex flex-col items-center gap-4">
                        <Link
                            href={homeHref}
                            className="flex flex-col items-center gap-2 font-medium"
                        >
                            <div className="mb-1 flex size-9 items-center justify-center rounded-md">
                                <LogoIcon className="size-9 fill-current text-[var(--foreground)] dark:text-white" />
                            </div>
                            <span className="sr-only">{title}</span>
                        </Link>
                        {(title || description) && (
                            <div className="space-y-2 text-center">
                                {title && (
                                    <h1 className="text-xl font-medium">
                                        {title}
                                    </h1>
                                )}
                                {description && (
                                    <p className="text-center text-sm text-muted-foreground">
                                        {description}
                                    </p>
                                )}
                            </div>
                        )}
                    </div>
                    {children}
                </div>
            </div>
        </div>
    );
}
