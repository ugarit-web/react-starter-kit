import { z } from 'zod';

/**
 * Artifact translation schema: the contract of ArtifactTranslationResource, one locale's values.
 */
export const ArtifactTranslation = z.object({
    id: z.number(),
    locale: z.string(),
    name: z.string().nullable(),
    description: z.string().nullable(),
    created_at: z.string(),
    updated_at: z.string(),
});

/**
 * Metadata of a artifact translation table column: its title, and whether it is searched or filtered.
 */
export const ArtifactTranslationColumnMeta = z.object({
    title: z.string().optional(),
    searchable: z.boolean().default(false),
    filterable: z.boolean().default(false),
    filterOption: z.array(z.any()).default([]),
});

export type ArtifactTranslation = z.infer<typeof ArtifactTranslation>;
export type ArtifactTranslationColumnMeta = z.infer<
    typeof ArtifactTranslationColumnMeta
>;
