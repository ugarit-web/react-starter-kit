import { usePage } from '@inertiajs/react';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { UserInfo } from '@/components/user-info';
import { UserMenuContent } from '@/components/user-menu-content';
import type { User } from '@/types';

/**
 * Exact React counterpart of Vue's header `NavUser.vue`.
 * Compact `h-9` pill button in the sticky header displaying UserInfo and opening UserMenuContent.
 */
export function PanelNavUser() {
    const page = usePage<{ auth?: { user?: User | null } }>();
    const user = page.props.auth?.user ?? null;

    if (!user) {
        return null;
    }

    return (
        <DropdownMenu>
            <DropdownMenuTrigger asChild>
                <button
                    type="button"
                    className="flex h-9 cursor-pointer items-center justify-start gap-2 rounded-md border border-border/40 bg-muted/60 py-2 ps-1 pe-3 text-sm font-medium transition-colors duration-150 hover:bg-muted"
                    data-test="header-user-menu-button"
                >
                    <UserInfo user={user} />
                </button>
            </DropdownMenuTrigger>
            <DropdownMenuContent
                className="min-w-56 rounded-lg"
                side="bottom"
                align="end"
                sideOffset={6}
            >
                <UserMenuContent user={user} />
            </DropdownMenuContent>
        </DropdownMenu>
    );
}
