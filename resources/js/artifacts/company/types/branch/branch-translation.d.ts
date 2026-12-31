import { z } from 'zod';

/**
 * Runtime schema for a Branch translation entity.
 */
export const branchTranslation = z.object({
    id: z.number(),
    branch_id: z.number(),
    locale_id: z.number().optional(),
    locale: z.string(),
    name: z.string(),
    created_at: z.string(),
    updated_at: z.string(),
});

/**
 * Runtime schema for branch translation collection responses.
 */
export const branchTranslationCollection = z.object({
    data: z.array(branchTranslation),
    meta: z.record(z.any()),
});

/**
 * UI metadata schema used by translation table column definitions.
 */
export const branchTranslationColumnMeta = z.object({
    searchable: z.boolean().default(false),
    filterable: z.boolean().default(false),
    filterOption: z.array(z.any()).default([]),
});

/** Inferred TypeScript types derived from the runtime schemas. */
export type BranchTranslation = z.infer<typeof branchTranslation>;
export type BranchTranslationCollection = z.infer<
    typeof branchTranslationCollection
>;
export type BranchTranslationColumnMeta = z.infer<
    typeof branchTranslationColumnMeta
>;
