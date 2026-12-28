/**
 * A row from a listing used as a select option. The name may be missing when it is translated
 * and the current locale has no row; display name, title, commercial name, native name,
 * username, label, slug, or any stored translation still label it cleanly.
 */
export type ListedOption = {
    id: number;
    display_name?: string | number | null;
    name?: string | number | null;
    title?: string | number | null;
    commercial_name?: string | number | null;
    native_name?: string | number | null;
    username?: string | number | null;
    label?: string | number | null;
    slug?: string | number | null;
    code?: string | number | null;
    translations?: Record<string, Record<string, string | number | null | undefined> | null> | null;
};

/**
 * The records inside a JSON listing: a plain array, or the `data` of a paginated payload.
 */
export function listedRecords<T extends ListedOption>(payload: unknown): T[] {
    if (Array.isArray(payload)) {
        return payload as T[];
    }

    if (
        payload &&
        typeof payload === 'object' &&
        Array.isArray((payload as { data?: unknown }).data)
    ) {
        return (payload as { data: T[] }).data;
    }

    return [];
}

/**
 * The human-readable name a person reads, never the numeric id while any meaningful label exists.
 */
export function listedLabel(option: ListedOption): string {
    const direct = [
        option.display_name,
        option.name,
        option.title,
        option.commercial_name,
        option.native_name,
        option.username,
        option.label,
        option.slug,
        option.code,
    ];

    for (const value of direct) {
        if (value != null && String(value).trim() !== '') {
            return String(value).trim();
        }
    }

    const translations = option.translations;

    if (translations && typeof translations === 'object') {
        const translatableKeys = ['name', 'display_name', 'title', 'commercial_name', 'label'];

        for (const row of Object.values(translations)) {
            if (!row || typeof row !== 'object') {
                continue;
            }

            for (const key of translatableKeys) {
                const candidate = row[key];

                if (candidate != null && String(candidate).trim() !== '') {
                    return String(candidate).trim();
                }
            }
        }
    }

    return String(option.id);
}
