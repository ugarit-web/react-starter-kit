import { Type } from 'lucide-react';
import { Button } from '@/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { useFontPreset } from '@/hooks/use-font-preset';
import { useLocale } from '@/hooks/use-locale';

/**
 * Shared typography preset switcher persisting the user's preferred font stack.
 */
export function FontPresetToggle() {
    const { fontPreset, updateFontPreset, fontPresetOptions } = useFontPreset();
    const { t } = useLocale();

    return (
        <DropdownMenu>
            <DropdownMenuTrigger asChild>
                <Button variant="ghost" size="icon" aria-label="Font preset">
                    <Type className="size-4" />
                </Button>
            </DropdownMenuTrigger>
            <DropdownMenuContent align="end">
                {fontPresetOptions.map((option) => (
                    <DropdownMenuItem
                        key={option.value}
                        onClick={() => updateFontPreset(option.value)}
                        className={
                            fontPreset === option.value
                                ? 'font-semibold text-primary'
                                : undefined
                        }
                    >
                        <span>{t(option.labelKey)}</span>
                    </DropdownMenuItem>
                ))}
            </DropdownMenuContent>
        </DropdownMenu>
    );
}
