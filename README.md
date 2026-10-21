# Helper (Laravel)

Free e-Mitra / CSC tools. Pages are Blade views; header, footer, menus, tool list, SEO and page text come from the database and are managed in the admin panel.

## Run on XAMPP — http://localhost/test/
XAMPP's own PHP is 8.0, but this app needs PHP 8.4+ (Laravel 13). So Apache hands `.php` to php-fpm running Homebrew PHP 8.5:
```
sh dev/start-php.sh        # start php-fpm (run again after a reboot)
```
Then start Apache and MySQL in XAMPP and open http://localhost/test/ .

Database: MySQL/MariaDB `helper_db` (utf8mb4), user `root`, empty password — see `DB_*` in `.env`. Create it once with
`CREATE DATABASE helper_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`, then run `migrate`. Routing is in the root `.htaccess` + `index.php`.

```
/opt/homebrew/bin/php artisan migrate:fresh --seed   # reset data (prints a new super admin password)
/opt/homebrew/bin/php artisan serve                  # alternative: http://localhost:8000
```

## Admin
`/admin` — log in as the super admin (email `superadmin@helper.local`, password printed by the seeder).
- **Super admin**: everything, incl. Site settings and Admin users.
- **Admin**: tools, categories, menus, pages.

## Layout
- `resources/views/layouts/site.blade.php` — shared page shell (SEO, language, theme)
- `resources/views/partials/` — header, footer, phone tab bar, breadcrumbs, tool About block
- `resources/views/tools/*.blade.php` — one tool engine per file (logic unchanged from the old pages)
- `database/seeders/data/*.json` — content imported from the old static site (`_legacy/`)
- `php artisan helper:import-legacy` — re-runs the old-HTML → Blade conversion
- `php artisan helper:icons` — rebuilds `public/js/icons.js` (only the Lucide icons the site uses; runs by itself when a tool, menu or setting is saved). The admin still loads the full `lucide.min.js`.
- Old tool pages load React from `public/js/vendor/` (not unpkg); gzip and browser caching are set in the root `.htaccess`.

## Dark mode
Home, legal pages and admin use real dark colour tokens. Tool pages keep their light UI and get dark via one colour-inversion filter on `<html class="is-tool">` (images/canvas/video are re-inverted).
