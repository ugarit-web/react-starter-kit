import { StatisticTranslation } from '@artifact/company/types/statistic-translation';
import { Metric } from '@artifact/company/types/metric/metric';
import { z } from 'zod';

/**
 * Statistic Entity Schema
 *
 * Purpose:
 * - Defines the runtime validation contract for a Statistic entity.
 * - Ensures the structure received from the backend matches expectations.
 * - Serves as the single source of truth for typing plus validation.
 *
 * Notes:
 * - `name` is nullable because translations may control the display name.
 * - `translations` embeds localized records for multi-language support.
 */
export const Statistic = z.object({
    id: z.number(),
    no: z.string(),
    slug: z.string(),
    name: z.string().nullable(),
    active: z.boolean(),
    created_at: z.string(),
    updated_at: z.string(),
    translations: z.array(StatisticTranslation),
    metrics: z.array(Metric),
});

/**
 * Statistic Collection Schema
 *
 * Purpose:
 * - Represents paginated or list responses from the backend.
 * - `data` contains the entity array.
 * - `meta` carries pagination / query metadata.
 *
 * Designed to mirror API ResourceCollection responses.
 */
export const StatisticCollection = z.object({
    data: z.array(Statistic),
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
export const StatisticColumnMeta = z.object({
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
export type Statistic = z.infer<typeof Statistic>;
export type StatisticCollection = z.infer<typeof StatisticCollection>;
export type StatisticColumnMeta = z.infer<typeof StatisticColumnMeta>;
