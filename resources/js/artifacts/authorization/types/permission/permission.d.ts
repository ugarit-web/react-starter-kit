export interface Permission {
    id: string | number;
    created_at?: string | null;
    updated_at?: string | null;
    [key: string]: unknown;
}

export type PermissionCollection =
    | Permission[]
    | {
          data: Permission[];
          total?: number;
          current_page?: number;
          last_page?: number;
          path?: string;
      };
