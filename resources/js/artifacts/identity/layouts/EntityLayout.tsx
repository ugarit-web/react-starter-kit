import { Link } from '@inertiajs/react';
import { ArrowLeft } from 'lucide-react';
import type { ReactNode } from 'react';
import { IdentityLayout } from '@artifact/identity/layouts';
import type { Entity } from '@artifact/identity/types/entity/entity';
import HeadingSmall from '@/components/heading-small';
import { Button } from '@/components/ui/button';
import { Card } from '@/components/ui/card';
import { useLocale } from '@/hooks/use-locale';
import { show as artifact } from '@/routes/identity/artifact';
import { index } from '@/routes/entity';
import type { BreadcrumbItem } from '@/types';
import { toDisplayString } from '@/lib/formatValue';

interface Props {
    data: Entity;
    children: ReactNode;
}

/**
 * Entity detail layout matching Vue's `pages/Layout.vue.stub`.
 */
export default function EntityLayout({ data, children }: Props) {
    const { t } = useLocale();
    const record = (data ?? {}) as Record<string, unknown>;
    const label = toDisplayString(
        record.name ?? record.title ?? record.code ?? record.id,
    );

    const breadcrumbItems: BreadcrumbItem[] = [
        { title: t('identity::artifact.name'), href: artifact().url },
        { title: t('identity::entity.plural_definite'), href: index().url },
        { title: label, href: '#' },
    ];

    return (
        <IdentityLayout breadcrumbs={breadcrumbItems}>
            <div className="bg-primary/3 ring-primary/5 flex items-center justify-between p-4 ring-1">
                <HeadingSmall
                    title={label || t('identity::entity.singular')}
                    description={t('identity::entity.singular')}
                />
                <Button asChild variant="outline" size="sm">
                    <Link href={index().url}>
                        <ArrowLeft className="me-1.5 size-4 rtl:rotate-180" />
                        {t('actions.back')}
                    </Link>
                </Button>
            </div>

            <Card className="p-6">{children}</Card>
        </IdentityLayout>
    );
}
