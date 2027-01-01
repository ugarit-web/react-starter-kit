import { Head } from '@inertiajs/react';

/**
 * Placeholder two-factor challenge page kept for route/component compatibility
 * after removing Fortify. Native TOTP challenge handling will bind here when enabled.
 */
export default function TwoFactorChallenge() {
    return (
        <>
            <Head title="Two-factor authentication" />
            <div className="text-muted-foreground space-y-4 text-center text-sm">
                <p>
                    Two-factor authentication challenge is currently managed by
                    the native Ugarit authentication pipeline and is not enabled
                    for this account.
                </p>
            </div>
        </>
    );
}

TwoFactorChallenge.layout = {
    title: 'Two-factor authentication',
    description:
        'Verify your identity using your authenticator code when two-factor authentication is enabled.',
};
