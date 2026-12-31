import { Head } from '@inertiajs/react';
import BehaviorLayout from '@artifact/taxonomy/layouts/BehaviorLayout';
import { Summary } from '@artifact/taxonomy/partials/behavior';
import type { Behavior } from '@artifact/taxonomy/types/behavior/behavior';
import { useLocale } from '@/hooks/use-locale';
import { toDisplayString } from '@/lib/formatValue';

interface Props {
    data: Behavior;
}

/**
 * Behavior show page matching Vue's `pages/Show.vue.stub`.
 */
export default function Show({ data }: Props) {
    const { t } = useLocale();
    const record = (data ?? {}) as Record<string, unknown>;
    const label = toDisplayString(
        record.name ?? record.title ?? record.code ?? record.id,
    );

    return (
        <>
            <Head title={`${t('taxonomy::behavior.singular')} - ${label}`} />

            <BehaviorLayout data={data}>
                <Summary behavior={data} />
            </BehaviorLayout>
        </>
    );
}
