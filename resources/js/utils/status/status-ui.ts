import { cn } from '@/lib/utils';

/**
 * Business status keys (logical statuses)
 */
export type StatusKey =
    | 'active'
    | 'inactive'
    | 'pending'
    | 'approved'
    | 'rejected'
    | 'draft'
    | 'published'
    | 'archived'
    | 'deleted'
    | 'processing'
    | 'completed'
    | 'failed'
    | 'cancelled'
    | 'suspended'
    | 'blocked'
    | 'expired'
    | 'scheduled'
    | 'review'
    | 'warning'
    | 'info'
    | 'default';

/**
 * UI semantic tone (color intent)
 */
export type StatusTone =
    | 'primary'
    | 'secondary'
    | 'success'
    | 'danger'
    | 'warning'
    | 'info'
    | 'neutral'
    | 'muted'
    | 'destructive'
    | 'default';

/**
 * Visual style / appearance
 */
export type StatusVariant =
    | 'solid'
    | 'outline'
    | 'dashed'
    | 'ghost'
    | 'soft'
    | 'link';

/**
 * Internal tone keys mapped to concrete Tailwind tokens
 * IMPORTANT: these tokens must exist in your Tailwind theme:
 * primary, secondary, green, red, yellow, blue, gray, muted, etc.
 */
type ToneKey =
    | 'primary'
    | 'secondary'
    | 'green'
    | 'red'
    | 'yellow'
    | 'blue'
    | 'gray'
    | 'muted';

type BadgeVariantLike =
    | 'default'
    | 'primary'
    | 'secondary'
    | 'success'
    | 'warning'
    | 'destructive'
    | 'outline';

type StatusUiOptions = {
    status: StatusKey;
    variant?: StatusVariant;
    tone?: StatusTone; // optional override
    labels?: Partial<Record<StatusKey, string>>;
};

type StatusTheme = {
    label: string;
    tone: ToneKey;
    badgeVariant: BadgeVariantLike;
};

type ToneClasses = {
    indicatorPing: string;
    indicatorDot: string;
    text: string;
    border: string;
    softBg: string;
    softHoverBg: string;
    ring: string;
    variants: Record<StatusVariant, string>;
};

/**
 * Default labels (can be overridden through labels option)
 */
const DEFAULT_STATUS_LABELS: Record<StatusKey, string> = {
    active: 'Active',
    inactive: 'Inactive',
    pending: 'Pending',
    approved: 'Approved',
    rejected: 'Rejected',
    draft: 'Draft',
    published: 'Published',
    archived: 'Archived',
    deleted: 'Deleted',
    processing: 'Processing',
    completed: 'Completed',
    failed: 'Failed',
    cancelled: 'Cancelled',
    suspended: 'Suspended',
    blocked: 'Blocked',
    expired: 'Expired',
    scheduled: 'Scheduled',
    review: 'In Review',
    warning: 'Warning',
    info: 'Info',
    default: 'Unknown',
};

/**
 * Semantic tone override -> concrete tone token
 */
const STATUS_TONE_TO_TONE_KEY: Record<StatusTone, ToneKey> = {
    default: 'gray',
    primary: 'primary',
    secondary: 'secondary',
    success: 'green',
    danger: 'red',
    destructive: 'red',
    warning: 'yellow',
    info: 'blue',
    neutral: 'gray',
    muted: 'muted',
};

/**
 * Logical status -> default UI theme mapping
 * (this is the fallback when tone is not passed)
 */
