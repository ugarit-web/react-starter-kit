export interface PanelArtifactEntry {
    slug: string;
    label: string;
    group: 'core' | 'iam' | 'business' | 'domain';
    routePrefix: string;
    status: 'ready' | 'pending';
}

/**
 * Central registry of modular artifacts available inside the React Panel surface.
 * Uses the exact Wayfinder `/panel/artifact/{slug}` URL convention.
 */
export const panelArtifactsRegistry: PanelArtifactEntry[] = [
    // Batch A: Core Infrastructure
    { slug: 'i18n', label: 'I18n', group: 'core', routePrefix: '/panel/artifact/i18n', status: 'ready' },
    { slug: 'l10n', label: 'L10n', group: 'core', routePrefix: '/panel/artifact/l10n', status: 'ready' },
    { slug: 'geography', label: 'Geography', group: 'core', routePrefix: '/panel/artifact/geography', status: 'ready' },
    { slug: 'taxonomy', label: 'Taxonomy', group: 'core', routePrefix: '/panel/artifact/taxonomy', status: 'ready' },
    { slug: 'registry', label: 'Registry', group: 'core', routePrefix: '/panel/artifact/registry', status: 'ready' },

    // Batch B: Identity & Access Management
    { slug: 'identity', label: 'Identity', group: 'iam', routePrefix: '/panel/artifact/identity', status: 'ready' },
    { slug: 'authentication', label: 'Authentication', group: 'iam', routePrefix: '/panel/artifact/authentication', status: 'ready' },
    { slug: 'authorization', label: 'Authorization', group: 'iam', routePrefix: '/panel/artifact/authorization', status: 'ready' },
    { slug: 'users', label: 'Users', group: 'iam', routePrefix: '/panel/artifact/users', status: 'ready' },

    // Batch C: Core Business
    { slug: 'company', label: 'Company', group: 'business', routePrefix: '/panel/artifact/company', status: 'ready' },
    { slug: 'attributes', label: 'Attributes', group: 'business', routePrefix: '/panel/artifact/attributes', status: 'ready' },
    { slug: 'files', label: 'Files', group: 'business', routePrefix: '/panel/artifact/files', status: 'ready' },
    { slug: 'contacts', label: 'Contacts', group: 'business', routePrefix: '/panel/artifact/contacts', status: 'ready' },

    // Batch D: Extended Domain Modules
    { slug: 'stores', label: 'Stores', group: 'domain', routePrefix: '/panel/artifact/stores', status: 'ready' },
    { slug: 'hr', label: 'HR', group: 'domain', routePrefix: '/panel/artifact/hr', status: 'ready' },
    { slug: 'crm', label: 'CRM', group: 'domain', routePrefix: '/panel/artifact/crm', status: 'ready' },
];
