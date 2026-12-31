import { Head } from '@inertiajs/react';
import ModelLayout from '@artifact/registry/layouts/ModelLayout';
import { Summary } from '@artifact/registry/partials/model';
import type { Model } from '@artifact/registry/types/model/model';
import { useLocale } from '@/hooks/use-locale';
import { toDisplayString } from '@/lib/formatValue';

interface Props {
    data: Model;
}

/**
 * Model show page matching Vue's `pages/Show.vue.stub`.
 */
export default function Show({ data }: Props) {
    const { t } = useLocale();
    const record = (data ?? {}) as Record<string, unknown>;
    const label = toDisplayString(
        record.name ?? record.title ?? record.code ?? record.id,
    );

    return (
        <>
            <Head title={`${t('registry::model.singular')} - ${label}`} />

            <ModelLayout data={data}>
                <Summary model={data} />
            </ModelLayout>
        </>
    );
}
