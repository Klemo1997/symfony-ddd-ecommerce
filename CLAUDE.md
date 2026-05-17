# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Stack

Symfony 8.0 on FrankenPHP (Caddy + PHP), PostgreSQL, Docker Compose. The app runs inside a Dev Container with an outbound firewall — if a network request fails, the domain may need to be added to `.devcontainer/init-firewall.sh`.

## Commands

```bash
# Start all services
docker compose up --wait

# Run all tests
docker compose exec -T php bin/phpunit

# Run a single test file
docker compose exec -T php bin/phpunit tests/Ordering/Domain/OrderTest.php

# Run a single test method
docker compose exec -T php bin/phpunit --filter testPlacementWithSingleItem

# Symfony console
docker compose exec php bin/console <command>

# Run migrations
docker compose exec php bin/console doctrine:migrations:migrate

# Run any php command
docker compose exec php php <command>

# Run any composer command
docker compose exec php composer <command>
```

PHPUnit is configured via `phpunit.dist.xml` — `failOnDeprecation`, `failOnNotice`, and `failOnWarning` are all enabled.

## Architecture

The codebase follows **Domain-Driven Design** with a modular monolith structure. The top-level modules are:

- `src/Common/` — shared kernel: base interfaces (`AggregateRoot`, `DomainEvent`) and shared value objects (`OrderId`, `CustomerId`) and events that cross module boundaries (e.g., `OrderPlaced`).
- `src/Ordering/` — the Ordering bounded context, organized in four layers:
  - `Domain/` — pure domain model (no framework dependencies): `Order` aggregate, `OrderStatus` enum, `OrderRepository` interface, value objects.
  - `Application/` — use case handlers (to be added).
  - `Infrastructure/` — Doctrine repository implementations, persistence adapters (to be added).
  - `Presentation/` — Symfony controllers, request/response mapping.

### Key patterns

**Aggregate + domain events:** `Order` implements `AggregateRoot`. State changes record `DomainEvent` instances internally via `recordThat()`. Callers retrieve them with `releaseEvents()` (which clears the internal list). Events must implement `eventName()` returning a stable string — this is the canonical event type identifier and must never change once events are persisted.

**Value objects:** `OrderId` and `CustomerId` are UUID-backed, constructed via `fromString()`. Validation uses PHP `assert()`, so assertions must be enabled in dev/test (`zend.assertions=1`).

**`OrderPlaced` lives in `Common`** (not `Ordering`) because it is a shared event consumed across bounded contexts.

**No Application layer yet:** `Ordering/Application/` is empty. New use cases go there as command/handler pairs.
