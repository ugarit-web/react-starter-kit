export interface Model {
    id: string | number;
    created_at?: string | null;
    updated_at?: string | null;
    [key: string]: unknown;
}

export type ModelCollection =
    | Model[]
    | {
          data: Model[];
          total?: number;
          current_page?: number;
          last_page?: number;
          path?: string;
      };
