import { Link, usePage } from '@inertiajs/react';
import { Globe, Menu, Moon, Sun, X } from 'lucide-react';
import { useState } from 'react';
import AppLogoIcon from '@/components/app-logo-icon';
import { Button } from '@/components/ui/button';
import {
    Sheet,
    SheetClose,
    SheetContent,
    SheetTitle,
    SheetTrigger,
} from '@/components/ui/sheet';
import { useAppearance } from '@/hooks/use-appearance';
import { useLocale } from '@/hooks/use-locale';
import { dashboard, home, login, register } from '@/routes';

/**
 * Clean, localized, RTL/LTR-aware public navigation bar mirroring Vue's `components/web/Header.vue`.
 */
export function WebHeader() {
    const page = usePage<{ auth?: { user?: unknown } }>();
    const [mobileMenuOpen, setMobileMenuOpen] = useState(false);

    const { appearance, updateAppearance } = useAppearance();
    const { locale, locales, isRtl, setLocale, t } = useLocale();

    const user = page.props.auth?.user ?? null;
    const localeCode = locale || 'ar';
    const homeHref = home().url;
    const loginHref = login().url;
    const registerHref = register().url;

    const alternateLocale =
        locales.find(
            (item) => item.code.split('-')[0].toLowerCase() !== localeCode,
        ) ?? null;

    const navItems = [
        { label: isRtl ? 'الرئيسية' : 'Home', href: homeHref },
        { label: isRtl ? 'الركائز' : 'Pillars', href: `${homeHref}#pillars` },
        {
            label: isRtl ? 'المعمارية' : 'Architecture',
            href: `${homeHref}#architecture`,
        },
    ];

    const handleToggleTheme = () => {
        updateAppearance(appearance === 'dark' ? 'light' : 'dark');
    };

    const handleSwitchLocale = () => {
        const nextCode = alternateLocale?.code ?? (isRtl ? 'en' : 'ar');
        void setLocale(nextCode);
    };

    return (
        <header className="sticky top-0 z-40 w-full border-b border-border/70 bg-card/90 backdrop-blur-md">
            <div className="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
                {/* Brand */}
                <Link
                    href={homeHref}
                    className="flex shrink-0 items-center gap-2.5 text-foreground transition-opacity hover:opacity-85"
                >
                    <AppLogoIcon className="size-9 text-primary" />
                    <div className="flex flex-col leading-none">
                        <span className="text-base font-bold tracking-tight text-foreground">
                            {isRtl ? 'أوغاريت' : 'Ugarit'}
                        </span>
                        <span className="text-[11px] font-medium text-muted-foreground">
                            {isRtl ? 'منظومة الويب' : 'Web Ecosystem'}
                        </span>
                    </div>
                </Link>

                {/* Desktop Navigation */}
                <nav
                    className="hidden items-center gap-1 md:flex"
                    aria-label={isRtl ? 'التنقل الرئيسي' : 'Main navigation'}
                >
                    {navItems.map((item) => (
                        <Link
                            key={item.href}
                            href={item.href}
                            className="rounded-md px-3 py-2 text-sm font-medium text-muted-foreground transition-colors hover:bg-muted/70 hover:text-foreground"
                        >
                            {item.label}
                        </Link>
                    ))}
                </nav>

                {/* Desktop Actions */}
                <div className="hidden items-center gap-2 md:flex">
                    <Button
                        variant="ghost"
                        size="icon"
                        onClick={handleSwitchLocale}
                        aria-label={isRtl ? 'Switch to English' : 'التبديل للعربية'}
                    >
                        <Globe className="size-4" />
                    </Button>
                    <Button
                        variant="ghost"
                        size="icon"
                        onClick={handleToggleTheme}
                        aria-label="Toggle theme"
                    >
                        {appearance === 'dark' ? (
                            <Sun className="size-4" />
                        ) : (
                            <Moon className="size-4" />
                        )}
                    </Button>

                    {user ? (
                        <Button asChild size="sm">
                            <Link href={dashboard()}>{t('pages.dashboard')}</Link>
                        </Button>
                    ) : (
                        <>
                            <Button asChild variant="ghost" size="sm">
                                <Link href={loginHref}>
                                    {isRtl ? 'دخول' : 'Log in'}
                                </Link>
                            </Button>
                            <Button asChild size="sm">
                                <Link href={registerHref}>
                                    {isRtl ? 'ابدأ الآن' : 'Get started'}
                                </Link>
                            </Button>
                        </>
                    )}
                </div>

                {/* Mobile Drawer */}
                <div className="flex items-center gap-1 md:hidden">
                    <Button
                        variant="ghost"
                        size="icon"
                        onClick={handleSwitchLocale}
                        aria-label="Switch language"
                    >
                        <Globe className="size-4" />
                    </Button>
                    <Button
                        variant="ghost"
                        size="icon"
                        onClick={handleToggleTheme}
                        aria-label="Toggle theme"
                    >
                        {appearance === 'dark' ? (
                            <Sun className="size-4" />
                        ) : (
                            <Moon className="size-4" />
                        )}
                    </Button>
                    <Sheet open={mobileMenuOpen} onOpenChange={setMobileMenuOpen}>
                        <SheetTrigger asChild>
                            <Button
                                variant="ghost"
                                size="icon"
                                aria-label="Menu"
                            >
                                <Menu className="size-5" />
                            </Button>
                        </SheetTrigger>
                        <SheetContent side={isRtl ? 'right' : 'left'}>
                            <div className="flex items-center justify-between border-b pb-4">
                                <SheetTitle>
                                    {isRtl ? 'أوغاريت' : 'Ugarit'}
                                </SheetTitle>
                                <SheetClose asChild>
                                    <Button variant="ghost" size="icon">
                                        <X className="size-4" />
                                    </Button>
                                </SheetClose>
                            </div>
                            <nav className="mt-4 flex flex-col gap-2">
                                {navItems.map((item) => (
                                    <Link
                                        key={item.href}
                                        href={item.href}
                                        onClick={() => setMobileMenuOpen(false)}
                                        className="rounded-md px-3 py-2 text-sm font-medium text-foreground hover:bg-muted"
                                    >
                                        {item.label}
                                    </Link>
                                ))}
                                <div className="mt-4 flex flex-col gap-2 border-t pt-4">
                                    {user ? (
                                        <Button asChild>
                                            <Link
                                                href={dashboard()}
                                                onClick={() =>
                                                    setMobileMenuOpen(false)
                                                }
                                            >
                                                {t('pages.dashboard')}
                                            </Link>
                                        </Button>
                                    ) : (
                                        <>
                                            <Button asChild variant="outline">
                                                <Link
                                                    href={loginHref}
                                                    onClick={() =>
                                                        setMobileMenuOpen(false)
                                                    }
                                                >
                                                    {isRtl ? 'دخول' : 'Log in'}
                                                </Link>
                                            </Button>
                                            <Button asChild>
                                                <Link
                                                    href={registerHref}
                                                    onClick={() =>
                                                        setMobileMenuOpen(false)
                                                    }
                                                >
                                                    {isRtl
                                                        ? 'ابدأ الآن'
                                                        : 'Get started'}
                                                </Link>
                                            </Button>
                                        </>
                                    )}
                                </div>
                            </nav>
                        </SheetContent>
                    </Sheet>
                </div>
            </div>
        </header>
    );
}
