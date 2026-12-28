import { Check, ChevronsUpDown } from 'lucide-react';
import { useState } from 'react';
import { Button } from '@/components/ui/button';
import {
    Command,
    CommandEmpty,
    CommandGroup,
    CommandInput,
    CommandItem,
    CommandList,
} from '@/components/ui/command';
import {
    Popover,
    PopoverContent,
    PopoverTrigger,
} from '@/components/ui/popover';
import { useLocale } from '@/hooks/use-locale';
import { cn } from '@/lib/utils';

export interface RelationOption {
    value: string;
    label: string;
}

interface RelationSelectProps {
    options: RelationOption[];
    value?: string;
    onChange: (value: string) => void;
    placeholder?: string;
    disabled?: boolean;
}

/**
 * Searchable RTL-aware combobox for selecting related artifact entities.
 */
export function RelationSelect({
    options,
    value,
    onChange,
    placeholder,
    disabled = false,
}: RelationSelectProps) {
    const { t, dir } = useLocale();
    const [open, setOpen] = useState(false);

    const selected = options.find((opt) => opt.value === value);

    return (
        <Popover open={open} onOpenChange={setOpen}>
            <PopoverTrigger asChild>
                <Button
                    type="button"
                    variant="outline"
                    role="combobox"
                    aria-expanded={open}
                    disabled={disabled}
                    className="w-full justify-between font-normal"
                >
                    <span className="truncate">
                        {selected?.label ??
                            placeholder ??
                            t('actions.search')}
                    </span>
                    <ChevronsUpDown className="ms-2 size-4 shrink-0 opacity-50" />
                </Button>
            </PopoverTrigger>
            <PopoverContent dir={dir} className="w-[--radix-popover-trigger-width] p-0">
                <Command>
                    <CommandInput placeholder={t('actions.search')} />
                    <CommandList>
                        <CommandEmpty>{t('table.no_results')}</CommandEmpty>
                        <CommandGroup>
                            {options.map((option) => (
                                <CommandItem
                                    key={option.value}
                                    value={option.label}
                                    onSelect={() => {
                                        onChange(option.value);
                                        setOpen(false);
                                    }}
                                >
                                    <Check
                                        className={cn(
                                            'me-2 size-4',
                                            value === option.value
                                                ? 'opacity-100'
                                                : 'opacity-0',
                                        )}
                                    />
                                    <span>{option.label}</span>
                                </CommandItem>
                            ))}
                        </CommandGroup>
                    </CommandList>
                </Command>
            </PopoverContent>
        </Popover>
    );
}
