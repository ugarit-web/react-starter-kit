import { Head } from '@inertiajs/react';
import GroupLayout from '@artifact/taxonomy/layouts/GroupLayout';
import { Summary } from '@artifact/taxonomy/partials/group';
import type { Group } from '@artifact/taxonomy/types/group/group';
import { useLocale } from '@/hooks/use-locale';
import { toDisplayString } from '@/lib/formatValue';

interface Props {
    data: Group;
}

/**
 * Group show page matching Vue's `pages/Show.vue.stub`.
 */
export default function Show({ data }: Props) {
    const { t } = useLocale();
    const record = (data ?? {}) as Record<string, unknown>;
    const label = toDisplayString(
        record.name ?? record.title ?? record.code ?? record.id,
    );

    return (
        <>
            <Head title={`${t('taxonomy::group.singular')} - ${label}`} />

            <GroupLayout data={data}>
                <Summary group={data} />
            </GroupLayout>
        </>
    );
}
