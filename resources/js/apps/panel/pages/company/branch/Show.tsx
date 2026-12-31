import { Head } from '@inertiajs/react';
import BranchLayout from '@artifact/company/layouts/BranchLayout';
import { Summary } from '@artifact/company/partials/branch';
import type { Branch } from '@artifact/company/types/branch/branch';
import { useLocale } from '@/hooks/use-locale';
import { toDisplayString } from '@/lib/formatValue';

interface Props {
    data: Branch;
}

/**
 * Branch show page matching Vue's `pages/Show.vue.stub`.
 */
export default function Show({ data }: Props) {
    const { t } = useLocale();
    const record = (data ?? {}) as Record<string, unknown>;
    const label = toDisplayString(
        record.name ?? record.title ?? record.code ?? record.id,
    );

    return (
        <>
            <Head title={`${t('company::branch.singular')} - ${label}`} />

            <BranchLayout data={data}>
                <Summary branch={data} />
            </BranchLayout>
        </>
    );
}
