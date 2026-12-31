import { Head } from '@inertiajs/react';
import { IdentityLayout } from '@artifact/identity/layouts';
import { Read, StoreDialog } from '@artifact/identity/partials/entity';
import type { EntityCollection } from '@artifact/identity/types/entity/entity';
import HeadingSmall from '@/components/heading-small';
import { useLocale } from '@/hooks/use-locale';
import { show as artifact } from '@/routes/identity/artifact';
import { index } from '@/routes/entity';
import type { BreadcrumbItem } from '@/types';

/**
 * Entities index page matching Vue's `pages/Index.vue.stub` design.
 */
interface Props {
    data: EntityCollection;
}

export default function Index({ data }: Props) {
    const { t } = useLocale();

    const breadcrumbItems: BreadcrumbItem[] = [
        { title: t('identity::artifact.name'), href: artifact().url },
        { title: t('identity::entity.plural_definite'), href: index().url },
    ];

    const title = t('presentation.index.title', {
        plural_definite: t('identity::entity.plural_definite'),
    });
    const description = t('presentation.index.description', {
        plural_definite: t('identity::entity.plural_definite'),
    });

    return (
        <>
            <Head title={title} />

            <IdentityLayout breadcrumbs={breadcrumbItems}>
                {/* Header with the create action — exact Vue bg-primary/3 ring-1 ring-primary/5 */}
                <div className="bg-primary/3 ring-primary/5 flex items-center justify-between p-4 ring-1">
                    <HeadingSmall title={title} description={description} />
                    <StoreDialog />
                </div>

                {/* Entities table */}
                <Read entities={data} />
            </IdentityLayout>
        </>
    );
}
