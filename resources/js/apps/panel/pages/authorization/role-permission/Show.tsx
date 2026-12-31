import { Head } from '@inertiajs/react';
import RolePermissionLayout from '@artifact/authorization/layouts/RolePermissionLayout';
import { Summary } from '@artifact/authorization/partials/role-permission';
import type { RolePermission } from '@artifact/authorization/types/role-permission/role-permission';
import { useLocale } from '@/hooks/use-locale';
import { toDisplayString } from '@/lib/formatValue';

interface Props {
    data: RolePermission;
}

/**
 * RolePermission show page matching Vue's `pages/Show.vue.stub`.
 */
export default function Show({ data }: Props) {
    const { t } = useLocale();
    const record = (data ?? {}) as Record<string, unknown>;
    const label = toDisplayString(
        record.name ?? record.title ?? record.code ?? record.id,
    );

    return (
        <>
            <Head
                title={`${t('authorization::role_permission.singular')} - ${label}`}
            />

            <RolePermissionLayout data={data}>
                <Summary rolePermission={data} />
            </RolePermissionLayout>
        </>
    );
}
