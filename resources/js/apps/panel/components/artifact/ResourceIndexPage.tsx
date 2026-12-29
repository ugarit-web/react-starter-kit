import { Head, Link, router } from '@inertiajs/react';
import type { ColumnDef } from '@tanstack/react-table';
import { Eye, Pencil, Plus } from 'lucide-react';
import { useMemo } from 'react';
import { ConfirmDeleteDialog } from '@/apps/panel/components/artifact/ConfirmDeleteDialog';
import { DataTable } from '@/apps/panel/components/artifact/DataTable';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Pagination } from '@/components/ui/pagination';
import { useLocale } from '@/hooks/use-locale';
import { toDisplayString } from '@/lib/formatValue';

type RecordItem = Record<string, unknown>;

interface PaginatedPayload {
    data?: RecordItem[];
    total?: number;
    current_page?: number;
    last_page?: number;
    path?: string;
}

interface ResourceIndexPageProps {
    artifact: string;
    resource: string;
    data?: RecordItem[] | PaginatedPayload | null;
    createHref?: string;
    backHref?: string;
    baseHref?: string;
}

function extractRows(input: ResourceIndexPageProps['data']): RecordItem[] {
    if (!input) {
        return [];
    }

    if (Array.isArray(input)) {
        return input;
    }

    if (Array.isArray(input.data)) {
        return input.data;
    }

    return [];
}

function formatCell(value: unknown): string {
    if (value === null || value === undefined || value === '') {
        return '—';
    }

    if (typeof value === 'boolean') {
        return value ? 'Yes' : 'No';
    }

    if (typeof value === 'object') {
        const record = value as Record<string, unknown>;
        if (typeof record.name === 'string') {
            return record.name;
        }
        if (typeof record.title === 'string') {
            return record.title;
        }
        if (typeof record.code === 'string') {
            return record.code;
        }
        return JSON.stringify(value);
    }

    return toDisplayString(value);
}

/**
 * Interactive RTL-aware index page powered by TanStack Table, sorting,
 * global search, pagination, and row actions (View / Edit / Delete).
 */
export function ResourceIndexPage({
    artifact,
    resource,
    data,
    createHref,
    backHref,
    baseHref,
}: ResourceIndexPageProps) {
    const { t, dir } = useLocale();
    const rows = useMemo(() => extractRows(data), [data]);

    const columns = useMemo<ColumnDef<RecordItem, unknown>[]>(() => {
        const first = rows[0];
        const keys = first
            ? Object.keys(first)
                  .filter(
                      (key) =>
                          !key.startsWith('_') &&
                          key !== 'translations' &&
                          key !== 'deleted_at' &&
                          key !== 'updated_at',
                  )
                  .slice(0, 6)
            : ['id', 'name', 'code', 'status'];

        const dataCols: ColumnDef<RecordItem, unknown>[] = keys.map((key) => ({
            accessorKey: key,
            header: key.replaceAll('_', ' '),
            cell: ({ getValue }) => formatCell(getValue()),
        }));

        if (baseHref) {
            dataCols.push({
                id: 'actions',
                enableSorting: false,
                header: t('actions.actions'),
                cell: ({ row }) => {
                    const id = toDisplayString(
                        row.original.id ?? row.original.code,
                    );
                    if (!id) {
                        return null;
                    }

                    const cleanBase = baseHref.replace(/\/$/, '');
                    return (
                        <div className="flex items-center justify-end gap-1">
                            <Button asChild variant="ghost" size="sm">
                                <Link href={`${cleanBase}/${id}`}>
                                    <Eye className="size-4" />
                                </Link>
                            </Button>
                            <Button asChild variant="ghost" size="sm">
                                <Link href={`${cleanBase}/${id}/edit`}>
                                    <Pencil className="size-4" />
                                </Link>
                            </Button>
                            <ConfirmDeleteDialog href={`${cleanBase}/${id}`} />
                        </div>
                    );
                },
            });
        }

        return dataCols;
    }, [baseHref, rows, t]);

    const title = t(`${artifact}::${resource}.plural_definite`);
    const currentPage =
        data && !Array.isArray(data) ? (data.current_page ?? 1) : 1;
    const lastPage = data && !Array.isArray(data) ? (data.last_page ?? 1) : 1;
    const pagePath = data && !Array.isArray(data) ? data.path : undefined;

    return (
        <>
            <Head title={title} />
            <div dir={dir} className="flex flex-1 flex-col gap-5 p-6">
                <div className="flex flex-wrap items-center justify-between gap-4 border-b border-border/60 pb-4">
                    <div>
                        <div className="flex items-center gap-2">
                            <h1 className="text-xl font-semibold tracking-tight">
                                {title}
                            </h1>
                            <Badge variant="secondary" className="font-mono">
                                {rows.length}
                            </Badge>
                        </div>
                        <p className="text-muted-foreground text-sm">
                            {artifact} / {resource}
                        </p>
                    </div>

                    <div className="flex items-center gap-2">
                        {backHref && (
                            <Button asChild variant="outline" size="sm">
                                <Link href={backHref}>{t('actions.back')}</Link>
                            </Button>
                        )}
                        {createHref && (
                            <Button asChild size="sm">
                                <Link href={createHref}>
                                    <Plus className="me-1.5 size-4" />
                                    {t('actions.create')}
                                </Link>
                            </Button>
                        )}
                    </div>
                </div>

                <DataTable data={rows} columns={columns} />

                {lastPage > 1 && (
                    <Pagination
                        currentPage={currentPage}
                        lastPage={lastPage}
                        onPageChange={(page) => {
                            if (pagePath) {
                                router.get(
                                    `${pagePath}?page=${page}`,
                                    {},
                                    { preserveState: true, preserveScroll: true },
                                );
                            }
                        }}
                    />
                )}
            </div>
        </>
    );
}
