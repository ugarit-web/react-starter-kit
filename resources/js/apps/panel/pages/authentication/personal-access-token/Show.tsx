import { ResourceShowPage } from '@/apps/panel/components/artifact/ResourceShowPage';

interface Props {
    data?: Record<string, unknown> | null;
}

/**
 * authentication::personal-access-token/Show page component.
 */
export default function Show({ data }: Props) {
    return (
        <ResourceShowPage
            artifact="authentication"
            resource="personal-access-token"
            data={data}
        />
    );
}
