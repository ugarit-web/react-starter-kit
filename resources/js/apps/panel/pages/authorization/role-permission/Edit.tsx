import { Head } from '@inertiajs/react';
import { AuthorizationLayout } from '@artifact/authorization/layouts';
import { UpdateDialog } from '@artifact/authorization/partials/role-permission';
import type { RolePermission } from '@artifact/authorization/types/role-permission/role-permission';
import HeadingSmall from '@/components/heading-small';
import { useLocale } from '@/hooks/use-locale';
import { show as artifact } from '@/routes/authorization/artifact';
import { index } from '@/routes/role-permission';
import type { BreadcrumbItem } from '@/types';

interface Props {
    data: RolePermission;
}

/**
 * RolePermission edit page matching Vue's `pages/Edit.vue.stub`.
 */
export default function Edit({ data }: Props) {
    const { t } = useLocale();

    const breadcrumbItems: BreadcrumbItem[] = [
        { title: t('authorization::artifact.name'), href: artifact().url },
        {
            title: t('authorization::role_permission.plural_definite'),
            href: index().url,
        },
        { title: t('actions.edit'), href: '#' },
    ];

    return (
        <>
            <Head
                title={`${t('actions.edit')} - ${t('authorization::role_permission.singular')}`}
            />

            <AuthorizationLayout breadcrumbs={breadcrumbItems}>
                <div className="bg-primary/3 ring-primary/5 flex items-center justify-between p-4 ring-1">
                    <HeadingSmall
                        title={t('actions.edit')}
                        description={t(
                            'authorization::role_permission.singular',
                        )}
                    />
                    <UpdateDialog
                        record={data as unknown as Record<string, unknown>}
                    />
                </div>
            </AuthorizationLayout>
        </>
    );
}
