import { create } from 'zustand';

export interface AIState {
    isVisible: boolean;
    toggleVisibility: () => void;
    setVisibility: (value: boolean) => void;
}

/**
 * Zustand store controlling the AI assistant panel visibility.
 */
export const useAIStore = create<AIState>((set) => ({
    isVisible: false,
    toggleVisibility: () => set((state) => ({ isVisible: !state.isVisible })),
    setVisibility: (value) => set({ isVisible: value }),
}));
