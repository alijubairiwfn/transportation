# Architecture Overview

## Design Principles
- **SOLID** across domain boundaries.
- **Service Layer** for orchestration and transactions.
- **Repository Pattern** for persistence abstraction.
- **Modular structure** to isolate transportation domain logic.

## Domain Flow
1. API Controller validates input via Form Request.
2. Controller maps payload to immutable DTO.
3. Service executes transaction and business rules.
4. Repository persists via Eloquent model.
5. Event emitted for async side effects (listener + queued job).

## Roles and Permissions
- `admin`: full access, can delete.
- `dispatcher`: create/update/view.
- `viewer`: read-only.

## Scalability Recommendations
- Move queue to Redis/SQS.
- Add per-tenant scoping if WarehouseFN multi-tenant mode is enabled.
- Add OpenAPI spec and API versioning lifecycle policy.
