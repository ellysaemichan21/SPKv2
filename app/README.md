# App Structure (Non-Breaking Scaffold)

This project now includes an `app/` structure to support gradual cleanup without breaking existing routes.

## Folders

- `app/core/` - shared runtime/bootstrap/config helpers
- `app/layouts/` - shared layout/header/footer components (future home)
- `app/actions/` - request handlers/controllers (future home)
- `app/pages/` - page controllers/views (future home)

## Migration Strategy

1. Keep existing root PHP entry files so all current links still work.
2. Move logic incrementally into `app/*`.
3. Keep root files as compatibility entry points/wrappers when migrated.

This avoids route breaks while improving structure.
