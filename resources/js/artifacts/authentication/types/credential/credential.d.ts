import { z } from 'zod';

/**
 * Credential entity schema: the contract of CredentialResource.
 */
export const Credential = z.object({
    id: z.number(),
    user_id: z.number(),
    credential_type_id: z.number(),
    identifier: z.string(),
    secret: z.string().nullable(),
    is_active: z.boolean(),
    expires_at: z.string().nullable(),
    last_used_at: z.string().nullable(),
    created_at: z.string(),
    updated_at: z.string(),
});

/**
 * Credential collection schema: the listing returned by the backend.
 */
export const CredentialCollection = z.object({
    data: z.array(Credential),
    meta: z.record(z.any()).optional(),
});

/**
 * Metadata of a credential table column: its title, and whether it is searched or filtered.
 */
export const CredentialColumnMeta = z.object({
    title: z.string().optional(),
    searchable: z.boolean().default(false),
    filterable: z.boolean().default(false),
    filterOption: z.array(z.any()).default([]),
});

export type Credential = z.infer<typeof Credential>;
export type CredentialCollection = z.infer<typeof CredentialCollection>;
export type CredentialColumnMeta = z.infer<typeof CredentialColumnMeta>;
