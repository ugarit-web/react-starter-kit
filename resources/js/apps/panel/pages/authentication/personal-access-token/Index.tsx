import { ResourceIndexPage } from '@/apps/panel/components/artifact/ResourceIndexPage';

interface Props {
    data?:
        | Record<string, unknown>[]
        | { data?: Record<string, unknown>[] }
        | null;
}

/**
 * authentication::personal-access-token/Index page component.
 */
export default function Index({ data }: Props) {
    return (
        <ResourceIndexPage
            artifact="authentication"
            resource="personal-access-token"
            data={data}
        />
    );
}
