import { Head } from '@inertiajs/react';
import { TaxonomyLayout } from '@artifact/taxonomy/layouts';
import { Read, StoreDialog } from '@artifact/taxonomy/partials/group';
import type { GroupCollection } from '@artifact/taxonomy/types/group/group';
import HeadingSmall from '@/components/heading-small';
import { useLocale } from '@/hooks/use-locale';
import { show as artifact } from '@/routes/taxonomy/artifact';
import { index } from '@/routes/group';
import type { BreadcrumbItem } from '@/types';

/**
 * Groups index page matching Vue's `pages/Index.vue.stub` design.
 */
interface Props {
    data: GroupCollection;
}

export default function Index({ data }: Props) {
    const { t } = useLocale();

    const breadcrumbItems: BreadcrumbItem[] = [
        { title: t('taxonomy::artifact.name'), href: artifact().url },
        { title: t('taxonomy::group.plural_definite'), href: index().url },
    ];

    const title = t('presentation.index.title', {
        plural_definite: t('taxonomy::group.plural_definite'),
    });
    const description = t('presentation.index.description', {
        plural_definite: t('taxonomy::group.plural_definite'),
    });

    return (
        <>
            <Head title={title} />

            <TaxonomyLayout breadcrumbs={breadcrumbItems}>
                {/* Header with the create action — exact Vue bg-primary/3 ring-1 ring-primary/5 */}
                <div className="bg-primary/3 ring-primary/5 flex items-center justify-between p-4 ring-1">
                    <HeadingSmall title={title} description={description} />
                    <StoreDialog />
                </div>

                {/* Groups table */}
                <Read groups={data} />
            </TaxonomyLayout>
        </>
    );
}
