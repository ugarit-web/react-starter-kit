import { ResourceFormPage } from '@/apps/panel/components/artifact/ResourceFormPage';

interface Props {
    data?: Record<string, unknown> | null;
}

/**
 * company::statistic/Edit page component.
 */
export default function Edit({ data }: Props) {
    return (
        <ResourceFormPage
            artifact="company"
            resource="statistic"
            mode="edit"
            data={data}
        />
    );
}
