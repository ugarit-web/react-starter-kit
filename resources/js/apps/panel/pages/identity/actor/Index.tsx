import { Head } from '@inertiajs/react';
import { IdentityLayout } from '@artifact/identity/layouts';
import { Read, StoreDialog } from '@artifact/identity/partials/actor';
import type { ActorCollection } from '@artifact/identity/types/actor/actor';
import HeadingSmall from '@/components/heading-small';
import { useLocale } from '@/hooks/use-locale';
import { show as artifact } from '@/routes/identity/artifact';
import { index } from '@/routes/actor';
import type { BreadcrumbItem } from '@/types';

/**
 * Actors index page matching Vue's `pages/Index.vue.stub` design.
 */
interface Props {
    data: ActorCollection;
}

export default function Index({ data }: Props) {
    const { t } = useLocale();

    const breadcrumbItems: BreadcrumbItem[] = [
        { title: t('identity::artifact.name'), href: artifact().url },
        { title: t('identity::actor.plural_definite'), href: index().url },
    ];

    const title = t('presentation.index.title', {
        plural_definite: t('identity::actor.plural_definite'),
    });
    const description = t('presentation.index.description', {
        plural_definite: t('identity::actor.plural_definite'),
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

                {/* Actors table */}
                <Read actors={data} />
            </IdentityLayout>
        </>
    );
}
