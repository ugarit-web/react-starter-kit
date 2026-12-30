import { Link, usePage } from '@inertiajs/react';
import {
    Blocks,
    Boxes,
    Briefcase,
    Building2,
    ChevronLeft,
    ChevronRight,
    Cog,
    Database,
    FolderKanban,
    Folders,
    Globe,
    IdCard,
    KeyRound,
    Landmark,
    LandPlot,
    Languages,
    LayoutDashboard,
    MapPin,
    Shield,
    ShieldCheck,
    SlidersHorizontal,
    Store,
    Tags,
    Users,
    type LucideIcon,
} from 'lucide-react';
import { useEffect, useMemo, useRef, useState } from 'react';
import {
    SidebarGroup,
    SidebarGroupLabel,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
    SidebarSeparator,
} from '@/components/ui/sidebar';
import { useLocale } from '@/hooks/use-locale';
import { cn } from '@/lib/utils';

export interface DrillNavItem {
    title: string;
    href: string;
    icon?: LucideIcon;
    ignoreNested?: boolean;
}

interface EntityDefinition {
    slug: string;
    title: string;
    href: string;
    icon?: LucideIcon;
}

interface ArtifactDefinition {
    slug: string;
    title: string;
    href: string;
    icon: LucideIcon;
    entities: EntityDefinition[];
}

interface GroupDefinition {
    key:
        | 'access_security'
        | 'master_data'
        | 'operations'
        | 'catalog_assets'
        | 'globalization'
        | 'system_settings';
    labelKey: string;
    fallbackLabel: string;
    icon: LucideIcon;
    items: ArtifactDefinition[];
}

type ManualDrill =
    | { level: 'root' }
    | { level: 'group'; groupKey: GroupDefinition['key'] }
    | { level: 'artifact'; groupKey: GroupDefinition['key']; slug: string };

