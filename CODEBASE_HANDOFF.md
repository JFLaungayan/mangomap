# MangoMap codebase handoff

Use this document as the project context for an AI coding assistant. The repository root is `C:\laragon\www\mangomap`.

## Paste-ready prompt

```text
You are working in the MangoMap repository, a Laravel 13 / PHP 8.3 web application for mapping land lots and scheduling lot activities. Read CODEBASE_HANDOFF.md first, then inspect the relevant files before changing anything. Preserve existing user changes and use Laravel/Vite conventions. Do not expose .env values or secrets. Before implementing a change, identify its relevant route, controller, Blade view, JavaScript module, CSS, and migration/model impact. Run the smallest relevant checks after edits.

The map is the core feature: Leaflet renders lots as polygons; Turf validates geometry, snapping, overlap, and viewpoint placement; Pannellum opens uploaded 360-degree viewpoint images. All map JS is initialized from resources/js/map.js and split into resources/js/map/ modules. Map data comes from GET /map/lots and is changed with JSON or multipart fetch requests.

Known data/migration issue: two migrations create lot_viewpoints (2026_08_19_021044 and 2026_08_20_155654) with incompatible schemas. The application code expects the first schema: JSON coordinates and image. A fresh migration may fail on the second create. Also the activities migration creates indexes using scheduled_at even though its column is scheduled_date. Do not blindly run fresh migrations or alter migration history; assess the current database/migration status and make a safe, forward-only repair if asked to fix it.
```

## Purpose and users

MangoMap lets authenticated staff map land lots, inspect/edit lots, attach geo-located 360° viewpoints, and create/manage scheduled activities. Roles are literal strings:

- `Admin`: full authenticated features plus user management and lot deletion.
- `Staff`: all normal authenticated features; no `/users` routes and no lot deletion.

Inactive users are denied login. Authentication uses email/password and Laravel sessions.

## Technology and commands

| Area | Choice |
|---|---|
| Backend | Laravel `^13.8`, PHP `^8.3`, Eloquent, Blade |
| Frontend | Vite 8, Bootstrap 5, vanilla JavaScript |
| Mapping | Leaflet + Leaflet Draw |
| Spatial rules | Turf.js |
| 360 viewer | Pannellum |
| UI feedback | SweetAlert2 plus project notification helpers |

Useful commands from the repository root:

```powershell
composer install
npm install
php artisan migrate
php artisan storage:link
npm run dev
# In another terminal:
php artisan serve

# Production bundle / automated tests
npm run build
composer test
```

Laravel `composer run dev` also starts the PHP server, queue listener, log viewer, and Vite. Database and application settings are local `.env` configuration; never paste its contents into an AI chat.

## Layout

```text
app/
  Http/Controllers/       HTTP actions and validation
  Http/Middleware/        AdminMiddleware (role check)
  Models/                 User, Lot, LotViewpoint, Activity
database/migrations/      database schema history — see Known issues
resources/views/          Blade layouts and pages
resources/js/
  app.js                  global entry point
  map.js                  map orchestrator
  map/                    focused map modules
resources/css/            app/page-specific CSS; map.css is the large map stylesheet
routes/web.php            all HTTP routes
public/                   public assets and Laravel front controller
```

The working tree was clean when this document was generated (2026-09-26). Recent Git history indicates the map feature is the current focus (`Done Map 90%`).

## Main data model

| Model/table | Key fields and relationships |
|---|---|
| `User` / `users` | `username`, unique `email`, hashed `password`, `role` (`Admin`/`Staff`), `status` (`Active`/`Inactive`). Has many created activities. |
| `Lot` / `lots` | unique `lot_tag`, unique `lot_name`, nullable `description`, `status` (`Active`/`Inactive`), JSON `coordinates` polygon. Has many viewpoints and activities. |
| `LotViewpoint` / `lot_viewpoints` | belongs to a lot; application expects JSON `coordinates` (`lat`, `lng`) and storage path `image`. Uploads use the `public` disk under `lot-viewpoints/`. |
| `Activity` / `activities` | belongs to a lot and optional creator; `activity_type`, `title`, nullable description/remarks, `scheduled_date`, and `status` (`Scheduled`, `Completed`, `Cancelled`). |

Deleting a lot should cascade to its related records at the DB level. The current deletion controller does not explicitly remove uploaded viewpoint image files, so that is a potential orphan-file cleanup concern.

## Routing and server behavior

All routes are in `routes/web.php`. Except `/login`, every feature requires `auth`; the `/users` group and `DELETE /map/lots/{lot}` additionally require `admin` middleware.

