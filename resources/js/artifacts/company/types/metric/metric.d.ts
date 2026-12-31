import { z } from 'zod';

/**
 * Metric Entity Schema
 *
 * Purpose:
 * - Defines the runtime validation contract for a Metric entity.
 * - Ensures the structure received from the backend matches expectations.
 * - Serves as the single source of truth for typing plus validation.
 *
 * Notes:
 * - `metricable_id` and `metricable_type` represent the polymorphic owner.
 */
export const Metric = z.object({
    id: z.number(),
    metricable_id: z.number().nullable(),
    metricable_type: z.string().nullable(),
    statistic_id: z.number(),
    active: z.boolean(),
    created_at: z.string(),
    updated_at: z.string(),
});

/**
 * Metric Collection Schema
 *
 * Purpose:
 * - Represents paginated or list responses from the backend.
 * - `data` contains the entity array.
 * - `meta` carries pagination / query metadata.
 *
 * Designed to mirror API ResourceCollection responses.
 */
export const MetricCollection = z.object({
    data: z.array(Metric),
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
export const MetricColumnMeta = z.object({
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
export type Metric = z.infer<typeof Metric>;
export type MetricCollection = z.infer<typeof MetricCollection>;
export type MetricColumnMeta = z.infer<typeof MetricColumnMeta>;
