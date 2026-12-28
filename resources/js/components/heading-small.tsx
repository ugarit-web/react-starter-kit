interface HeadingSmallProps {
    title: string;
    description?: string;
}

/**
 * Small section heading matching Vue's `HeadingSmall.vue`.
 */
export function HeadingSmall({ title, description }: HeadingSmallProps) {
    return (
        <header>
            <h3 className="mb-0.5 text-base font-medium">{title}</h3>
            {description && (
                <p className="text-sm text-muted-foreground">{description}</p>
            )}
        </header>
    );
}

export default HeadingSmall;

