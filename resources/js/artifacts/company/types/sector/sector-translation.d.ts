import { z } from 'zod';

/**
 * Runtime schema for a Sector translation entity.
 */
export const sectorTranslation = z.object({
    id: z.number(),
    sector_id: z.number(),
    locale_id: z.number(),
    name: z.string(),
    created_at: z.string(),
    updated_at: z.string(),
});

/**
 * Runtime schema for sector translation collection responses.
 */
export const sectorTranslationCollection = z.object({
    data: z.array(sectorTranslation),
    meta: z.record(z.any()),
});

/**
 * UI metadata schema used by translation table column definitions.
 */
export const sectorTranslationColumnMeta = z.object({
    searchable: z.boolean().default(false),
    filterable: z.boolean().default(false),
    filterOption: z.array(z.any()).default([]),
});

/** Inferred TypeScript types derived from the runtime schemas. */
export type SectorTranslation = z.infer<typeof sectorTranslation>;
export type SectorTranslationCollection = z.infer<
    typeof sectorTranslationCollection
>;
export type SectorTranslationColumnMeta = z.infer<
    typeof sectorTranslationColumnMeta
>;
