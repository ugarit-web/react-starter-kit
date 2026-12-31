import { z } from 'zod';

/**
 * User entity schema: the contract of UserResource.
 */
export const User = z.object({
    id: z.number(),
    name: z.string(),
    email: z.string(),
    password: z.string(),
    created_at: z.string(),
    updated_at: z.string(),
});

/**
 * User collection schema: the listing returned by the backend.
 */
export const UserCollection = z.object({
    data: z.array(User),
    meta: z.record(z.any()).optional(),
});

/**
 * Metadata of a user table column: its title, and whether it is searched or filtered.
 */
export const UserColumnMeta = z.object({
    title: z.string().optional(),
    searchable: z.boolean().default(false),
    filterable: z.boolean().default(false),
    filterOption: z.array(z.any()).default([]),
});

export type User = z.infer<typeof User>;
export type UserCollection = z.infer<typeof UserCollection>;
export type UserColumnMeta = z.infer<typeof UserColumnMeta>;
