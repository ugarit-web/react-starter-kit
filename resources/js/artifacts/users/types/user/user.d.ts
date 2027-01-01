export interface User {
    id: string | number;
    created_at?: string | null;
    updated_at?: string | null;
    [key: string]: unknown;
}

export type UserCollection =
    | User[]
    | {
          data: User[];
          total?: number;
          current_page?: number;
          last_page?: number;
          path?: string;
      };