const STATUS_THEME_MAP: Record<StatusKey, Omit<StatusTheme, 'label'>> = {
    active: { tone: 'green', badgeVariant: 'success' },
    inactive: { tone: 'red', badgeVariant: 'destructive' },
    pending: { tone: 'yellow', badgeVariant: 'warning' },
    approved: { tone: 'green', badgeVariant: 'success' },
    rejected: { tone: 'red', badgeVariant: 'destructive' },
    draft: { tone: 'gray', badgeVariant: 'secondary' },
    published: { tone: 'blue', badgeVariant: 'primary' },
    archived: { tone: 'gray', badgeVariant: 'secondary' },
    deleted: { tone: 'red', badgeVariant: 'destructive' },
    processing: { tone: 'blue', badgeVariant: 'primary' },
    completed: { tone: 'green', badgeVariant: 'success' },
    failed: { tone: 'red', badgeVariant: 'destructive' },
    cancelled: { tone: 'red', badgeVariant: 'destructive' },
    suspended: { tone: 'yellow', badgeVariant: 'warning' },
    blocked: { tone: 'red', badgeVariant: 'destructive' },
    expired: { tone: 'yellow', badgeVariant: 'warning' },
    scheduled: { tone: 'blue', badgeVariant: 'primary' },
    review: { tone: 'blue', badgeVariant: 'primary' },
    warning: { tone: 'yellow', badgeVariant: 'warning' },
    info: { tone: 'blue', badgeVariant: 'primary' },
    default: { tone: 'gray', badgeVariant: 'default' },
};

/**
 * Concrete Tailwind class maps per tone
 * NOTE: adjust tokens if your design system uses different names.
 */
