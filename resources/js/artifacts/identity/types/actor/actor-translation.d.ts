import { z } from 'zod';

/**
 * Actor translation schema: the contract of ActorTranslationResource, one locale's values.
 */
export const ActorTranslation = z.object({
    id: z.number(),
    locale: z.string(),
    display_name: z.string().nullable(),
    bio: z.string().nullable(),
    created_at: z.string(),
    updated_at: z.string(),
});

/**
 * Metadata of a actor translation table column: its title, and whether it is searched or filtered.
 */
export const ActorTranslationColumnMeta = z.object({
    title: z.string().optional(),
    searchable: z.boolean().default(false),
    filterable: z.boolean().default(false),
    filterOption: z.array(z.any()).default([]),
});

export type ActorTranslation = z.infer<typeof ActorTranslation>;
export type ActorTranslationColumnMeta = z.infer<
    typeof ActorTranslationColumnMeta
>;
