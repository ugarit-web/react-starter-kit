import { ChevronLeft, ChevronRight } from 'lucide-react';
import { Button } from '@/components/ui/button';
import { cn } from '@/lib/utils';

export interface PaginationProps {
    currentPage: number;
    lastPage: number;
    onPageChange: (page: number) => void;
    className?: string;
}

/**
 * RTL-aware pagination control for tabular artifact listings.
 */
export function Pagination({
    currentPage,
    lastPage,
    onPageChange,
    className,
}: PaginationProps) {
    if (lastPage <= 1) {
        return null;
    }

    return (
        <nav
            aria-label="Pagination"
            className={cn('flex items-center justify-end gap-2', className)}
        >
            <Button
                variant="outline"
                size="icon"
                disabled={currentPage <= 1}
                onClick={() => onPageChange(currentPage - 1)}
            >
                <ChevronLeft className="size-4 rtl:rotate-180" />
            </Button>
            <span className="font-mono text-xs text-muted-foreground">
                {currentPage} / {lastPage}
            </span>
            <Button
                variant="outline"
                size="icon"
                disabled={currentPage >= lastPage}
                onClick={() => onPageChange(currentPage + 1)}
            >
                <ChevronRight className="size-4 rtl:rotate-180" />
            </Button>
        </nav>
    );
}
