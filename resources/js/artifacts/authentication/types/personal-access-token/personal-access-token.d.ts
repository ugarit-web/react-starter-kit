import { z } from 'zod';

/**
 * PersonalAccessToken entity schema: the contract of PersonalAccessTokenResource.
 */
export const PersonalAccessToken = z.object({
    id: z.number(),
    tokenable_type: z.string(),
    tokenable_id: z.number(),
    name: z.string(),
    token: z.string(),
    abilities: z.string().nullable(),
    last_used_at: z.string().nullable(),
    expires_at: z.string().nullable(),
    created_at: z.string(),
    updated_at: z.string(),
});

/**
 * PersonalAccessToken collection schema: the listing returned by the backend.
 */
export const PersonalAccessTokenCollection = z.object({
    data: z.array(PersonalAccessToken),
    meta: z.record(z.any()).optional(),
});

/**
 * Metadata of a personal access token table column: its title, and whether it is searched or filtered.
 */
export const PersonalAccessTokenColumnMeta = z.object({
    title: z.string().optional(),
    searchable: z.boolean().default(false),
    filterable: z.boolean().default(false),
    filterOption: z.array(z.any()).default([]),
});

export type PersonalAccessToken = z.infer<typeof PersonalAccessToken>;
export type PersonalAccessTokenCollection = z.infer<
    typeof PersonalAccessTokenCollection
>;
export type PersonalAccessTokenColumnMeta = z.infer<
    typeof PersonalAccessTokenColumnMeta
>;
