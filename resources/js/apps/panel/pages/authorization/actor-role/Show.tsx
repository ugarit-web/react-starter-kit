import { Head } from '@inertiajs/react';
import ActorRoleLayout from '@artifact/authorization/layouts/ActorRoleLayout';
import { Summary } from '@artifact/authorization/partials/actor-role';
import type { ActorRole } from '@artifact/authorization/types/actor-role/actor-role';
import { useLocale } from '@/hooks/use-locale';
import { toDisplayString } from '@/lib/formatValue';

interface Props {
    data: ActorRole;
}

/**
 * ActorRole show page matching Vue's `pages/Show.vue.stub`.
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
                title={`${t('authorization::actor_role.singular')} - ${label}`}
            />

            <ActorRoleLayout data={data}>
                <Summary actorRole={data} />
            </ActorRoleLayout>
        </>
    );
}
