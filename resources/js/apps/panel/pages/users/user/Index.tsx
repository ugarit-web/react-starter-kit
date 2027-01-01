import { Head } from '@inertiajs/react';
import { UsersLayout } from '@artifact/users/layouts';
import { Read, StoreDialog } from '@artifact/users/partials/user';
import type { UserCollection } from '@artifact/users/types/user/user';
import HeadingSmall from '@/components/heading-small';
import { useLocale } from '@/hooks/use-locale';
import { show as artifact } from '@/routes/users/artifact';
import { index } from '@/routes/user';
import type { BreadcrumbItem } from '@/types';

/**
 * Users index page matching Vue's `pages/Index.vue.stub` design.
 */
interface Props {
    data: UserCollection;
}

export default function Index({ data }: Props) {
    const { t } = useLocale();

    const breadcrumbItems: BreadcrumbItem[] = [
        { title: t('users::artifact.name'), href: artifact().url },
        { title: t('users::user.plural_definite'), href: index().url },
    ];

    const title = t('presentation.index.title', {
        plural_definite: t('users::user.plural_definite'),
    });
    const description = t('presentation.index.description', {
        plural_definite: t('users::user.plural_definite'),
    });

    return (
        <>
            <Head title={title} />

            <UsersLayout breadcrumbs={breadcrumbItems}>
                {/* Header with the create action — exact Vue bg-primary/3 ring-1 ring-primary/5 */}
                <div className="flex items-center justify-between bg-primary/3 p-4 ring-1 ring-primary/5">
                    <HeadingSmall title={title} description={description} />
                    <StoreDialog />
                </div>

                {/* Users table */}
                <Read users={data} />
            </UsersLayout>
        </>
    );
}

