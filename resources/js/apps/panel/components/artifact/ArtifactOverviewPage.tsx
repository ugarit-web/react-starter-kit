import { Head, Link } from '@inertiajs/react';
import { Boxes, CalendarPlus, Database, Languages } from 'lucide-react';
import { Badge } from '@/components/ui/badge';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { useLocale } from '@/hooks/use-locale';

export interface ArtifactSummaryEntity {
    key?: string;
    name?: string;
    lang?: string;
    url?: string | null;
    count?: number;
    records?: number;
    translatable?: boolean;
}

export interface ArtifactSummaryData {
    stats?: {
        entities?: number;
        records?: number;
        created_this_month?: number;
        translations?: number;
        translatable?: number;
    };
    entities?: ArtifactSummaryEntity[];
    activity?: Array<{
        id?: string | number;
        title?: string;
        description?: string;
        action?: string;
        created_at?: string;
    }>;
    [key: string]: unknown;
}

interface ArtifactOverviewPageProps {
    artifact: string;
    title?: string;
    data?: ArtifactSummaryData | null;
    links?: Array<{ label: string; href: string }>;
}

/**
 * Reusable overview/summary page for any Ugarit modular artifact in React.
 */
export function ArtifactOverviewPage({
    artifact,
    title,
    data,
    links = [],
}: ArtifactOverviewPageProps) {
    const { t, dir } = useLocale();
    const resolvedTitle = title ?? t(`${artifact}::artifact.name`);
    const stats = data?.stats ?? {};
    const entities = data?.entities ?? [];
    const statCards = [
        { key: 'entities', label: t('summary.stats.entities'), value: stats.entities ?? entities.length, icon: Boxes },
        { key: 'records', label: t('summary.stats.records'), value: stats.records ?? 0, icon: Database },
        { key: 'created_this_month', label: t('summary.stats.created_this_month'), value: stats.created_this_month ?? 0, icon: CalendarPlus },
        { key: 'translations', label: t('summary.stats.translations'), value: stats.translations ?? 0, icon: Languages },
    ];

    return (
        <>
            <Head title={resolvedTitle} />
            <div dir={dir} className="flex flex-1 flex-col gap-6 p-6">
                <div className="flex flex-wrap items-center justify-between gap-4 border-b border-border/60 pb-4">
                    <div>
                        <h1 className="text-2xl font-semibold tracking-tight">
                            {resolvedTitle}
                        </h1>
                        <p className="text-muted-foreground text-sm">
                            {t('pages.summary')}
                        </p>
                    </div>
                    <Badge variant="outline" className="font-mono">
                        {artifact}
                    </Badge>
                </div>

                <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    {statCards.map((stat) => {
                        const Icon = stat.icon;
                        return (
                            <Card key={stat.key}>
                                <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                                    <CardTitle className="text-sm font-medium">
                                        {stat.label}
                                    </CardTitle>
                                    <Icon className="text-muted-foreground size-4" />
                                </CardHeader>
                                <CardContent>
                                    <div className="text-2xl font-bold">
                                        {stat.value}
                                    </div>
                                </CardContent>
                            </Card>
                        );
                    })}
                </div>

                {(entities.length > 0 || links.length > 0) && (
                    <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        {entities.map((entity, idx) => {
                            const label = entity.lang
                                ? t(`${artifact}::${entity.lang}.plural_definite`)
                                : (entity.name ?? entity.key ?? `Entity ${idx + 1}`);
                            const count = entity.records ?? entity.count ?? 0;

                            return (
                                <Card key={entity.key ?? entity.name ?? idx}>
                                    <CardHeader className="pb-2">
                                        <CardTitle className="flex items-center justify-between text-base">
                                            <span>{label}</span>
                                            <Badge variant="secondary" className="font-mono">
                                                {count}
                                            </Badge>
                                        </CardTitle>
                                    </CardHeader>
                                    <CardContent>
                                        {entity.url ? (
                                            <Link
                                                href={entity.url}
                                                className="text-primary text-sm font-medium hover:underline"
                                            >
                                                {t('actions.show')}
                                            </Link>
                                        ) : null}
                                    </CardContent>
                                </Card>
                            );
                        })}

                        {entities.length === 0 &&
                            links.map((link) => (
                                <Card key={link.href}>
                                    <CardHeader className="pb-2">
                                        <CardTitle className="text-base">
                                            <Link
                                                href={link.href}
                                                className="hover:text-primary hover:underline"
                                            >
                                                {link.label}
                                            </Link>
                                        </CardTitle>
                                    </CardHeader>
                                </Card>
                            ))}
                    </div>
                )}
            </div>
        </>
    );
}
