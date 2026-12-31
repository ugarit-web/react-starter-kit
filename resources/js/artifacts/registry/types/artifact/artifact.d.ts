export interface Artifact {
    id: string | number;
    created_at?: string | null;
    updated_at?: string | null;
    [key: string]: unknown;
}

export type ArtifactCollection =
    | Artifact[]
    | {
          data: Artifact[];
          total?: number;
          current_page?: number;
          last_page?: number;
          path?: string;
      };
