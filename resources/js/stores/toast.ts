import { create } from 'zustand';
import type { Toast } from '@/contracts/toast';

export interface ToastItem extends Toast {
    id: string;
}

export interface ToastState {
    toasts: ToastItem[];
    add: (flash: Toast) => void;
    remove: (id: string) => void;
    addMultiple: (flashes: Toast[]) => void;
}

/**
 * Zustand store holding active toast notification items for Ugarit's flash & Reverb listeners.
 */
export const useToastStore = create<ToastState>((set, get) => ({
    toasts: [],
    add: (flash) => {
        const id = crypto.randomUUID();
        set((state) => ({ toasts: [...state.toasts, { ...flash, id }] }));

        window.setTimeout(() => {
            get().remove(id);
        }, 5000);
    },
    remove: (id) => {
        set((state) => ({
            toasts: state.toasts.filter((toast) => toast.id !== id),
        }));
    },
    addMultiple: (flashes) => {
        flashes.forEach((flash) => get().add(flash));
    },
}));
