import type { Passkey } from '@/types/auth';

export type Props = {
    canManagePasskeys?: boolean;
    passkeys?: Passkey[];
};

/**
 * Native placeholder component preserving the security settings prop contract
 * after removing the Fortify/Passkeys packages.
 */
export default function ManagePasskeys(_props: Props) {
    return null;
}