const ARTIFACT_GROUPS: GroupDefinition[] = [
    // 1. Access & Security
    {
        key: 'access_security',
        labelKey: 'navigation.groups.access_security',
        fallbackLabel: 'Access & Security',
        icon: ShieldCheck,
        items: [
            {
                slug: 'identity',
                title: 'Identity',
                href: '/panel/artifact/identity',
                icon: IdCard,
                entities: [
                    {
                        slug: 'actor',
                        title: 'Actors',
                        href: '/panel/artifact/identity/actor',
                    },
                    {
                        slug: 'entity',
                        title: 'Entities',
                        href: '/panel/artifact/identity/entity',
                    },
                ],
            },
            {
                slug: 'authentication',
                title: 'Authentication',
                href: '/panel/artifact/authentication',
                icon: KeyRound,
                entities: [
                    {
                        slug: 'credential',
                        title: 'Credentials',
                        href: '/panel/artifact/authentication/credential',
                    },
                    {
                        slug: 'password',
                        title: 'Passwords',
                        href: '/panel/artifact/authentication/password',
                    },
                    {
                        slug: 'login-audit',
                        title: 'Login Audits',
                        href: '/panel/artifact/authentication/login-audit',
                    },
                    {
                        slug: 'personal-access-token',
                        title: 'Access Tokens',
                        href: '/panel/artifact/authentication/personal-access-token',
                    },
                ],
            },
            {
                slug: 'authorization',
                title: 'Authorization',
                href: '/panel/artifact/authorization',
                icon: Shield,
                entities: [
                    {
                        slug: 'role',
                        title: 'Roles',
                        href: '/panel/artifact/authorization/role',
                    },
                    {
                        slug: 'permission',
                        title: 'Permissions',
                        href: '/panel/artifact/authorization/permission',
                    },
                    {
                        slug: 'role-permission',
                        title: 'Role Permissions',
                        href: '/panel/artifact/authorization/role-permission',
                    },
                    {
                        slug: 'actor-role',
                        title: 'Actor Roles',
                        href: '/panel/artifact/authorization/actor-role',
                    },
                    {
                        slug: 'actor-permission',
                        title: 'Actor Permissions',
                        href: '/panel/artifact/authorization/actor-permission',
                    },
                ],
            },
            {
                slug: 'users',
                title: 'Users',
                href: '/panel/artifact/users',
                icon: Users,
                entities: [
                    {
                        slug: 'user',
                        title: 'Users',
                        href: '/panel/artifact/users/user',
                        icon: Users,
                    },
                ],
            },
        ],
    },
    // 2. Master Data
    {
        key: 'master_data',
        labelKey: 'navigation.groups.master_data',
        fallbackLabel: 'Master Data',
        icon: Database,
        items: [
            {
                slug: 'company',
                title: 'Company',
                href: '/panel/artifact/company',
                icon: Building2,
                entities: [
                    {
                        slug: 'branch',
                        title: 'Branches',
                        href: '/panel/artifact/company/branch',
                    },
                    {
                        slug: 'department',
                        title: 'Departments',
                        href: '/panel/artifact/company/department',
                    },
                    {
                        slug: 'sector',
                        title: 'Sectors',
                        href: '/panel/artifact/company/sector',
                    },
                    {
                        slug: 'metric',
                        title: 'Metrics',
                        href: '/panel/artifact/company/metric',
                    },
                    {
                        slug: 'statistic',
                        title: 'Statistics',
                        href: '/panel/artifact/company/statistic',
                    },
                ],
            },
            {
                slug: 'taxonomy',
                title: 'Taxonomy',
                href: '/panel/artifact/taxonomy',
                icon: Tags,
                entities: [
                    {
                        slug: 'group',
                        title: 'Groups',
                        href: '/panel/artifact/taxonomy/group',
                    },
                    {
                        slug: 'type',
                        title: 'Types',
                        href: '/panel/artifact/taxonomy/type',
                    },
                    {
                        slug: 'behavior',
                        title: 'Behaviors',
                        href: '/panel/artifact/taxonomy/behavior',
                    },
                    {
                        slug: 'classification',
                        title: 'Classifications',
                        href: '/panel/artifact/taxonomy/classification',
                    },
                ],
            },
            {
                slug: 'attributes',
                title: 'Attributes',
                href: '/panel/artifact/attributes',
                icon: SlidersHorizontal,
                entities: [
                    {
                        slug: 'attribute',
                        title: 'Attributes',
                        href: '/panel/artifact/attributes/attribute',
                    },
                    {
                        slug: 'property',
                        title: 'Properties',
                        href: '/panel/artifact/attributes/property',
                    },
                    {
                        slug: 'value',
                        title: 'Values',
                        href: '/panel/artifact/attributes/value',
                    },
                ],
            },
            {
                slug: 'crm',
                title: 'CRM',
                href: '/panel/artifact/crm',
                icon: Blocks,
                entities: [
                    {
                        slug: 'pipeline',
                        title: 'Pipelines',
                        href: '/panel/artifact/crm/pipeline',
                    },
                    {
                        slug: 'stage',
                        title: 'Stages',
                        href: '/panel/artifact/crm/stage',
                    },
                    {
                        slug: 'lead',
                        title: 'Leads',
                        href: '/panel/artifact/crm/lead',
                    },
                    {
                        slug: 'deal',
                        title: 'Deals',
                        href: '/panel/artifact/crm/deal',
                    },
                    {
                        slug: 'activity',
                        title: 'Activities',
                        href: '/panel/artifact/crm/activity',
                    },
                ],
            },
        ],
    },
    // 3. Operations
    {
        key: 'operations',
        labelKey: 'navigation.groups.operations',
        fallbackLabel: 'Operations',
        icon: Store,
        items: [
            {
                slug: 'stores',
                title: 'Stores',
                href: '/panel/artifact/stores',
                icon: Store,
                entities: [
                    {
                        slug: 'store',
                        title: 'Stores',
                        href: '/panel/artifact/stores/store',
                    },
                ],
            },
            {
                slug: 'hr',
                title: 'HR',
                href: '/panel/artifact/hr',
                icon: Briefcase,
                entities: [
                    {
                        slug: 'employee',
                        title: 'Employees',
                        href: '/panel/artifact/hr/employee',
                        icon: Users,
                    },
                ],
            },
        ],
    },
    // 4. Catalog & Assets
    {
        key: 'catalog_assets',
        labelKey: 'navigation.groups.catalog_assets',
        fallbackLabel: 'Catalog & Assets',
        icon: Folders,
        items: [
            {
                slug: 'files',
                title: 'Files',
                href: '/panel/artifact/files',
                icon: FolderKanban,
                entities: [
                    {
                        slug: 'folder',
                        title: 'Folders',
                        href: '/panel/artifact/files/folder',
                    },
                    {
                        slug: 'extension',
                        title: 'Extensions',
                        href: '/panel/artifact/files/extension',
                    },
                    {
                        slug: 'usage',
                        title: 'Usages',
                        href: '/panel/artifact/files/usage',
                    },
                    {
                        slug: 'file',
                        title: 'Files',
                        href: '/panel/artifact/files/file',
                    },
                    {
                        slug: 'attachment',
                        title: 'Attachments',
                        href: '/panel/artifact/files/attachment',
                    },
                ],
            },
        ],
    },
    // 5. Globalization
    {
        key: 'globalization',
        labelKey: 'navigation.groups.globalization',
        fallbackLabel: 'Globalization',
        icon: Globe,
        items: [
            {
                slug: 'geography',
                title: 'Geography',
                href: '/panel/artifact/geography',
                icon: MapPin,
                entities: [
                    {
                        slug: 'country',
                        title: 'Countries',
                        href: '/panel/artifact/geography/country',
                        icon: Globe,
                    },
                    {
                        slug: 'governorate',
                        title: 'Governorates',
                        href: '/panel/artifact/geography/governorate',
                        icon: Landmark,
                    },
                    {
                        slug: 'city',
                        title: 'Cities',
                        href: '/panel/artifact/geography/city',
                        icon: Building2,
                    },
                    {
                        slug: 'district',
                        title: 'Districts',
                        href: '/panel/artifact/geography/district',
                        icon: LandPlot,
                    },
                    {
                        slug: 'location',
                        title: 'Locations',
                        href: '/panel/artifact/geography/location',
                        icon: MapPin,
                    },
                ],
            },
            {
                slug: 'i18n',
                title: 'Internationalization',
                href: '/panel/artifact/i18n',
                icon: Languages,
                entities: [
                    {
                        slug: 'language',
                        title: 'Languages',
                        href: '/panel/artifact/i18n/language',
                        icon: Languages,
                    },
                ],
            },
            {
                slug: 'l10n',
                title: 'Localization',
                href: '/panel/artifact/l10n',
                icon: Globe,
                entities: [
                    {
                        slug: 'locale',
                        title: 'Locales',
                        href: '/panel/artifact/l10n/locale',
                        icon: Globe,
                    },
                ],
            },
        ],
    },
    // 6. System Settings
    {
        key: 'system_settings',
        labelKey: 'navigation.groups.system_settings',
        fallbackLabel: 'System Settings',
        icon: Cog,
        items: [
            {
                slug: 'registry',
                title: 'Registry',
                href: '/panel/artifact/registry',
                icon: Database,
                entities: [
                    {
                        slug: 'artifact',
                        title: 'Artifacts',
                        href: '/panel/artifact/registry/artifact',
                    },
                    {
                        slug: 'model',
                        title: 'Models',
                        href: '/panel/artifact/registry/model',
                    },
                ],
            },
        ],
    },
];

