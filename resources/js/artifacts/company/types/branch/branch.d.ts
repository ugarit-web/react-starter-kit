export interface Branch {
    id: string | number;
    created_at?: string | null;
    updated_at?: string | null;
    [key: string]: unknown;
}

export type BranchCollection =
    | Branch[]
    | {
          data: Branch[];
          total?: number;
          current_page?: number;
          last_page?: number;
          path?: string;
      };
