import { z } from 'zod';

/**
 * Contact entity schema: the contract of ContactResource.
 */
export const Contact = z.object({
    id: z.number(),
    entity_id: z.number(),
    contact_type_id: z.number(),
    contact_value: z.string(),
    is_primary: z.boolean(),
    is_verified: z.boolean(),
    created_at: z.string(),
    updated_at: z.string(),
});

/**
 * Contact collection schema: the listing returned by the backend.
 */
export const ContactCollection = z.object({
    data: z.array(Contact),
    meta: z.record(z.any()).optional(),
});

/**
 * Metadata of a contact table column: its title, and whether it is searched or filtered.
 */
export const ContactColumnMeta = z.object({
    title: z.string().optional(),
    searchable: z.boolean().default(false),
    filterable: z.boolean().default(false),
    filterOption: z.array(z.any()).default([]),
});

export type Contact = z.infer<typeof Contact>;
export type ContactCollection = z.infer<typeof ContactCollection>;
export type ContactColumnMeta = z.infer<typeof ContactColumnMeta>;
