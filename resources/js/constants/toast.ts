export const Variant = {
    SUCCESS: 'success',
    ERROR: 'error',
    WARNING: 'warning',
    INFO: 'info',
} as const;

export const Type = {
    REDIRECT: 'redirect',
    EVENT: 'event',
    CALLBACK: 'callback',
    CUSTOM: 'custom',
} as const;

export type Variant = (typeof Variant)[keyof typeof Variant];
export type Type = (typeof Type)[keyof typeof Type];
