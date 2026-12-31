import { Head } from '@inertiajs/react';
import EntityLayout from '@artifact/identity/layouts/EntityLayout';
import { Summary } from '@artifact/identity/partials/entity';
import type { Entity } from '@artifact/identity/types/entity/entity';
import { useLocale } from '@/hooks/use-locale';
import { toDisplayString } from '@/lib/formatValue';

interface Props {
    data: Entity;
}

/**
 * Entity show page matching Vue's `pages/Show.vue.stub`.
 */
export default function Show({ data }: Props) {
    const { t } = useLocale();
    const record = (data ?? {}) as Record<string, unknown>;
    const label = toDisplayString(
        record.name ?? record.title ?? record.code ?? record.id,
    );

    return (
        <>
            <Head title={`${t('identity::entity.singular')} - ${label}`} />

            <EntityLayout data={data}>
                <Summary entity={data} />
            </EntityLayout>
        </>
    );
}
