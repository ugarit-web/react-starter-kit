import { ResourceIndexPage } from '@/apps/panel/components/artifact/ResourceIndexPage';

interface Props {
    data?:
        | Record<string, unknown>[]
        | { data?: Record<string, unknown>[] }
        | null;
}

/**
 * authentication::credential/Index page component.
 */
export default function Index({ data }: Props) {
    return (
        <ResourceIndexPage
            artifact="authentication"
            resource="credential"
            data={data}
        />
    );
}
