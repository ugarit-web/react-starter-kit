import { Head } from '@inertiajs/react';
import ClassificationLayout from '@artifact/taxonomy/layouts/ClassificationLayout';
import { Summary } from '@artifact/taxonomy/partials/classification';
import type { Classification } from '@artifact/taxonomy/types/classification/classification';
import { useLocale } from '@/hooks/use-locale';
import { toDisplayString } from '@/lib/formatValue';

interface Props {
    data: Classification;
}

/**
 * Classification show page matching Vue's `pages/Show.vue.stub`.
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
                title={`${t('taxonomy::classification.singular')} - ${label}`}
            />

            <ClassificationLayout data={data}>
                <Summary classification={data} />
            </ClassificationLayout>
        </>
    );
}
