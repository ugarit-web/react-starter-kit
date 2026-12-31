import { Head } from '@inertiajs/react';
import { AuthorizationLayout } from '@artifact/authorization/layouts';
import { StoreDialog } from '@artifact/authorization/partials/role-permission';
import HeadingSmall from '@/components/heading-small';
import { useLocale } from '@/hooks/use-locale';
import { show as artifact } from '@/routes/authorization/artifact';
import { index } from '@/routes/role-permission';
import type { BreadcrumbItem } from '@/types';

/**
 * RolePermission create page matching Vue's `pages/Create.vue.stub`.
 */
export default function Create() {
    const { t } = useLocale();

    const breadcrumbItems: BreadcrumbItem[] = [
        { title: t('authorization::artifact.name'), href: artifact().url },
        {
            title: t('authorization::role_permission.plural_definite'),
            href: index().url,
        },
        { title: t('actions.create'), href: '#' },
    ];

    return (
        <>
            <Head
                title={`${t('actions.create')} - ${t('authorization::role_permission.singular')}`}
            />

            <AuthorizationLayout breadcrumbs={breadcrumbItems}>
                <div className="bg-primary/3 ring-primary/5 flex items-center justify-between p-4 ring-1">
                    <HeadingSmall
                        title={t('actions.create')}
                        description={t(
                            'authorization::role_permission.singular',
                        )}
                    />
                    <StoreDialog />
                </div>
            </AuthorizationLayout>
        </>
    );
}
