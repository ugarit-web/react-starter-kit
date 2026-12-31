import { Head } from '@inertiajs/react';
import { RegistryLayout } from '@artifact/registry/layouts';
import { Read, StoreDialog } from '@artifact/registry/partials/artifact';
import type { ArtifactCollection } from '@artifact/registry/types/artifact/artifact';
import HeadingSmall from '@/components/heading-small';
import { useLocale } from '@/hooks/use-locale';
import { show as artifact } from '@/routes/registry/artifact';
import { index } from '@/routes/artifact';
import type { BreadcrumbItem } from '@/types';

/**
 * Artifacts index page matching Vue's `pages/Index.vue.stub` design.
 */
interface Props {
    data: ArtifactCollection;
}

export default function Index({ data }: Props) {
    const { t } = useLocale();

    const breadcrumbItems: BreadcrumbItem[] = [
        { title: t('registry::artifact.name'), href: artifact().url },
        { title: t('registry::artifact.plural_definite'), href: index().url },
    ];

    const title = t('presentation.index.title', {
        plural_definite: t('registry::artifact.plural_definite'),
    });
    const description = t('presentation.index.description', {
        plural_definite: t('registry::artifact.plural_definite'),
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

                {/* Artifacts table */}
                <Read artifacts={data} />
            </RegistryLayout>
        </>
    );
}
