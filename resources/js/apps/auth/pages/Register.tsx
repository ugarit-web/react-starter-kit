import { Head } from '@inertiajs/react';
import { RegisterForm } from '@/artifacts/authentication/partials/auth';

type Props = {
    passwordRules: string;
};

/**
 * Auth delivery surface page rendering the reusable RegisterForm partial
 * owned by the Authentication artifact.
 */
export default function Register({ passwordRules }: Props) {
    return (
        <>
            <Head title="Register" />
            <RegisterForm passwordRules={passwordRules} />
        </>
    );
}

Register.layout = {
    title: 'Create an account',
    description: 'Enter your details below to create your account',
};
