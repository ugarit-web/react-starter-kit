import { ArabicSlugStrategy } from './strategies/ArabicSlugStrategy';
import { DefaultSlugStrategy } from './strategies/DefaultSlugStrategy';
import { LatinSlugStrategy } from './strategies/LatinSlugStrategy';
import type { SlugStrategy } from './strategies/SlugStrategy';

/**
 * Locale-aware slug generator that dispatches text transformation to the
 * matching language strategy, falling back to {@link DefaultSlugStrategy}
 * for unregistered non-Arabic locales.
 */
export class Slugifier {
    private readonly strategies: Record<string, SlugStrategy>;
    private readonly defaultStrategy: SlugStrategy;

    constructor() {
        this.defaultStrategy = new DefaultSlugStrategy();
        this.strategies = {
            ar: new ArabicSlugStrategy(),
            fr: new LatinSlugStrategy(),
            en: new LatinSlugStrategy(),
            es: new LatinSlugStrategy(),
            de: new LatinSlugStrategy(),
        };
    }

    /**
     * Generate a URL-safe slug for the given value and locale.
     *
     * @param value Raw text to convert into a slug.
     * @param locale Active locale identifier (e.g. "ar", "en", "fr").
     * @returns Normalized URL slug string.
     */
    generate(value: string, locale: string): string {
        const isArabic = /[\u0600-\u06FF]/.test(value);

        const strategy = isArabic
            ? new ArabicSlugStrategy()
            : (this.strategies[locale] ?? this.defaultStrategy);

        return strategy.transform(value);
    }
}
