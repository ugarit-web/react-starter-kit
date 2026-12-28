import { create } from 'zustand';

const MODULE_SIDEBAR_COOKIE_NAME = 'module_sidebar_state';
const MODULE_SIDEBAR_COOKIE_MAX_AGE = 60 * 60 * 24 * 7;

function readOpenFromCookie(): boolean {
    if (typeof document === 'undefined') {
        return true;
    }

    return !document.cookie.includes(`${MODULE_SIDEBAR_COOKIE_NAME}=false`);
}

function persistOpen(value: boolean): void {
    if (typeof document === 'undefined') {
        return;
    }

    document.cookie = `${MODULE_SIDEBAR_COOKIE_NAME}=${value}; path=/; max-age=${MODULE_SIDEBAR_COOKIE_MAX_AGE}`;
}

export interface ModuleSidebarState {
    open: boolean;
    openMobile: boolean;
    setOpen: (value: boolean) => void;
    setOpenMobile: (value: boolean) => void;
    toggle: (isMobile: boolean) => void;
}

/**
 * Zustand store managing the collapsible modular panel sidebar state.
 */
export const useModuleSidebarStore = create<ModuleSidebarState>((set, get) => ({
    open: readOpenFromCookie(),
    openMobile: false,
    setOpen: (value) => {
        persistOpen(value);
        set({ open: value });
    },
    setOpenMobile: (value) => {
        set({ openMobile: value });
    },
    toggle: (isMobile) => {
        if (isMobile) {
            set({ openMobile: !get().openMobile });
            return;
        }

        const next = !get().open;
        persistOpen(next);
        set({ open: next });
    },
}));
