import { CalendarDays, Hash, RefreshCw } from 'lucide-react';
import type { ActorPermission } from '@artifact/authorization/types/actor-permission/actor-permission';
import { useLocale } from '@/hooks/use-locale';
import { since } from '@/lib/time';
import { toDisplayString } from '@/lib/formatValue';

interface Props {
    actorPermission: ActorPermission;
}

/**
 * ActorPermission summary grid matching Vue's `Summary.vue.stub` design:
 * 3-column grid with rounded-lg muted icon tiles, uppercase tracked labels, and primary relative dates.
 */
export default function Summary({ actorPermission: record }: Props) {
    const { t } = useLocale();
    const entries = Object.entries(
        (record ?? {}) as Record<string, unknown>,
    ).filter(
        ([key]) =>
            !key.startsWith('_') &&
            key !== 'created_at' &&
            key !== 'updated_at' &&
            key !== 'deleted_at' &&
            key !== 'translations',
    );

    return (
        <div className="mt-4 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-2 xl:grid-cols-3">
            {entries.map(([key, value]) => (
                <div key={key} className="flex min-w-0 items-start gap-3">
                    <div className="bg-muted shrink-0 rounded-lg p-2">
                        <Hash className="text-muted-foreground size-4" />
                    </div>
                    <div className="flex min-w-0 flex-col gap-1">
                        <span className="text-muted-foreground truncate text-xs font-medium tracking-wider uppercase">
                            {key.replaceAll('_', ' ')}
                        </span>
                        <span className="text-sm font-semibold break-words">
                            {value === null ||
                            value === undefined ||
                            value === ''
                                ? '—'
                                : toDisplayString(value)}
                        </span>
                    </div>
                </div>
            ))}

            {/* Created at */}
            <div className="flex min-w-0 items-start gap-3">
                <div className="bg-muted shrink-0 rounded-lg p-2">
                    <CalendarDays className="text-muted-foreground size-4" />
                </div>
                <div className="flex min-w-0 flex-col gap-1">
                    <span className="text-muted-foreground truncate text-xs font-medium tracking-wider uppercase">
                        {t(
                            'authorization::actor_permission.attributes.created_at.label',
                        )}
                    </span>
                    <span className="text-primary text-xs break-words">
                        {since(record?.created_at)}
                    </span>
                    <span className="text-xs font-semibold break-words">
                        {record?.created_at ?? '—'}
                    </span>
                </div>
            </div>

            {/* Updated at */}
            <div className="flex min-w-0 items-start gap-3">
                <div className="bg-muted shrink-0 rounded-lg p-2">
                    <RefreshCw className="text-muted-foreground size-4" />
                </div>
                <div className="flex min-w-0 flex-col gap-1">
                    <span className="text-muted-foreground truncate text-xs font-medium tracking-wider uppercase">
                        {t(
                            'authorization::actor_permission.attributes.updated_at.label',
                        )}
                    </span>
                    <span className="text-primary text-xs break-words">
                        {since(record?.updated_at)}
                    </span>
                    <span className="text-xs font-semibold break-words">
                        {record?.updated_at ?? '—'}
                    </span>
                </div>
            </div>
        </div>
    );
}
