# Vision Double — Church Growth & First-Timer Assimilation Platform

A Laravel 11 conversion of the Vision Double prototype: AI-assisted church growth,
first-timer registration, 6-week discipleship tracking, KPI reporting, church ↔
super-admin messaging, and a dedicated **Follow-Up Officer** portal.

## Roles

| Role | Description | Login |
|---|---|---|
| **Super Admin** | Oversees all groups/churches, analytics, retention reports, KPI roll-ups, messaging | `admin@visiondouble.org` / `VD@SuperAdmin2025!` |
| **Church Admin** | Manages their own church's first timers, 6-week tracking, KPIs, officers | `ikoyi@visiondouble.app` / `IK@Church2025` (see full list below) |
| **Follow-Up Officer** | Logs into their own portal to see *only* the first timers assigned to them and log visitation/contact history | `chidi.officer@visiondouble.app` / `OFC@Follow2025` |

All password fields throughout the app (login, church creation, officer creation,
settings → change password) include a **show/hide eye-icon toggle**.

## Requirements

- PHP 8.2+
- Composer
- SQLite (default) or MySQL

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate

# create the SQLite database file (or configure MySQL in .env)
touch database/database.sqlite

php artisan migrate --seed
php artisan serve
```

Then visit `http://127.0.0.1:8000` and sign in with any of the credentials above.

## Deploying to a live server (Nginx / MySQL / SSH)

1. Clone/upload the project to your server.
2. `composer install --no-dev --optimize-autoloader`
3. Copy `.env.example` to `.env`, set `APP_ENV=production`, `APP_DEBUG=false`,
   and either keep `DB_CONNECTION=sqlite` (with an absolute `DB_DATABASE` path)
   or switch to MySQL by setting `DB_CONNECTION=mysql` and the usual `DB_HOST`,
   `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` variables.
4. `php artisan key:generate`
5. `php artisan migrate --seed --force`
6. Point Nginx's document root at `/public`, and make sure `storage/` and
   `bootstrap/cache/` are writable by the web server user.
7. `php artisan config:cache && php artisan route:cache && php artisan view:cache`

## Full seeded church-admin logins

| Church | Email | Password |
|---|---|---|
| Ikoyi Church | ikoyi@visiondouble.app | IK@Church2025 |
| VI Church | vi@visiondouble.app | VI@Church2025 |
| Lekki Church | lekki@visiondouble.app | LK@Church2025 |
| Ajah Church | ajah@visiondouble.app | AJ@Church2025 |
| Mobil Road Church | mobilroad@visiondouble.app | MR@Church2025 |
| Ogombo Church | ogombo@visiondouble.app | OG@Church2025 |
| Abijo Church | abijo@visiondouble.app | AB@Church2025 |
| Tedo Church | tedo@visiondouble.app | TD@Church2025 |
| Epe Church | epe@visiondouble.app | EP@Church2025 |

Seeded follow-up officers: `chidi.officer@visiondouble.app` (Ikoyi Church) and
`adaeze.officer@visiondouble.app` (Lekki Church), both `OFC@Follow2025`.

## What's included

- Session-based auth (`app/Http/Controllers/Auth/LoginController.php`) with a
  `role` middleware (`app/Http/Middleware/RoleMiddleware.php`) gating
  superadmin / church / officer sections.
- Eloquent models for Groups, Churches, Users, First Timers, Weekly Trackings,
  Follow-Up Officers, Follow-Up Visits, Message Threads/Messages, and the KPI
  tables (Day-1 milestones, weekly journeys, Foundation School classes).
- Church admins can create Follow-Up Officer accounts (with their own login)
  and assign first timers to them at registration.
- Officers get a scoped dashboard (`/follow-up`) showing only their assigned
  first timers, with a visit-logging form (method, reached/not reached, notes)
  and visit history per first timer.
- 6-week journey tracking with AJAX-loaded week panels, mirroring the original
  prototype's step tracker.
- Church ↔ Super Admin inbox/messaging.
- KPI dashboards (Day-1 milestones, 5 weekly "journeys", Foundation School
  Class 1–6 attendance) for both church and super-admin scope (all/group/church).
- Natural-language-style "More Insights" search over first timers/churches.

## Notes

- This project ships **without** the `vendor/` directory (Composer dependencies)
  since it was built in a sandboxed environment without registry access — run
  `composer install` as the first step.
- The database ships empty; run `php artisan migrate --seed` to populate it
  with the same demo data used in the original HTML prototype, plus the new
  Follow-Up Officer accounts and visit logs.
