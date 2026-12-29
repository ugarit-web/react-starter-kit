/**
 * Safely convert an unknown value into a display string without risking
 * JavaScript's default "[object Object]" coercion.
 *
 * @param value Unknown runtime value from tables, forms, or API payloads.
 * @param fallback String returned when the value is null, undefined, or unserializable.
 * @returns Human-readable string representation.
 */
export function toDisplayString(value: unknown, fallback = ''): string {
    if (value === null || value === undefined) {
        return fallback;
    }

    if (typeof value === 'string') {
        return value;
    }

    if (
        typeof value === 'number' ||
        typeof value === 'boolean' ||
        typeof value === 'bigint'
    ) {
        return String(value);
    }

    if (typeof value === 'object') {
        const record = value as Record<string, unknown>;

        for (const key of ['name', 'title', 'code', 'id'] as const) {
            const candidate = record[key];

            if (typeof candidate === 'string' && candidate !== '') {
                return candidate;
            }

            if (typeof candidate === 'number' || typeof candidate === 'bigint') {
                return String(candidate);
            }
        }

        try {
            return JSON.stringify(value) ?? fallback;
        } catch {
            return fallback;
        }
    }

    return fallback;
}
