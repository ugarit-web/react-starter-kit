import { router } from '@inertiajs/react';
import { Type } from '@/constants/toast';
import type { Action } from '@/contracts/toast';

/**
 * Execute a single backend-driven toast action safely on the frontend.
 * Internal REDIRECT actions use Inertia's `router.visit` for SPA navigation;
 * external URLs fall back to `window.location.href`.
 *
 * @param action Discriminated toast action payload.
 */
export function executeToastAction(action: Action): void {
    switch (action.type) {
        case Type.REDIRECT: {
            const url = action.payload?.url;
            if (!url) {
                return;
            }

            try {
                const target = new URL(url, window.location.origin);
                if (target.origin === window.location.origin) {
                    router.visit(
                        `${target.pathname}${target.search}${target.hash}`,
                    );
                } else {
                    window.location.href = url;
                }
            } catch {
                router.visit(url);
            }
            break;
        }

        case Type.EVENT:
            window.dispatchEvent(
                new CustomEvent(action.payload.event, {
                    detail: action.payload.params ?? {},
                }),
            );
            break;

        case Type.CUSTOM:
            console.warn('Custom toast action received:', action.payload);
            break;

        case Type.CALLBACK:
            console.warn('Callback toast action ignored on frontend');
            break;

        default:
            console.warn('Unknown toast action type:', action);
    }
}

/**
 * Convert the first toast action into the shape expected by Sonner's `action` option.
 *
 * @param actions Optional array of toast actions from the backend Outcome.
 * @returns Sonner action descriptor or undefined when no action is present.
 */
export function buildSonnerAction(
    actions?: Action[],
): { label: string; onClick: () => void } | undefined {
    if (!actions || actions.length === 0) {
        return undefined;
    }

    const first = actions[0];
    const label =
        (first.payload as { label?: string } | undefined)?.label ??
        first.label ??
        'عرض';

    return {
        label,
        onClick: () => executeToastAction(first),
    };
}
