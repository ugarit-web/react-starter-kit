import { Head } from '@inertiajs/react';
import ActorPermissionLayout from '@artifact/authorization/layouts/ActorPermissionLayout';
import { Summary } from '@artifact/authorization/partials/actor-permission';
import type { ActorPermission } from '@artifact/authorization/types/actor-permission/actor-permission';
import { useLocale } from '@/hooks/use-locale';
import { toDisplayString } from '@/lib/formatValue';

interface Props {
    data: ActorPermission;
}

/**
 * ActorPermission show page matching Vue's `pages/Show.vue.stub`.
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
                title={`${t('authorization::actor_permission.singular')} - ${label}`}
            />

            <ActorPermissionLayout data={data}>
                <Summary actorPermission={data} />
            </ActorPermissionLayout>
        </>
    );
}
