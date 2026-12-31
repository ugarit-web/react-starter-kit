import { ResourceFormPage } from '@/apps/panel/components/artifact/ResourceFormPage';

interface Props {
    data?: Record<string, unknown> | null;
}

/**
 * company::sector/Edit page component.
 */
export default function Edit({ data }: Props) {
    return (
        <ResourceFormPage
            artifact="company"
            resource="sector"
            mode="edit"
            data={data}
        />
    );
}
