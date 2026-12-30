import type { SVGAttributes } from 'react';

/**
 * Geometric Ugarit monogram mark matching Vue's `AppLogoIcon.vue`.
 * Styled via `text-*` (never `fill-current`, which would fill the stroked mark solid).
 */
export default function AppLogoIcon(props: SVGAttributes<SVGElement>) {
    return (
        <svg
            {...props}
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 36 36"
            fill="none"
            aria-hidden="true"
        >
            <rect
                x="2"
                y="2"
                width="32"
                height="32"
                rx="9"
                fill="currentColor"
                fillOpacity="0.12"
            />
            <rect
                x="2.75"
                y="2.75"
                width="30.5"
                height="30.5"
                rx="8.25"
                stroke="currentColor"
                strokeWidth="1.5"
                strokeOpacity="0.35"
            />
            <path
                d="M11.5 11.5V19.5C11.5 23.0899 14.4101 26 18 26C21.5899 26 24.5 23.0899 24.5 19.5V11.5"
                stroke="currentColor"
                strokeWidth="2.75"
                strokeLinecap="round"
            />
            <circle cx="18" cy="12" r="2" fill="currentColor" />
        </svg>
    );
}
