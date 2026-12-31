import { Head } from '@inertiajs/react';
import TypeLayout from '@artifact/taxonomy/layouts/TypeLayout';
import { Summary } from '@artifact/taxonomy/partials/type';
import type { Type } from '@artifact/taxonomy/types/type/type';
import { useLocale } from '@/hooks/use-locale';
import { toDisplayString } from '@/lib/formatValue';

interface Props {
    data: Type;
}

/**
 * Type show page matching Vue's `pages/Show.vue.stub`.
 */
export default function Show({ data }: Props) {
    const { t } = useLocale();
    const record = (data ?? {}) as Record<string, unknown>;
    const label = toDisplayString(
        record.name ?? record.title ?? record.code ?? record.id,
    );

    return (
        <>
            <Head title={`${t('taxonomy::type.singular')} - ${label}`} />

            <TypeLayout data={data}>
                <Summary type={data} />
            </TypeLayout>
        </>
    );
}
