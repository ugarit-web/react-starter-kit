import type { SlugStrategy } from './SlugStrategy'

export class ArabicSlugStrategy implements SlugStrategy {

    private map: Record<string, string> = {
        ا: 'a', أ: 'a', إ: 'i', آ: 'a',
        ب: 'b',
        ت: 't',
        ث: 'th',
        ج: 'j',
        ح: 'h',
        خ: 'kh',
        د: 'd',
        ذ: 'dh',
        ر: 'r',
        ز: 'z',
        س: 's',
        ش: 'sh',
        ص: 's',
        ض: 'd',
        ط: 't',
        ظ: 'z',
        ع: 'a',
        غ: 'g',
        ف: 'f',
        ق: 'q',
        ك: 'k',
        ل: 'l',
        م: 'm',
        ن: 'n',
        ه: 'h',
        و: 'w',
        ي: 'y',
        ة: 'h',
        ى: 'a',
        ء: '',
        ئ: 'e',
        ؤ: 'o',
        ـ: '',
        ' ': '-',
    }

    transform(value: string): string {
        return value
            .trim()
            .toLowerCase()
            .split('')
            .map(char => this.map[char] ?? char)
            .join('')
            .replace(/\s+/g, '-')
            .replace(/[^a-z0-9-]/g, '')
            .replace(/-+/g, '-')
    }
}
