import type { ReactNode } from 'react';
import AuthSimpleLayout from '@/apps/auth/layouts/AuthSimpleLayout';

interface AuthLayoutProps {
    children: ReactNode;
    title?: string;
    description?: string;
}

/**
 * Auth surface wrapper mirroring Vue's `apps/auth/layouts/AuthLayout.vue`.
 */
export default function AuthLayout({
    children,
    title = '',
    description = '',
}: AuthLayoutProps) {
    return (
        <AuthSimpleLayout title={title} description={description}>
            {children}
        </AuthSimpleLayout>
    );
}
