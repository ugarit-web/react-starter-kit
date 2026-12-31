import {
    ArtifactOverviewPage,
    type ArtifactSummaryData,
} from '@/apps/panel/components/artifact/ArtifactOverviewPage';

interface Props {
    data?: ArtifactSummaryData | null;
}

export default function Show({ data }: Props) {
    return <ArtifactOverviewPage artifact="registry" data={data} />;
}
