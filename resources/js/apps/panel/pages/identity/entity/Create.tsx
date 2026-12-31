import { Head } from '@inertiajs/react';
import { IdentityLayout } from '@artifact/identity/layouts';
import { StoreDialog } from '@artifact/identity/partials/entity';
import HeadingSmall from '@/components/heading-small';
import { useLocale } from '@/hooks/use-locale';
import { show as artifact } from '@/routes/identity/artifact';
import { index } from '@/routes/entity';
import type { BreadcrumbItem } from '@/types';

/**
 * Entity create page matching Vue's `pages/Create.vue.stub`.
 */
export default function Create() {
    const { t } = useLocale();

    const breadcrumbItems: BreadcrumbItem[] = [
        { title: t('identity::artifact.name'), href: artifact().url },
        { title: t('identity::entity.plural_definite'), href: index().url },
        { title: t('actions.create'), href: '#' },
    ];

    return (
        <>
            <Head
                title={`${t('actions.create')} - ${t('identity::entity.singular')}`}
            />

            <IdentityLayout breadcrumbs={breadcrumbItems}>
                <div className="bg-primary/3 ring-primary/5 flex items-center justify-between p-4 ring-1">
                    <HeadingSmall
                        title={t('actions.create')}
                        description={t('identity::entity.singular')}
                    />
                    <StoreDialog />
                </div>
            </IdentityLayout>
        </>
    );
}
