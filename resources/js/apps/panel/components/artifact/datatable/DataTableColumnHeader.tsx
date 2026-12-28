import type { Column } from '@tanstack/react-table';
import { ArrowDown, ArrowUp, ChevronsUpDown, EyeOff } from 'lucide-react';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { useLocale } from '@/hooks/use-locale';
import { cn } from '@/lib/utils';

export interface DataTableColumnHeaderProps<TData, TValue> {
    /** TanStack Table column instance. */
    column: Column<TData, TValue>;
    /** Localized column display title. */
    title: string;
    /** Optional additional CSS classes. */
    className?: string;
}

/**
 * Interactive column header matching Vue's `DataTableColumnHeader.vue`.
 * All styling lives in `resources/css/components/datatable.css`.
 */
export function DataTableColumnHeader<TData, TValue>({
    column,
    title,
    className,
}: DataTableColumnHeaderProps<TData, TValue>) {
    const { t } = useLocale();

    if (!column.getCanSort()) {
        return <div className={cn('dt-header-static', className)}>{title}</div>;
    }

    const sorted = column.getIsSorted();

    return (
        <div className={cn('dt-header', className)}>
            <DropdownMenu>
                <DropdownMenuTrigger asChild>
                    <button type="button" className="dt-header-btn">
                        <span>{title}</span>
                        {sorted === 'desc' ? (
                            <ArrowDown className="dt-header-icon" aria-hidden="true" />
                        ) : sorted === 'asc' ? (
                            <ArrowUp className="dt-header-icon" aria-hidden="true" />
                        ) : (
                            <ChevronsUpDown
                                className="dt-header-icon-idle"
                                aria-hidden="true"
                            />
                        )}
                    </button>
                </DropdownMenuTrigger>
                <DropdownMenuContent align="start">
                    <DropdownMenuItem onClick={() => column.toggleSorting(false)}>
                        <ArrowUp className="dt-header-menu-icon" />
                        {t('actions.asc')}
                    </DropdownMenuItem>
                    <DropdownMenuItem onClick={() => column.toggleSorting(true)}>
                        <ArrowDown className="dt-header-menu-icon" />
                        {t('actions.desc')}
                    </DropdownMenuItem>
                    {column.getCanHide() && (
                        <>
                            <DropdownMenuSeparator />
                            <DropdownMenuItem
                                onClick={() => column.toggleVisibility(false)}
                            >
                                <EyeOff className="dt-header-menu-icon" />
                                {t('actions.hide')}
                            </DropdownMenuItem>
                        </>
                    )}
                </DropdownMenuContent>
            </DropdownMenu>
        </div>
    );
}
