import { z } from 'zod';

/**
 * Password entity schema: the contract of PasswordResource.
 */
export const Password = z.object({
    id: z.number(),
    user_id: z.number(),
    hash: z.string(),
    algorithm: z.string(),
    is_current: z.boolean(),
    status: z.string(),
    failed_attempts: z.number(),
    locked_until: z.string().nullable(),
    expires_at: z.string().nullable(),
    password_changed_at: z.string().nullable(),
    created_at: z.string(),
    updated_at: z.string(),
});

/**
 * Password collection schema: the listing returned by the backend.
 */
export const PasswordCollection = z.object({
    data: z.array(Password),
    meta: z.record(z.any()).optional(),
});

/**
 * Metadata of a password table column: its title, and whether it is searched or filtered.
 */
export const PasswordColumnMeta = z.object({
    title: z.string().optional(),
    searchable: z.boolean().default(false),
    filterable: z.boolean().default(false),
    filterOption: z.array(z.any()).default([]),
});

export type Password = z.infer<typeof Password>;
export type PasswordCollection = z.infer<typeof PasswordCollection>;
export type PasswordColumnMeta = z.infer<typeof PasswordColumnMeta>;