const TONE_CLASS_MAP: Record<ToneKey, ToneClasses> = {
    primary: {
        indicatorPing:
            'absolute inline-flex h-full w-full animate-ping rounded-full opacity-75 bg-primary',
        indicatorDot: 'relative inline-flex h-2 w-2 rounded-full bg-primary',
        text: 'text-primary',
        border: 'border-primary',
        softBg: 'bg-primary/10',
        softHoverBg: 'hover:bg-primary/20',
        ring: 'ring-1 ring-ring/20',
        variants: {
            solid: 'border border-transparent bg-primary text-primary-foreground hover:bg-primary/90',
            outline:
                'border border-primary bg-transparent text-primary hover:bg-primary/10',
            dashed: 'border border-dashed border-primary bg-transparent text-primary hover:bg-primary/10',
            ghost: 'bg-transparent text-primary hover:bg-primary/10',
            soft: 'border border-transparent bg-primary/10 text-primary hover:bg-primary/20',
            link: 'bg-transparent text-primary underline-offset-4 hover:underline hover:text-primary/80',
        },
    },

    secondary: {
        indicatorPing:
            'absolute inline-flex h-full w-full animate-ping rounded-full opacity-75 bg-secondary',
        indicatorDot: 'relative inline-flex h-2 w-2 rounded-full bg-secondary',
        text: 'text-secondary-foreground',
        border: 'border-secondary',
        softBg: 'bg-secondary/30',
        softHoverBg: 'hover:bg-secondary/50',
        ring: 'ring-ring/20',
        variants: {
            solid: 'border border-transparent bg-secondary text-secondary-foreground hover:bg-secondary/80',
            outline:
                'border border-secondary bg-transparent text-secondary-foreground hover:bg-secondary/20',
            dashed: 'border border-dashed border-secondary bg-transparent text-secondary-foreground hover:bg-secondary/20',
            ghost: 'bg-transparent text-secondary-foreground hover:bg-secondary/20',
            soft: 'border border-transparent bg-secondary/30 text-secondary-foreground hover:bg-secondary/50',
            link: 'bg-transparent text-secondary-foreground underline-offset-4 hover:underline hover:opacity-80',
        },
    },

    green: {
        indicatorPing:
            'absolute inline-flex h-full w-full animate-ping rounded-full opacity-75 bg-green',
        indicatorDot: 'relative inline-flex h-2 w-2 rounded-full bg-green',
        text: 'text-green',
        border: 'border-green',
        softBg: 'bg-green/10',
        softHoverBg: 'hover:bg-green/20',
        ring: 'ring-1 ring-ring/20',
        variants: {
            solid: 'border border-transparent bg-green text-white hover:bg-green/90',
            outline:
                'border border-green bg-transparent text-green hover:bg-green/10',
            dashed: 'border border-dashed border-green bg-transparent text-green hover:bg-green/10',
            ghost: 'bg-transparent text-green hover:bg-green/10',
            soft: 'border border-transparent bg-green/10 text-green hover:bg-green/20',
            link: 'bg-transparent text-green underline-offset-4 hover:underline hover:text-green/80',
        },
    },

    red: {
        indicatorPing:
            'absolute inline-flex h-full w-full animate-ping rounded-full opacity-75 bg-red',
        indicatorDot: 'relative inline-flex h-2 w-2 rounded-full bg-red',
        text: 'text-red',
        border: 'border-red',
        softBg: 'bg-red/10',
        softHoverBg: 'hover:bg-red/20',
        ring: 'ring-1 ring-ring/20',
        variants: {
            solid: 'border border-transparent bg-red text-white hover:bg-red/90',
            outline:
                'border border-red bg-transparent text-red hover:bg-red/10',
            dashed: 'border border-dashed border-red bg-transparent text-red hover:bg-red/10',
            ghost: 'bg-transparent text-red hover:bg-red/10',
            soft: 'border border-transparent bg-red/10 text-red hover:bg-red/20',
            link: 'bg-transparent text-red underline-offset-4 hover:underline hover:text-red/80',
        },
    },

    yellow: {
        indicatorPing:
            'absolute inline-flex h-full w-full animate-ping rounded-full opacity-75 bg-yellow',
        indicatorDot: 'relative inline-flex h-2 w-2 rounded-full bg-yellow',
        text: 'text-yellow',
        border: 'border-yellow',
        softBg: 'bg-yellow/10',
        softHoverBg: 'hover:bg-yellow/20',
        ring: 'ring-1 ring-ring/20',
        variants: {
            solid: 'border border-transparent bg-yellow text-black hover:bg-yellow/90',
            outline:
                'border border-yellow bg-transparent text-yellow hover:bg-yellow/10',
            dashed: 'border border-dashed border-yellow bg-transparent text-yellow hover:bg-yellow/10',
            ghost: 'bg-transparent text-yellow hover:bg-yellow/10',
            soft: 'border border-transparent bg-yellow/10 text-yellow hover:bg-yellow/20',
            link: 'bg-transparent text-yellow underline-offset-4 hover:underline hover:text-yellow/80',
        },
    },

    blue: {
        indicatorPing:
            'absolute inline-flex h-full w-full animate-ping rounded-full opacity-75 bg-blue',
        indicatorDot: 'relative inline-flex h-2 w-2 rounded-full bg-blue',
        text: 'text-blue',
        border: 'border-blue',
        softBg: 'bg-blue/10',
        softHoverBg: 'hover:bg-blue/20',
        ring: 'ring-1 ring-ring/20',
        variants: {
            solid: 'border border-transparent bg-blue text-white hover:bg-blue/90',
            outline:
                'border border-blue bg-transparent text-blue hover:bg-blue/10',
            dashed: 'border border-dashed border-blue bg-transparent text-blue hover:bg-blue/10',
            ghost: 'bg-transparent text-blue hover:bg-blue/10',
            soft: 'border border-transparent bg-blue/10 text-blue hover:bg-blue/20',
            link: 'bg-transparent text-blue underline-offset-4 hover:underline hover:text-blue/80',
        },
    },

    gray: {
        indicatorPing:
            'absolute inline-flex h-full w-full animate-ping rounded-full opacity-75 bg-gray',
        indicatorDot: 'relative inline-flex h-2 w-2 rounded-full bg-gray',
        text: 'text-gray',
        border: 'border-gray',
        softBg: 'bg-gray/10',
        softHoverBg: 'hover:bg-gray/20',
        ring: 'ring-1 ring-ring/20',
        variants: {
            solid: 'border border-transparent bg-gray text-white hover:bg-gray/90',
            outline:
                'border border-gray bg-transparent text-gray hover:bg-gray/10',
            dashed: 'border border-dashed border-gray bg-transparent text-gray hover:bg-gray/10',
            ghost: 'bg-transparent text-gray hover:bg-gray/10',
            soft: 'border border-transparent bg-gray/10 text-gray hover:bg-gray/20',
            link: 'bg-transparent text-gray underline-offset-4 hover:underline hover:text-gray/80',
        },
    },

    muted: {
        indicatorPing:
            'absolute inline-flex h-full w-full animate-ping rounded-full opacity-75 bg-muted-foreground',
        indicatorDot:
            'relative inline-flex h-2 w-2 rounded-full bg-muted-foreground',
        text: 'text-muted-foreground',
        border: 'border-muted',
        softBg: 'bg-muted',
        softHoverBg: 'hover:bg-muted/80',
        ring: 'ring-ring/20',
        variants: {
            solid: 'border border-transparent bg-muted text-foreground hover:bg-muted/80',
            outline:
                'border border-muted bg-transparent text-muted-foreground hover:bg-muted/50',
            dashed: 'border border-dashed border-muted bg-transparent text-muted-foreground hover:bg-muted/50',
            ghost: 'bg-transparent text-muted-foreground hover:bg-muted/50',
            soft: 'border border-transparent bg-muted text-foreground hover:bg-muted/80',
            link: 'bg-transparent text-muted-foreground underline-offset-4 hover:underline hover:opacity-80',
        },
    },
};

