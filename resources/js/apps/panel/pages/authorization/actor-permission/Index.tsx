import { Head } from '@inertiajs/react';
import { AuthorizationLayout } from '@artifact/authorization/layouts';
import {
    Read,
    StoreDialog,
} from '@artifact/authorization/partials/actor-permission';
import type { ActorPermissionCollection } from '@artifact/authorization/types/actor-permission/actor-permission';
import HeadingSmall from '@/components/heading-small';
import { useLocale } from '@/hooks/use-locale';
import { show as artifact } from '@/routes/authorization/artifact';
import { index } from '@/routes/actor-permission';
import type { BreadcrumbItem } from '@/types';

/**
 * ActorPermissions index page matching Vue's `pages/Index.vue.stub` design.
 */
interface Props {
    data: ActorPermissionCollection;
}

export default function Index({ data }: Props) {
    const { t } = useLocale();

    const breadcrumbItems: BreadcrumbItem[] = [
        { title: t('authorization::artifact.name'), href: artifact().url },
        {
            title: t('authorization::actor_permission.plural_definite'),
            href: index().url,
        },
    ];

    const title = t('presentation.index.title', {
        plural_definite: t('authorization::actor_permission.plural_definite'),
    });
    const description = t('presentation.index.description', {
        plural_definite: t('authorization::actor_permission.plural_definite'),
    });

    return (
        <>
            <Head title={title} />

            <AuthorizationLayout breadcrumbs={breadcrumbItems}>
                {/* Header with the create action — exact Vue bg-primary/3 ring-1 ring-primary/5 */}
                <div className="bg-primary/3 ring-primary/5 flex items-center justify-between p-4 ring-1">
                    <HeadingSmall title={title} description={description} />
                    <StoreDialog />
                </div>

                {/* ActorPermissions table */}
                <Read actorPermissions={data} />
            </AuthorizationLayout>
        </>
    );
}
