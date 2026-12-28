import { Link, useForm } from '@inertiajs/react';
import { LoaderCircle, Plus, SquareArrowOutUpLeft, Trash2 } from 'lucide-react';
import { useEffect, useMemo, useState, type FormEvent } from 'react';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Separator } from '@/components/ui/separator';
import { Textarea } from '@/components/ui/textarea';
import {
    Tooltip,
    TooltipContent,
    TooltipProvider,
    TooltipTrigger,
} from '@/components/ui/tooltip';
import { useLocale } from '@/hooks/use-locale';
import { useToast } from '@/hooks/use-toast';
import type { SharedLocale } from '@/lib/i18n';

/**
 * Field kind derived from Scribe's Blueprint metadata.
 */
export type EntityFieldKind =
    | 'string'
    | 'text'
    | 'integer'
    | 'decimal'
    | 'boolean'
    | 'date'
    | 'datetime'
    | 'foreign'
    | 'email';

/**
 * Blueprint-backed field definition passed into create/update forms.
 */
export interface EntityFieldDefinition {
    /** Database/request attribute name. */
    name: string;
    /** Optional explicit label override. */
    label?: string;
    /** Blueprint field kind used to pick the matching control. */
    kind?: EntityFieldKind;
    /** Legacy HTML input type alias (kept for backwards compatibility). */
    type?: 'text' | 'number' | 'email';
    /** Whether the field is required by backend validation rules. */
    required?: boolean;
    /** Whether the field accepts null values. */
    nullable?: boolean;
    /** Optional Tailwind grid span class (defaults to col-span-6). */
    colSpan?: string;
    /** Default initial value for this field. */
    defaultValue?: string | number | boolean;
    /** Related model name when kind is `foreign`. */
    related?: string | null;
}

export interface EntityStoreFormProps {
    /** Artifact slug (e.g. `geography`). */
    artifact: string;
    /** Kebab-case model name (e.g. `country`). */
    entity: string;
    /** Target endpoint URL for the POST request. */
    submitUrl?: string;
    /** Optional URL for the full create page shortcut when shown inside a dialog. */
    createHref?: string;
    /** Whether the form is rendered inside a modal dialog. */
    inDialog?: boolean;
    /** Non-translatable base fields generated from Blueprint. */
    fields?: EntityFieldDefinition[];
    /** Translatable fields edited per locale under `translations.{code}.{field}`. */
    translatableFields?: EntityFieldDefinition[];
    /** Callback invoked after a successful create response. */
    onSuccess?: () => void;
    /** Callback invoked when the user clicks the "open in full page" button. */
    onOpenPage?: () => void;
}

type LocaleLike = SharedLocale & {
    language?: {
        native_name?: string;
        name?: string;
    };
};

type FieldValue = string | number | boolean;
type TranslationsMap = Record<string, Record<string, FieldValue>>;
type FormPayload = Record<string, FieldValue | TranslationsMap | undefined>;

/**
 * Build the default empty value for a single Blueprint field definition.
 */
function defaultValueFor(
    field: EntityFieldDefinition,
): string | number | boolean {
    if (field.defaultValue !== undefined) {
        return field.defaultValue;
    }

    if (field.kind === 'boolean') {
        return field.name === 'active';
    }

    return '';
}

/**
 * Build an empty translation object containing all translatable field keys.
 */
function emptyTranslation(
    translatableFields: EntityFieldDefinition[],
): Record<string, string | number | boolean> {
    const entry: Record<string, string | number | boolean> = {};
    for (const field of translatableFields) {
        entry[field.name] = defaultValueFor(field);
    }
    return entry;
}

/**
 * Resolve the native display name for a locale payload or code.
 */
function resolveLocaleName(locales: LocaleLike[], code: string): string {
    const found = locales.find((loc) => loc.code === code);
    return (
        found?.language?.native_name ??
        found?.native_name ??
        found?.language?.name ??
        found?.name ??
        code
    );
}

/**
 * Reusable standalone create form matching Vue's `Store.vue` and `Store.translatable.vue.stub`.
 * Used both inline inside full `Create.tsx` pages (with per-locale translation sections)
 * and embedded inside `StoreDialog`.
 */
