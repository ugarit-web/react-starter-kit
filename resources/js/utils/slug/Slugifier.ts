import { ArabicSlugStrategy } from './strategies/ArabicSlugStrategy'
import { LatinSlugStrategy } from './strategies/LatinSlugStrategy'
import type { SlugStrategy } from './strategies/SlugStrategy'

export class Slugifier {
    private readonly strategies: Record<string, SlugStrategy>

    constructor() {
        this.strategies = {
            ar: new ArabicSlugStrategy(),
            fr: new LatinSlugStrategy(),
            en: new LatinSlugStrategy(),
            es: new LatinSlugStrategy(),
            de: new LatinSlugStrategy(),
        }
    }

    generate(value: string, locale: string): string {
        const isArabic = /[\u0600-\u06FF]/.test(value)

        const strategy = isArabic
            ? new ArabicSlugStrategy()
            : (this.strategies[locale] ?? new ArabicSlugStrategy())

        return strategy.transform(value)
    }
}
