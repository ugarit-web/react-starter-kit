import { z } from 'zod';

/**
 * LoginAudit entity schema: the contract of LoginAuditResource.
 */
export const LoginAudit = z.object({
    id: z.number(),
    user_id: z.number().nullable(),
    identifier: z.string(),
    ip_address: z.string().nullable(),
    user_agent: z.string().nullable(),
    status: z.string(),
    failure_reason: z.string().nullable(),
    created_at: z.string(),
    updated_at: z.string(),
});

/**
 * LoginAudit collection schema: the listing returned by the backend.
 */
export const LoginAuditCollection = z.object({
    data: z.array(LoginAudit),
    meta: z.record(z.any()).optional(),
});

/**
 * Metadata of a login audit table column: its title, and whether it is searched or filtered.
 */
export const LoginAuditColumnMeta = z.object({
    title: z.string().optional(),
    searchable: z.boolean().default(false),
    filterable: z.boolean().default(false),
    filterOption: z.array(z.any()).default([]),
});

export type LoginAudit = z.infer<typeof LoginAudit>;
export type LoginAuditCollection = z.infer<typeof LoginAuditCollection>;
export type LoginAuditColumnMeta = z.infer<typeof LoginAuditColumnMeta>;
