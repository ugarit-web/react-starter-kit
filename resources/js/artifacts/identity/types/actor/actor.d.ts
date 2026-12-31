export interface Actor {
    id: string | number;
    created_at?: string | null;
    updated_at?: string | null;
    [key: string]: unknown;
}

export type ActorCollection =
    | Actor[]
    | {
          data: Actor[];
          total?: number;
          current_page?: number;
          last_page?: number;
          path?: string;
      };
