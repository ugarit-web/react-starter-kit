export interface Department {
    id: string | number;
    created_at?: string | null;
    updated_at?: string | null;
    [key: string]: unknown;
}

export type DepartmentCollection =
    | Department[]
    | {
          data: Department[];
          total?: number;
          current_page?: number;
          last_page?: number;
          path?: string;
      };
