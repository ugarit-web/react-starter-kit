import { Head } from '@inertiajs/react';
import { TaxonomyLayout } from '@artifact/taxonomy/layouts';
import { UpdateDialog } from '@artifact/taxonomy/partials/behavior';
import type { Behavior } from '@artifact/taxonomy/types/behavior/behavior';
import HeadingSmall from '@/components/heading-small';
import { useLocale } from '@/hooks/use-locale';
import { show as artifact } from '@/routes/taxonomy/artifact';
import { index } from '@/routes/behavior';
import type { BreadcrumbItem } from '@/types';

interface Props {
    data: Behavior;
}

/**
 * Behavior edit page matching Vue's `pages/Edit.vue.stub`.
 */
export default function Edit({ data }: Props) {
    const { t } = useLocale();

    const breadcrumbItems: BreadcrumbItem[] = [
        { title: t('taxonomy::artifact.name'), href: artifact().url },
        { title: t('taxonomy::behavior.plural_definite'), href: index().url },
        { title: t('actions.edit'), href: '#' },
    ];

    return (
        <>
            <Head
                title={`${t('actions.edit')} - ${t('taxonomy::behavior.singular')}`}
            />

            <TaxonomyLayout breadcrumbs={breadcrumbItems}>
                <div className="bg-primary/3 ring-primary/5 flex items-center justify-between p-4 ring-1">
                    <HeadingSmall
                        title={t('actions.edit')}
                        description={t('taxonomy::behavior.singular')}
                    />
                    <UpdateDialog
                        record={data as unknown as Record<string, unknown>}
                    />
                </div>
            </TaxonomyLayout>
        </>
    );
}
