import { z } from 'zod';

/**
 * Role translation schema: the contract of RoleTranslationResource, one locale's values.
 */
export const RoleTranslation = z.object({
    id: z.number(),
    locale: z.string(),
    display_name: z.string().nullable(),
    description: z.string().nullable(),
    created_at: z.string(),
    updated_at: z.string(),
});

/**
 * Metadata of a role translation table column: its title, and whether it is searched or filtered.
 */
export const RoleTranslationColumnMeta = z.object({
    title: z.string().optional(),
    searchable: z.boolean().default(false),
    filterable: z.boolean().default(false),
    filterOption: z.array(z.any()).default([]),
});

export type RoleTranslation = z.infer<typeof RoleTranslation>;
export type RoleTranslationColumnMeta = z.infer<
    typeof RoleTranslationColumnMeta
>;
