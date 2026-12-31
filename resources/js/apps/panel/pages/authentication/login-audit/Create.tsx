import { ResourceFormPage } from '@/apps/panel/components/artifact/ResourceFormPage';

interface Props {
    data?: Record<string, unknown> | null;
}

/**
 * authentication::login-audit/Create page component.
 */
export default function Create({ data }: Props) {
    return (
        <ResourceFormPage
            artifact="authentication"
            resource="login-audit"
            mode="create"
            data={data}
        />
    );
}