| Feature | Routes | Main code |
|---|---|---|
| Login/logout/password | `GET/POST /login`, `POST /logout`, `GET/POST /change-password` | `AuthController` |
| Dashboard/profile | `/dashboard`, `GET/PUT /profile` | `DashboardController`, `ProfileController` |
| Map/lots | `GET /map`, `GET /create`, `GET /map/lots`, `POST /lots`, `PUT /map/lots/{lot}`, admin `DELETE /map/lots/{lot}` | `MapController`, `LotController` |
| Viewpoints | `POST /map/lots/{lot}/viewpoints`, `DELETE /map/lots/{lot}/viewpoints/{viewpoint}` | `LotController` |
| Activities | list/create/show/edit/store/update/delete plus complete/cancel actions under `/activities` | `ActivityController` |
| Users (Admin) | CRUD-ish `/users` routes and password reset | `UserController`, `AuthController` |

Important API details:

- `GET /map/lots` returns lots with viewpoints plus up to three future scheduled activities per lot.
- Lot creation accepts a polygon with at least three `{lat, lng}` points and optional multipart viewpoint uploads.
- Lot updates can change lot fields, geometry, and existing viewpoint coordinates. New/remove viewpoints use separate endpoints.
- List pages use AJAX: controllers return rendered HTML rows and pagination inside JSON when `$request->ajax()` is true.

## Map architecture

Start reading at `resources/js/map.js`. It creates the Leaflet map, retrieves `/map/lots`, wires panels, and coordinates these modules:

| Module | Responsibility |
|---|---|
| `map/lot-display.js` | Render/select lot polygons and populate the existing-lot details, schedules, and viewpoints UI. |
| `map/lot-creation.js` | Create lot flow, drawing/coordinate entry, validation, uploads, and `POST /lots`. |
| `map/lot-editing.js` | Edit lot metadata/boundary and send `PUT /map/lots/{id}`; also delete path/UI. |
| `map/lot-geometry.js` | Turf-based snapping and geometry/overlap checks. |
| `map/viewpoints.js` | Add/delete/display viewpoint markers; validates placement in the lot polygon with Turf. |
| `map/panorama.js` | Pannellum overlay for a viewpoint image. |
| `map/lot-search.js` | Map lot search UI and selection. |
| `map/lot-coordinate-entry.js` | Manual coordinate-entry panel. |

The map page is `resources/views/map/index.blade.php`; it contains map-side panels and their stable DOM IDs. Map-specific styling is in `resources/css/map.css`. Any UI feature that needs a map panel normally requires coordinated changes to all three locations: Blade markup, a JS module (or `map.js`), and `map.css`.

## Frontend conventions

- `resources/js/app.js` imports global/bootstrap behavior plus page modules. Modules defensively check for their page root before acting.
- Vite only has two configured inputs: `resources/css/app.css` and `resources/js/app.js`; page CSS is imported from the main stylesheet.
- CSRF-protected fetch calls obtain the token from the layout's meta tag. Follow the patterns in existing map modules.
- `resources/js/activities.js`, `lots.js`, and `users.js` manage filtering/search/pagination and AJAX table updates.
- Layouts: authenticated pages use `resources/views/layouts/app.blade.php`; guests use `layouts/guest.blade.php`.

## Known issues / care points

1. Two `create_lot_viewpoints_table` migrations exist. The August 19 migration matches the live application model (`coordinates`, `image`); the August 20 migration defines `lat`, `lng`, `image_path` and will conflict on a clean migration.
2. The `activities` migration indexes `scheduled_at`, but the defined field is `scheduled_date`; a fresh migration can fail.
3. `LotController::update()` returns `'lot' => '$lot'` as a literal string, likely unintended; return the model if an API consumer needs it.
4. `MapController::destroy()` relies on DB cascading and leaves uploaded viewpoint images behind unless cleanup is added.
5. `DatabaseSeeder` uses a `name` attribute while this application's `users` table uses `username`; it may not seed correctly.
6. Existing tests are Laravel scaffold examples only, so map/domain behavior has little automated coverage.

## Safe workflow for new changes

1. Inspect `routes/web.php`, the matching controller/model, then the Blade and JS/CSS page files.
2. Keep role checks server-side; hiding a UI control alone is not authorization.
3. For schema changes, create a new forward migration; do not rewrite migrations that may have been applied to shared databases.
4. For map changes, manually test creation, selection, editing, viewpoint placement, and responsive/dark mode if visual behavior changes.
5. Run `npm run build` for frontend work and `composer test` for PHP changes when the environment/database state supports it.
