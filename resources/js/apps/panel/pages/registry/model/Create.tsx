import { Head } from '@inertiajs/react';
import { RegistryLayout } from '@artifact/registry/layouts';
import { StoreDialog } from '@artifact/registry/partials/model';
import HeadingSmall from '@/components/heading-small';
import { useLocale } from '@/hooks/use-locale';
import { show as artifact } from '@/routes/registry/artifact';
import { index } from '@/routes/model';
import type { BreadcrumbItem } from '@/types';

/**
 * Model create page matching Vue's `pages/Create.vue.stub`.
 */
export default function Create() {
    const { t } = useLocale();

    const breadcrumbItems: BreadcrumbItem[] = [
        { title: t('registry::artifact.name'), href: artifact().url },
        { title: t('registry::model.plural_definite'), href: index().url },
        { title: t('actions.create'), href: '#' },
    ];

    return (
        <>
            <Head
                title={`${t('actions.create')} - ${t('registry::model.singular')}`}
            />

            <RegistryLayout breadcrumbs={breadcrumbItems}>
                <div className="bg-primary/3 ring-primary/5 flex items-center justify-between p-4 ring-1">
                    <HeadingSmall
                        title={t('actions.create')}
                        description={t('registry::model.singular')}
                    />
                    <StoreDialog />
                </div>
            </RegistryLayout>
        </>
    );
}
