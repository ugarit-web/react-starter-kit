import { ResourceFormPage } from '@/apps/panel/components/artifact/ResourceFormPage';

interface Props {
    data?: Record<string, unknown> | null;
}

/**
 * authentication::personal-access-token/Create page component.
 */
export default function Create({ data }: Props) {
    return (
        <ResourceFormPage
            artifact="authentication"
            resource="personal-access-token"
            mode="create"
            data={data}
        />
    );
}
