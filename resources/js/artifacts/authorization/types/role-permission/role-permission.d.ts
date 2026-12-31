export interface RolePermission {
    id: string | number;
    created_at?: string | null;
    updated_at?: string | null;
    [key: string]: unknown;
}

export type RolePermissionCollection =
    | RolePermission[]
    | {
          data: RolePermission[];
          total?: number;
          current_page?: number;
          last_page?: number;
          path?: string;
      };
