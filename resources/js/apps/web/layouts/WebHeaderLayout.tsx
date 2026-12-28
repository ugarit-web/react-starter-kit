import type { ReactNode } from 'react';
import {
    WebContent,
    WebFooter,
    WebHeader,
    WebShell,
} from '@/components/web';

interface WebHeaderLayoutProps {
    children: ReactNode;
}

/**
 * Public Web Layout — Ugarit Design System
 * Exact React counterpart of `lab/vue/resources/js/apps/web/layouts/WebHeaderLayout.vue`.
 */
export default function WebHeaderLayout({ children }: WebHeaderLayoutProps) {
    return (
        <WebShell variant="header">
            <WebHeader />
            <WebContent>{children}</WebContent>
            <WebFooter />
        </WebShell>
    );
}
