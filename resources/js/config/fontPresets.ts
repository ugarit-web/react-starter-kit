import type { FontPreset } from '@/types';

export type FontPresetOption = {
    value: FontPreset;
    labelKey: string;
    descriptionKey: string;
};

/**
 * UI metadata for font presets. Stack definitions live in resources/css/primitives/font.
 */
export const fontPresetOptions: FontPresetOption[] = [
    {
        value: 'primary',
        labelKey: 'typography.presets.primary.label',
        descriptionKey: 'typography.presets.primary.description',
    },
    {
        value: 'modern-sans',
        labelKey: 'typography.presets.modern_sans.label',
        descriptionKey: 'typography.presets.modern_sans.description',
    },
    {
        value: 'ui-optimized',
        labelKey: 'typography.presets.ui_optimized.label',
        descriptionKey: 'typography.presets.ui_optimized.description',
    },
    {
        value: 'arabic-optimized',
        labelKey: 'typography.presets.arabic_optimized.label',
        descriptionKey: 'typography.presets.arabic_optimized.description',
    },
    {
        value: 'zain',
        labelKey: 'typography.presets.zain.label',
        descriptionKey: 'typography.presets.zain.description',
    },
    {
        value: 'system',
        labelKey: 'typography.presets.system.label',
        descriptionKey: 'typography.presets.system.description',
    },
    {
        value: 'mono',
        labelKey: 'typography.presets.mono.label',
        descriptionKey: 'typography.presets.mono.description',
    },
];

export const defaultFontPreset: FontPreset = 'primary';

export const fontPresetValues: FontPreset[] = fontPresetOptions.map(
    (option) => option.value,
);

export function isFontPreset(value: string): value is FontPreset {
    return fontPresetValues.includes(value as FontPreset);
}
