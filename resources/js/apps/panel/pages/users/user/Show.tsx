import { Head } from '@inertiajs/react';
import { EntityTranslationsTable } from '@/apps/panel/components/artifact/partials/EntityTranslationsTable';
import type { EntityFieldDefinition } from '@/apps/panel/components/artifact/partials/EntityStoreForm';
import UserLayout from '@artifact/users/layouts/UserLayout';
import { Summary } from '@artifact/users/partials/user';
import type { User } from '@artifact/users/types/user/user';
import { useLocale } from '@/hooks/use-locale';
import { toDisplayString } from '@/lib/formatValue';

const isTranslatable = false;
const translatableFields: EntityFieldDefinition[] = [];

interface Props {
    data: User;
}

/**
 * User show page matching Vue's `pages/Show.vue.stub`, including the
 * translations DataTable tab for translatable models.
 */
export default function Show({ data }: Props) {
    const { t } = useLocale();
    const record = (data ?? {}) as Record<string, unknown>;
    const label = toDisplayString(
        record.name ?? record.title ?? record.code ?? record.id,
    );

    const translationsContent = isTranslatable ? (
        <EntityTranslationsTable
            artifact="users"
            entity="user"
            entityLabel={label}
            translations={
                record.translations as
                    | Record<string, Record<string, unknown>>
                    | undefined
            }
            translatableFields={translatableFields}
        />
    ) : undefined;

    return (
        <>
            <Head title={`${t('users::user.singular')} - ${label}`} />

            <UserLayout
                data={data}
                translationsContent={translationsContent}
            >
                <Summary user={data} />
            </UserLayout>
        </>
    );
}
