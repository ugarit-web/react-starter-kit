import { z } from 'zod';

/**
 * Model translation schema: the contract of ModelTranslationResource, one locale's values.
 */
export const ModelTranslation = z.object({
    id: z.number(),
    locale: z.string(),
    display_name: z.string().nullable(),
    description: z.string().nullable(),
    created_at: z.string(),
    updated_at: z.string(),
});

/**
 * Metadata of a model translation table column: its title, and whether it is searched or filtered.
 */
export const ModelTranslationColumnMeta = z.object({
    title: z.string().optional(),
    searchable: z.boolean().default(false),
    filterable: z.boolean().default(false),
    filterOption: z.array(z.any()).default([]),
});

export type ModelTranslation = z.infer<typeof ModelTranslation>;
export type ModelTranslationColumnMeta = z.infer<
    typeof ModelTranslationColumnMeta
>;
