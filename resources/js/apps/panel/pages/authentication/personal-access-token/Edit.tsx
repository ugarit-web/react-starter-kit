import { ResourceFormPage } from '@/apps/panel/components/artifact/ResourceFormPage';

interface Props {
    data?: Record<string, unknown> | null;
}

/**
 * authentication::personal-access-token/Edit page component.
 */
export default function Edit({ data }: Props) {
    return (
        <ResourceFormPage
            artifact="authentication"
            resource="personal-access-token"
            mode="edit"
            data={data}
        />
    );
}
