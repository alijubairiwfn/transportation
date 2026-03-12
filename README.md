# Transportation Platform

Transportation Platform is a production-oriented logistics and transportation management module built with Laravel and designed to run independently or as part of WarehouseFN.

## Highlights
- Laravel 11+ architecture with PHP 8.2+
- Clean Architecture mindset with Service + Repository layers
- Modular domain structure under `Modules/Transportation`
- RESTful API for shipment operations
- Admin dashboard for operational metrics
- Role-based access via policies (`admin`, `dispatcher`, `viewer`)
- MySQL-ready migrations and seeders

## Project Structure

```text
app/
Modules/
  Transportation/
    Models
    Controllers
    Services
    Repositories
    Requests
    Resources
    Policies
    Jobs
    Events
    Listeners
database/
  migrations
  seeders
  factories
routes/
  api.php
  web.php
resources/
  views
  js
  css
config/
tests/
docs/
```

## API Endpoints
- `GET /api/v1/shipments`
- `POST /api/v1/shipments`
- `GET /api/v1/shipments/{id}`
- `PUT /api/v1/shipments/{id}`
- `DELETE /api/v1/shipments/{id}`

All endpoints require Sanctum-authenticated users.

## Quick Start
1. Copy `.env.example` to `.env` and configure MySQL.
2. Install dependencies: `composer install`.
3. Generate key: `php artisan key:generate`.
4. Run migrations and seeders: `php artisan migrate --seed`.
5. Serve app: `php artisan serve`.

For architecture and operations details, see [`docs/architecture.md`](docs/architecture.md).
