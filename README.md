# Smart Route Management and Scheduling System

SRMSS is a Laravel 12 coursework application for public transport depots. It uses MVC, Blade, Bootstrap 5, Eloquent relationships, request validation, middleware-based RBAC, Gate authorization, seeders, factories, and PHPUnit examples.

## Architecture Decisions

- Laravel MVC keeps HTTP routing, controller orchestration, Eloquent models, Blade views, and validation concerns separated.
- Form Request classes centralize input validation and authorization, keeping controllers small and testable.
- `ScheduleConflictService` owns route/driver/vehicle overlap detection so scheduling rules can be unit tested without UI coupling.
- The schema is normalized: schedules reference drivers, vehicles, and routes; stops belong to routes; fuel and maintenance records belong to vehicles; assignments preserve driver history.
- Roles are stored on `users` for a clear coursework-friendly RBAC model: `admin`, `supervisor`, and `staff`.

## Main Modules

- Authentication: login, logout, forgot-password placeholder, active-user checks.
- Dashboard: statistics, charts, recent schedules, utilization summaries.
- Driver Management: CRUD, license data, availability, assignment history.
- Vehicle Management: CRUD, capacity, mileage, fuel type, maintenance history.
- Route Management: CRUD, ordered stops, distance, Google Maps URL, status.
- Schedule Management: daily/weekly/monthly frequency, assignments, conflict detection.
- Fuel Management: logs, total cost calculation, consumption data foundation.
- Maintenance Management: preventive, repair, inspection records and service scheduling.
- Reports: dashboard analytics and print/PDF-ready schedule report screens.

## Installation

Requirements:

- PHP 8.2+
- Composer
- MySQL 8+
- Node.js 20+

```bash
cp .env.example .env
composer install
php artisan key:generate
npm install
npm run build
php artisan migrate --seed
php artisan serve
```

By default the project uses SQLite:

```env
DB_CONNECTION=sqlite
```

The SQLite database file is:

```text
database/database.sqlite
```

To use MySQL instead, configure `.env` like this:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=srmss
DB_USERNAME=root
DB_PASSWORD=
```

Demo users seeded with password `password`:

- `admin@srmss.test`
- `supervisor@srmss.test`
- `staff@srmss.test`

## Testing

```bash
php artisan test
```

Included examples:

- Authentication and dashboard access.
- RBAC denial for staff driver management.
- Driver creation feature test.
- Schedule conflict unit test.

## Security Considerations

- CSRF protection is enabled by Laravel web middleware.
- Passwords are hashed through Laravel's built-in cast.
- Form requests validate all write operations.
- Role middleware and Gate definitions protect operational modules.
- Use HTTPS, secure cookies, proper mail configuration, and database backups in production.

## Refactoring Opportunities

- Replace the simple role column with a permission package if the role matrix grows.
- Add dedicated policies per model when ownership rules become more granular.
- Add DomPDF or Laravel Snappy for server-side PDF generation.
- Add audit logging observers for every create/update/delete action.
- Add Google Maps API distance calculation and route visualization.

## Suggested Git Commit Plan

1. Scaffold Laravel 12 project and configure PHP 8.2+ target.
2. Add SRMSS database migrations and Eloquent relationships.
3. Add authentication, RBAC middleware, and authorization gates.
4. Add CRUD controllers, validation requests, and conflict service.
5. Add Bootstrap dashboard, module views, charts, and reports.
6. Add factories, seeders, and test examples.
