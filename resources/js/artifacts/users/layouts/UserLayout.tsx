import type { ReactNode } from 'react';
import { UsersLayout } from '@artifact/users/layouts';
import {
    DestroyDialog,
    UpdateDialog,
} from '@artifact/users/partials/user';
import type { User } from '@artifact/users/types/user/user';
import HeadingSmall from '@/components/heading-small';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import { useLocale } from '@/hooks/use-locale';
import { toDisplayString } from '@/lib/formatValue';
import { show as artifact } from '@/routes/users/artifact';
import { index, show } from '@/routes/user';
import type { BreadcrumbItem } from '@/types';

const isTranslatable = false;

interface Props {
    data: User;
    children: ReactNode;
    translationsContent?: ReactNode;
}

/**
 * User detail page shell matching Vue's `pages/Layout.vue.stub`:
 * breadcrumbs, tinted header with HeadingSmall and Update/Destroy actions, and section Tabs.
 */
export default function UserLayout({
    data,
    children,
    translationsContent,
}: Props) {
    const { t, dir } = useLocale();
    const record = (data ?? {}) as Record<string, unknown>;
    const entityLabel = toDisplayString(
        record.name ?? record.title ?? record.code ?? record.id,
    );
    const modelSingular = t('users::user.singular');
    const id = Number(record.id ?? 0);
    const destroyHref = id ? show(id).url : undefined;

    const breadcrumbItems: BreadcrumbItem[] = [
        { title: t('users::artifact.name'), href: artifact().url },
        { title: t('users::user.plural_definite'), href: index().url },
        { title: entityLabel, href: '#' },
    ];

    return (
        <UsersLayout breadcrumbs={breadcrumbItems}>
            {/* Header with the record actions */}
            <div className="flex items-center justify-between gap-4 bg-primary/3 p-4 ring-1 ring-primary/5">
                <HeadingSmall
                    title={t('presentation.show.title', {
                        model_singular: modelSingular,
                        entity: entityLabel,
                    })}
                    description={t('presentation.show.description', {
                        model_singular: modelSingular,
                        entity: entityLabel,
                    })}
                />

                <div className="flex items-center gap-4">
                    <UpdateDialog record={record} asIcon={false} />
                    {destroyHref && (
                        <DestroyDialog href={destroyHref} asIcon={false} />
                    )}
                </div>
            </div>

            {/* Section Tabs */}
            <Tabs
                dir={dir}
                defaultValue="summary"
                className="flex min-h-0 flex-1 flex-col gap-4"
            >
                <TabsList className="w-full justify-start">
                    <TabsTrigger value="summary">
                        {t('pages.summary')}
                    </TabsTrigger>
                    {isTranslatable && (
                        <TabsTrigger value="translations">
                            {t('pages.translations')}
                        </TabsTrigger>
                    )}
                </TabsList>

                <TabsContent value="summary">{children}</TabsContent>
                {isTranslatable && (
                    <TabsContent value="translations">
                        {translationsContent}
                    </TabsContent>
                )}
            </Tabs>
        </UsersLayout>
    );
}
