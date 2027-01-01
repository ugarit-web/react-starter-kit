import { Head } from '@inertiajs/react';
import { UsersLayout } from '@artifact/users/layouts';
import {
    EntityStoreForm,
    type EntityFieldDefinition,
} from '@/apps/panel/components/artifact/partials/EntityStoreForm';
import HeadingSmall from '@/components/heading-small';
import { useLocale } from '@/hooks/use-locale';
import { show as artifact } from '@/routes/users/artifact';
import { index } from '@/routes/user';
import { store as storeFeature } from '@/routes/user';
import type { BreadcrumbItem } from '@/types';

const plainFields: EntityFieldDefinition[] = [
    { name: 'entity_id', kind: 'foreign', required: true, related: 'Entity' },
    { name: 'username', kind: 'string', required: true },
];
const translatableFields: EntityFieldDefinition[] = [];

/**
 * User full create page matching Vue's `pages/Create.vue.stub` and `Store.translatable.vue.stub`:
 * header with HeadingSmall followed directly by the full inline form including per-locale translations.
 */
export default function Create() {
    const { t } = useLocale();

    const modelSingular = t('users::user.singular');
    const title = t('presentation.create.title', {
        model_singular: modelSingular,
    });
    const description = t('presentation.create.description', {
        model_singular: modelSingular,
    });

    const breadcrumbItems: BreadcrumbItem[] = [
        { title: t('users::artifact.name'), href: artifact().url },
        { title: t('users::user.plural_definite'), href: index().url },
        { title, href: '#' },
    ];

    return (
        <>
            <Head title={t('users::user.plural')} />

            <UsersLayout breadcrumbs={breadcrumbItems}>
                <div className="flex items-center justify-between bg-primary/3 p-4 ring-1 ring-primary/5">
                    <HeadingSmall title={title} description={description} />
                </div>

                <EntityStoreForm
                    artifact="users"
                    entity="user"
                    submitUrl={storeFeature().url}
                    fields={plainFields}
                    translatableFields={translatableFields}
                />
            </UsersLayout>
        </>
    );
}
