import { Head } from '@inertiajs/react';
import { CompanyLayout } from '@artifact/company/layouts';
import { Read, StoreDialog } from '@artifact/company/partials/branch';
import type { BranchCollection } from '@artifact/company/types/branch/branch';
import HeadingSmall from '@/components/heading-small';
import { useLocale } from '@/hooks/use-locale';
import { show as artifact } from '@/routes/company/artifact';
import { index } from '@/routes/branch';
import type { BreadcrumbItem } from '@/types';

/**
 * Branches index page matching Vue's `pages/Index.vue.stub` design.
 */
interface Props {
    data: BranchCollection;
}

export default function Index({ data }: Props) {
    const { t } = useLocale();

    const breadcrumbItems: BreadcrumbItem[] = [
        { title: t('company::artifact.name'), href: artifact().url },
        { title: t('company::branch.plural_definite'), href: index().url },
    ];

    const title = t('presentation.index.title', {
        plural_definite: t('company::branch.plural_definite'),
    });
    const description = t('presentation.index.description', {
        plural_definite: t('company::branch.plural_definite'),
    });

    return (
        <>
            <Head title={title} />

            <CompanyLayout breadcrumbs={breadcrumbItems}>
                {/* Header with the create action — exact Vue bg-primary/3 ring-1 ring-primary/5 */}
                <div className="bg-primary/3 ring-primary/5 flex items-center justify-between p-4 ring-1">
                    <HeadingSmall title={title} description={description} />
                    <StoreDialog />
                </div>

                {/* Branches table */}
                <Read branches={data} />
            </CompanyLayout>
        </>
    );
}
