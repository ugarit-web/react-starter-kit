export type PanelArtifactGroup =
    | 'access_security'
    | 'master_data'
    | 'operations'
    | 'catalog_assets'
    | 'globalization'
    | 'system_settings';

export interface PanelArtifactEntry {
    slug: string;
    label: string;
    group: PanelArtifactGroup;
    routePrefix: string;
    status: 'ready' | 'pending';
}

/**
 * Central registry of modular artifacts available inside the React Panel surface.
 * Matches Vue's 6 domain groups and exact `/panel/artifact/{slug}` URL convention.
 */
export const panelArtifactsRegistry: PanelArtifactEntry[] = [
    // 1. Access & Security
    { slug: 'identity', label: 'Identity', group: 'access_security', routePrefix: '/panel/artifact/identity', status: 'ready' },
    { slug: 'authentication', label: 'Authentication', group: 'access_security', routePrefix: '/panel/artifact/authentication', status: 'ready' },
    { slug: 'authorization', label: 'Authorization', group: 'access_security', routePrefix: '/panel/artifact/authorization', status: 'ready' },
    { slug: 'users', label: 'Users', group: 'access_security', routePrefix: '/panel/artifact/users', status: 'ready' },

    // 2. Master Data
    { slug: 'company', label: 'Company', group: 'master_data', routePrefix: '/panel/artifact/company', status: 'ready' },
    { slug: 'taxonomy', label: 'Taxonomy', group: 'master_data', routePrefix: '/panel/artifact/taxonomy', status: 'ready' },
    { slug: 'attributes', label: 'Attributes', group: 'master_data', routePrefix: '/panel/artifact/attributes', status: 'ready' },
    { slug: 'crm', label: 'CRM', group: 'master_data', routePrefix: '/panel/artifact/crm', status: 'ready' },

    // 3. Operations
    { slug: 'stores', label: 'Stores', group: 'operations', routePrefix: '/panel/artifact/stores', status: 'ready' },
    { slug: 'hr', label: 'HR', group: 'operations', routePrefix: '/panel/artifact/hr', status: 'ready' },

    // 4. Catalog & Assets
    { slug: 'files', label: 'Files', group: 'catalog_assets', routePrefix: '/panel/artifact/files', status: 'ready' },

    // 5. Globalization
    { slug: 'geography', label: 'Geography', group: 'globalization', routePrefix: '/panel/artifact/geography', status: 'ready' },
    { slug: 'i18n', label: 'I18n', group: 'globalization', routePrefix: '/panel/artifact/i18n', status: 'ready' },
    { slug: 'l10n', label: 'L10n', group: 'globalization', routePrefix: '/panel/artifact/l10n', status: 'ready' },

    // 6. System Settings
    { slug: 'registry', label: 'Registry', group: 'system_settings', routePrefix: '/panel/artifact/registry', status: 'ready' },
];
