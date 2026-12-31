import { z } from 'zod';

/**
 * Group translation schema: the contract of GroupTranslationResource, one locale's values.
 */
export const GroupTranslation = z.object({
    id: z.number(),
    locale: z.string(),
    name: z.string().nullable(),
    created_at: z.string(),
    updated_at: z.string(),
});

/**
 * Metadata of a group translation table column: its title, and whether it is searched or filtered.
 */
export const GroupTranslationColumnMeta = z.object({
    title: z.string().optional(),
    searchable: z.boolean().default(false),
    filterable: z.boolean().default(false),
    filterOption: z.array(z.any()).default([]),
});

export type GroupTranslation = z.infer<typeof GroupTranslation>;
export type GroupTranslationColumnMeta = z.infer<
    typeof GroupTranslationColumnMeta
>;
