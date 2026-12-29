import type { SlugStrategy } from './SlugStrategy';

/**
 * Default Unicode-safe slug generation strategy used when no locale-specific
 * strategy is registered for the requested language.
 */
export class DefaultSlugStrategy implements SlugStrategy {
    /**
     * Normalize, strip combining marks and unsupported punctuation, and format
     * the input string as a clean hyphen-delimited URL slug.
     *
     * @param value Raw text to transform into a slug.
     * @returns Normalized lowercase slug string.
     */
    transform(value: string): string {
        return value
            .trim()
            .toLowerCase()
            .normalize('NFKD')
            .replace(/\p{M}+/gu, '')
            .replace(/[^\p{L}\p{N}\s_-]/gu, '')
            .replace(/[\s_-]+/g, '-')
            .replace(/^-+|-+$/g, '');
    }
}
