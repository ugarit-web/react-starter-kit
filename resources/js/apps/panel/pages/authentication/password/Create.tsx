import { ResourceFormPage } from '@/apps/panel/components/artifact/ResourceFormPage';

interface Props {
    data?: Record<string, unknown> | null;
}

/**
 * authentication::password/Create page component.
 */
export default function Create({ data }: Props) {
    return (
        <ResourceFormPage
            artifact="authentication"
            resource="password"
            mode="create"
            data={data}
        />
    );
}
