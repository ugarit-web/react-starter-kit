export interface ActorPermission {
    id: string | number;
    created_at?: string | null;
    updated_at?: string | null;
    [key: string]: unknown;
}

export type ActorPermissionCollection =
    | ActorPermission[]
    | {
          data: ActorPermission[];
          total?: number;
          current_page?: number;
          last_page?: number;
          path?: string;
      };
