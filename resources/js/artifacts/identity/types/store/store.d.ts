import { z } from 'zod';

/**
 * Store entity schema: the contract of StoreResource.
 */
export const Store = z.object({
    id: z.number(),
    entity_id: z.number(),
    slug: z.string(),
    commercial_name: z.string(),
    domain: z.string().nullable(),
    currency: z.string(),
    created_at: z.string(),
    updated_at: z.string(),
});

/**
 * Store collection schema: the listing returned by the backend.
 */
export const StoreCollection = z.object({
    data: z.array(Store),
    meta: z.record(z.any()).optional(),
});

/**
 * Metadata of a store table column: its title, and whether it is searched or filtered.
 */
export const StoreColumnMeta = z.object({
    title: z.string().optional(),
    searchable: z.boolean().default(false),
    filterable: z.boolean().default(false),
    filterOption: z.array(z.any()).default([]),
});

export type Store = z.infer<typeof Store>;
export type StoreCollection = z.infer<typeof StoreCollection>;
export type StoreColumnMeta = z.infer<typeof StoreColumnMeta>;
