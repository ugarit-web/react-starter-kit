import { Head, Link, usePage } from '@inertiajs/react';
import {
    ArrowLeft,
    ArrowRight,
    Box,
    CheckCircle2,
    GitBranch,
    Layers,
    Palette,
    ShieldCheck,
    Terminal,
} from 'lucide-react';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { useLocale } from '@/hooks/use-locale';
import { dashboard, login, register } from '@/routes';

/**
 * Welcome Page — Ugarit React Web Application
 * Mirrors the official Ugarit Design System (70-20-10 balance):
 * - 70% Dominant Surface: Mist canvas (#F5F5F5) & crisp White cards (#FFFFFF)
 * - 20% Structure & Hierarchy: Ink (#16211C), Graphite (#333333), subtle borders
 * - 10% Accent: Ugarit Green (#14A800) strictly reserved for CTAs, badges, and key icons
 */
export default function Welcome() {
    const page = usePage<{ auth?: { user?: unknown } }>();
    const user = page.props.auth?.user ?? null;
    const { isRtl, dir, t } = useLocale();

    const ArrowIcon = isRtl ? ArrowLeft : ArrowRight;
    const loginHref = login();
    const registerHref = register();

    const pillars = [
        {
            icon: Layers,
            title: isRtl ? 'نواة برمجية مستقلة' : 'Independent Core',
            description: isRtl
                ? 'حزم معزولة بالكامل تحت منظمة ugaritco مع أداة سطر الأوامر scribe دون أي اعتماديات خارجية قديمة.'
                : 'Fully isolated packages under ugaritco powered by the scribe CLI with zero legacy external dependencies.',
        },
        {
            icon: Box,
            title: isRtl ? 'معمارية الأرتيفاكتس (ADA)' : 'Artifact Architecture',
            description: isRtl
                ? 'عزل كامل للنماذج والمستودعات والقدرات والترجمات في موديولات مستقلة للهوية والموارد البشرية والتاكسونومي.'
                : 'Clean modular boundaries isolating models, repositories, capabilities, and translations in artifacts.',
        },
        {
            icon: Palette,
            title: isRtl ? 'نظام تصميم متوازن' : 'Balanced Design System',
            description: isRtl
                ? 'تطبيق قاعدة 70-20-10 بأرضيات هادئة ونصوص عالية التباين واستخدام اللون الأخضر كلكنة تفاعلية فقط.'
                : 'Strict 70-20-10 color balance with calm surfaces, sharp typography, and green reserved purely as an accent.',
        },
    ];

    const flowSteps = [
        'Request',
        'Parcel',
        'Feature / Capability',
        'Repository',
        'Outcome',
    ];

    const labHighlights = [
        {
            icon: ShieldCheck,
            label: isRtl ? 'نماذج افتراضية' : 'Virtual Models',
            value: 'VirtualEntity',
        },
        {
            icon: GitBranch,
            label: isRtl ? 'موديولات نشطة' : 'Active Artifacts',
            value: 'hr · identity · taxonomy',
        },
        {
            icon: Terminal,
            label: isRtl ? 'أداة التوليد' : 'Codegen CLI',
            value: 'php scribe',
        },
    ];

    return (
        <>
            <Head title={t('pages.welcome')} />

            <div
                dir={dir}
                className="flex flex-col gap-10 md:gap-14"
            >
                {/* Hero Section */}
                <section className="relative overflow-hidden rounded-2xl border border-border/70 bg-card p-6 shadow-xs sm:p-10 md:p-12">
                    <div
                        className="pointer-events-none absolute -top-28 end-0 size-72 rounded-full bg-primary/5 blur-3xl"
                        aria-hidden="true"
                    />

                    <div className="relative flex flex-col gap-6">
                        <div className="flex flex-wrap items-center gap-2">
                            <Badge
                                variant="secondary"
                                className="gap-1.5 border border-primary/20 bg-[#EAF6E8] px-3 py-1 text-[#14A800] dark:bg-primary/15"
                            >
                                <CheckCircle2 className="size-3.5" />
                                <span>
                                    {isRtl
                                        ? 'مختبر أوغاريت — React'
                                        : 'Ugarit Lab — React'}
                                </span>
                            </Badge>
                            <Badge variant="outline" className="font-mono text-xs">
                                16 Shared Artifacts
                            </Badge>
                        </div>

                        <div className="max-w-3xl space-y-4">
                            <h1 className="text-3xl font-bold tracking-tight text-foreground sm:text-4xl md:text-5xl">
                                {isRtl
                                    ? 'إطار أوغاريت لبناء أنظمة عربية مستقلة وعصرية'
                                    : 'Ugarit Framework for Sovereign, Modular Web Systems'}
                            </h1>
                            <p className="text-base leading-relaxed text-muted-foreground sm:text-lg">
                                {isRtl
                                    ? 'أبجدية برمجية مستقلة تفصل بين النطاقات والأرتيفاكتس وتوحّد تجربة التصميم والأداء بين Vue و React.'
                                    : 'A sovereign software alphabet separating domain artifacts and delivering unified design and performance across Vue and React.'}
                            </p>
                        </div>

                        <div className="flex flex-wrap items-center gap-3 pt-2">
                            {user ? (
                                <Button asChild size="lg">
                                    <Link href={dashboard()} className="gap-2">
                                        <span>
                                            {isRtl ? 'فتح لوحة التحكم' : 'Open Panel'}
                                        </span>
                                        <ArrowIcon className="size-4" />
                                    </Link>
                                </Button>
                            ) : (
                                <>
                                    <Button asChild size="lg">
                                        <Link href={loginHref} className="gap-2">
                                            <span>
                                                {isRtl ? 'تسجيل الدخول' : 'Sign In'}
                                            </span>
                                            <ArrowIcon className="size-4" />
                                        </Link>
                                    </Button>
                                    <Button asChild variant="outline" size="lg">
                                        <Link href={registerHref}>
                                            {isRtl ? 'إنشاء حساب' : 'Create Account'}
                                        </Link>
                                    </Button>
                                </>
                            )}
                        </div>
                    </div>
                </section>

                {/* Pillars Section */}
                <section className="grid gap-5 md:grid-cols-3">
                    {pillars.map(({ icon: Icon, title, description }) => (
                        <Card
                            key={title}
                            className="border-border/70 bg-card shadow-xs"
                        >
                            <CardHeader className="space-y-3">
                                <div className="flex size-10 items-center justify-center rounded-lg bg-[#EAF6E8] text-[#14A800] dark:bg-primary/15">
                                    <Icon className="size-5" />
                                </div>
                                <CardTitle className="text-lg">{title}</CardTitle>
                            </CardHeader>
                            <CardContent>
                                <p className="text-sm leading-relaxed text-muted-foreground">
                                    {description}
                                </p>
                            </CardContent>
                        </Card>
                    ))}
                </section>

                {/* Architectural Flow Strip */}
                <section className="rounded-2xl border border-border/70 bg-card p-6 shadow-xs sm:p-8">
                    <div className="mb-4 flex items-center justify-between gap-2">
                        <h2 className="text-lg font-semibold">
                            {isRtl ? 'سلسلة التدفق المعماري الإلزامي' : 'Mandatory Architectural Flow'}
                        </h2>
                        <Badge variant="outline" className="font-mono text-xs">
                            ADA Flow
                        </Badge>
                    </div>
                    <div className="flex flex-wrap items-center gap-2">
                        {flowSteps.map((step, idx) => (
                            <div key={step} className="flex items-center gap-2">
                                <span className="rounded-md border border-border bg-muted/60 px-3 py-1.5 font-mono text-xs font-medium text-foreground">
                                    {step}
                                </span>
                                {idx < flowSteps.length - 1 && (
                                    <ArrowIcon className="size-4 text-[#14A800]" />
                                )}
                            </div>
                        ))}
                    </div>
                </section>

                {/* Lab Highlights */}
                <section className="grid gap-4 sm:grid-cols-3">
                    {labHighlights.map(({ icon: Icon, label, value }) => (
                        <Card
                            key={label}
                            className="border-border/70 bg-card shadow-xs"
                        >
                            <CardContent className="flex items-center gap-4 p-5">
                                <div className="flex size-10 shrink-0 items-center justify-center rounded-lg bg-[#EAF6E8] text-[#14A800] dark:bg-primary/15">
                                    <Icon className="size-5" />
                                </div>
                                <div className="min-w-0">
                                    <p className="text-xs text-muted-foreground">
                                        {label}
                                    </p>
                                    <p className="truncate font-mono text-sm font-semibold text-foreground">
                                        {value}
                                    </p>
                                </div>
                            </CardContent>
                        </Card>
                    ))}
                </section>
            </div>
        </>
    );
}
