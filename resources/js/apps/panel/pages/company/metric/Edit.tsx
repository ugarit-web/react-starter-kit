import { ResourceFormPage } from '@/apps/panel/components/artifact/ResourceFormPage';

interface Props {
    data?: Record<string, unknown> | null;
}

/**
 * company::metric/Edit page component.
 */
export default function Edit({ data }: Props) {
    return (
        <ResourceFormPage
            artifact="company"
            resource="metric"
            mode="edit"
            data={data}
        />
    );
}
