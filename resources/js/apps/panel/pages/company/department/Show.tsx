import { Head } from '@inertiajs/react';
import DepartmentLayout from '@artifact/company/layouts/DepartmentLayout';
import { Summary } from '@artifact/company/partials/department';
import type { Department } from '@artifact/company/types/department/department';
import { useLocale } from '@/hooks/use-locale';
import { toDisplayString } from '@/lib/formatValue';

interface Props {
    data: Department;
}

/**
 * Department show page matching Vue's `pages/Show.vue.stub`.
 */
export default function Show({ data }: Props) {
    const { t } = useLocale();
    const record = (data ?? {}) as Record<string, unknown>;
    const label = toDisplayString(
        record.name ?? record.title ?? record.code ?? record.id,
    );

    return (
        <>
            <Head title={`${t('company::department.singular')} - ${label}`} />

            <DepartmentLayout data={data}>
                <Summary department={data} />
            </DepartmentLayout>
        </>
    );
}
