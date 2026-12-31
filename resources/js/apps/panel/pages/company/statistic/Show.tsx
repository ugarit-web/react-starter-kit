import { ResourceShowPage } from '@/apps/panel/components/artifact/ResourceShowPage';

interface Props {
    data?: Record<string, unknown> | null;
}

/**
 * company::statistic/Show page component.
 */
export default function Show({ data }: Props) {
    return (
        <ResourceShowPage artifact="company" resource="statistic" data={data} />
    );
}