/**
 * Resolve final status theme:
 * 1) status -> default mapping
 * 2) tone override (if passed)
 * 3) labels override
 */
function resolveStatusTheme(
    status: StatusKey,
    labels?: Partial<Record<StatusKey, string>>,
    toneOverride?: StatusTone,
): StatusTheme {
    const mergedLabels = { ...DEFAULT_STATUS_LABELS, ...labels };
    const base = STATUS_THEME_MAP[status] ?? STATUS_THEME_MAP.default;

    const finalTone = toneOverride
        ? STATUS_TONE_TO_TONE_KEY[toneOverride]
        : base.tone;

    // If tone is overridden, also adapt badgeVariant semantically (optional)
    const badgeVariantFromTone: Partial<Record<StatusTone, BadgeVariantLike>> =
        {
            primary: 'primary',
            secondary: 'secondary',
            success: 'success',
            danger: 'destructive',
            destructive: 'destructive',
            warning: 'warning',
            info: 'primary',
            neutral: 'secondary',
            muted: 'secondary',
            default: 'default',
        };

    const finalBadgeVariant = toneOverride
        ? (badgeVariantFromTone[toneOverride] ?? base.badgeVariant)
        : base.badgeVariant;

    return {
        label: mergedLabels[status] ?? String(status),
        tone: finalTone,
        badgeVariant: finalBadgeVariant,
    };
}

/**
 * Main helper
 */
export function getStatusUi({
    status,
    variant = 'soft',
    tone,
    labels,
}: StatusUiOptions) {
    const theme = resolveStatusTheme(status, labels, tone);
    const toneUi = TONE_CLASS_MAP[theme.tone];

    return {
        // Core
        status,
        variant,
        tone: theme.tone,
        label: theme.label,
        badgeVariant: theme.badgeVariant,

        // Ready-to-use indicator classes
        indicatorPingClass: toneUi.indicatorPing,
        indicatorDotClass: toneUi.indicatorDot,

        // Variant-aware UI class (useful for chips / custom labels / inline status)
        variantClass: cn(toneUi.variants[variant]),

        // Utility classes
        textClass: toneUi.text,
        borderClass: toneUi.border,
        softBgClass: toneUi.softBg,
        softHoverBgClass: toneUi.softHoverBg,
        ringClass: toneUi.ring,

        // Convenience flags
        isActive: status === 'active',
        isInactive: status === 'inactive',
        isPending: status === 'pending',
        isCompleted: status === 'completed',
        isFailed: status === 'failed',
        isArchived: status === 'archived',
    };
}
