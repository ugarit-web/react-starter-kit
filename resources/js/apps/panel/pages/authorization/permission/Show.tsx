import { Head } from '@inertiajs/react';
import PermissionLayout from '@artifact/authorization/layouts/PermissionLayout';
import { Summary } from '@artifact/authorization/partials/permission';
import type { Permission } from '@artifact/authorization/types/permission/permission';
import { useLocale } from '@/hooks/use-locale';
import { toDisplayString } from '@/lib/formatValue';

interface Props {
    data: Permission;
}

/**
 * Permission show page matching Vue's `pages/Show.vue.stub`.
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
                title={`${t('authorization::permission.singular')} - ${label}`}
            />

            <PermissionLayout data={data}>
                <Summary permission={data} />
            </PermissionLayout>
        </>
    );
}
