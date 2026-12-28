import { usePage } from '@inertiajs/react';
import { useMemo } from 'react';
import { useTranslation, type SharedLocale } from '@/lib/i18n';

/**
 * Convenience hook exposing the active locale, available locales, direction, and translation helper.
 */
export function useLocale() {
    const page = usePage<{
        locale?: SharedLocale | null;
        locales?: SharedLocale[];
    }>();
    const { locale, dir, isRtl, setLocale, t, ready } = useTranslation();

    const activeLocale = page.props.locale ?? null;
    const locales = useMemo(
        () => (Array.isArray(page.props.locales) ? page.props.locales : []),
        [page.props.locales],
    );

    return {
        locale,
        activeLocale,
        locales,
        dir,
        isRtl,
        ready,
        setLocale,
        t,
    };
}
