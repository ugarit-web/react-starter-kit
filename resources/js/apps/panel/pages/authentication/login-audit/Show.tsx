import { ResourceShowPage } from '@/apps/panel/components/artifact/ResourceShowPage';

interface Props {
    data?: Record<string, unknown> | null;
}

/**
 * authentication::login-audit/Show page component.
 */
export default function Show({ data }: Props) {
    return (
        <ResourceShowPage
            artifact="authentication"
            resource="login-audit"
            data={data}
        />
    );
}
