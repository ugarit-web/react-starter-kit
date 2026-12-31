export interface Classification {
    id: string | number;
    created_at?: string | null;
    updated_at?: string | null;
    [key: string]: unknown;
}

export type ClassificationCollection =
    | Classification[]
    | {
          data: Classification[];
          total?: number;
          current_page?: number;
          last_page?: number;
          path?: string;
      };
