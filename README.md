# Website Informasi Desa

A public Indonesian village information website with a lightweight administrator CMS. Architecture decisions and module conventions are recorded in [PROJECT_CONTEXT.md](PROJECT_CONTEXT.md); its last section is the most recent and wins where sections differ.

Modules: news, announcements, agenda, documents, gallery, village profile, officials, banners, and administrator accounts. The static prototype in `resources/views/desaku` is a design reference, not a production view directory.

## Requirements

- PHP 8.3+ with the Laravel extensions, `pdo_mysql`, and `pdo_sqlite` for the tests
- Composer 2.x
- Node 24.x and npm
- MySQL 8.0+

## Local setup

```powershell
composer install
Copy-Item .env.example .env    # first setup only
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Create an empty `web_desa` database (utf8mb4) and put your MySQL credentials in `.env` before migrating. Use `npm run dev` in a second terminal while editing CSS or JavaScript.

With `APP_ENV=local`, seeding creates sample content and the demonstration account `admin@example.com` / `password`. The seeders refuse to run in any other environment.

## Sample content

To see the website filled with realistic news, agendas, officials, documents, and photos:

```powershell
php artisan demo:install
php artisan demo:remove
```

`demo:install` only adds records and fills settings that are still empty or unchanged from the seeder. `demo:remove` deletes those records and restores the previous settings; a sample that an administrator has edited is kept. Names, phone numbers, figures, and social links in the sample are fictional. The photos are Creative Commons images credited at `/kredit-foto`. Replace or remove all of it before the website goes live.

## Frontend entry points

| Pages | CSS | JavaScript |
| --- | --- | --- |
| Public | `resources/css/app.css` | `resources/js/app.js` |
| Admin and login | `resources/css/admin.css` | `resources/js/admin.js` |

Both stylesheets import `shared.css`. Colours and radii are defined once at the top of `shared.css`. Poppins is bundled through npm, so no external font service is contacted.

## Administrator accounts

Administrators are managed at `/admin/users`, and each administrator changes their own password at `/admin/account`. There is no public registration or email password reset. Create the first account on a server with:

```bash
php artisan admin:create
```

## Checks

```powershell
php vendor/bin/pint --test
php artisan test
npm run build
composer audit
npm audit
```

GitHub Actions runs the same checks on every pull request. Tests use an in-memory SQLite database and refuse to run against any other database. If that guard stops a run, clear cached configuration with `php artisan config:clear`.

## Production

- Set `APP_ENV=production`, `APP_DEBUG=false`, an `https://` `APP_URL`, and `SESSION_SECURE_COOKIE=true`.
- Point the web server at `public/`. Keep `storage/` and `bootstrap/cache/` writable by PHP.
- Allow uploads: `upload_max_filesize` at least 15M, `post_max_size` at least 64M, `max_file_uploads` at least 11.
- Deploy with `composer install --no-dev --optimize-autoloader`, `npm ci`, `npm run build`, `php artisan migrate --force`, `php artisan storage:link`, and `php artisan optimize`.
- Destructive database commands such as `migrate:fresh` are blocked in production.
- Announcement attachments and documents live in `storage/app/private` and are only served through the controlled download routes. Back up `storage/app` together with the database.
