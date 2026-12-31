import { ResourceFormPage } from '@/apps/panel/components/artifact/ResourceFormPage';

interface Props {
    data?: Record<string, unknown> | null;
}

/**
 * authentication::credential/Edit page component.
 */
export default function Edit({ data }: Props) {
    return (
        <ResourceFormPage
            artifact="authentication"
            resource="credential"
            mode="edit"
            data={data}
        />
    );
}
