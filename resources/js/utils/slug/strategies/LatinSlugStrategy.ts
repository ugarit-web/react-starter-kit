import type { SlugStrategy } from './SlugStrategy'

export class LatinSlugStrategy implements SlugStrategy {
    transform(value: string): string {
        return value
            .trim()
            .toLowerCase()
            .normalize('NFKD')
            .replace(/[^\p{L}\p{N}\s-]/gu, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-')
    }
}
