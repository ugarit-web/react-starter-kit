import { useCallback, useEffect, useState } from 'react';
import {
    defaultFontPreset,
    fontPresetOptions,
    isFontPreset,
} from '@/config/fontPresets';
import type { FontPreset } from '@/types';

const STORAGE_KEY = 'font';

const setCookie = (name: string, value: string, days = 365): void => {
    if (typeof document === 'undefined') {
        return;
    }

    const maxAge = days * 24 * 60 * 60;
    document.cookie = `${name}=${value};path=/;max-age=${maxAge};SameSite=Lax`;
};

const getStoredFontPreset = (): FontPreset | null => {
    if (typeof window === 'undefined') {
        return null;
    }

    const stored = window.localStorage.getItem(STORAGE_KEY);
    return stored && isFontPreset(stored) ? stored : null;
};

export function updateFontPresetDom(value: FontPreset): void {
    if (typeof document === 'undefined') {
        return;
    }

    document.documentElement.dataset.font = value;
}

export function initializeFontPreset(): void {
    if (typeof window === 'undefined') {
        return;
    }

    const saved = getStoredFontPreset();
    const domPreset = document.documentElement.dataset.font ?? '';
    const initial =
        saved ?? (isFontPreset(domPreset) ? domPreset : defaultFontPreset);

    updateFontPresetDom(initial);
}

/**
 * React hook for reading and updating the active font preset.
 */
export function useFontPreset() {
    const [fontPreset, setFontPreset] = useState<FontPreset>(
        () => getStoredFontPreset() ?? defaultFontPreset,
    );

    useEffect(() => {
        updateFontPresetDom(fontPreset);
    }, [fontPreset]);

    const updateFontPreset = useCallback((value: FontPreset) => {
        setFontPreset(value);
        window.localStorage.setItem(STORAGE_KEY, value);
        setCookie(STORAGE_KEY, value);
        updateFontPresetDom(value);
    }, []);

    return {
        fontPreset,
        updateFontPreset,
        fontPresetOptions,
    };
}
