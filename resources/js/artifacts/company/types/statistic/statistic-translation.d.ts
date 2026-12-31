import { z } from 'zod';

/**
 * Runtime schema for a Statistic translation entity.
 */
export const statisticTranslation = z.object({
    id: z.number(),
    statistic_id: z.number(),
    locale_id: z.number(),
    name: z.string(),
    created_at: z.string(),
    updated_at: z.string(),
});

/**
 * Runtime schema for statistic translation collection responses.
 */
export const statisticTranslationCollection = z.object({
    data: z.array(statisticTranslation),
    meta: z.record(z.any()),
});

/**
 * UI metadata schema used by translation table column definitions.
 */
export const statisticTranslationColumnMeta = z.object({
    searchable: z.boolean().default(false),
    filterable: z.boolean().default(false),
    filterOption: z.array(z.any()).default([]),
});

/** Inferred TypeScript types derived from the runtime schemas. */
export type StatisticTranslation = z.infer<typeof statisticTranslation>;
export type StatisticTranslationCollection = z.infer<
    typeof statisticTranslationCollection
>;
export type StatisticTranslationColumnMeta = z.infer<
    typeof statisticTranslationColumnMeta
>;
