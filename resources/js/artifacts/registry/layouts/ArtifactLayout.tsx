import { Link } from '@inertiajs/react';
import { ArrowLeft } from 'lucide-react';
import type { ReactNode } from 'react';
import { RegistryLayout } from '@artifact/registry/layouts';
import type { Artifact } from '@artifact/registry/types/artifact/artifact';
import HeadingSmall from '@/components/heading-small';
import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';
import { useLocale } from '@/hooks/use-locale';
import { show as artifact } from '@/routes/registry/artifact';
import { index } from '@/routes/artifact';
import type { BreadcrumbItem } from '@/types';
import { toDisplayString } from '@/lib/formatValue';

interface Props {
    data: Artifact;
    children: ReactNode;
}

/**
 * Artifact detail layout matching Vue's `pages/Layout.vue.stub`.
 */
export default function ArtifactLayout({ data, children }: Props) {
    const { t } = useLocale();
    const record = (data ?? {}) as Record<string, unknown>;
    const label = toDisplayString(
        record.name ?? record.title ?? record.code ?? record.id,
    );

    const breadcrumbItems: BreadcrumbItem[] = [
        { title: t('registry::artifact.name'), href: artifact().url },
        { title: t('registry::artifact.plural_definite'), href: index().url },
        { title: label, href: '#' },
    ];

    return (
        <RegistryLayout breadcrumbs={breadcrumbItems}>
            <div className="bg-primary/3 ring-primary/5 flex items-center justify-between p-4 ring-1">
                <HeadingSmall
                    title={label || t('registry::artifact.singular')}
                    description={t('registry::artifact.singular')}
                />
                <Button asChild variant="outline" size="sm">
                    <Link href={index().url}>
                        <ArrowLeft className="me-1.5 size-4 rtl:rotate-180" />
                        {t('actions.back')}
                    </Link>
                </Button>
            </div>

            <Card className="p-6">{children}</Card>
        </RegistryLayout>
    );
}
