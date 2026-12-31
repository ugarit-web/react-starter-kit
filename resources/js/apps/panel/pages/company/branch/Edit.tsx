import { Head } from '@inertiajs/react';
import { CompanyLayout } from '@artifact/company/layouts';
import { UpdateDialog } from '@artifact/company/partials/branch';
import type { Branch } from '@artifact/company/types/branch/branch';
import HeadingSmall from '@/components/heading-small';
import { useLocale } from '@/hooks/use-locale';
import { show as artifact } from '@/routes/company/artifact';
import { index } from '@/routes/branch';
import type { BreadcrumbItem } from '@/types';

interface Props {
    data: Branch;
}

/**
 * Branch edit page matching Vue's `pages/Edit.vue.stub`.
 */
export default function Edit({ data }: Props) {
    const { t } = useLocale();

    const breadcrumbItems: BreadcrumbItem[] = [
        { title: t('company::artifact.name'), href: artifact().url },
        { title: t('company::branch.plural_definite'), href: index().url },
        { title: t('actions.edit'), href: '#' },
    ];

    return (
        <>
            <Head
                title={`${t('actions.edit')} - ${t('company::branch.singular')}`}
            />

            <CompanyLayout breadcrumbs={breadcrumbItems}>
                <div className="bg-primary/3 ring-primary/5 flex items-center justify-between p-4 ring-1">
                    <HeadingSmall
                        title={t('actions.edit')}
                        description={t('company::branch.singular')}
                    />
                    <UpdateDialog
                        record={data as unknown as Record<string, unknown>}
                    />
                </div>
            </CompanyLayout>
        </>
    );
}
