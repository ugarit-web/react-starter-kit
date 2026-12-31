import { Head } from '@inertiajs/react';
import RoleLayout from '@artifact/authorization/layouts/RoleLayout';
import { Summary } from '@artifact/authorization/partials/role';
import type { Role } from '@artifact/authorization/types/role/role';
import { useLocale } from '@/hooks/use-locale';
import { toDisplayString } from '@/lib/formatValue';

interface Props {
    data: Role;
}

/**
 * Role show page matching Vue's `pages/Show.vue.stub`.
 */
export default function Show({ data }: Props) {
    const { t } = useLocale();
    const record = (data ?? {}) as Record<string, unknown>;
    const label = toDisplayString(
        record.name ?? record.title ?? record.code ?? record.id,
    );

    return (
        <>
            <Head title={`${t('authorization::role.singular')} - ${label}`} />

            <RoleLayout data={data}>
                <Summary role={data} />
            </RoleLayout>
        </>
    );
}
