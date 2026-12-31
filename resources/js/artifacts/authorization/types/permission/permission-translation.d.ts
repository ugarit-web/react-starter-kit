import { z } from 'zod';

/**
 * Permission translation schema: the contract of PermissionTranslationResource, one locale's values.
 */
export const PermissionTranslation = z.object({
    id: z.number(),
    locale: z.string(),
    display_name: z.string().nullable(),
    description: z.string().nullable(),
    created_at: z.string(),
    updated_at: z.string(),
});

/**
 * Metadata of a permission translation table column: its title, and whether it is searched or filtered.
 */
export const PermissionTranslationColumnMeta = z.object({
    title: z.string().optional(),
    searchable: z.boolean().default(false),
    filterable: z.boolean().default(false),
    filterOption: z.array(z.any()).default([]),
});

export type PermissionTranslation = z.infer<typeof PermissionTranslation>;
export type PermissionTranslationColumnMeta = z.infer<
    typeof PermissionTranslationColumnMeta
>;
