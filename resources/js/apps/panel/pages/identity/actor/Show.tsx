import { Head } from '@inertiajs/react';
import ActorLayout from '@artifact/identity/layouts/ActorLayout';
import { Summary } from '@artifact/identity/partials/actor';
import type { Actor } from '@artifact/identity/types/actor/actor';
import { useLocale } from '@/hooks/use-locale';
import { toDisplayString } from '@/lib/formatValue';

interface Props {
    data: Actor;
}

/**
 * Actor show page matching Vue's `pages/Show.vue.stub`.
 */
export default function Show({ data }: Props) {
    const { t } = useLocale();
    const record = (data ?? {}) as Record<string, unknown>;
    const label = toDisplayString(
        record.name ?? record.title ?? record.code ?? record.id,
    );

    return (
        <>
            <Head title={`${t('identity::actor.singular')} - ${label}`} />

            <ActorLayout data={data}>
                <Summary actor={data} />
            </ActorLayout>
        </>
    );
}
