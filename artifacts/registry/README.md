# Registry Domain Artifact (`ugarit-artifacts/registry`)

Central registry and reference infrastructure for the Ugarit Ecosystem.

## Overview
The **Registry** artifact is responsible for documenting and discovering software artifacts (Artifacts), registering class and model paths (Models) to generate morph maps and protect referential integrity of relations, storing constants and authorized execution engines, and providing official translations for component names for administrative dashboards.

## Database Schema Layout

```text
+----------------------------+          +-------------------------------+
|         artifacts          | 1      N |     artifact_translations     |
+----------------------------+----------+-------------------------------+
| id (PK, BIGINT)            |          | id (PK, BIGINT)               |
| slug (VARCHAR, Unique)     |          | artifact_id (FK, BIGINT)      |
| artifact_type (VARCHAR)    |          | locale / locale_id            |
| version (VARCHAR)          |          | name (VARCHAR)                |
| is_enabled (TINYINT)       |          | description (VARCHAR)         |
| created_at / updated_at    |          +-------------------------------+
+----------------------------+
              | 1
              |
              | N
+----------------------------+          +-------------------------------+
|           models           | 1      N |      model_translations       |
+----------------------------+----------+-------------------------------+
| id (PK, BIGINT)            |          | id (PK, BIGINT)               |
| artifact_id (FK, BIGINT)   |          | model_id (FK, BIGINT)         |
| name (VARCHAR, Unique)     |          | locale / locale_id            |
| class_path (VARCHAR, Uniq) |          | display_name (VARCHAR)        |
| is_active (TINYINT)        |          | description (VARCHAR)         |
| created_at / updated_at    |          +-------------------------------+
+----------------------------+
```

## Structure & Capabilities

- **`art.php`**: Manifest registering the `registry` domain with capabilities `artifacts` and `models`.
- **`src/Models/Artifact.php`**: Translatable Eloquent model representing artifacts, with a `hasMany` relationship to `Model`.
- **`src/Models/Model.php`**: Translatable Eloquent model representing system models, with a `belongsTo` relationship to `Artifact`.
- **`src/Repositories/`**: Contract-bound repositories for `Artifact`, `Model`, and their respective translations.
- **`src/Capabilities/`**: Complete modular capability slices for listing, viewing, creating, updating, and deleting artifacts and models.
- **`src/Features/`**: Domain feature orchestrators.
- **`database/migrations/`**: Schema migrations supporting native multilingual translation tables.
- **`database/factories/`**: Factories for seeding and testing.

## Testing

Run tests using the Pest test runner:
```bash
./vendor/bin/pest tests/Feature/RegistryArtifactTest.php
```

## License
The MIT License (MIT). Please see [LICENSE.md](LICENSE.md) for more details.