export function EntityStoreForm({
    artifact,
    entity,
    submitUrl,
    createHref,
    inDialog = false,
    fields = [],
    translatableFields = [],
    onSuccess,
    onOpenPage,
}: EntityStoreFormProps) {
    const { t, locale, activeLocale, locales } = useLocale();
    const toast = useToast();

    const hasTranslations = translatableFields.length > 0;
    const allLocales = locales as LocaleLike[];
    const currentLocaleCode =
        (activeLocale as LocaleLike | null)?.code ??
        (locale || allLocales[0]?.code || 'en');

    const resolveLabel = (name: string, explicit?: string): string => {
        if (explicit) {
            return explicit;
        }
        const scoped = `${artifact}::${entity}.attributes.${name}.label`;
        const val = t(scoped);
        return val !== scoped && val !== '' ? val : name.replaceAll('_', ' ');
    };

    const resolvePlaceholder = (name: string): string | undefined => {
        const scoped = `${artifact}::${entity}.attributes.${name}.placeholder`;
        const val = t(scoped);
        return val !== scoped && val !== '' ? val : undefined;
    };

    const buildInitialData = (): FormPayload => {
        const initial: FormPayload = {};
        for (const field of fields) {
            initial[field.name] = defaultValueFor(field);
        }
        if (hasTranslations) {
            initial.translations = {
                [currentLocaleCode]: emptyTranslation(translatableFields),
            };
        }
        return initial;
    };

    const form = useForm<FormPayload>(buildInitialData());
    const [activeLocales, setActiveLocales] = useState<string[]>(() =>
        hasTranslations ? [currentLocaleCode] : [],
    );

    // Ensure the current locale section is always initialized if locale props hydrate later.
    useEffect(() => {
        if (!hasTranslations) {
            return;
        }
        if (!activeLocales.includes(currentLocaleCode)) {
            setActiveLocales((prev) =>
                prev.length === 0 ? [currentLocaleCode] : prev,
            );
            const currentTranslations = (form.data.translations ?? {}) as Record<
                string,
                Record<string, string | number | boolean>
            >;
            if (!currentTranslations[currentLocaleCode]) {
                form.setData('translations', {
                    ...currentTranslations,
                    [currentLocaleCode]: emptyTranslation(translatableFields),
                });
            }
        }
        // eslint-disable-next-line react-hooks/exhaustive-deps
    }, [currentLocaleCode, hasTranslations]);

    const availableLocales = useMemo(
        () =>
            allLocales.filter((item) => !activeLocales.includes(item.code)),
        [allLocales, activeLocales],
    );

    const addLocale = (code: string) => {
        if (activeLocales.includes(code)) {
            return;
        }
        setActiveLocales((prev) => [...prev, code]);
        const currentTranslations = (form.data.translations ?? {}) as Record<
            string,
            Record<string, string | number | boolean>
        >;
        form.setData('translations', {
            ...currentTranslations,
            [code]: emptyTranslation(translatableFields),
        });
    };

    const removeLocale = (code: string) => {
        if (code === currentLocaleCode) {
            return;
        }
        setActiveLocales((prev) => prev.filter((item) => item !== code));
        const nextTranslations = {
            ...((form.data.translations ?? {}) as Record<
                string,
                Record<string, string | number | boolean>
            >),
        };
        delete nextTranslations[code];
        form.setData('translations', nextTranslations);
    };

    const resetAll = () => {
        form.clearErrors();
        const fresh = buildInitialData();
        form.setData(fresh);
        if (hasTranslations) {
            setActiveLocales([currentLocaleCode]);
        }
    };

    const setTranslationField = (
        code: string,
        fieldName: string,
        value: string | number | boolean,
    ) => {
        const currentTranslations = (form.data.translations ?? {}) as Record<
            string,
            Record<string, string | number | boolean>
        >;
        form.setData('translations', {
            ...currentTranslations,
            [code]: {
                ...(currentTranslations[code] ??
                    emptyTranslation(translatableFields)),
                [fieldName]: value,
            },
        });
    };

    const modelSingular = t(`${artifact}::${entity}.singular`);
    const title = t('presentation.create.title', {
        model_singular: modelSingular,
    });
    const resetLabel = t('actions.reset');
    const openPageLabel = t('actions.open_in_full_page');
    const addTranslationLabel = t('actions.translation.create');

    const handleSubmit = (event: FormEvent) => {
        event.preventDefault();
        if (!submitUrl) {
            toast.info(title, t('feedback.types.success'));
            onSuccess?.();
            return;
        }

        form.post(submitUrl, {
            preserveScroll: true,
            onSuccess: () => {
                resetAll();
                onSuccess?.();
            },
        });
    };

    /**
     * Render a single field control matching its Blueprint kind.
     */
    const renderFieldControl = (
        field: EntityFieldDefinition,
        id: string,
        value: string | number | boolean,
        onChange: (next: string | number | boolean) => void,
        error?: string,
    ) => {
        const kind = field.kind ?? field.type ?? 'string';
        const colSpan = field.colSpan ?? 'col-span-6';
        const labelText = resolveLabel(field.name, field.label);
        const placeholder = resolvePlaceholder(field.name);

        if (kind === 'boolean') {
            return (
                <div
                    key={id}
                    className={`${colSpan} flex flex-row items-center gap-3 space-y-0`}
                >
                    <Checkbox
                        id={id}
                        checked={Boolean(value)}
                        onCheckedChange={(checked) => onChange(checked === true)}
                    />
                    <Label htmlFor={id} className="cursor-pointer font-normal">
                        {labelText}
                    </Label>
                    <InputError message={error} />
                </div>
            );
        }

        if (kind === 'text') {
            return (
                <div key={id} className={`${colSpan} grid gap-2 text-start`}>
                    <Label htmlFor={id}>
                        {labelText}
                        {field.required && (
                            <span className="ms-1 text-destructive">*</span>
                        )}
                    </Label>
                    <Textarea
                        id={id}
                        required={field.required}
                        placeholder={placeholder}
                        value={String(value ?? '')}
                        onChange={(event) => onChange(event.target.value)}
                    />
                    <InputError message={error} />
                </div>
            );
        }

        const inputType =
            kind === 'integer' || kind === 'decimal' || kind === 'foreign'
                ? 'number'
                : kind === 'date'
                    ? 'date'
                    : kind === 'datetime'
                        ? 'datetime-local'
                        : kind === 'email'
                            ? 'email'
                            : 'text';

        return (
            <div key={id} className={`${colSpan} grid gap-2 text-start`}>
                <Label htmlFor={id}>
                    {labelText}
                    {field.required && (
                        <span className="ms-1 text-destructive">*</span>
                    )}
                </Label>
                <Input
                    id={id}
                    type={inputType}
                    step={kind === 'decimal' ? 'any' : undefined}
                    required={field.required}
                    placeholder={placeholder}
                    value={String(value ?? '')}
                    onChange={(event) => onChange(event.target.value)}
                />
                <InputError message={error} />
            </div>
        );
    };

    const formErrors = form.errors as Record<string, string | undefined>;
    const translationsMap = (form.data.translations ?? {}) as Record<
        string,
        Record<string, string | number | boolean>
    >;

    return (
        <form onSubmit={handleSubmit} className="grid grid-cols-6 gap-4">
            {/* Plain (non-translatable) entity fields */}
            {fields.map((field) =>
                renderFieldControl(
                    field,
                    `store-${entity}-${field.name}`,
                    (form.data[field.name] ?? defaultValueFor(field)) as
                    | string
                    | number
                    | boolean,
                    (next) => form.setData(field.name, next),
                    formErrors[field.name],
                ),
            )}

            {/* Dynamic per-locale translation sections matching Vue Store.translatable.vue.stub */}
            {hasTranslations &&
                activeLocales.map((code, index) => {
                    const isCurrent = code === currentLocaleCode;
                    const isLast = index === activeLocales.length - 1;
                    const sectionValues = translationsMap[code] ?? {};

                    return (
                        <div
                            key={code}
                            className="col-span-6 grid grid-cols-6 gap-4"
                        >
                            <div className="col-span-6 flex items-center gap-4 pt-2">
                                <div className="rounded-lg bg-muted px-3 py-1.5 text-xs font-bold">
                                    {resolveLocaleName(allLocales, code)}
                                </div>

                                <Separator className="flex-1" />

                                <div className="flex items-center gap-2">
                                    {!isCurrent && (
                                        <Button
                                            type="button"
                                            variant="outline"
                                            size="sm"
                                            className="text-destructive hover:text-destructive"
                                            onClick={() => removeLocale(code)}
                                            aria-label={t(
                                                'actions.translation.delete',
                                            )}
                                        >
                                            <Trash2 className="size-4" />
                                        </Button>
                                    )}

                                    {isLast && availableLocales.length === 1 && (
                                        <Button
                                            type="button"
                                            variant="outline"
                                            size="sm"
                                            onClick={() =>
                                                addLocale(
                                                    availableLocales[0].code,
                                                )
                                            }
                                        >
                                            <Plus className="me-1.5 size-4" />
                                            {resolveLocaleName(
                                                allLocales,
                                                availableLocales[0].code,
                                            )}
                                        </Button>
                                    )}

                                    {isLast && availableLocales.length > 1 && (
                                        <DropdownMenu>
                                            <DropdownMenuTrigger asChild>
                                                <Button
                                                    type="button"
                                                    variant="outline"
                                                    size="sm"
                                                >
                                                    <Plus className="me-1.5 size-4" />
                                                    {addTranslationLabel}
                                                </Button>
                                            </DropdownMenuTrigger>
                                            <DropdownMenuContent align="end">
                                                {availableLocales.map(
                                                    (available) => (
                                                        <DropdownMenuItem
                                                            key={available.code}
                                                            onClick={() =>
                                                                addLocale(
                                                                    available.code,
                                                                )
                                                            }
                                                        >
                                                            {resolveLocaleName(
                                                                allLocales,
                                                                available.code,
                                                            )}
                                                        </DropdownMenuItem>
                                                    ),
                                                )}
                                            </DropdownMenuContent>
                                        </DropdownMenu>
                                    )}
                                </div>
                            </div>

                            {translatableFields.map((field) =>
                                renderFieldControl(
                                    field,
                                    `store-${entity}-${code}-${field.name}`,
                                    sectionValues[field.name] ??
                                    defaultValueFor(field),
                                    (next) =>
                                        setTranslationField(
                                            code,
                                            field.name,
                                            next,
                                        ),
                                    formErrors[
                                    `translations.${code}.${field.name}`
                                    ],
                                ),
                            )}
                        </div>
                    );
                })}

            {/* Actions bar matching Vue Store.vue.stub */}
            <div className="col-span-6 flex items-center justify-between gap-2 pt-2">
                <div className="flex items-center gap-2">
                    <Button type="submit" disabled={form.processing}>
                        {form.processing && (
                            <LoaderCircle className="me-1.5 size-4 animate-spin" />
                        )}
                        {t('actions.create')}
                    </Button>

                    <Button
                        type="button"
                        variant="outline"
                        disabled={form.processing}
                        onClick={resetAll}
                    >
                        {resetLabel}
                    </Button>
                </div>

                {inDialog && createHref && (
                    <TooltipProvider delayDuration={0}>
                        <Tooltip>
                            <TooltipTrigger asChild>
                                <Button
                                    asChild
                                    type="button"
                                    variant="outline"
                                    size="icon"
                                    aria-label={openPageLabel}
                                    onClick={() => onOpenPage?.()}
                                >
                                    <Link href={createHref}>
                                        <SquareArrowOutUpLeft className="size-4" />
                                    </Link>
                                </Button>
                            </TooltipTrigger>
                            <TooltipContent>
                                <p>{openPageLabel}</p>
                            </TooltipContent>
                        </Tooltip>
                    </TooltipProvider>
                )}
            </div>
        </form>
    );
}
