import { Head } from '@inertiajs/react';
import { RegistryLayout } from '@artifact/registry/layouts';
import { Read, StoreDialog } from '@artifact/registry/partials/model';
import type { ModelCollection } from '@artifact/registry/types/model/model';
import HeadingSmall from '@/components/heading-small';
import { useLocale } from '@/hooks/use-locale';
import { show as artifact } from '@/routes/registry/artifact';
import { index } from '@/routes/model';
import type { BreadcrumbItem } from '@/types';

/**
 * Models index page matching Vue's `pages/Index.vue.stub` design.
 */
interface Props {
    data: ModelCollection;
}

export default function Index({ data }: Props) {
    const { t } = useLocale();

    const breadcrumbItems: BreadcrumbItem[] = [
        { title: t('registry::artifact.name'), href: artifact().url },
        { title: t('registry::model.plural_definite'), href: index().url },
    ];

    const title = t('presentation.index.title', {
        plural_definite: t('registry::model.plural_definite'),
    });
    const description = t('presentation.index.description', {
        plural_definite: t('registry::model.plural_definite'),
    });

    return (
        <>
            <Head title={title} />

            <RegistryLayout breadcrumbs={breadcrumbItems}>
                {/* Header with the create action — exact Vue bg-primary/3 ring-1 ring-primary/5 */}
                <div className="bg-primary/3 ring-primary/5 flex items-center justify-between p-4 ring-1">
                    <HeadingSmall title={title} description={description} />
                    <StoreDialog />
                </div>

                {/* Models table */}
                <Read models={data} />
            </RegistryLayout>
        </>
    );
}
