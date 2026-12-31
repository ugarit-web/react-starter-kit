import { Head } from '@inertiajs/react';
import { IdentityLayout } from '@artifact/identity/layouts';
import { UpdateDialog } from '@artifact/identity/partials/entity';
import type { Entity } from '@artifact/identity/types/entity/entity';
import HeadingSmall from '@/components/heading-small';
import { useLocale } from '@/hooks/use-locale';
import { show as artifact } from '@/routes/identity/artifact';
import { index } from '@/routes/entity';
import type { BreadcrumbItem } from '@/types';

interface Props {
    data: Entity;
}

/**
 * Entity edit page matching Vue's `pages/Edit.vue.stub`.
 */
export default function Edit({ data }: Props) {
    const { t } = useLocale();

    const breadcrumbItems: BreadcrumbItem[] = [
        { title: t('identity::artifact.name'), href: artifact().url },
        { title: t('identity::entity.plural_definite'), href: index().url },
        { title: t('actions.edit'), href: '#' },
    ];

    return (
        <>
            <Head
                title={`${t('actions.edit')} - ${t('identity::entity.singular')}`}
            />

            <IdentityLayout breadcrumbs={breadcrumbItems}>
                <div className="bg-primary/3 ring-primary/5 flex items-center justify-between p-4 ring-1">
                    <HeadingSmall
                        title={t('actions.edit')}
                        description={t('identity::entity.singular')}
                    />
                    <UpdateDialog
                        record={data as unknown as Record<string, unknown>}
                    />
                </div>
            </IdentityLayout>
        </>
    );
}
