import { Head } from '@inertiajs/react';
import { RegistryLayout } from '@artifact/registry/layouts';
import { UpdateDialog } from '@artifact/registry/partials/model';
import type { Model } from '@artifact/registry/types/model/model';
import HeadingSmall from '@/components/heading-small';
import { useLocale } from '@/hooks/use-locale';
import { show as artifact } from '@/routes/registry/artifact';
import { index } from '@/routes/model';
import type { BreadcrumbItem } from '@/types';

interface Props {
    data: Model;
}

/**
 * Model edit page matching Vue's `pages/Edit.vue.stub`.
 */
export default function Edit({ data }: Props) {
    const { t } = useLocale();

    const breadcrumbItems: BreadcrumbItem[] = [
        { title: t('registry::artifact.name'), href: artifact().url },
        { title: t('registry::model.plural_definite'), href: index().url },
        { title: t('actions.edit'), href: '#' },
    ];

    return (
        <>
            <Head
                title={`${t('actions.edit')} - ${t('registry::model.singular')}`}
            />

            <RegistryLayout breadcrumbs={breadcrumbItems}>
                <div className="bg-primary/3 ring-primary/5 flex items-center justify-between p-4 ring-1">
                    <HeadingSmall
                        title={t('actions.edit')}
                        description={t('registry::model.singular')}
                    />
                    <UpdateDialog
                        record={data as unknown as Record<string, unknown>}
                    />
                </div>
            </RegistryLayout>
        </>
    );
}
