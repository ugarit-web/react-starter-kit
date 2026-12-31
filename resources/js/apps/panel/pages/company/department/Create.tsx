import { Head } from '@inertiajs/react';
import { CompanyLayout } from '@artifact/company/layouts';
import { StoreDialog } from '@artifact/company/partials/department';
import HeadingSmall from '@/components/heading-small';
import { useLocale } from '@/hooks/use-locale';
import { show as artifact } from '@/routes/company/artifact';
import { index } from '@/routes/department';
import type { BreadcrumbItem } from '@/types';

/**
 * Department create page matching Vue's `pages/Create.vue.stub`.
 */
export default function Create() {
    const { t } = useLocale();

    const breadcrumbItems: BreadcrumbItem[] = [
        { title: t('company::artifact.name'), href: artifact().url },
        { title: t('company::department.plural_definite'), href: index().url },
        { title: t('actions.create'), href: '#' },
    ];

    return (
        <>
            <Head
                title={`${t('actions.create')} - ${t('company::department.singular')}`}
            />

            <CompanyLayout breadcrumbs={breadcrumbItems}>
                <div className="bg-primary/3 ring-primary/5 flex items-center justify-between p-4 ring-1">
                    <HeadingSmall
                        title={t('actions.create')}
                        description={t('company::department.singular')}
                    />
                    <StoreDialog />
                </div>
            </CompanyLayout>
        </>
    );
}
