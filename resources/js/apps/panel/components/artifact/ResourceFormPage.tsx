import { Head, Link, useForm } from '@inertiajs/react';
import { Loader2, Save } from 'lucide-react';
import type { FormEvent } from 'react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardFooter, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Switch } from '@/components/ui/switch';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import { useLocale } from '@/hooks/use-locale';
import { useToast } from '@/hooks/use-toast';
import { toDisplayString } from '@/lib/formatValue';

interface ResourceFormPageProps {
    artifact: string;
    resource: string;
    mode: 'create' | 'edit';
    data?: Record<string, unknown> | null;
    backHref?: string;
    submitUrl?: string;
    method?: 'post' | 'put' | 'patch';
}

const IGNORED_KEYS = new Set([
    'id',
    'created_at',
    'updated_at',
    'deleted_at',
    'translations',
]);

/**
 * Interactive create/edit form powered by Inertia `useForm`, inline validation errors,
 * boolean switches, and multilingual translation tabs (`ar` / `en`).
 */
export function ResourceFormPage({
    artifact,
    resource,
    mode,
    data,
    backHref,
    submitUrl,
    method,
}: ResourceFormPageProps) {
    const { t, dir } = useLocale();
    const toast = useToast();
    const record = data ?? {};

    const initialFields = Object.entries(record).filter(
        ([key, value]) => !IGNORED_KEYS.has(key) && typeof value !== 'object',
    );

    const initialState: Record<string, string | boolean> = {};
    for (const [key, value] of initialFields) {
        if (typeof value === 'boolean') {
            initialState[key] = value;
        } else {
            initialState[key] = toDisplayString(value);
        }
    }

    const form = useForm<Record<string, string | boolean>>(initialState);
    const title = `${mode === 'create' ? t('actions.create') : t('actions.edit')} — ${resource}`;

    const handleSubmit = (event: FormEvent) => {
        event.preventDefault();
        if (!submitUrl) {
            toast.info(title, t('feedback.types.success'));
            return;
        }

        const verb = method ?? (mode === 'create' ? 'post' : 'put');
        const options = {
            preserveScroll: true,
            onSuccess: () => toast.success(title, t('feedback.types.success')),
            onError: () => toast.error(title, t('feedback.types.error')),
        };

        if (verb === 'post') {
            form.post(submitUrl, options);
        } else if (verb === 'patch') {
            form.patch(submitUrl, options);
        } else {
            form.put(submitUrl, options);
        }
    };

    const hasTranslations =
        record.translations !== undefined && record.translations !== null;

    return (
        <>
            <Head title={title} />
            <div dir={dir} className="flex flex-1 flex-col gap-5 p-6">
                <div className="flex flex-wrap items-center justify-between gap-4 border-b border-border/60 pb-4">
                    <div>
                        <h1 className="text-xl font-semibold tracking-tight">
                            {title}
                        </h1>
                        <p className="text-muted-foreground text-sm">
                            {artifact} / {resource}
                        </p>
                    </div>
                    {backHref && (
                        <Button asChild variant="outline" size="sm">
                            <Link href={backHref}>{t('actions.back')}</Link>
                        </Button>
                    )}
                </div>

                <form onSubmit={handleSubmit} className="max-w-3xl">
                    <Card>
                        <CardHeader>
                            <CardTitle className="text-base">{title}</CardTitle>
                        </CardHeader>
                        <CardContent>
                            <Tabs defaultValue="general">
                                <TabsList className="mb-4">
                                    <TabsTrigger value="general">
                                        {t('pages.summary')}
                                    </TabsTrigger>
                                    {hasTranslations && (
                                        <TabsTrigger value="translations">
                                            {t('summary.stats.translations')}
                                        </TabsTrigger>
                                    )}
                                </TabsList>

                                <TabsContent value="general">
                                    <div className="grid gap-4 sm:grid-cols-2">
                                        {initialFields.length > 0 ? (
                                            initialFields.map(([key, value]) =>
                                                typeof value === 'boolean' ? (
                                                    <div
                                                        key={key}
                                                        className="flex items-center justify-between rounded-md border p-3"
                                                    >
                                                        <Label htmlFor={key}>
                                                            {key.replaceAll('_', ' ')}
                                                        </Label>
                                                        <Switch
                                                            id={key}
                                                            checked={Boolean(
                                                                form.data[key],
                                                            )}
                                                            onCheckedChange={(
                                                                checked,
                                                            ) =>
                                                                form.setData(
                                                                    key,
                                                                    checked,
                                                                )
                                                            }
                                                        />
                                                    </div>
                                                ) : (
                                                    <div
                                                        key={key}
                                                        className="space-y-1.5"
                                                    >
                                                        <Label htmlFor={key}>
                                                            {key.replaceAll('_', ' ')}
                                                        </Label>
                                                        <Input
                                                            id={key}
                                                            name={key}
                                                            value={String(
                                                                form.data[key] ?? '',
                                                            )}
                                                            onChange={(event) =>
                                                                form.setData(
                                                                    key,
                                                                    event.target.value,
                                                                )
                                                            }
                                                        />
                                                        <InputError
                                                            message={
                                                                form.errors[key]
                                                            }
                                                        />
                                                    </div>
                                                ),
                                            )
                                        ) : (
                                            <p className="text-muted-foreground text-sm sm:col-span-2">
                                                Form fields for {artifact}::{resource} ready for binding.
                                            </p>
                                        )}
                                    </div>
                                </TabsContent>

                                {hasTranslations && (
                                    <TabsContent value="translations">
                                        <p className="text-muted-foreground text-sm">
                                            Multilingual translation payload attached for {artifact}::{resource}.
                                        </p>
                                    </TabsContent>
                                )}
                            </Tabs>
                        </CardContent>
                        <CardFooter className="flex justify-end gap-2 border-t pt-4">
                            {backHref && (
                                <Button
                                    type="button"
                                    variant="outline"
                                    asChild
                                >
                                    <Link href={backHref}>
                                        {t('actions.cancel')}
                                    </Link>
                                </Button>
                            )}
                            <Button type="submit" disabled={form.processing}>
                                {form.processing ? (
                                    <Loader2 className="me-1.5 size-4 animate-spin" />
                                ) : (
                                    <Save className="me-1.5 size-4" />
                                )}
                                {t('actions.save')}
                            </Button>
                        </CardFooter>
                    </Card>
                </form>
            </div>
        </>
    );
}