function urlMatches(
    currentUrl: string,
    targetHref: string,
    exact = false,
): boolean {
    const cleanCurrent = currentUrl.split('?')[0].replace(/\/$/, '') || '/';
    const cleanTarget = targetHref.split('?')[0].replace(/\/$/, '') || '/';
    if (exact) {
        return cleanCurrent === cleanTarget;
    }

    return (
        cleanCurrent === cleanTarget ||
        cleanCurrent.startsWith(`${cleanTarget}/`)
    );
}

interface NavDrilldownProps {
    pinned?: DrillNavItem[];
}

/**
 * Three-level hierarchical drill-down sidebar navigation mirroring Vue's `NavDrilldown.vue`:
 * - Exact `/panel/artifact/{slug}` and `/panel/artifact/{slug}/{entity}` Wayfinder routes
 * - Smooth RTL-aware `drill-forward` / `drill-back` slide+fade transitions
 * - Sticky trail header with active green glow dot
 */
export function NavDrilldown({ pinned = [] }: NavDrilldownProps) {
    const { url, props } = usePage<{ availableArtifacts?: string[] }>();
    const { dir, t } = useLocale();
    const [manual, setManual] = useState<ManualDrill | null>(null);
    const prevDepthRef = useRef<number>(0);

    // Restrict sidebar groups and items to artifacts that are actually enabled and have registered routes.
    const visibleGroups = useMemo(() => {
        const available = Array.isArray(props.availableArtifacts)
            ? new Set(props.availableArtifacts)
            : null;

        if (!available) {
            return ARTIFACT_GROUPS;
        }

        return ARTIFACT_GROUPS.map((group) => ({
            ...group,
            items: group.items.filter((item) => available.has(item.slug)),
        })).filter((group) => group.items.length > 0);
    }, [props.availableArtifacts]);

    // Reset manual override whenever Inertia navigates to a new route
    useEffect(() => {
        setManual(null);
    }, [url]);

    const view = useMemo(() => {
        if (manual?.level === 'root') {
            return { level: 'root' as const, group: null, artifact: null };
        }

        if (manual?.level === 'group') {
            const group =
                visibleGroups.find((g) => g.key === manual.groupKey) ?? null;
            return group
                ? { level: 'group' as const, group, artifact: null }
                : { level: 'root' as const, group: null, artifact: null };
        }

        if (manual?.level === 'artifact') {
            const group =
                visibleGroups.find((g) => g.key === manual.groupKey) ?? null;
            const artifact =
                group?.items.find((a) => a.slug === manual.slug) ?? null;
            return group && artifact
                ? { level: 'artifact' as const, group, artifact }
                : { level: 'root' as const, group: null, artifact: null };
        }

        // Auto-detect active artifact from current URL
        for (const group of visibleGroups) {
            for (const artifact of group.items) {
                if (
                    urlMatches(url, artifact.href) ||
                    artifact.entities.some((e) => urlMatches(url, e.href))
                ) {
                    return { level: 'artifact' as const, group, artifact };
                }
            }
        }

        return { level: 'root' as const, group: null, artifact: null };
    }, [manual, url, visibleGroups]);

    const depth = view.level === 'root' ? 0 : view.level === 'group' ? 1 : 2;
    const motionClass =
        depth >= prevDepthRef.current
            ? 'drill-pane-forward'
            : 'drill-pane-back';

    useEffect(() => {
        prevDepthRef.current = depth;
    }, [depth]);

    const viewKey =
        view.level === 'group'
            ? `group:${view.group?.key ?? ''}`
            : view.level === 'artifact'
              ? `artifact:${view.artifact?.slug ?? ''}`
              : 'root';

    const handleBack = () => {
        if (view.level === 'artifact' && view.group) {
            setManual({ level: 'group', groupKey: view.group.key });
            return;
        }
        setManual({ level: 'root' });
    };

    const platformLabel = t('navigation.sections.platform');
    const groupsLabel = t('navigation.sections.groups');
    const artifactsLabel = t('navigation.artifacts');
    const interfacesLabel = t('navigation.sections.interfaces');
    const entitiesLabel = t('navigation.sections.entities');
    const backLabel = t('actions.back');
    const summaryLabel = t('pages.summary');

    const groupLabel = (g: GroupDefinition) => {
        const val = t(g.labelKey);
        return val && val !== g.labelKey ? val : g.fallbackLabel;
    };
    const artifactTitle = (a: ArtifactDefinition) => {
        const key = `${a.slug}::artifact.name`;
        const val = t(key);
        return val !== key && val !== '' ? val : a.title;
    };
    const entityTitle = (
        artifactSlug: string,
        e: { slug: string; title: string },
    ) => {
        const key = `${artifactSlug}::${e.slug}.plural_definite`;
        const val = t(key);
        return val !== key && val !== '' ? val : e.title;
    };

    return (
        <nav
            dir={dir}
            className="drill-nav flex min-h-0 w-full min-w-0 flex-col overflow-x-hidden"
        >
            {/* Sticky drill-down trail header */}
            {view.level !== 'root' && view.group && (
                <>
                    <SidebarGroup className="bg-sidebar sticky top-0 z-10 px-2 py-0">
                        <SidebarMenu>
                            <SidebarMenuItem>
                                <SidebarMenuButton
                                    type="button"
                                    tooltip={backLabel}
                                    onClick={handleBack}
                                >
                                    <ChevronLeft className="rtl:rotate-180" />
                                    <span>{backLabel}</span>
                                </SidebarMenuButton>
                            </SidebarMenuItem>

                            <SidebarMenuItem>
                                <SidebarMenuButton
                                    type="button"
                                    tooltip={groupLabel(view.group)}
                                    isActive={view.level === 'group'}
                                    onClick={() =>
                                        setManual({
                                            level: 'group',
                                            groupKey: view.group!.key,
                                        })
                                    }
                                >
                                    <view.group.icon />
                                    <span className="flex-1 truncate text-start group-data-[collapsible=icon]:hidden">
                                        {groupLabel(view.group)}
                                    </span>
                                    {view.level === 'group' && (
                                        <span className="sidebar-active-dot group-data-[collapsible=icon]:hidden" />
                                    )}
                                </SidebarMenuButton>
                            </SidebarMenuItem>

                            {view.level === 'artifact' && view.artifact && (
                                <SidebarMenuItem>
                                    <SidebarMenuButton
                                        type="button"
                                        tooltip={artifactTitle(view.artifact)}
                                        isActive
                                        className="ps-6"
                                    >
                                        <view.artifact.icon />
                                        <span className="flex-1 truncate text-start group-data-[collapsible=icon]:hidden">
                                            {artifactTitle(view.artifact)}
                                        </span>
                                        <span className="sidebar-active-dot group-data-[collapsible=icon]:hidden" />
                                    </SidebarMenuButton>
                                </SidebarMenuItem>
                            )}
                        </SidebarMenu>
                    </SidebarGroup>
                    <SidebarSeparator className="my-1.5 opacity-60" />
                </>
            )}

            {/* Animated drill-down stage matching Vue <Transition :name="motion"> */}
            <div className="drill-stage">
                <div
                    key={viewKey}
                    className={cn('drill-pane space-y-2', motionClass)}
                >
                    {/* LEVEL 0: Root View */}
                    {view.level === 'root' && (
                        <>
                            {pinned.length > 0 && (
                                <SidebarGroup className="px-2 py-0">
                                    <SidebarGroupLabel>
                                        {platformLabel}
                                    </SidebarGroupLabel>
                                    <SidebarMenu>
                                        {pinned.map((item) => {
                                            const active = urlMatches(
                                                url,
                                                item.href,
                                                item.ignoreNested,
                                            );
                                            const Icon = item.icon;
                                            return (
                                                <SidebarMenuItem
                                                    key={item.href}
                                                >
                                                    <SidebarMenuButton
                                                        asChild
                                                        isActive={active}
                                                        tooltip={item.title}
                                                    >
                                                        <Link
                                                            href={item.href}
                                                            className="flex w-full items-center"
                                                        >
                                                            {Icon && <Icon />}
                                                            <span className="flex-1 truncate text-start group-data-[collapsible=icon]:hidden">
                                                                {item.title}
                                                            </span>
                                                            {active && (
                                                                <span className="sidebar-active-dot group-data-[collapsible=icon]:hidden" />
                                                            )}
                                                        </Link>
                                                    </SidebarMenuButton>
                                                </SidebarMenuItem>
                                            );
                                        })}
                                    </SidebarMenu>
                                </SidebarGroup>
                            )}

                            <SidebarGroup className="px-2 py-0">
                                <SidebarGroupLabel>
                                    {groupsLabel}
                                </SidebarGroupLabel>
                                <SidebarMenu>
                                    {visibleGroups.map((group) => {
                                        const containsActive = group.items.some(
                                            (a) =>
                                                urlMatches(url, a.href) ||
                                                a.entities.some((e) =>
                                                    urlMatches(url, e.href),
                                                ),
                                        );
                                        const GroupIcon = group.icon;

                                        return (
                                            <SidebarMenuItem key={group.key}>
                                                <SidebarMenuButton
                                                    type="button"
                                                    tooltip={groupLabel(group)}
                                                    isActive={containsActive}
                                                    onClick={() =>
                                                        setManual({
                                                            level: 'group',
                                                            groupKey: group.key,
                                                        })
                                                    }
                                                >
                                                    <GroupIcon />
                                                    <span className="flex-1 truncate text-start group-data-[collapsible=icon]:hidden">
                                                        {groupLabel(group)}
                                                    </span>
                                                    <ChevronRight className="ms-auto transition-transform duration-200 group-data-[collapsible=icon]:hidden rtl:rotate-180" />
                                                </SidebarMenuButton>
                                            </SidebarMenuItem>
                                        );
                                    })}
                                </SidebarMenu>
                            </SidebarGroup>
                        </>
                    )}

                    {/* LEVEL 1: Domain Group View */}
                    {view.level === 'group' && view.group && (
                        <SidebarGroup className="px-2 py-0">
                            <SidebarGroupLabel>
                                {artifactsLabel}
                            </SidebarGroupLabel>
                            <SidebarMenu>
                                {view.group.items.map((artifact) => {
                                    const active =
                                        urlMatches(url, artifact.href) ||
                                        artifact.entities.some((e) =>
                                            urlMatches(url, e.href),
                                        );
                                    const Icon = artifact.icon;

                                    return (
                                        <SidebarMenuItem key={artifact.slug}>
                                            <SidebarMenuButton
                                                type="button"
                                                isActive={active}
                                                tooltip={artifactTitle(
                                                    artifact,
                                                )}
                                                onClick={() =>
                                                    setManual({
                                                        level: 'artifact',
                                                        groupKey:
                                                            view.group!.key,
                                                        slug: artifact.slug,
                                                    })
                                                }
                                            >
                                                <Icon />
                                                <span className="flex-1 truncate text-start group-data-[collapsible=icon]:hidden">
                                                    {artifactTitle(artifact)}
                                                </span>
                                                <ChevronRight className="ms-auto transition-transform duration-200 group-data-[collapsible=icon]:hidden rtl:rotate-180" />
                                            </SidebarMenuButton>
                                        </SidebarMenuItem>
                                    );
                                })}
                            </SidebarMenu>
                        </SidebarGroup>
                    )}

                    {/* LEVEL 2: Artifact View (Interfaces + Entities) */}
                    {view.level === 'artifact' && view.artifact && (
                        <>
                            <SidebarGroup className="px-2 py-0">
                                <SidebarGroupLabel>
                                    {interfacesLabel}
                                </SidebarGroupLabel>
                                <SidebarMenu>
                                    <SidebarMenuItem>
                                        <SidebarMenuButton
                                            asChild
                                            isActive={urlMatches(
                                                url,
                                                view.artifact.href,
                                                true,
                                            )}
                                            tooltip={summaryLabel}
                                        >
                                            <Link
                                                href={view.artifact.href}
                                                className="flex w-full items-center"
                                            >
                                                <LayoutDashboard />
                                                <span className="flex-1 truncate text-start group-data-[collapsible=icon]:hidden">
                                                    {summaryLabel}
                                                </span>
                                                {urlMatches(
                                                    url,
                                                    view.artifact.href,
                                                    true,
                                                ) && (
                                                    <span className="sidebar-active-dot group-data-[collapsible=icon]:hidden" />
                                                )}
                                            </Link>
                                        </SidebarMenuButton>
                                    </SidebarMenuItem>
                                </SidebarMenu>
                            </SidebarGroup>

                            {view.artifact.entities.length > 0 && (
                                <SidebarGroup className="px-2 py-0">
                                    <SidebarGroupLabel>
                                        {entitiesLabel}
                                    </SidebarGroupLabel>
                                    <SidebarMenu>
                                        {view.artifact.entities.map(
                                            (entity) => {
                                                const active = urlMatches(
                                                    url,
                                                    entity.href,
                                                );
                                                const EntityIcon =
                                                    entity.icon ?? Boxes;
                                                return (
                                                    <SidebarMenuItem
                                                        key={entity.href}
                                                    >
                                                        <SidebarMenuButton
                                                            asChild
                                                            isActive={active}
                                                            tooltip={entityTitle(
                                                                view.artifact!
                                                                    .slug,
                                                                entity,
                                                            )}
                                                        >
                                                            <Link
                                                                href={
                                                                    entity.href
                                                                }
                                                                className="flex w-full items-center"
                                                            >
                                                                <EntityIcon />
                                                                <span className="flex-1 truncate text-start group-data-[collapsible=icon]:hidden">
                                                                    {entityTitle(
                                                                        view
                                                                            .artifact!
                                                                            .slug,
                                                                        entity,
                                                                    )}
                                                                </span>
                                                                {active && (
                                                                    <span className="sidebar-active-dot group-data-[collapsible=icon]:hidden" />
                                                                )}
                                                            </Link>
                                                        </SidebarMenuButton>
                                                    </SidebarMenuItem>
                                                );
                                            },
                                        )}
                                    </SidebarMenu>
                                </SidebarGroup>
                            )}
                        </>
                    )}
                </div>
            </div>
        </nav>
    );
}
