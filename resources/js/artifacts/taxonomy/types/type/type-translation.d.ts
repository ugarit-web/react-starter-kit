import { z } from 'zod';

/**
 * Type translation schema: the contract of TypeTranslationResource, one locale's values.
 */
export const TypeTranslation = z.object({
    id: z.number(),
    locale: z.string(),
    name: z.string().nullable(),
    description: z.string().nullable(),
    created_at: z.string(),
    updated_at: z.string(),
});

/**
 * Metadata of a type translation table column: its title, and whether it is searched or filtered.
 */
export const TypeTranslationColumnMeta = z.object({
    title: z.string().optional(),
    searchable: z.boolean().default(false),
    filterable: z.boolean().default(false),
    filterOption: z.array(z.any()).default([]),
});

export type TypeTranslation = z.infer<typeof TypeTranslation>;
export type TypeTranslationColumnMeta = z.infer<
    typeof TypeTranslationColumnMeta
>;
