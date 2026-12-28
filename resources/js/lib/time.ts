export type TimeUnit = 'year' | 'month' | 'day' | 'hour' | 'minute' | 'second';

const UNIT_SECONDS: Array<[number, TimeUnit]> = [
    [31536000, 'year'],
    [2592000, 'month'],
    [86400, 'day'],
    [3600, 'hour'],
    [60, 'minute'],
    [1, 'second'],
];

function getActiveLocale(): string {
    if (typeof document !== 'undefined' && document.documentElement.lang) {
        return document.documentElement.lang;
    }

    return 'en';
}

function normalizeDate(dateStr?: string | null): Date | null {
    if (!dateStr) {
        return null;
    }

    const normalized =
        !dateStr.includes('T') && dateStr.includes(' ')
            ? `${dateStr.replace(' ', 'T')}Z`
            : dateStr;
    const date = new Date(normalized);

    return Number.isNaN(date.getTime()) ? null : date;
}

/**
 * Returns a localized date/time string in the active HTML locale's format.
 */
export function format(dateStr?: string | null, locale?: string): string {
    const date = normalizeDate(dateStr);
    if (!date) {
        return '';
    }

    return new Intl.DateTimeFormat(locale || getActiveLocale(), {
        dateStyle: 'medium',
        timeStyle: 'short',
    }).format(date);
}

/**
 * Formats a date string into `YYYY-MM-DDTHH:mm` for datetime-local inputs.
 */
export function formatToDateTimeLocal(dateStr?: string | null): string | null {
    const date = normalizeDate(dateStr);
    if (!date) {
        return null;
    }

    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    const hours = String(date.getHours()).padStart(2, '0');
    const minutes = String(date.getMinutes()).padStart(2, '0');

    return `${year}-${month}-${day}T${hours}:${minutes}`;
}

/**
 * Returns a localized relative time string (e.g., "3 days ago" / "منذ ٣ أيام")
 * using the standard `Intl.RelativeTimeFormat` API.
 */
export function since(dateStr?: string | null, locale?: string): string {
    const date = normalizeDate(dateStr);
    if (!date) {
        return '';
    }

    const diffSeconds = Math.round((date.getTime() - Date.now()) / 1000);
    const absSeconds = Math.abs(diffSeconds);
    const rtf = new Intl.RelativeTimeFormat(locale || getActiveLocale(), {
        numeric: 'auto',
    });

    for (const [secondsPerUnit, unit] of UNIT_SECONDS) {
        if (absSeconds >= secondsPerUnit) {
            const value = Math.round(diffSeconds / secondsPerUnit);
            return rtf.format(value, unit);
        }
    }

    return rtf.format(0, 'second');
}
