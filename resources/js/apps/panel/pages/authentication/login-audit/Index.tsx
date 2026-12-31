import { ResourceIndexPage } from '@/apps/panel/components/artifact/ResourceIndexPage';

interface Props {
    data?:
        | Record<string, unknown>[]
        | { data?: Record<string, unknown>[] }
        | null;
}

/**
 * authentication::login-audit/Index page component.
 */
export default function Index({ data }: Props) {
    return (
        <ResourceIndexPage
            artifact="authentication"
            resource="login-audit"
            data={data}
        />
    );
}
