import { ResourceIndexPage } from '@/apps/panel/components/artifact/ResourceIndexPage';

interface Props {
    data?:
        | Record<string, unknown>[]
        | { data?: Record<string, unknown>[] }
        | null;
}

/**
 * authentication::password/Index page component.
 */
export default function Index({ data }: Props) {
    return (
        <ResourceIndexPage
            artifact="authentication"
            resource="password"
            data={data}
        />
    );
}
