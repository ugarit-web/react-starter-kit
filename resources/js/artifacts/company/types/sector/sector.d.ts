import { SectorTranslation } from '@artifact/company/types/sector-translation';
import { z } from 'zod';

/**
 * Sector Entity Schema
 *
 * Purpose:
 * - Defines the runtime validation contract for a Sector entity.
 * - Ensures the structure received from the backend matches expectations.
 * - Serves as the single source of truth for typing plus validation.
 *
 * Notes:
 * - `name` is nullable because translations may control the display name.
 * - `translations` embeds localized records for multi-language support.
 */
export const Sector = z.object({
    id: z.number(),
    slug: z.string(),
    name: z.string().nullable(),
    active: z.boolean(),
    created_at: z.string(),
    updated_at: z.string(),
    translations: z.array(SectorTranslation),
});

/**
 * Sector Collection Schema
 *
 * Purpose:
 * - Represents paginated or list responses from the backend.
 * - `data` contains the entity array.
 * - `meta` carries pagination / query metadata.
 *
 * Designed to mirror API ResourceCollection responses.
 */
export const SectorCollection = z.object({
    data: z.array(Sector),
    meta: z.record(z.any()),
});

/**
 * Column Meta Schema
 *
 * Purpose:
 * - Provides metadata used by DataTable columns.
 * - Controls searchability, filter availability, and filter options.
 *
 * Used purely on the UI layer to standardize table configuration.
 */
export const SectorColumnMeta = z.object({
    searchable: z.boolean().default(false),
    filterable: z.boolean().default(false),
    filterOption: z.array(z.any()).default([]),
});

/**
 * Exported Types
 *
 * These inferred types ensure:
 * - strict typing in components
 * - alignment with runtime validation
 * - no duplication between types and schemas
 */
export type Sector = z.infer<typeof Sector>;
export type SectorCollection = z.infer<typeof SectorCollection>;
export type SectorColumnMeta = z.infer<typeof SectorColumnMeta>;
