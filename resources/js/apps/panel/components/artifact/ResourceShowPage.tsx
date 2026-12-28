import { Head, Link } from '@inertiajs/react';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { useLocale } from '@/hooks/use-locale';

interface ResourceShowPageProps {
    artifact: string;
    resource: string;
    data?: Record<string, unknown> | null;
    backHref?: string;
    editHref?: string;
}

/**
 * Reusable detail view page for any Ugarit artifact resource record.
 */
export function ResourceShowPage({
    artifact,
    resource,
    data,
    backHref,
    editHref,
}: ResourceShowPageProps) {
    const { t, dir } = useLocale();
    const record = data ?? {};
    const entries = Object.entries(record).filter(
        ([key]) => !key.startsWith('_'),
    );

    const heading =
        (typeof record.name === 'string' && record.name) ||
        (typeof record.title === 'string' && record.title) ||
        (typeof record.code === 'string' && record.code) ||
        t(`${artifact}::${resource}.singular`);

    return (
        <>
            <Head title={heading} />
            <div dir={dir} className="flex flex-1 flex-col gap-5 p-6">
                <div className="flex flex-wrap items-center justify-between gap-4 border-b border-border/60 pb-4">
                    <div>
                        <h1 className="text-xl font-semibold tracking-tight">
                            {heading}
                        </h1>
                        <div className="mt-1 flex items-center gap-2">
                            <Badge variant="outline" className="font-mono">
                                {artifact}
                            </Badge>
                            <Badge variant="secondary" className="font-mono">
                                {resource}
                            </Badge>
                        </div>
                    </div>
                    <div className="flex items-center gap-2">
                        {backHref && (
                            <Button asChild variant="outline" size="sm">
                                <Link href={backHref}>{t('actions.back')}</Link>
                            </Button>
                        )}
                        {editHref && (
                            <Button asChild size="sm">
                                <Link href={editHref}>{t('actions.edit')}</Link>
                            </Button>
                        )}
                    </div>
                </div>

                <Card>
                    <CardHeader>
                        <CardTitle className="text-base">
                            {t('pages.summary')}
                        </CardTitle>
                    </CardHeader>
                    <CardContent>
                        <dl className="grid gap-4 sm:grid-cols-2">
                            {entries.map(([key, value]) => (
                                <div key={key} className="space-y-1">
                                    <dt className="text-muted-foreground text-xs font-medium uppercase">
                                        {key.replaceAll('_', ' ')}
                                    </dt>
                                    <dd className="break-words text-sm">
                                        {value === null || value === undefined
                                            ? '—'
                                            : typeof value === 'object'
                                              ? JSON.stringify(value)
                                              : String(value)}
                                    </dd>
                                </div>
                            ))}
                        </dl>
                    </CardContent>
                </Card>
            </div>
        </>
    );
}
