import { ResourceFormPage } from '@/apps/panel/components/artifact/ResourceFormPage';

interface Props {
    data?: Record<string, unknown> | null;
}

/**
 * company::sector/Create page component.
 */
export default function Create({ data }: Props) {
    return (
        <ResourceFormPage
            artifact="company"
            resource="sector"
            mode="create"
            data={data}
        />
    );
}
