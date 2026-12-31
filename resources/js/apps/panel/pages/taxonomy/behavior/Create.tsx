import { Head } from '@inertiajs/react';
import { TaxonomyLayout } from '@artifact/taxonomy/layouts';
import { StoreDialog } from '@artifact/taxonomy/partials/behavior';
import HeadingSmall from '@/components/heading-small';
import { useLocale } from '@/hooks/use-locale';
import { show as artifact } from '@/routes/taxonomy/artifact';
import { index } from '@/routes/behavior';
import type { BreadcrumbItem } from '@/types';

/**
 * Behavior create page matching Vue's `pages/Create.vue.stub`.
 */
export default function Create() {
    const { t } = useLocale();

    const breadcrumbItems: BreadcrumbItem[] = [
        { title: t('taxonomy::artifact.name'), href: artifact().url },
        { title: t('taxonomy::behavior.plural_definite'), href: index().url },
        { title: t('actions.create'), href: '#' },
    ];

    return (
        <>
            <Head
                title={`${t('actions.create')} - ${t('taxonomy::behavior.singular')}`}
            />

            <TaxonomyLayout breadcrumbs={breadcrumbItems}>
                <div className="bg-primary/3 ring-primary/5 flex items-center justify-between p-4 ring-1">
                    <HeadingSmall
                        title={t('actions.create')}
                        description={t('taxonomy::behavior.singular')}
                    />
                    <StoreDialog />
                </div>
            </TaxonomyLayout>
        </>
    );
}
