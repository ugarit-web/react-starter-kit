import { Head } from '@inertiajs/react';
import { UsersLayout } from '@artifact/users/layouts';
import { UpdateDialog } from '@artifact/users/partials/user';
import type { User } from '@artifact/users/types/user/user';
import HeadingSmall from '@/components/heading-small';
import { useLocale } from '@/hooks/use-locale';
import { show as artifact } from '@/routes/users/artifact';
import { index } from '@/routes/user';
import type { BreadcrumbItem } from '@/types';

interface Props {
    data: User;
}

/**
 * User edit page matching Vue's `pages/Edit.vue.stub`.
 */
export default function Edit({ data }: Props) {
    const { t } = useLocale();

    const breadcrumbItems: BreadcrumbItem[] = [
        { title: t('users::artifact.name'), href: artifact().url },
        { title: t('users::user.plural_definite'), href: index().url },
        { title: t('actions.edit'), href: '#' },
    ];

    return (
        <>
            <Head title={`${t('actions.edit')} - ${t('users::user.singular')}`} />

            <UsersLayout breadcrumbs={breadcrumbItems}>
                <div className="flex items-center justify-between bg-primary/3 p-4 ring-1 ring-primary/5">
                    <HeadingSmall
                        title={t('actions.edit')}
                        description={t('users::user.singular')}
                    />
                    <UpdateDialog record={data as unknown as Record<string, unknown>} />
                </div>
            </UsersLayout>
        </>
    );
}

