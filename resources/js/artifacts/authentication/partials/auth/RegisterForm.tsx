import { Form } from '@inertiajs/react';
import InputError from '@/components/input-error';
import PasswordInput from '@/components/password-input';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { useTranslation } from '@/lib/i18n';
import { login } from '@/routes';
import { store } from '@/routes/register';

export type RegisterFormProps = {
    passwordRules: string;
};

/**
 * Reusable registration form partial owned by the Authentication artifact.
 * Submits name, optional username, email, optional phone, and password
 * to the native RegisterFeature pipeline via Wayfinder typed routes.
 */
export function RegisterForm({ passwordRules }: RegisterFormProps) {
    const { t } = useTranslation();

    return (
        <Form
            {...store.form()}
            resetOnSuccess={['password', 'password_confirmation']}
            disableWhileProcessing
            className="flex flex-col gap-6"
        >
            {({ processing, errors }) => (
                <>
                    <div className="grid gap-5">
                        <div className="grid gap-2">
                            <Label htmlFor="name" required>
                                {t('auth.register.name')}
                            </Label>
                            <Input
                                id="name"
                                type="text"
                                required
                                autoFocus
                                tabIndex={1}
                                autoComplete="name"
                                name="name"
                                placeholder={t('auth.register.name_placeholder')}
                            />
                            <InputError message={errors.name} />
                        </div>

                        <div className="grid gap-2">
                            <Label htmlFor="username">
                                {t('auth.register.username')}
                            </Label>
                            <Input
                                id="username"
                                type="text"
                                tabIndex={2}
                                autoComplete="username"
                                name="username"
                                placeholder={t(
                                    'auth.register.username_placeholder',
                                )}
                            />
                            <InputError message={errors.username} />
                        </div>

                        <div className="grid gap-2">
                            <Label htmlFor="email" required>
                                {t('auth.register.email')}
                            </Label>
                            <Input
                                id="email"
                                type="email"
                                required
                                tabIndex={3}
                                autoComplete="email"
                                name="email"
                                placeholder="email@example.com"
                            />
                            <InputError message={errors.email} />
                        </div>

                        <div className="grid gap-2">
                            <Label htmlFor="phone">
                                {t('auth.register.phone')}
                            </Label>
                            <Input
                                id="phone"
                                type="tel"
                                tabIndex={4}
                                autoComplete="tel"
                                name="phone"
                                placeholder="+970 59 000 0000"
                            />
                            <InputError message={errors.phone} />
                        </div>

                        <div className="grid gap-2">
                            <Label htmlFor="password" required>
                                {t('auth.register.password')}
                            </Label>
                            <PasswordInput
                                id="password"
                                required
                                tabIndex={5}
                                autoComplete="new-password"
                                name="password"
                                placeholder={t(
                                    'auth.register.password_placeholder',
                                )}
                                passwordrules={passwordRules}
                            />
                            <InputError message={errors.password} />
                        </div>

                        <div className="grid gap-2">
                            <Label htmlFor="password_confirmation" required>
                                {t('auth.register.password_confirmation')}
                            </Label>
                            <PasswordInput
                                id="password_confirmation"
                                required
                                tabIndex={6}
                                autoComplete="new-password"
                                name="password_confirmation"
                                placeholder={t(
                                    'auth.register.password_confirmation_placeholder',
                                )}
                                passwordrules={passwordRules}
                            />
                            <InputError
                                message={errors.password_confirmation}
                            />
                        </div>

                        <Button
                            type="submit"
                            className="mt-2 w-full"
                            tabIndex={7}
                            data-test="register-user-button"
                        >
                            {processing && <Spinner />}
                            {t('actions.auth.register')}
                        </Button>
                    </div>

                    <div className="text-muted-foreground text-center text-sm">
                        {t('auth.already_have_account')}{' '}
                        <TextLink href={login()} tabIndex={8}>
                            {t('actions.auth.login')}
                        </TextLink>
                    </div>
                </>
            )}
        </Form>
    );
}
