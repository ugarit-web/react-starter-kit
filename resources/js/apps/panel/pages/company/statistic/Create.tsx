import { ResourceFormPage } from '@/apps/panel/components/artifact/ResourceFormPage';

interface Props {
    data?: Record<string, unknown> | null;
}

/**
 * company::statistic/Create page component.
 */
export default function Create({ data }: Props) {
    return (
        <ResourceFormPage
            artifact="company"
            resource="statistic"
            mode="create"
            data={data}
        />
    );
}
