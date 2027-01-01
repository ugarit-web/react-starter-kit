export type Props = {
    canManageTwoFactor?: boolean;
    twoFactorEnabled?: boolean;
    requiresConfirmation?: boolean;
};

/**
 * Native placeholder component preserving the security settings prop contract
 * after removing the Fortify two-factor package.
 */
export default function ManageTwoFactor(_props: Props) {
    return null;
}
